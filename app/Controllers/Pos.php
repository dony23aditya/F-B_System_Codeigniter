<?php

namespace App\Controllers;

class Pos extends BaseController
{
    private function signedIn(): bool
    {
        return (bool) session()->get('user_id') && (bool) session()->get('company_id');
    }

    public function index()
    {
        if (! $this->signedIn()) {
            return $this->response->setStatusCode(303)->setHeader('Location', '/login');
        }

        $db = db_connect();
        $companyId = (int) session()->get('company_id');
        $outlet = $db->table('outlets')->where(['company_id' => $companyId, 'code' => 'DEMO-JKT-01'])->get()->getRowArray();
        if (! $outlet) {
            return view('pos', [
                'outlet' => null, 'products' => [], 'categories' => [], 'tables' => [], 'orders' => [],
                'userName' => session()->get('user_name'), 'pageTitle' => 'POS Kasir',
                'activeModule' => 'pos', 'outletName' => 'Outlet Demo belum tersedia',
            ]);
        }

        $products = $db->table('products')->where(['company_id' => $companyId, 'demo_record' => 1, 'status' => 'active'])->orderBy('name')->get()->getResultArray();
        $categories = $db->table('product_categories')->where(['company_id' => $companyId, 'status' => 'active'])->orderBy('name')->get()->getResultArray();
        $tables = $db->table('dining_tables')->where('outlet_id', $outlet['id'])->orderBy('code')->get()->getResultArray();
        $orders = $db->table('orders')->where(['outlet_id' => $outlet['id'], 'demo_record' => 1])->orderBy('id', 'DESC')->limit(8)->get()->getResultArray();

        return view('pos', [
            'outlet' => $outlet, 'products' => $products, 'categories' => $categories, 'tables' => $tables,
            'orders' => $orders, 'userName' => session()->get('user_name'), 'pageTitle' => 'POS Kasir',
            'activeModule' => 'pos', 'outletName' => $outlet['name'],
        ]);
    }

    public function createOrder()
    {
        if (! $this->signedIn()) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Sesi login berakhir. Silakan masuk kembali.']);
        }
        $data = $this->request->getJSON(true) ?? [];
        $serviceType = ($data['service_type'] ?? '') === 'dine_in' ? 'dine_in' : 'takeaway';
        $tableId = isset($data['table_id']) ? (int) $data['table_id'] : 0;
        $items = $data['items'] ?? [];
        if (! is_array($items) || count($items) < 1 || count($items) > 30) {
            return $this->response->setStatusCode(422)->setJSON(['error' => 'Pilih 1–30 item untuk pesanan demo.']);
        }
        $discountPercent = filter_var($data['discount_percent'] ?? 0, FILTER_VALIDATE_INT);
        if ($discountPercent === false || ! in_array($discountPercent, [0, 5, 10], true)) {
            return $this->response->setStatusCode(422)->setJSON(['error' => 'Diskon demo hanya tersedia sebesar 0%, 5%, atau 10%.']);
        }

        $db = db_connect();
        $companyId = (int) session()->get('company_id');
        $outlet = $db->table('outlets')->where(['company_id' => $companyId, 'code' => 'DEMO-JKT-01', 'status' => 'active'])->get()->getRowArray();
        if (! $outlet) {
            return $this->response->setStatusCode(409)->setJSON(['error' => 'Outlet demo tidak tersedia.']);
        }
        if ($serviceType === 'dine_in') {
            $table = $db->table('dining_tables')->where(['id' => $tableId, 'outlet_id' => $outlet['id'], 'status' => 'available'])->get()->getRowArray();
            if (! $table) {
                return $this->response->setStatusCode(422)->setJSON(['error' => 'Pilih meja demo yang masih tersedia.']);
            }
        } else {
            $tableId = 0;
        }

        $quantities = [];
        foreach ($items as $item) {
            $id = filter_var($item['product_id'] ?? null, FILTER_VALIDATE_INT);
            $qty = filter_var($item['quantity'] ?? null, FILTER_VALIDATE_INT);
            if (! $id || ! $qty || $qty < 1 || $qty > 30) {
                return $this->response->setStatusCode(422)->setJSON(['error' => 'Jumlah item harus antara 1 dan 30.']);
            }
            $quantities[$id] = min(30, ($quantities[$id] ?? 0) + $qty);
        }

        $products = $db->table('products')->where('company_id', $companyId)->where('demo_record', 1)
            ->where('status', 'active')->whereIn('id', array_keys($quantities))->get()->getResultArray();
        if (count($products) !== count($quantities)) {
            return $this->response->setStatusCode(422)->setJSON(['error' => 'Produk demo tidak valid atau tidak aktif.']);
        }
        $subtotal = 0.0;
        foreach ($products as $product) {
            $subtotal += (float) $product['price'] * $quantities[(int) $product['id']];
        }
        $discountAmount = round($subtotal * $discountPercent / 100, 2);
        $total = max(0, $subtotal - $discountAmount);
        $now = date('Y-m-d H:i:s');
        $orderNo = 'DEMO-' . date('ymd-His') . '-' . strtoupper(bin2hex(random_bytes(2)));

        $db->transBegin();
        try {
            $db->table('orders')->insert([
                'outlet_id' => (int) $outlet['id'], 'table_id' => $tableId ?: null,
                'order_no' => $orderNo, 'service_type' => $serviceType, 'source' => 'pos_demo',
                'status' => 'new', 'payment_status' => 'unpaid', 'subtotal' => $subtotal,
                'discount_amount' => $discountAmount, 'tax' => 0, 'total' => $total,
                'demo_record' => 1, 'created_at' => $now, 'updated_at' => $now,
            ]);
            $orderId = (int) $db->insertID();
            foreach ($products as $product) {
                $qty = $quantities[(int) $product['id']];
                $unitPrice = (float) $product['price'];
                $db->table('order_items')->insert([
                    'order_id' => $orderId, 'product_id' => (int) $product['id'], 'product_name' => $product['name'],
                    'quantity' => $qty, 'unit_price' => $unitPrice, 'line_total' => $qty * $unitPrice,
                    'notes' => 'Transaksi simulasi demo; tidak ada pembayaran nyata.',
                ]);
            }
            $db->table('kitchen_tickets')->insert([
                'order_id' => $orderId, 'status' => 'queued', 'priority' => 'normal', 'created_at' => $now,
            ]);
            if ($serviceType === 'dine_in') {
                $db->table('dining_tables')->where(['id' => $tableId, 'outlet_id' => $outlet['id']])->update(['status' => 'occupied']);
            }
            $db->table('audit_logs')->insert([
                'company_id' => $companyId, 'user_id' => (int) session()->get('user_id'),
                'action' => 'demo_pos_order_created', 'entity_type' => 'order', 'entity_id' => $orderId,
                'details' => 'Order demo ' . $orderNo . '; diskon ' . $discountPercent . '%; kitchen ticket queued.', 'created_at' => $now,
            ]);
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Database transaction failed.');
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Demo POS order failed: {message}', ['message' => $e->getMessage()]);
            return $this->response->setStatusCode(500)->setJSON(['error' => 'Pesanan demo tidak tersimpan; silakan coba lagi.']);
        }

        return $this->response->setJSON(['ok' => true, 'order_id' => $orderId, 'order_no' => $orderNo, 'subtotal' => $subtotal, 'discount_amount' => $discountAmount, 'discount_percent' => $discountPercent, 'total' => $total, 'message' => 'Pesanan dikirim ke antrean dapur demo.', 'csrf' => csrf_hash()]);
    }

    public function pay()
    {
        if (! $this->signedIn()) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Sesi login berakhir.']);
        }
        $data = $this->request->getJSON(true) ?? [];
        $orderId = filter_var($data['order_id'] ?? null, FILTER_VALIDATE_INT);
        $method = in_array($data['method'] ?? '', ['demo_cash', 'demo_qris'], true) ? $data['method'] : '';
        if (! $orderId || $method === '') {
            return $this->response->setStatusCode(422)->setJSON(['error' => 'Pilih metode pembayaran simulasi yang tersedia.']);
        }

        $db = db_connect();
        $companyId = (int) session()->get('company_id');
        $outlet = $db->table('outlets')->where(['company_id' => $companyId, 'code' => 'DEMO-JKT-01'])->get()->getRowArray();
        $order = $outlet ? $db->table('orders')->where(['id' => $orderId, 'outlet_id' => $outlet['id'], 'demo_record' => 1])->get()->getRowArray() : null;
        if (! $order || $order['payment_status'] === 'paid') {
            return $this->response->setStatusCode(409)->setJSON(['error' => 'Pesanan demo tidak ditemukan atau sudah dibayar.']);
        }

        $now = date('Y-m-d H:i:s');
        $db->transBegin();
        $db->table('payments')->insert([
            'order_id' => $orderId, 'method' => $method, 'amount' => $order['total'],
            'reference' => 'DEMO-' . strtoupper(bin2hex(random_bytes(4))), 'status' => 'paid', 'created_at' => $now,
        ]);
        $db->table('orders')->where('id', $orderId)->update(['payment_status' => 'paid', 'updated_at' => $now]);
        $db->table('audit_logs')->insert([
            'company_id' => $companyId, 'user_id' => (int) session()->get('user_id'),
            'action' => 'demo_payment_recorded', 'entity_type' => 'order', 'entity_id' => $orderId,
            'details' => 'Simulasi metode ' . $method . '; tidak ada gateway atau dana nyata.', 'created_at' => $now,
        ]);
        if ($db->transStatus() === false) {
            $db->transRollback();
            return $this->response->setStatusCode(500)->setJSON(['error' => 'Pembayaran simulasi gagal dicatat.']);
        }
        $db->transCommit();
        return $this->response->setJSON(['ok' => true, 'message' => 'Pembayaran simulasi tercatat; tidak ada dana nyata yang diproses.', 'csrf' => csrf_hash()]);
    }
}

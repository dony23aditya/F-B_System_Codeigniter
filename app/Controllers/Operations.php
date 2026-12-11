<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class Operations extends BaseController
{
    private function signedIn(): bool
    {
        return (bool) session()->get('user_id') && (bool) session()->get('company_id');
    }

    private function outlet(): ?array
    {
        if (! $this->signedIn()) {
            return null;
        }

        return db_connect()->table('outlets')
            ->where([
                'company_id' => (int) session()->get('company_id'),
                'code' => 'DEMO-JKT-01',
                'status' => 'active',
            ])->get()->getRowArray();
    }

    private function pageData(string $active, ?array $outlet): array
    {
        $titles = [
            'booking' => 'Booking Table',
            'kds' => 'Kitchen Display System',
            'menu' => 'Menu Makanan & Minuman',
            'ai' => 'AI Autopilot',
            'reports' => 'Laporan & Analitik',
        ];
        return [
            'activeModule' => $active,
            'pageTitle' => $titles[$active] ?? 'SAHABIZ',
            'userName' => (string) session()->get('user_name'),
            'outletName' => $outlet['name'] ?? 'Outlet Demo belum tersedia',
            'outlet' => $outlet,
        ];
    }

    private function loginRequired()
    {
        if (! $this->signedIn()) {
            return $this->response->setStatusCode(303)->setHeader('Location', '/login');
        }

        return null;
    }

    public function booking()
    {
        if ($redirect = $this->loginRequired()) {
            return $redirect;
        }

        $outlet = $this->outlet();
        $tables = $outlet
            ? db_connect()->table('dining_tables')->where('outlet_id', (int) $outlet['id'])->orderBy('code')->get()->getResultArray()
            : [];

        $selectedDate = (string) $this->request->getGet('date');
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $selectedDate);
        if (! $date || $date->format('Y-m-d') !== $selectedDate) {
            $date = new \DateTimeImmutable('today');
        }
        $calendar = [];
        $dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        for ($i = -2; $i <= 4; $i++) {
            $day = $date->modify(($i >= 0 ? '+' : '') . $i . ' days');
            $calendar[] = [
                'date' => $day->format('Y-m-d'),
                'weekday' => $dayNames[(int) $day->format('w')],
                'day' => $day->format('d'),
                'selected' => $i === 0,
            ];
        }

        return view('operations/booking', array_merge($this->pageData('booking', $outlet), [
            'tables' => $tables,
            'calendar' => $calendar,
            'selectedDate' => $date->format('Y-m-d'),
        ]));
    }

    public function kds()
    {
        if ($redirect = $this->loginRequired()) {
            return $redirect;
        }

        $outlet = $this->outlet();
        $tickets = [];
        if ($outlet) {
            $db = db_connect();
            $tickets = $db->table('kitchen_tickets kt')
                ->select('kt.id AS ticket_id, kt.status, kt.priority, kt.created_at AS ticket_created, kt.started_at, o.id AS order_id, o.order_no, o.service_type, o.table_id, o.created_at AS order_created')
                ->join('orders o', 'o.id = kt.order_id')
                ->where(['o.outlet_id' => (int) $outlet['id'], 'o.demo_record' => 1])
                ->whereIn('kt.status', ['queued', 'preparing', 'ready'])
                ->orderBy('kt.id', 'ASC')->get()->getResultArray();

            if ($tickets !== []) {
                $orderIds = array_map(static fn ($row) => (int) $row['order_id'], $tickets);
                $items = $db->table('order_items')->whereIn('order_id', $orderIds)->orderBy('id')->get()->getResultArray();
                $itemsByOrder = [];
                foreach ($items as $item) {
                    $itemsByOrder[(int) $item['order_id']][] = $item;
                }
                $tableNames = [];
                foreach ($db->table('dining_tables')->where('outlet_id', (int) $outlet['id'])->get()->getResultArray() as $table) {
                    $tableNames[(int) $table['id']] = $table['name'];
                }
                foreach ($tickets as &$ticket) {
                    $ticket['items'] = $itemsByOrder[(int) $ticket['order_id']] ?? [];
                    $ticket['table_name'] = $tableNames[(int) ($ticket['table_id'] ?? 0)] ?? 'Take away';
                    $created = strtotime($ticket['ticket_created'] ?: $ticket['order_created']);
                    $ticket['elapsed_minutes'] = $created ? max(0, (int) floor((time() - $created) / 60)) : 0;
                }
                unset($ticket);
            }
        }

        return view('operations/kds', array_merge($this->pageData('kds', $outlet), [
            'tickets' => $tickets,
        ]));
    }

    private function scopedDemoTicket(int $ticketId): ?array
    {
        $outlet = $this->outlet();
        if (! $outlet || $ticketId < 1) {
            return null;
        }

        return db_connect()->table('kitchen_tickets kt')
            ->select('kt.*')
            ->join('orders o', 'o.id = kt.order_id')
            ->where([
                'kt.id' => $ticketId,
                'o.outlet_id' => (int) $outlet['id'],
                'o.demo_record' => 1,
            ])->get()->getRowArray();
    }

    public function updateKdsStatus()
    {
        if (! $this->signedIn()) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Sesi login berakhir.']);
        }

        $data = $this->request->getJSON(true) ?? [];
        $ticketId = filter_var($data['ticket_id'] ?? null, FILTER_VALIDATE_INT) ?: 0;
        $target = (string) ($data['status'] ?? '');
        $ticket = $this->scopedDemoTicket($ticketId);
        $transitions = ['queued' => 'preparing', 'preparing' => 'ready', 'ready' => 'completed'];
        if (! $ticket || ($transitions[$ticket['status']] ?? null) !== $target) {
            return $this->response->setStatusCode(409)->setJSON(['error' => 'Perubahan status tiket tidak valid.']);
        }

        $now = date('Y-m-d H:i:s');
        $changes = ['status' => $target];
        if ($target === 'preparing') {
            $changes['started_at'] = $now;
        } elseif ($target === 'ready') {
            $changes['completed_at'] = $now;
        }

        $db = db_connect();
        $db->transBegin();
        $db->table('kitchen_tickets')->where('id', $ticketId)->update($changes);
        $db->table('audit_logs')->insert([
            'company_id' => (int) session()->get('company_id'),
            'user_id' => (int) session()->get('user_id'),
            'action' => 'demo_kds_status_updated',
            'entity_type' => 'kitchen_ticket',
            'entity_id' => $ticketId,
            'details' => 'Demo ticket status: ' . $ticket['status'] . ' → ' . $target,
            'created_at' => $now,
        ]);
        if ($db->transStatus() === false) {
            $db->transRollback();
            return $this->response->setStatusCode(500)->setJSON(['error' => 'Status tiket demo gagal disimpan.']);
        }
        $db->transCommit();

        return $this->response->setJSON(['ok' => true, 'status' => $target, 'csrf' => csrf_hash()]);
    }

    public function updateKdsPriority()
    {
        if (! $this->signedIn()) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Sesi login berakhir.']);
        }

        $data = $this->request->getJSON(true) ?? [];
        $ticketId = filter_var($data['ticket_id'] ?? null, FILTER_VALIDATE_INT) ?: 0;
        $priority = (string) ($data['priority'] ?? '');
        $ticket = $this->scopedDemoTicket($ticketId);
        if (! $ticket || ! in_array($priority, ['normal', 'high', 'urgent'], true)) {
            return $this->response->setStatusCode(422)->setJSON(['error' => 'Prioritas tiket tidak valid.']);
        }

        $db = db_connect();
        $now = date('Y-m-d H:i:s');
        $db->transBegin();
        $db->table('kitchen_tickets')->where('id', $ticketId)->update(['priority' => $priority]);
        $db->table('audit_logs')->insert([
            'company_id' => (int) session()->get('company_id'),
            'user_id' => (int) session()->get('user_id'),
            'action' => 'demo_kds_priority_updated',
            'entity_type' => 'kitchen_ticket',
            'entity_id' => $ticketId,
            'details' => 'Demo ticket priority: ' . $priority,
            'created_at' => $now,
        ]);
        if ($db->transStatus() === false) {
            $db->transRollback();
            return $this->response->setStatusCode(500)->setJSON(['error' => 'Prioritas demo gagal disimpan.']);
        }
        $db->transCommit();

        return $this->response->setJSON(['ok' => true, 'csrf' => csrf_hash()]);
    }

    public function menu()
    {
        if ($redirect = $this->loginRequired()) {
            return $redirect;
        }

        $outlet = $this->outlet();
        $categories = $products = $variants = [];
        if ($outlet) {
            $db = db_connect();
            $companyId = (int) session()->get('company_id');
            $categories = $db->table('product_categories')->where(['company_id' => $companyId, 'status' => 'active'])->orderBy('name')->get()->getResultArray();
            $products = $db->table('products p')
                ->select('p.*, c.name AS category_name, c.kind AS category_kind')
                ->join('product_categories c', 'c.id = p.category_id', 'left')
                ->where(['p.company_id' => $companyId, 'p.status' => 'active'])
                ->orderBy('p.name')->get()->getResultArray();
            $ids = array_map(static fn ($product) => (int) $product['id'], $products);
            if ($ids !== []) {
                $rows = $db->table('product_variants')->whereIn('product_id', $ids)->where('status', 'active')->orderBy('name')->get()->getResultArray();
                foreach ($rows as $row) {
                    $variants[(int) $row['product_id']][] = $row;
                }
            }
        }

        return view('operations/menu', array_merge($this->pageData('menu', $outlet), [
            'categories' => $categories,
            'products' => $products,
            'variants' => $variants,
        ]));
    }

    public function ai()
    {
        if ($redirect = $this->loginRequired()) {
            return $redirect;
        }

        $outlet = $this->outlet();
        $products = $outlet ? db_connect()->table('products')->where([
            'company_id' => (int) session()->get('company_id'),
            'demo_record' => 1,
            'status' => 'active',
        ])->orderBy('name')->get()->getResultArray() : [];

        return view('operations/ai', array_merge($this->pageData('ai', $outlet), [
            'products' => $products,
        ]));
    }

    public function reports()
    {
        if ($redirect = $this->loginRequired()) {
            return $redirect;
        }

        $outlet = $this->outlet();
        $summary = ['transactions' => 0, 'revenue' => 0, 'average' => 0, 'gross_profit' => 0];
        $daily = [];
        $topProducts = [];
        $timezoneName = trim((string) ($outlet['timezone'] ?? 'Asia/Jakarta'));
        try {
            $outletTimezone = new \DateTimeZone($timezoneName !== '' ? $timezoneName : 'Asia/Jakarta');
        } catch (\Throwable $e) {
            $outletTimezone = new \DateTimeZone('Asia/Jakarta');
        }
        $today = new \DateTimeImmutable('today', $outletTimezone);
        $startDate = $today->modify('-6 days');
        $tomorrow = $today->modify('+1 day');
        $utcTimezone = new \DateTimeZone('UTC');
        $from = $startDate->setTimezone($utcTimezone)->format('Y-m-d H:i:s');
        $to = $tomorrow->setTimezone($utcTimezone)->format('Y-m-d H:i:s');

        if ($outlet) {
            $db = db_connect();
            $scope = ['outlet_id' => (int) $outlet['id'], 'demo_record' => 1, 'payment_status' => 'paid'];
            $row = $db->table('orders')->select('COUNT(*) AS transactions, COALESCE(SUM(total),0) AS revenue, COALESCE(AVG(total),0) AS average')
                ->where($scope)->where('created_at >=', $from)->where('created_at <', $to)->get()->getRowArray();
            if ($row) {
                $summary['transactions'] = (int) $row['transactions'];
                $summary['revenue'] = (float) $row['revenue'];
                $summary['average'] = (float) $row['average'];
            }

            $gross = $db->table('orders o')
                ->select('COALESCE(SUM(oi.line_total - COALESCE(p.cost,0) * oi.quantity - CASE WHEN o.subtotal > 0 THEN (oi.line_total / o.subtotal * COALESCE(o.discount_amount,0)) ELSE 0 END),0) AS gross_profit', false)
                ->join('order_items oi', 'oi.order_id = o.id')
                ->join('products p', 'p.id = oi.product_id', 'left')
                ->where(['o.outlet_id' => (int) $outlet['id'], 'o.demo_record' => 1, 'o.payment_status' => 'paid'])
                ->where('o.created_at >=', $from)->where('o.created_at <', $to)->get()->getRowArray();
            $summary['gross_profit'] = (float) ($gross['gross_profit'] ?? 0);

            $dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
            for ($i = 0; $i < 7; $i++) {
                $day = $startDate->modify('+' . $i . ' days');
                $dayEnd = $day->modify('+1 day');
                $dayFromUtc = $day->setTimezone($utcTimezone)->format('Y-m-d H:i:s');
                $dayToUtc = $dayEnd->setTimezone($utcTimezone)->format('Y-m-d H:i:s');
                $dayRow = $db->table('orders')
                    ->select('COALESCE(SUM(total),0) AS revenue, COUNT(*) AS transactions', false)
                    ->where($scope)->where('created_at >=', $dayFromUtc)->where('created_at <', $dayToUtc)->get()->getRowArray()
                    ?? ['revenue' => 0, 'transactions' => 0];
                $daily[] = [
                    'date' => $day->format('Y-m-d'),
                    'label' => $dayNames[(int) $day->format('w')],
                    'revenue' => (float) $dayRow['revenue'],
                    'transactions' => (int) $dayRow['transactions'],
                ];
            }

            $topProducts = $db->table('order_items oi')
                ->select('oi.product_name, SUM(oi.quantity) AS units, SUM(oi.line_total) AS revenue', false)
                ->join('orders o', 'o.id = oi.order_id')
                ->where(['o.outlet_id' => (int) $outlet['id'], 'o.demo_record' => 1, 'o.payment_status' => 'paid'])
                ->where('o.created_at >=', $from)->where('o.created_at <', $to)->groupBy('oi.product_name')->orderBy('revenue', 'DESC')->limit(5)->get()->getResultArray();
        }

        $maxRevenue = 0;
        foreach ($daily as $day) {
            $maxRevenue = max($maxRevenue, $day['revenue']);
        }
        foreach ($daily as &$day) {
            $day['bar_height'] = $maxRevenue > 0 ? max(6, (int) round($day['revenue'] / $maxRevenue * 100)) : 0;
        }
        unset($day);
        $maxProductRevenue = 0;
        foreach ($topProducts as $product) {
            $maxProductRevenue = max($maxProductRevenue, (float) $product['revenue']);
        }
        foreach ($topProducts as &$product) {
            $product['bar_width'] = $maxProductRevenue > 0 ? max(4, (int) round((float) $product['revenue'] / $maxProductRevenue * 100)) : 0;
        }
        unset($product);

        return view('operations/reports', array_merge($this->pageData('reports', $outlet), [
            'summary' => $summary,
            'daily' => $daily,
            'topProducts' => $topProducts,
            'periodStart' => $startDate->format('d M'),
            'periodEnd' => $today->format('d M Y'),
        ]));
    }
}

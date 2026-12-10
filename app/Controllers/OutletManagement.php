<?php

namespace App\Controllers;

class OutletManagement extends BaseController
{
    private const DAYS = [
        'mon' => 'Senin', 'tue' => 'Selasa', 'wed' => 'Rabu', 'thu' => 'Kamis',
        'fri' => 'Jumat', 'sat' => 'Sabtu', 'sun' => 'Minggu',
    ];

    private const TYPES = [
        'restaurant' => 'Restaurant',
        'cafe' => 'Cafe & Coffee Shop',
        'bakery' => 'Bakery & Pastry',
        'qsr' => 'Fast Food & Quick Service Restaurant',
        'food_court' => 'Food Court',
        'cloud_kitchen' => 'Cloud Kitchen & Ghost Kitchen',
        'catering' => 'Catering & Banquet',
        'bar_beverage' => 'Bar & Beverage Shop',
        'franchise' => 'Franchise Restaurant',
        'multi_outlet' => 'Multi-Outlet F&B Business',
        'restaurant-cafe' => 'Restaurant & Cafe (data demo lama)',
    ];

    private function signedIn(): bool
    {
        return (bool) session()->get('user_id') && (bool) session()->get('company_id');
    }

    private function redirectRelative(string $path)
    {
        return $this->response->setStatusCode(303)->setHeader('Location', $path);
    }

    private function redirectWithErrors(string $path, array $errors)
    {
        $redirect = redirect()->to($path)->with('outlet_errors', $errors)->withInput();
        return $redirect->setHeader('Location', $path);
    }

    private function brands(): array
    {
        return db_connect()->table('brands')
            ->where('company_id', (int) session()->get('company_id'))
            ->where('status', 'active')->orderBy('name')->get()->getResultArray();
    }

    public function index()
    {
        if (! $this->signedIn()) {
            return $this->redirectRelative('/login');
        }

        $companyId = (int) session()->get('company_id');
        $outlets = db_connect()->table('outlets o')
            ->select('o.*, b.name AS brand_name')
            ->join('brands b', 'b.id = o.brand_id', 'left')
            ->where('o.company_id', $companyId)->orderBy('o.name')->get()->getResultArray();

        return view('outlets/index', [
            'outlets' => $outlets,
            'types' => self::TYPES,
            'success' => session()->getFlashdata('outlet_saved'),
        ]);
    }

    public function create()
    {
        return $this->form(null);
    }

    public function edit(int $id)
    {
        if (! $this->signedIn()) {
            return $this->redirectRelative('/login');
        }

        $outlet = db_connect()->table('outlets')
            ->where(['id' => $id, 'company_id' => (int) session()->get('company_id')])
            ->get()->getRowArray();
        if (! $outlet) {
            return $this->response->setStatusCode(404)->setBody('Outlet tidak ditemukan.');
        }

        return $this->form($outlet);
    }

    private function form(?array $outlet)
    {
        if (! $this->signedIn()) {
            return $this->redirectRelative('/login');
        }

        return view('outlets/form', [
            'outlet' => $outlet ?? [],
            'brands' => $this->brands(),
            'types' => self::TYPES,
            'days' => self::DAYS,
            'errors' => session()->getFlashdata('outlet_errors') ?? [],
        ]);
    }

    public function save()
    {
        if (! $this->signedIn()) {
            return $this->redirectRelative('/login');
        }

        $id = filter_var($this->request->getPost('id'), FILTER_VALIDATE_INT) ?: 0;
        $returnPath = $id > 0 ? '/outlets/' . $id : '/outlets/new';
        $rules = [
            'code' => 'required|max_length[32]',
            'name' => 'required|max_length[160]',
            'business_type' => 'required|in_list[' . implode(',', array_keys(self::TYPES)) . ']',
            'address' => 'permit_empty|max_length[4000]',
            'phone' => 'permit_empty|max_length[40]',
            'email' => 'permit_empty|valid_email|max_length[190]',
            'manager_name' => 'permit_empty|max_length[160]',
            'capacity' => 'permit_empty|integer|greater_than_equal_to[0]|less_than_equal_to[999999]',
            'table_count' => 'permit_empty|integer|greater_than_equal_to[0]|less_than_equal_to[999999]',
            'area_count' => 'permit_empty|integer|greater_than_equal_to[0]|less_than_equal_to[999999]',
            'primary_kitchen' => 'permit_empty|max_length[160]',
            'warehouse_name' => 'permit_empty|max_length[160]',
            'status' => 'required|in_list[active,inactive]',
        ];

        $valid = $this->validate($rules);
        $errors = $this->validator->getErrors();
        foreach (['opening_time', 'closing_time'] as $timeField) {
            $time = trim((string) $this->request->getPost($timeField));
            if ($time !== '' && ! preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $time)) {
                $errors[$timeField] = 'Format waktu tidak valid.';
                $valid = false;
            }
        }
        if (! $valid) {
            return $this->redirectWithErrors($returnPath, $errors);
        }

        $db = db_connect();
        $companyId = (int) session()->get('company_id');
        $brandId = filter_var($this->request->getPost('brand_id'), FILTER_VALIDATE_INT) ?: null;
        if ($brandId !== null && ! $db->table('brands')->where(['id' => $brandId, 'company_id' => $companyId])->countAllResults()) {
            return $this->redirectWithErrors($returnPath, ['Brand tidak ditemukan pada perusahaan ini.']);
        }

        $code = strtoupper(trim((string) $this->request->getPost('code')));
        $duplicate = $db->table('outlets')->where(['company_id' => $companyId, 'code' => $code]);
        if ($id > 0) {
            $duplicate->where('id !=', $id);
        }
        if ($duplicate->countAllResults() > 0) {
            return $this->redirectWithErrors($returnPath, ['Kode outlet sudah digunakan oleh outlet lain pada perusahaan ini.']);
        }

        $existing = null;
        if ($id > 0) {
            $existing = $db->table('outlets')->where(['id' => $id, 'company_id' => $companyId])->get()->getRowArray();
            if (! $existing) {
                return $this->response->setStatusCode(404)->setBody('Outlet tidak ditemukan.');
            }
        }

        $days = array_values(array_unique(array_intersect((array) $this->request->getPost('operating_days'), array_keys(self::DAYS))));
        $opening = trim((string) $this->request->getPost('opening_time'));
        $closing = trim((string) $this->request->getPost('closing_time'));
        $data = [
            'company_id' => $companyId,
            'brand_id' => $brandId,
            'code' => $code,
            'name' => trim((string) $this->request->getPost('name')),
            'business_type' => (string) $this->request->getPost('business_type'),
            'address' => trim((string) $this->request->getPost('address')) ?: null,
            'phone' => trim((string) $this->request->getPost('phone')) ?: null,
            'email' => trim((string) $this->request->getPost('email')) ?: null,
            'manager_name' => trim((string) $this->request->getPost('manager_name')) ?: null,
            'opening_time' => $opening === '' ? null : $opening . ':00',
            'closing_time' => $closing === '' ? null : $closing . ':00',
            'operating_days' => $days === [] ? null : json_encode($days, JSON_UNESCAPED_UNICODE),
            'capacity' => ($value = trim((string) $this->request->getPost('capacity'))) === '' ? 0 : (int) $value,
            'table_count' => ($value = trim((string) $this->request->getPost('table_count'))) === '' ? null : (int) $value,
            'area_count' => ($value = trim((string) $this->request->getPost('area_count'))) === '' ? null : (int) $value,
            'primary_kitchen' => trim((string) $this->request->getPost('primary_kitchen')) ?: null,
            'warehouse_name' => trim((string) $this->request->getPost('warehouse_name')) ?: null,
            'status' => (string) $this->request->getPost('status'),
        ];

        $db->transBegin();
        try {
            if ($existing) {
                $db->table('outlets')->where(['id' => $id, 'company_id' => $companyId])->update($data);
                $entityId = $id;
                $action = 'outlet_updated';
            } else {
                $data['created_at'] = date('Y-m-d H:i:s');
                $db->table('outlets')->insert($data);
                $entityId = (int) $db->insertID();
                $action = 'outlet_created';
            }

            $db->table('audit_logs')->insert([
                'company_id' => $companyId,
                'user_id' => (int) session()->get('user_id'),
                'action' => $action,
                'entity_type' => 'outlet',
                'entity_id' => $entityId,
                'details' => 'Outlet Management fields saved.',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Outlet save transaction failed.');
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Outlet save failed: {message}', ['message' => $e->getMessage()]);
            return $this->redirectWithErrors($returnPath, ['Data outlet gagal disimpan. Periksa kembali kode dan isian.']);
        }

        session()->setFlashdata('outlet_saved', $existing ? 'Data outlet berhasil diperbarui.' : 'Outlet baru berhasil ditambahkan.');
        return $this->redirectRelative('/outlets');
    }
}

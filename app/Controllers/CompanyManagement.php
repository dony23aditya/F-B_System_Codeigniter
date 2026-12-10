<?php

namespace App\Controllers;

class CompanyManagement extends BaseController
{
    private function signedIn(): bool
    {
        return (bool) session()->get('user_id') && (bool) session()->get('company_id');
    }

    private function redirectRelative(string $path)
    {
        return $this->response->setStatusCode(303)->setHeader('Location', $path);
    }

    private function redirectWithErrors(array $errors)
    {
        $redirect = redirect()->to('/company')->with('company_errors', $errors)->withInput();
        return $redirect->setHeader('Location', '/company');
    }

    public function index()
    {
        if (! $this->signedIn()) {
            return $this->redirectRelative('/login');
        }

        $company = db_connect()->table('companies')
            ->where('id', (int) session()->get('company_id'))
            ->get()->getRowArray();

        if (! $company) {
            return $this->response->setStatusCode(404)->setBody('Data perusahaan tidak ditemukan.');
        }

        return view('company/manage', [
            'company' => $company,
            'success' => session()->getFlashdata('company_saved'),
            'errors' => session()->getFlashdata('company_errors') ?? [],
        ]);
    }

    public function logo()
    {
        if (! $this->signedIn()) {
            return $this->response->setStatusCode(404)->setBody('Logo tidak ditemukan.');
        }

        $logo = db_connect()->table('company_logos')
            ->where('company_id', (int) session()->get('company_id'))
            ->get()->getRowArray();
        if (! $logo || ! in_array($logo['mime_type'], ['image/png', 'image/jpeg', 'image/webp'], true)) {
            return $this->response->setStatusCode(404)->setBody('Logo tidak ditemukan.');
        }

        return $this->response
            ->setHeader('Content-Type', $logo['mime_type'])
            ->setHeader('Cache-Control', 'private, max-age=300')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody($logo['image_data']);
    }

    public function save()
    {
        if (! $this->signedIn()) {
            return $this->redirectRelative('/login');
        }

        $rules = [
            'name' => 'required|max_length[180]',
            'commercial_name' => 'permit_empty|max_length[180]',
            'address' => 'permit_empty|max_length[4000]',
            'country' => 'permit_empty|max_length[80]',
            'province' => 'permit_empty|max_length[100]',
            'city' => 'permit_empty|max_length[100]',
            'district' => 'permit_empty|max_length[100]',
            'postal_code' => 'permit_empty|max_length[20]',
            'phone' => 'permit_empty|max_length[40]',
            'email' => 'permit_empty|valid_email|max_length[190]',
            'website' => 'permit_empty|max_length[255]',
            'npwp' => 'permit_empty|max_length[40]',
            'nib' => 'permit_empty|max_length[40]',
            'owner_name' => 'permit_empty|max_length[160]',
            'person_in_charge' => 'permit_empty|max_length[160]',
            'currency' => 'required|exact_length[3]|alpha_numeric',
            'timezone' => 'required|max_length[64]',
            'language' => 'permit_empty|max_length[32]',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (! $this->validate($rules)) {
            return $this->redirectWithErrors($this->validator->getErrors());
        }

        $db = db_connect();
        $companyId = (int) session()->get('company_id');
        $company = $db->table('companies')->where('id', $companyId)->get()->getRowArray();
        if (! $company) {
            return $this->response->setStatusCode(404)->setBody('Data perusahaan tidak ditemukan.');
        }

        $data = [];
        foreach (['name', 'commercial_name', 'country', 'province', 'city', 'district', 'postal_code', 'phone', 'email', 'website', 'npwp', 'nib', 'owner_name', 'person_in_charge', 'language'] as $field) {
            $value = trim((string) $this->request->getPost($field));
            $data[$field] = $value === '' ? null : $value;
        }
        $data['address'] = trim((string) $this->request->getPost('address')) ?: null;
        $data['currency'] = strtoupper(trim((string) $this->request->getPost('currency')));
        $data['timezone'] = trim((string) $this->request->getPost('timezone'));
        $data['status'] = (string) $this->request->getPost('status');
        $data['updated_at'] = date('Y-m-d H:i:s');

        $logoPayload = null;
        $logo = $this->request->getFile('company_logo');
        if ($logo && $logo->getError() !== UPLOAD_ERR_NO_FILE) {
            $allowedTypes = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'];
            $mime = $logo->getMimeType();
            $imageInfo = $logo->isValid() ? @getimagesize($logo->getTempName()) : false;
            if (! $logo->isValid() || $logo->hasMoved() || $logo->getSize() > 2 * 1024 * 1024 || ! isset($allowedTypes[$mime]) || $imageInfo === false) {
                return $this->redirectWithErrors(['Logo harus berupa PNG, JPG, atau WebP valid dengan ukuran maksimal 2 MB.']);
            }

            $logoPayload = ['mime_type' => $mime, 'image_data' => file_get_contents($logo->getTempName())];
            $data['logo_path'] = '/company/logo';
        }

        $db->transBegin();
        try {
            $db->table('companies')->where('id', $companyId)->update($data);
            if ($logoPayload !== null) {
                $storedLogo = $db->table('company_logos')->where('company_id', $companyId)->get()->getRowArray();
                $logoData = [
                    'company_id' => $companyId,
                    'mime_type' => $logoPayload['mime_type'],
                    'image_data' => $logoPayload['image_data'],
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                if ($storedLogo) {
                    $db->table('company_logos')->where('company_id', $companyId)->update($logoData);
                } else {
                    $db->table('company_logos')->insert($logoData);
                }
            }
            $db->table('audit_logs')->insert([
                'company_id' => $companyId,
                'user_id' => (int) session()->get('user_id'),
                'action' => 'company_profile_updated',
                'entity_type' => 'company',
                'entity_id' => $companyId,
                'details' => 'Company Management profile fields updated.',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Company profile transaction failed.');
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Company profile update failed: {message}', ['message' => $e->getMessage()]);
            return $this->redirectWithErrors(['Profil perusahaan gagal disimpan. Silakan coba lagi.']);
        }

        session()->setFlashdata('company_saved', 'Profil perusahaan berhasil disimpan.');
        return $this->redirectRelative('/company');
    }
}

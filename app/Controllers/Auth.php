<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('user_id')) {
            return $this->response->setStatusCode(303)->setHeader('Location', '/pos');
        }

        return view('auth/login', ['error' => session()->getFlashdata('login_error')]);
    }

    public function login()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');
        $user = db_connect()->table('app_users')
            ->where('email', $email)->where('status', 'active')->get()->getRowArray();

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            session()->setFlashdata('login_error', 'Username atau password tidak sesuai.');
            return $this->response->setStatusCode(303)->setHeader('Location', '/login');
        }

        session()->regenerate(true);
        session()->set([
            'user_id' => (int) $user['id'],
            'company_id' => (int) $user['company_id'],
            'user_name' => $user['name'],
            'user_email' => $user['email'],
            'user_role' => 'Demo Cashier',
        ]);

        db_connect()->table('audit_logs')->insert([
            'company_id' => (int) $user['company_id'], 'user_id' => (int) $user['id'],
            'action' => 'demo_login', 'entity_type' => 'app_user', 'entity_id' => (int) $user['id'],
            'details' => 'Demo account login', 'created_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setStatusCode(303)->setHeader('Location', '/pos');
    }

    public function logout()
    {
        session()->destroy();
        return $this->response->setStatusCode(303)->setHeader('Location', '/login');
    }
}

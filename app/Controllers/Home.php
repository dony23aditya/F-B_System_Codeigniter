<?php

namespace App\Controllers;

use Config\SahabizNavigation;

class Home extends BaseController
{
    public function index(): string
    {
        return view('sahabiz_home', [
            'navigation' => SahabizNavigation::all(),
            'installed'  => is_file(WRITEPATH . 'sahabiz-installed.lock'),
            'success'    => session()->getFlashdata('install_success'),
        ]);
    }
}

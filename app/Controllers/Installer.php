<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Database\Exceptions\DatabaseException;
use Config\Database;
use Throwable;

class Installer extends BaseController
{
    public function index(): string
    {
        helper(['form', 'url']);

        return view('installer', [
            'installed' => is_file(WRITEPATH . 'sahabiz-installed.lock'),
            'errors'    => session()->getFlashdata('installer_errors') ?? [],
            'values'    => session()->getFlashdata('installer_values') ?? [],
        ]);
    }

    public function connect(): RedirectResponse
    {
        helper(['form', 'url']);

        if (is_file(WRITEPATH . 'sahabiz-installed.lock')) {
            return redirect()->to('/')->with('install_success', 'Instalasi sudah selesai dan dikunci.');
        }

        $values = [
            'app_url'  => trim((string) $this->request->getPost('app_url')),
            'db_host'  => trim((string) $this->request->getPost('db_host')),
            'db_name'  => trim((string) $this->request->getPost('db_name')),
            'db_user'  => trim((string) $this->request->getPost('db_user')),
            'db_port'  => trim((string) $this->request->getPost('db_port')),
            'db_pass'  => (string) $this->request->getPost('db_pass'),
        ];
        $errors = [];

        if (! filter_var($values['app_url'], FILTER_VALIDATE_URL) || ! preg_match('#^https?://#i', $values['app_url'])) {
            $errors[] = 'URL aplikasi harus berupa alamat HTTP atau HTTPS yang valid.';
        }
        if ($values['app_url'] !== '' && ! str_ends_with($values['app_url'], '/')) {
            $values['app_url'] .= '/';
        }
        if ($values['db_host'] === '' || strlen($values['db_host']) > 253 || preg_match('/[\s\r\n]/', $values['db_host'])) {
            $errors[] = 'Host database wajib diisi dengan hostname atau alamat IP yang valid.';
        }
        if (! preg_match('/^[A-Za-z0-9_$-]{1,64}$/', $values['db_name'])) {
            $errors[] = 'Nama database hanya boleh berisi huruf, angka, garis bawah, tanda dolar, atau tanda hubung.';
        }
        if ($values['db_user'] === '' || strlen($values['db_user']) > 128 || preg_match('/[\r\n]/', $values['db_user'])) {
            $errors[] = 'Username database wajib diisi dan tidak boleh mengandung baris baru.';
        }
        if (strlen($values['db_pass']) > 512 || preg_match('/[\r\n\x00]/', $values['db_pass'])) {
            $errors[] = 'Password database terlalu panjang atau mengandung karakter baris baru yang tidak didukung file konfigurasi.';
        }
        $port = filter_var($values['db_port'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]);
        if ($port === false) {
            $errors[] = 'Port database harus berupa angka antara 1 sampai 65535.';
        }
        if (! is_dir(WRITEPATH) || ! is_writable(WRITEPATH)) {
            $errors[] = 'Folder writable harus dapat ditulisi oleh PHP untuk menyimpan status instalasi.';
        }
        if (is_file(ROOTPATH . '.env') && ! is_writable(ROOTPATH . '.env')) {
            $errors[] = 'File .env sudah ada tetapi tidak dapat ditulisi. Atur permission sebelum melanjutkan.';
        } elseif (! is_file(ROOTPATH . '.env') && ! is_writable(ROOTPATH)) {
            $errors[] = 'Folder aplikasi tidak dapat ditulisi sehingga konfigurasi .env tidak dapat dibuat.';
        }

        if ($errors !== []) {
            $safeValues = $values;
            $safeValues['db_pass'] = '';

            return redirect()->to('/installer')->with('installer_errors', $errors)->with('installer_values', $safeValues);
        }

        $db = null;
        try {
            $db = Database::connect([
                'DSN'          => '',
                'hostname'     => $values['db_host'],
                'username'     => $values['db_user'],
                'password'     => $values['db_pass'],
                'database'     => $values['db_name'],
                'DBDriver'     => 'MySQLi',
                'DBPrefix'     => '',
                'pConnect'     => false,
                'DBDebug'      => true,
                'charset'      => 'utf8mb4',
                'DBCollat'     => 'utf8mb4_general_ci',
                'port'         => (int) $port,
            ], false);
            $db->query('SELECT 1');
            $db->query('CREATE TABLE IF NOT EXISTS `sahabiz_installation` (
                `id` TINYINT UNSIGNED NOT NULL PRIMARY KEY,
                `app_name` VARCHAR(120) NOT NULL,
                `app_version` VARCHAR(32) NOT NULL,
                `installed_at` DATETIME NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci');
            $db->query('INSERT INTO `sahabiz_installation` (`id`, `app_name`, `app_version`, `installed_at`)
                VALUES (1, ?, ?, NOW()) ON DUPLICATE KEY UPDATE `app_name` = VALUES(`app_name`), `app_version` = VALUES(`app_version`)', ['SAHABIZ F&B Modern System', '0.1.0']);

            $this->saveEnvironment($values, (int) $port);
            $lock = WRITEPATH . 'sahabiz-installed.lock';
            if (file_put_contents($lock, 'Installed at ' . gmdate('c') . PHP_EOL, LOCK_EX) === false) {
                throw new \RuntimeException('Status instalasi tidak dapat ditulis. Periksa permission folder writable.');
            }
            @chmod($lock, 0640);
        } catch (Throwable $e) {
            log_message('error', 'SAHABIZ installer failed: {message}', ['message' => $e->getMessage()]);
            $message = $e instanceof DatabaseException
                ? 'Koneksi gagal. Periksa host, nama database, username, password, port, serta hak akses MySQL.'
                : 'Instalasi belum selesai. Periksa permission .env dan folder writable, lalu coba lagi.';
            if (is_object($db)) {
                $db->close();
            }

            $safeValues = $values;
            $safeValues['db_pass'] = '';

            return redirect()->to('/installer')->with('installer_errors', [$message])->with('installer_values', $safeValues);
        }

        if (is_object($db)) {
            $db->close();
        }

        return redirect()->to('/')->with('install_success', 'Koneksi database berhasil. Fondasi SAHABIZ sudah disiapkan.');
    }

    /** @param array<string, string> $values */
    private function saveEnvironment(array $values, int $port): void
    {
        $path = ROOTPATH . '.env';
        $contents = is_file($path) ? (string) file_get_contents($path) : "# SAHABIZ F&B Modern System environment\n";
        $settings = [
            'CI_ENVIRONMENT'              => 'production',
            'app.baseURL'                 => $values['app_url'],
            'database.default.hostname'   => $values['db_host'],
            'database.default.database'   => $values['db_name'],
            'database.default.username'   => $values['db_user'],
            'database.default.password'   => $values['db_pass'],
            'database.default.DBDriver'   => 'MySQLi',
            'database.default.port'       => (string) $port,
            'cookie.secure'               => 'true',
            'cookie.samesite'             => 'None',
        ];
        $lines = preg_split('/\r\n|\r|\n/', $contents) ?: [];
        $updated = [];
        $present = [];

        foreach ($lines as $line) {
            $matched = false;
            foreach ($settings as $key => $value) {
                if (preg_match('/^\s*' . preg_quote($key, '/') . '\s*=/', $line)) {
                    $updated[] = $key . ' = ' . $this->quoteEnvironmentValue($value);
                    $present[$key] = true;
                    $matched = true;
                    break;
                }
            }
            if (! $matched) {
                $updated[] = $line;
            }
        }
        foreach ($settings as $key => $value) {
            if (! isset($present[$key])) {
                $updated[] = $key . ' = ' . $this->quoteEnvironmentValue($value);
            }
        }

        $temporary = $path . '.' . bin2hex(random_bytes(6)) . '.tmp';
        if (file_put_contents($temporary, implode(PHP_EOL, $updated) . PHP_EOL, LOCK_EX) === false) {
            throw new \RuntimeException('File konfigurasi sementara tidak dapat ditulis.');
        }
        @chmod($temporary, 0640);
        if (! rename($temporary, $path)) {
            @unlink($temporary);
            throw new \RuntimeException('Konfigurasi .env tidak dapat disimpan.');
        }
        @chmod($path, 0640);
    }

    private function quoteEnvironmentValue(string $value): string
    {
        return '"' . str_replace(['\\', '"'], ['\\\\', '\\"'], $value) . '"';
    }
}

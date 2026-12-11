<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SahabizDemoSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $company = $this->db->table('companies')->where('name', 'SAHABIZ DEMO — Data Simulasi')->get()->getRowArray();
        if (! $company) {
            $this->db->table('companies')->insert([
                'name' => 'SAHABIZ DEMO — Data Simulasi',
                'commercial_name' => 'SAHABIZ Demo Kitchen',
                'country' => 'Indonesia',
                'currency' => 'IDR',
                'timezone' => 'Asia/Jakarta',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $companyId = (int) $this->db->insertID();
        } else {
            $companyId = (int) $company['id'];
        }

        $brand = $this->db->table('brands')->where(['company_id' => $companyId, 'name' => 'SAHABIZ Demo'])->get()->getRowArray();
        if (! $brand) {
            $this->db->table('brands')->insert(['company_id' => $companyId, 'name' => 'SAHABIZ Demo', 'concept' => 'Demo restaurant & coffee shop', 'status' => 'active']);
            $brandId = (int) $this->db->insertID();
        } else {
            $brandId = (int) $brand['id'];
        }

        $outlet = $this->db->table('outlets')->where(['company_id' => $companyId, 'code' => 'DEMO-JKT-01'])->get()->getRowArray();
        if (! $outlet) {
            $this->db->table('outlets')->insert([
                'company_id' => $companyId, 'brand_id' => $brandId,
                'code' => 'DEMO-JKT-01', 'name' => 'Outlet Demo Jakarta (Simulasi)',
                'business_type' => 'restaurant-cafe', 'address' => 'Alamat fiktif — data demo',
                'phone' => null, 'capacity' => 24, 'status' => 'active', 'created_at' => $now,
            ]);
            $outletId = (int) $this->db->insertID();
        } else {
            $outletId = (int) $outlet['id'];
        }

        $demoEmail = 'kasir.demo@sahabiz.id';
        $demoUser = $this->db->table('app_users')->where('email', $demoEmail)->get()->getRowArray();
        if (! $demoUser) {
            $this->db->table('app_users')->insert([
                'company_id' => $companyId, 'name' => 'Kasir Demo SAHABIZ',
                'email' => $demoEmail, 'password_hash' => password_hash('DemoPOS2026!', PASSWORD_DEFAULT),
                'status' => 'active', 'created_at' => $now,
            ]);
            $demoUserId = (int) $this->db->insertID();
        } else {
            $demoUserId = (int) $demoUser['id'];
        }
        $role = $this->db->table('roles')->where(['company_id' => $companyId, 'name' => 'Demo Cashier'])->get()->getRowArray();
        if (! $role) {
            $this->db->table('roles')->insert(['company_id' => $companyId, 'name' => 'Demo Cashier', 'description' => 'Role simulasi; akses hanya untuk akun dan outlet demo.']);
            $roleId = (int) $this->db->insertID();
        } else {
            $roleId = (int) $role['id'];
        }
        if ($this->db->table('user_roles')->where(['user_id' => $demoUserId, 'role_id' => $roleId, 'outlet_id' => $outletId])->countAllResults() === 0) {
            $this->db->table('user_roles')->insert(['user_id' => $demoUserId, 'role_id' => $roleId, 'outlet_id' => $outletId]);
        }

        $categories = [
            'DEMO-FOOD' => ['Makanan Demo', 'food'],
            'DEMO-DRINK' => ['Minuman Demo', 'beverage'],
        ];
        $categoryIds = [];
        foreach ($categories as $key => [$name, $kind]) {
            $category = $this->db->table('product_categories')->where(['company_id' => $companyId, 'name' => $name])->get()->getRowArray();
            if (! $category) {
                $this->db->table('product_categories')->insert(['company_id' => $companyId, 'name' => $name, 'kind' => $kind, 'status' => 'active']);
                $categoryIds[$key] = (int) $this->db->insertID();
            } else {
                $categoryIds[$key] = (int) $category['id'];
            }
        }

        $products = [
            ['DEMO-FOOD-001', 'DEMO · Nasi Ayam Panggang', 'DEMO-FOOD', 42000, 15000, 14],
            ['DEMO-FOOD-002', 'DEMO · Roti Bakar Cokelat', 'DEMO-FOOD', 26000, 9000, 8],
            ['DEMO-DRINK-001', 'DEMO · Es Kopi Susu', 'DEMO-DRINK', 28000, 8500, 4],
            ['DEMO-DRINK-002', 'DEMO · Teh Lemon', 'DEMO-DRINK', 22000, 6000, 3],
        ];
        $variantSets = [
            'DEMO-FOOD-001' => [['Reguler', 0], ['Porsi besar', 12000]],
            'DEMO-FOOD-002' => [['Reguler', 0], ['Tambah keju', 6000]],
            'DEMO-DRINK-001' => [['Reguler', 0], ['Large', 7000]],
            'DEMO-DRINK-002' => [['Reguler', 0], ['Large', 5000]],
        ];
        foreach ($products as [$sku, $name, $categoryKey, $price, $cost, $prep]) {
            $product = $this->db->table('products')->where(['company_id' => $companyId, 'sku' => $sku])->get()->getRowArray();
            if (! $product) {
                $this->db->table('products')->insert([
                    'company_id' => $companyId, 'category_id' => $categoryIds[$categoryKey],
                    'sku' => $sku, 'name' => $name, 'description' => 'Fixture simulasi POS; bukan produk outlet nyata.',
                    'product_type' => 'prepared', 'price' => $price, 'cost' => $cost,
                    'prep_minutes' => $prep, 'status' => 'active', 'demo_record' => 1,
                    'created_at' => $now, 'updated_at' => $now,
                ]);
                $productId = (int) $this->db->insertID();
            } else {
                $productId = (int) $product['id'];
            }
            foreach ($variantSets[$sku] as [$variantName, $priceDelta]) {
                $exists = $this->db->table('product_variants')->where(['product_id' => $productId, 'name' => $variantName])->countAllResults() > 0;
                if (! $exists) {
                    $this->db->table('product_variants')->insert([
                        'product_id' => $productId, 'name' => $variantName, 'price_delta' => $priceDelta,
                        'status' => 'active',
                    ]);
                }
            }
        }

        $tables = [
            ['D01', 'Meja Demo 1', 'Indoor', 2], ['D02', 'Meja Demo 2', 'Indoor', 2],
            ['D03', 'Meja Demo 3', 'Indoor', 4], ['D04', 'Meja Demo 4', 'Teras', 4],
            ['D05', 'Meja Demo 5', 'Teras', 6],
        ];
        foreach ($tables as [$code, $name, $area, $capacity]) {
            $exists = $this->db->table('dining_tables')->where(['outlet_id' => $outletId, 'code' => $code])->countAllResults() > 0;
            if (! $exists) {
                $this->db->table('dining_tables')->insert([
                    'outlet_id' => $outletId, 'code' => $code, 'name' => $name,
                    'area' => $area, 'capacity' => $capacity, 'status' => 'available',
                ]);
            }
        }
    }
}

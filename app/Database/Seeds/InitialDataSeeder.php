<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialDataSeeder extends Seeder
{
    public function run()
    {
        // ── Store ──────────────────────────────────────────────
        $this->db->table('store')->insert([
            'code'       => 'STORE-01',
            'name'       => 'Toko Pusat',
            'address'    => 'Jl. Raya No. 1',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        // ── Users ──────────────────────────────────────────────
        $this->db->table('users')->insertBatch([
            [
                'name'       => 'Administrator',
                'email'      => 'admin@inventory.com',
                'password'   => password_hash('admin123', PASSWORD_BCRYPT),
                'role'       => 'admin_gudang',
                'is_active'  => true,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Staf Toko',
                'email'      => 'staf@inventory.com',
                'password'   => password_hash('staf123', PASSWORD_BCRYPT),
                'role'       => 'staf_toko',
                'is_active'  => true,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Kasir',
                'email'      => 'kasir@inventory.com',
                'password'   => password_hash('kasir123', PASSWORD_BCRYPT),
                'role'       => 'kasir',
                'is_active'  => true,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Manager',
                'email'      => 'manager@inventory.com',
                'password'   => password_hash('manager123', PASSWORD_BCRYPT),
                'role'       => 'manager',
                'is_active'  => true,
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ]);

        // ── Category ───────────────────────────────────────────
        $this->db->table('category')->insertBatch([
            ['name' => 'Makanan & Minuman', 'parent_id' => null, 'created_at' => date('Y-m-d H:i:s')],
            ['name' => 'Kebersihan',        'parent_id' => null, 'created_at' => date('Y-m-d H:i:s')],
            ['name' => 'Perawatan Diri',    'parent_id' => null, 'created_at' => date('Y-m-d H:i:s')],
        ]);

        // ── Locations ──────────────────────────────────────────
        $this->db->table('location')->insertBatch([
            ['store_id' => 1, 'code' => 'RECV-AREA', 'name' => 'Area Penerimaan', 'location_type' => 'RECEIVING',  'min_stock' => 0],
            ['store_id' => 1, 'code' => 'GUD-A',     'name' => 'Gudang Area A',   'location_type' => 'WAREHOUSE',  'min_stock' => 0],
            ['store_id' => 1, 'code' => 'GUD-B',     'name' => 'Gudang Area B',   'location_type' => 'WAREHOUSE',  'min_stock' => 0],
            ['store_id' => 1, 'code' => 'RAK-01',    'name' => 'Rak Toko 01',     'location_type' => 'SHELF',      'min_stock' => 5, 'max_stock' => 50],
            ['store_id' => 1, 'code' => 'RAK-02',    'name' => 'Rak Toko 02',     'location_type' => 'SHELF',      'min_stock' => 5, 'max_stock' => 50],
            ['store_id' => 1, 'code' => 'RAK-03',    'name' => 'Rak Toko 03',     'location_type' => 'SHELF',      'min_stock' => 5, 'max_stock' => 50],
        ]);
    }
}

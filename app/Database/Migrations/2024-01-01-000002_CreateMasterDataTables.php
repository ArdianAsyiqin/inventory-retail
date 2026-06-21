<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMasterDataTables extends Migration
{
    public function up()
    {
        // ── store ──────────────────────────────────────────────
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'code'       => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => false],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => false],
            'address'    => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('store');

        // ── supplier ───────────────────────────────────────────
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'code'           => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'name'           => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
            'contact_person' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'phone'          => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'address'        => ['type' => 'TEXT', 'null' => true],
            'is_active'      => ['type' => 'BOOLEAN', 'default' => true],
            'created_at'     => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('supplier');

        // ── category ───────────────────────────────────────────
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => false],
            'parent_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('category');

        $this->db->query('ALTER TABLE category ADD CONSTRAINT fk_category_parent FOREIGN KEY (parent_id) REFERENCES category(id) ON DELETE SET NULL');

        // ── product ────────────────────────────────────────────
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'sku'         => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'barcode'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
            'category_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'unit'        => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => false],
            'price_cost'  => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'price_sell'  => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'is_active'   => ['type' => 'BOOLEAN', 'default' => true],
            'created_at'  => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('sku');
        $this->forge->addUniqueKey('barcode');
        $this->forge->createTable('product');

        $this->db->query('ALTER TABLE product ADD CONSTRAINT fk_product_category FOREIGN KEY (category_id) REFERENCES category(id) ON DELETE SET NULL');

        // ── location ───────────────────────────────────────────
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'store_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'code'          => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'location_type' => ['type' => 'ENUM', 'constraint' => ['RECEIVING', 'WAREHOUSE', 'SHELF', 'BIN'], 'null' => false],
            'parent_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'capacity'      => ['type' => 'INT', 'null' => true],
            'min_stock'     => ['type' => 'INT', 'default' => 0],
            'max_stock'     => ['type' => 'INT', 'null' => true],
            'is_active'     => ['type' => 'BOOLEAN', 'default' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('location');

        $this->db->query('ALTER TABLE location ADD CONSTRAINT fk_location_store FOREIGN KEY (store_id) REFERENCES store(id) ON DELETE SET NULL');
        $this->db->query('ALTER TABLE location ADD CONSTRAINT fk_location_parent FOREIGN KEY (parent_id) REFERENCES location(id) ON DELETE SET NULL');
    }

    public function down()
    {
        $this->forge->dropTable('location');
        $this->forge->dropTable('product');
        $this->forge->dropTable('category');
        $this->forge->dropTable('supplier');
        $this->forge->dropTable('store');
    }
}

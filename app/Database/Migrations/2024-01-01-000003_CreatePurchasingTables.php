<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePurchasingTables extends Migration
{
    public function up()
    {
        // ── batch ──────────────────────────────────────────────
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'product_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'batch_number'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => false],
            'manufacture_date' => ['type' => 'DATE', 'null' => true],
            'expired_date'     => ['type' => 'DATE', 'null' => true],
            'supplier_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'created_at'       => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['product_id', 'batch_number'], 'uq_batch');
        $this->forge->createTable('batch');

        $this->db->query('ALTER TABLE batch ADD CONSTRAINT fk_batch_product FOREIGN KEY (product_id) REFERENCES product(id) ON DELETE CASCADE');
        $this->db->query('ALTER TABLE batch ADD CONSTRAINT fk_batch_supplier FOREIGN KEY (supplier_id) REFERENCES supplier(id) ON DELETE SET NULL');

        // ── purchase_order ─────────────────────────────────────
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'po_number'     => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'supplier_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'store_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'order_date'    => ['type' => 'DATE', 'null' => false],
            'expected_date' => ['type' => 'DATE', 'null' => true],
            'status'        => ['type' => 'ENUM', 'constraint' => ['DRAFT', 'ORDERED', 'PARTIAL', 'RECEIVED', 'CANCELLED'], 'default' => 'DRAFT'],
            'created_by'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'notes'         => ['type' => 'TEXT', 'null' => true],
            'created_at'    => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
            'updated_at'    => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('po_number');
        $this->forge->createTable('purchase_order');

        $this->db->query('ALTER TABLE purchase_order ADD CONSTRAINT fk_po_supplier FOREIGN KEY (supplier_id) REFERENCES supplier(id) ON DELETE RESTRICT');
        $this->db->query('ALTER TABLE purchase_order ADD CONSTRAINT fk_po_store FOREIGN KEY (store_id) REFERENCES store(id) ON DELETE SET NULL');
        $this->db->query('ALTER TABLE purchase_order ADD CONSTRAINT fk_po_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL');

        // ── po_detail ──────────────────────────────────────────
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'po_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'product_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'qty_order'    => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => false],
            'qty_received' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'unit_price'   => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'line_total'   => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0],
            'notes'        => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('po_detail');

        $this->db->query('ALTER TABLE po_detail ADD CONSTRAINT fk_pod_po FOREIGN KEY (po_id) REFERENCES purchase_order(id) ON DELETE CASCADE');
        $this->db->query('ALTER TABLE po_detail ADD CONSTRAINT fk_pod_product FOREIGN KEY (product_id) REFERENCES product(id) ON DELETE RESTRICT');

        // ── receiving ──────────────────────────────────────────
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'receive_number' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'po_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'supplier_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'store_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'receive_date'   => ['type' => 'DATE', 'null' => false],
            'delivery_note'  => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'status'         => ['type' => 'ENUM', 'constraint' => ['IN_PROCESS', 'COMPLETED'], 'default' => 'IN_PROCESS'],
            'created_by'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'notes'          => ['type' => 'TEXT', 'null' => true],
            'created_at'     => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
            'updated_at'     => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('receive_number');
        $this->forge->createTable('receiving');

        $this->db->query('ALTER TABLE receiving ADD CONSTRAINT fk_recv_po FOREIGN KEY (po_id) REFERENCES purchase_order(id) ON DELETE SET NULL');
        $this->db->query('ALTER TABLE receiving ADD CONSTRAINT fk_recv_supplier FOREIGN KEY (supplier_id) REFERENCES supplier(id) ON DELETE RESTRICT');
        $this->db->query('ALTER TABLE receiving ADD CONSTRAINT fk_recv_store FOREIGN KEY (store_id) REFERENCES store(id) ON DELETE SET NULL');
        $this->db->query('ALTER TABLE receiving ADD CONSTRAINT fk_recv_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL');

        // ── receiving_detail ───────────────────────────────────
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'receiving_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'product_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'po_detail_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'qty_received' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => false],
            'qty_good'     => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'qty_damaged'  => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'batch_number' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'expired_date' => ['type' => 'DATE', 'null' => true],
            'location_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'notes'        => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('receiving_detail');

        $this->db->query('ALTER TABLE receiving_detail ADD CONSTRAINT fk_recvd_receiving FOREIGN KEY (receiving_id) REFERENCES receiving(id) ON DELETE CASCADE');
        $this->db->query('ALTER TABLE receiving_detail ADD CONSTRAINT fk_recvd_product FOREIGN KEY (product_id) REFERENCES product(id) ON DELETE RESTRICT');
        $this->db->query('ALTER TABLE receiving_detail ADD CONSTRAINT fk_recvd_po_detail FOREIGN KEY (po_detail_id) REFERENCES po_detail(id) ON DELETE SET NULL');
        $this->db->query('ALTER TABLE receiving_detail ADD CONSTRAINT fk_recvd_location FOREIGN KEY (location_id) REFERENCES location(id) ON DELETE SET NULL');
    }

    public function down()
    {
        $this->forge->dropTable('receiving_detail');
        $this->forge->dropTable('receiving');
        $this->forge->dropTable('po_detail');
        $this->forge->dropTable('purchase_order');
        $this->forge->dropTable('batch');
    }
}

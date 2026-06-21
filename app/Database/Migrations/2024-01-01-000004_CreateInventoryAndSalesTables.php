<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInventoryAndSalesTables extends Migration
{
    public function up()
    {
        // ── inventory ──────────────────────────────────────────
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'product_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'location_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'batch_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'qty_on_hand'   => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'qty_allocated' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'last_updated'  => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['product_id', 'location_id', 'batch_id'], 'uq_inventory');
        $this->forge->addKey(['product_id', 'location_id'], false, false, 'idx_inv_product_location');
        $this->forge->addKey('location_id', false, false, 'idx_inv_location');
        $this->forge->createTable('inventory');

        $this->db->query('ALTER TABLE inventory ADD CONSTRAINT fk_inv_product FOREIGN KEY (product_id) REFERENCES product(id) ON DELETE RESTRICT');
        $this->db->query('ALTER TABLE inventory ADD CONSTRAINT fk_inv_location FOREIGN KEY (location_id) REFERENCES location(id) ON DELETE RESTRICT');
        $this->db->query('ALTER TABLE inventory ADD CONSTRAINT fk_inv_batch FOREIGN KEY (batch_id) REFERENCES batch(id) ON DELETE SET NULL');

        // ── stock_movement ─────────────────────────────────────
        $this->forge->addField([
            'id'               => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'product_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'batch_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'from_location_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'to_location_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'movement_type'    => ['type' => 'ENUM', 'constraint' => ['RECEIVING', 'PUTAWAY', 'PICKING', 'REPLENISH', 'SALE', 'ADJUSTMENT', 'RETURN', 'TRANSFER'], 'null' => false],
            'qty_change'       => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => false],
            'reference_type'   => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'reference_id'     => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'null' => true],
            'notes'            => ['type' => 'TEXT', 'null' => true],
            'created_by'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'created_at'       => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['product_id', 'created_at'], false, false, 'idx_sm_product_date');
        $this->forge->addKey(['reference_type', 'reference_id'], false, false, 'idx_sm_reference');
        $this->forge->createTable('stock_movement');

        $this->db->query('ALTER TABLE stock_movement ADD CONSTRAINT fk_sm_product FOREIGN KEY (product_id) REFERENCES product(id) ON DELETE RESTRICT');
        $this->db->query('ALTER TABLE stock_movement ADD CONSTRAINT fk_sm_batch FOREIGN KEY (batch_id) REFERENCES batch(id) ON DELETE SET NULL');
        $this->db->query('ALTER TABLE stock_movement ADD CONSTRAINT fk_sm_from_location FOREIGN KEY (from_location_id) REFERENCES location(id) ON DELETE SET NULL');
        $this->db->query('ALTER TABLE stock_movement ADD CONSTRAINT fk_sm_to_location FOREIGN KEY (to_location_id) REFERENCES location(id) ON DELETE SET NULL');
        $this->db->query('ALTER TABLE stock_movement ADD CONSTRAINT fk_sm_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL');

        // ── transfer_request ───────────────────────────────────
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'request_number' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'store_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'request_date'   => ['type' => 'DATE', 'null' => false],
            'status'         => ['type' => 'ENUM', 'constraint' => ['PENDING', 'APPROVED', 'IN_PICKING', 'IN_TRANSIT', 'COMPLETED', 'CANCELLED'], 'default' => 'PENDING'],
            'notes'          => ['type' => 'TEXT', 'null' => true],
            'created_by'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'created_at'     => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
            'updated_at'     => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('request_number');
        $this->forge->addKey(['status', 'store_id'], false, false, 'idx_tr_status_store');
        $this->forge->createTable('transfer_request');

        $this->db->query('ALTER TABLE transfer_request ADD CONSTRAINT fk_tr_store FOREIGN KEY (store_id) REFERENCES store(id) ON DELETE SET NULL');
        $this->db->query('ALTER TABLE transfer_request ADD CONSTRAINT fk_tr_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL');

        // ── transfer_request_detail ────────────────────────────
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'transfer_request_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'product_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'qty_requested'       => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => false],
            'qty_approved'        => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'from_location_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'to_location_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'batch_id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('transfer_request_detail');

        $this->db->query('ALTER TABLE transfer_request_detail ADD CONSTRAINT fk_trd_tr FOREIGN KEY (transfer_request_id) REFERENCES transfer_request(id) ON DELETE CASCADE');
        $this->db->query('ALTER TABLE transfer_request_detail ADD CONSTRAINT fk_trd_product FOREIGN KEY (product_id) REFERENCES product(id) ON DELETE RESTRICT');
        $this->db->query('ALTER TABLE transfer_request_detail ADD CONSTRAINT fk_trd_from_loc FOREIGN KEY (from_location_id) REFERENCES location(id) ON DELETE SET NULL');
        $this->db->query('ALTER TABLE transfer_request_detail ADD CONSTRAINT fk_trd_to_loc FOREIGN KEY (to_location_id) REFERENCES location(id) ON DELETE SET NULL');
        $this->db->query('ALTER TABLE transfer_request_detail ADD CONSTRAINT fk_trd_batch FOREIGN KEY (batch_id) REFERENCES batch(id) ON DELETE SET NULL');

        // ── picking_list ───────────────────────────────────────
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'transfer_request_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'pick_number'         => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'status'              => ['type' => 'ENUM', 'constraint' => ['READY', 'IN_PROGRESS', 'DONE'], 'default' => 'READY'],
            'assigned_to'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'start_time'          => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
            'end_time'            => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
            'created_at'          => ['type' => 'TIMESTAMP', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('transfer_request_id');
        $this->forge->addUniqueKey('pick_number');
        $this->forge->createTable('picking_list');

        $this->db->query('ALTER TABLE picking_list ADD CONSTRAINT fk_pl_tr FOREIGN KEY (transfer_request_id) REFERENCES transfer_request(id) ON DELETE CASCADE');
        $this->db->query('ALTER TABLE picking_list ADD CONSTRAINT fk_pl_assigned_to FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL');

        // ── picking_detail ─────────────────────────────────────
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'picking_list_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'transfer_detail_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'product_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'from_location_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'batch_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'qty_picked'         => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => false],
            'status'             => ['type' => 'ENUM', 'constraint' => ['PICKED', 'CONFIRMED'], 'default' => 'PICKED'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('picking_detail');

        $this->db->query('ALTER TABLE picking_detail ADD CONSTRAINT fk_pd_picking_list FOREIGN KEY (picking_list_id) REFERENCES picking_list(id) ON DELETE CASCADE');
        $this->db->query('ALTER TABLE picking_detail ADD CONSTRAINT fk_pd_transfer_detail FOREIGN KEY (transfer_detail_id) REFERENCES transfer_request_detail(id) ON DELETE SET NULL');
        $this->db->query('ALTER TABLE picking_detail ADD CONSTRAINT fk_pd_product FOREIGN KEY (product_id) REFERENCES product(id) ON DELETE RESTRICT');
        $this->db->query('ALTER TABLE picking_detail ADD CONSTRAINT fk_pd_from_location FOREIGN KEY (from_location_id) REFERENCES location(id) ON DELETE SET NULL');
        $this->db->query('ALTER TABLE picking_detail ADD CONSTRAINT fk_pd_batch FOREIGN KEY (batch_id) REFERENCES batch(id) ON DELETE SET NULL');

        // ── sales ──────────────────────────────────────────────
        $this->forge->addField([
            'id'             => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'invoice_number' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'store_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'sale_date'      => ['type' => 'TIMESTAMP', 'null' => false],
            'total_amount'   => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0],
            'created_by'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('invoice_number');
        $this->forge->createTable('sales');

        $this->db->query('ALTER TABLE sales ADD CONSTRAINT fk_sales_store FOREIGN KEY (store_id) REFERENCES store(id) ON DELETE SET NULL');
        $this->db->query('ALTER TABLE sales ADD CONSTRAINT fk_sales_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL');

        // ── sales_detail ───────────────────────────────────────
        $this->forge->addField([
            'id'          => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'sales_id'    => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'null' => false],
            'product_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'qty'         => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => false],
            'unit_price'  => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'discount'    => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'location_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
            'batch_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('product_id', false, false, 'idx_sd_product');
        $this->forge->createTable('sales_detail');

        $this->db->query('ALTER TABLE sales_detail ADD CONSTRAINT fk_sd_sales FOREIGN KEY (sales_id) REFERENCES sales(id) ON DELETE CASCADE');
        $this->db->query('ALTER TABLE sales_detail ADD CONSTRAINT fk_sd_product FOREIGN KEY (product_id) REFERENCES product(id) ON DELETE RESTRICT');
        $this->db->query('ALTER TABLE sales_detail ADD CONSTRAINT fk_sd_location FOREIGN KEY (location_id) REFERENCES location(id) ON DELETE SET NULL');
        $this->db->query('ALTER TABLE sales_detail ADD CONSTRAINT fk_sd_batch FOREIGN KEY (batch_id) REFERENCES batch(id) ON DELETE SET NULL');
    }

    public function down()
    {
        $this->forge->dropTable('sales_detail');
        $this->forge->dropTable('sales');
        $this->forge->dropTable('picking_detail');
        $this->forge->dropTable('picking_list');
        $this->forge->dropTable('transfer_request_detail');
        $this->forge->dropTable('transfer_request');
        $this->forge->dropTable('stock_movement');
        $this->forge->dropTable('inventory');
    }
}

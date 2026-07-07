<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Kartu Statistik Utama -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 p-3 rounded">
                    <i class="bi bi-truck text-primary fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Supplier Aktif</div>
                    <div class="fw-bold fs-5"><?= $total_supplier ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 p-3 rounded">
                    <i class="bi bi-box text-success fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Produk Aktif</div>
                    <div class="fw-bold fs-5"><?= $total_product ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-warning bg-opacity-10 p-3 rounded">
                    <i class="bi bi-exclamation-triangle text-warning fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Low Stock</div>
                    <div class="fw-bold fs-5 text-warning"><?= $total_low ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-danger bg-opacity-10 p-3 rounded">
                    <i class="bi bi-x-circle text-danger fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Out of Stock</div>
                    <div class="fw-bold fs-5 text-danger"><?= $total_out ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">

    <!-- Stok Low Stock -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <span class="fw-semibold">
                    <i class="bi bi-exclamation-triangle text-warning me-1"></i>
                    Stok Hampir Habis
                </span>
                <a href="/inventory/stok" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($low_stock)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-check-circle text-success fs-3 d-block mb-2"></i>
                        Semua stok dalam kondisi normal
                    </div>
                <?php else: ?>
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th>Lokasi</th>
                                <th>Tersedia</th>
                                <th>Min</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($low_stock as $s): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold small"><?= esc($s['product_name']) ?></div>
                                    <code class="small text-muted"><?= esc($s['sku']) ?></code>
                                </td>
                                <td><code class="small"><?= esc($s['location_code']) ?></code></td>
                                <td>
                                    <span class="badge bg-warning text-dark">
                                        <?= number_format($s['qty_available'], 0) ?> <?= esc($s['unit']) ?>
                                    </span>
                                </td>
                                <td class="text-muted small"><?= $s['min_stock'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Transfer Request Pending -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <span class="fw-semibold">
                    <i class="bi bi-arrow-left-right text-primary me-1"></i>
                    Transfer Menunggu Persetujuan
                </span>
                <a href="/inventory/transfer" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($pending_transfer)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-check-circle text-success fs-3 d-block mb-2"></i>
                        Tidak ada transfer yang menunggu
                    </div>
                <?php else: ?>
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No. Request</th>
                                <th>Tgl</th>
                                <th>Dibuat Oleh</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($pending_transfer as $tr): ?>
                            <tr>
                                <td>
                                    <a href="/inventory/transfer/show/<?= $tr['id'] ?? '' ?>" class="small fw-semibold">
                                        <?= esc($tr['request_number']) ?>
                                    </a>
                                </td>
                                <td class="small text-muted"><?= $tr['request_date'] ?></td>
                                <td class="small"><?= esc($tr['created_by_name'] ?? '—') ?></td>
                                <td>
                                    <a href="/inventory/transfer/approve/<?= $tr['id'] ?? '' ?>"
                                       class="btn btn-xs btn-success btn-sm py-0 px-2 small"
                                       onclick="return confirm('Setujui transfer ini?')">
                                        Approve
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">

    <!-- Out of Stock -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <span class="fw-semibold">
                    <i class="bi bi-x-circle text-danger me-1"></i>
                    Stok Habis
                </span>
                <a href="/inventory/stok" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($out_of_stock)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-check-circle text-success fs-3 d-block mb-2"></i>
                        Tidak ada stok yang habis
                    </div>
                <?php else: ?>
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($out_of_stock as $s): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold small"><?= esc($s['product_name']) ?></div>
                                    <code class="small text-muted"><?= esc($s['sku']) ?></code>
                                </td>
                                <td><code class="small"><?= esc($s['location_code']) ?></code></td>
                                <td><span class="badge badge-inactive">Out of Stock</span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Purchase Order Open -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <span class="fw-semibold">
                    <i class="bi bi-cart-plus text-info me-1"></i>
                    Purchase Order Aktif
                </span>
                <a href="/purchasing/po" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($open_po)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-check-circle text-success fs-3 d-block mb-2"></i>
                        Tidak ada PO yang aktif
                    </div>
                <?php else: ?>
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No. PO</th>
                                <th>Supplier</th>
                                <th>Tgl</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $statusColors = [
                            'DRAFT'   => 'bg-secondary bg-opacity-10 text-secondary',
                            'ORDERED' => 'bg-primary bg-opacity-10 text-primary',
                            'PARTIAL' => 'bg-warning bg-opacity-10 text-warning',
                        ];
                        foreach ($open_po as $po): ?>
                            <tr>
                                <td>
                                    <a href="/purchasing/po/show/<?= $po['id'] ?? '' ?>" class="small fw-semibold">
                                        <?= esc($po['po_number']) ?>
                                    </a>
                                </td>
                                <td class="small"><?= esc($po['supplier_name']) ?></td>
                                <td class="small text-muted"><?= $po['order_date'] ?></td>
                                <td>
                                    <span class="badge <?= $statusColors[$po['status']] ?? '' ?>">
                                        <?= $po['status'] ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>
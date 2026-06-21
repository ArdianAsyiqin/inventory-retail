<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white py-3 d-flex justify-content-between">
                <span class="fw-semibold">Detail Transfer Request</span>
                <span class="badge bg-primary"><?= $tr['status'] ?></span>
            </div>
            <div class="card-body">
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <small class="text-muted">No. Request</small>
                        <div class="fw-semibold"><?= esc($tr['request_number']) ?></div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Tanggal</small>
                        <div><?= $tr['request_date'] ?></div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Dibuat Oleh</small>
                        <div><?= esc($tr['created_by_name'] ?? '—') ?></div>
                    </div>
                    <?php if ($tr['notes']): ?>
                    <div class="col-12">
                        <small class="text-muted">Catatan</small>
                        <div><?= esc($tr['notes']) ?></div>
                    </div>
                    <?php endif; ?>
                </div>

                <table class="table table-bordered table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Satuan</th>
                            <th>Qty Request</th>
                            <th>Qty Approved</th>
                            <th>Dari</th>
                            <th>Ke</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($tr['details'] as $d): ?>
                        <tr>
                            <td><?= esc($d['product_name']) ?></td>
                            <td><?= esc($d['unit']) ?></td>
                            <td><?= $d['qty_requested'] ?></td>
                            <td><?= $d['qty_approved'] ?? '—' ?></td>
                            <td><code><?= esc($d['from_location_code'] ?? '—') ?></code></td>
                            <td><code><?= esc($d['to_location_code'] ?? '—') ?></code></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white py-3 fw-semibold">Aksi</div>
            <div class="card-body d-grid gap-2">
                <?php if ($tr['status'] === 'PENDING'): ?>
                    <a href="/inventory/transfer/approve/<?= $tr['id'] ?>"
                       class="btn btn-success"
                       onclick="return confirm('Setujui dan buat picking list?')">
                        <i class="bi bi-check-lg me-1"></i>Setujui & Buat Picking
                    </a>
                    <a href="/inventory/transfer/cancel/<?= $tr['id'] ?>"
                       class="btn btn-outline-danger"
                       onclick="return confirm('Batalkan transfer ini?')">
                        <i class="bi bi-x-circle me-1"></i>Batalkan
                    </a>
                <?php elseif (in_array($tr['status'], ['IN_PICKING','APPROVED']) && $picking): ?>
                    <a href="/inventory/picking/show/<?= $picking['id'] ?>" class="btn btn-warning">
                        <i class="bi bi-list-check me-1"></i>Lihat Picking List
                    </a>
                <?php elseif ($tr['status'] === 'COMPLETED'): ?>
                    <div class="alert alert-success py-2 mb-0">
                        <i class="bi bi-check-circle me-1"></i>Transfer selesai
                    </div>
                <?php endif; ?>
                <a href="/inventory/transfer" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
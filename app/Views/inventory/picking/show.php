<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white py-3 d-flex justify-content-between">
                <span class="fw-semibold">Detail Picking List</span>
                <span class="badge <?= $pl['status'] === 'DONE' ? 'badge-active' : 'bg-warning text-dark' ?>">
                    <?= $pl['status'] ?>
                </span>
            </div>
            <div class="card-body">
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <small class="text-muted">No. Picking</small>
                        <div class="fw-semibold"><?= esc($pl['pick_number']) ?></div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">No. Transfer</small>
                        <div><?= esc($pl['request_number']) ?></div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Ditugaskan Ke</small>
                        <div><?= esc($pl['assigned_name'] ?? '—') ?></div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Selesai</small>
                        <div><?= $pl['end_time'] ?? '—' ?></div>
                    </div>
                </div>

                <table class="table table-bordered table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Satuan</th>
                            <th>Qty Picking</th>
                            <th>Dari Lokasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($pl['details'] as $d): ?>
                        <tr>
                            <td><?= esc($d['product_name']) ?></td>
                            <td><?= esc($d['unit']) ?></td>
                            <td><?= $d['qty_picked'] ?></td>
                            <td><code><?= esc($d['from_location_code'] ?? '—') ?></code></td>
                            <td>
                                <span class="badge <?= $d['status'] === 'CONFIRMED' ? 'badge-active' : 'bg-warning text-dark' ?>">
                                    <?= $d['status'] ?>
                                </span>
                            </td>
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
                <?php if ($pl['status'] !== 'DONE'): ?>
                    <a href="/inventory/picking/complete/<?= $pl['id'] ?>"
                       class="btn btn-success"
                       onclick="return confirm('Selesaikan picking dan pindahkan stok sekarang?')">
                        <i class="bi bi-check-circle me-1"></i>Selesaikan Picking
                    </a>
                <?php else: ?>
                    <div class="alert alert-success py-2 mb-0">
                        <i class="bi bi-check-circle me-1"></i>Picking sudah selesai
                    </div>
                <?php endif; ?>
                <a href="/inventory/transfer/show/<?= $pl['transfer_request_id'] ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Ke Transfer Request
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
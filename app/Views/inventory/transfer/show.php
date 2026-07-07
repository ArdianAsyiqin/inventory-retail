<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$statusLabel = [
    'PENDING'    => 'Menunggu Persetujuan',
    'APPROVED'   => 'Disetujui',
    'IN_PICKING' => 'Sedang Picking',
    'COMPLETED'  => 'Selesai',
    'CANCELLED'  => 'Dibatalkan',
];
$statusColor = [
    'PENDING'    => 'bg-warning text-dark',
    'APPROVED'   => 'bg-info text-white',
    'IN_PICKING' => 'bg-primary text-white',
    'COMPLETED'  => 'bg-success text-white',
    'CANCELLED'  => 'bg-danger text-white',
];
?>

<?php if ($tr['status'] === 'PENDING' && is_role('manager', 'admin_gudang')): ?>
<div class="alert alert-warning d-flex align-items-center gap-2 mb-4">
    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
    <div>
        Transfer ini menunggu persetujuan Anda sebagai
        <strong><?= ucfirst(str_replace('_', ' ', session()->get('user_role'))) ?></strong>.
    </div>
</div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Detail Transfer Request</span>
                <span class="badge <?= $statusColor[$tr['status']] ?? 'bg-secondary' ?>">
                    <?= $statusLabel[$tr['status']] ?? $tr['status'] ?>
                </span>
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
                            
                            <th>Qty Request</th>
                            <th>Qty Approved</th>
                            <th>Dari</th>
                            <th>Ke</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($tr['details'] as $d): ?>
                        <tr>
                            <td><?= esc($d['product_name']) ?> <small class="text-muted">(<?= esc($d['unit']) ?>)</small></td>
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

        <!-- Riwayat Approval -->
        <?php if (!empty($logs)): ?>
        <div class="card">
            <div class="card-header bg-white py-3 fw-semibold">
                <i class="bi bi-clock-history me-1"></i>Riwayat Approval
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Waktu</th>
                            <th>Oleh</th>
                            <th>Aksi</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td class="small text-muted"><?= $log['created_at'] ?></td>
                            <td class="small"><?= esc($log['actor_name']) ?></td>
                            <td>
                                <span class="badge <?= $log['action'] === 'APPROVED' ? 'badge-active' : 'badge-inactive' ?>">
                                    <?= $log['action'] ?>
                                </span>
                            </td>
                            <td class="small"><?= esc($log['notes'] ?? '—') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white py-3 fw-semibold">Aksi</div>
            <div class="card-body d-grid gap-2">

                <?php if ($tr['status'] === 'PENDING' && is_role('manager', 'admin_gudang')): ?>
                    <a href="/inventory/transfer/approve/<?= $tr['id'] ?>"
                       class="btn btn-success"
                       onclick="return confirm('Setujui dan buat picking list?')">
                        <i class="bi bi-check-lg me-1"></i>Setujui Transfer
                    </a>

                    <!-- Form Tolak -->
                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="collapse"
                            data-bs-target="#formReject">
                        <i class="bi bi-x-circle me-1"></i>Tolak Transfer
                    </button>
                    <div class="collapse" id="formReject">
                        <form action="/inventory/transfer/reject/<?= $tr['id'] ?>" method="post" class="mt-2">
                            <?= csrf_field() ?>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Alasan Penolakan</label>
                                <textarea name="reject_notes" class="form-control form-control-sm"
                                          rows="3" placeholder="Tulis alasan penolakan..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger btn-sm w-100">
                                Konfirmasi Tolak
                            </button>
                        </form>
                    </div>

                <?php elseif (in_array($tr['status'], ['IN_PICKING', 'APPROVED']) && $picking): ?>
                    <a href="/inventory/picking/show/<?= $picking['id'] ?>" class="btn btn-warning">
                        <i class="bi bi-list-check me-1"></i>Lihat Picking List
                    </a>

                <?php elseif ($tr['status'] === 'COMPLETED'): ?>
                    <div class="alert alert-success py-2 mb-0 text-center">
                        <i class="bi bi-check-circle me-1"></i>Transfer selesai
                    </div>

                <?php elseif ($tr['status'] === 'CANCELLED'): ?>
                    <div class="alert alert-danger py-2 mb-0 text-center">
                        <i class="bi bi-x-circle me-1"></i>Transfer dibatalkan
                    </div>
                <?php endif; ?>

                <a href="/inventory/transfer" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>

        <!-- Info Alur -->
        <div class="card mt-3">
            <div class="card-header bg-white py-3 fw-semibold">
                <i class="bi bi-diagram-3 me-1"></i>Alur Approval
            </div>
            <div class="card-body">
                <?php
                $steps = [
                    'PENDING'    => ['label' => 'Menunggu Persetujuan', 'icon' => 'bi-hourglass'],
                    'IN_PICKING' => ['label' => 'Sedang Picking',       'icon' => 'bi-basket'],
                    'COMPLETED'  => ['label' => 'Selesai',              'icon' => 'bi-check-circle'],
                ];
                $statusOrder = ['PENDING', 'IN_PICKING', 'COMPLETED'];
                $currentIdx  = array_search($tr['status'], $statusOrder);
                ?>
                <div class="d-flex flex-column gap-2">
                <?php foreach ($steps as $key => $step):
                    $idx    = array_search($key, $statusOrder);
                    $done   = $currentIdx !== false && $idx < $currentIdx;
                    $active = $tr['status'] === $key;
                ?>
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:32px;height:32px;min-width:32px;
                                    background:<?= $done ? '#dcfce7' : ($active ? '#dbeafe' : '#f3f4f6') ?>;
                                    color:<?= $done ? '#166534' : ($active ? '#1d4ed8' : '#9ca3af') ?>">
                            <i class="bi <?= $done ? 'bi-check' : $step['icon'] ?> small"></i>
                        </div>
                        <span class="small <?= $active ? 'fw-bold text-primary' : ($done ? 'text-muted text-decoration-line-through' : 'text-muted') ?>">
                            <?= $step['label'] ?>
                        </span>
                    </div>
                <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
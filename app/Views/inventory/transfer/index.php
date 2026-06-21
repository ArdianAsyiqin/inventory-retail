<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <span class="fw-semibold">Daftar Transfer Request</span>
        <a href="/inventory/transfer/create" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Buat Transfer
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>No. Request</th>
                        <th>Tgl Request</th>
                        <th>Dibuat Oleh</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $statusColors = [
                    'PENDING'    => 'bg-secondary bg-opacity-10 text-secondary',
                    'APPROVED'   => 'bg-info bg-opacity-10 text-info',
                    'IN_PICKING' => 'bg-warning bg-opacity-10 text-warning',
                    'IN_TRANSIT' => 'bg-primary bg-opacity-10 text-primary',
                    'COMPLETED'  => 'bg-success bg-opacity-10 text-success',
                    'CANCELLED'  => 'bg-danger bg-opacity-10 text-danger',
                ];
                if (empty($transfers)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada transfer request.</td></tr>
                <?php else: ?>
                    <?php foreach ($transfers as $i => $tr): ?>
                    <tr>
                        <td class="text-muted"><?= $i + 1 ?></td>
                        <td><a href="/inventory/transfer/show/<?= $tr['id'] ?>"><?= esc($tr['request_number']) ?></a></td>
                        <td><?= $tr['request_date'] ?></td>
                        <td><?= esc($tr['created_by_name'] ?? '—') ?></td>
                        <td>
                            <span class="badge <?= $statusColors[$tr['status']] ?? '' ?>">
                                <?= $tr['status'] ?>
                            </span>
                        </td>
                        <td>
                            <a href="/inventory/transfer/show/<?= $tr['id'] ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i>
                            </a>
                            <?php if ($tr['status'] === 'PENDING'): ?>
                            <a href="/inventory/transfer/approve/<?= $tr['id'] ?>"
                               class="btn btn-sm btn-outline-success"
                               onclick="return confirm('Setujui dan buat picking list?')">
                                <i class="bi bi-check-lg"></i>
                            </a>
                            <a href="/inventory/transfer/cancel/<?= $tr['id'] ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Batalkan transfer ini?')">
                                <i class="bi bi-x"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
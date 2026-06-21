<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header bg-white py-3">
        <span class="fw-semibold">Daftar Picking List</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>No. Picking</th>
                        <th>No. Transfer</th>
                        <th>Ditugaskan Ke</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $statusColors = [
                    'READY'       => 'bg-secondary bg-opacity-10 text-secondary',
                    'IN_PROGRESS' => 'bg-warning bg-opacity-10 text-warning',
                    'DONE'        => 'bg-success bg-opacity-10 text-success',
                ];
                if (empty($pickings)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada picking list.</td></tr>
                <?php else: ?>
                    <?php foreach ($pickings as $i => $pl): ?>
                    <tr>
                        <td class="text-muted"><?= $i + 1 ?></td>
                        <td><a href="/inventory/picking/show/<?= $pl['id'] ?>"><?= esc($pl['pick_number']) ?></a></td>
                        <td><?= esc($pl['request_number']) ?></td>
                        <td><?= esc($pl['assigned_name'] ?? '—') ?></td>
                        <td>
                            <span class="badge <?= $statusColors[$pl['status']] ?? '' ?>">
                                <?= $pl['status'] ?>
                            </span>
                        </td>
                        <td>
                            <a href="/inventory/picking/show/<?= $pl['id'] ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i>
                            </a>
                            <?php if ($pl['status'] !== 'DONE'): ?>
                            <a href="/inventory/picking/complete/<?= $pl['id'] ?>"
                               class="btn btn-sm btn-outline-success"
                               onclick="return confirm('Selesaikan picking dan pindahkan stok?')">
                                <i class="bi bi-check-lg"></i>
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
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <span class="fw-semibold">Daftar Purchase Order</span>
        <a href="/purchasing/po/create" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Buat PO
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>No. PO</th>
                        <th>Supplier</th>
                        <th>Tgl Order</th>
                        <th>Tgl Ekspektasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $statusColors = [
                    'DRAFT'     => 'bg-secondary bg-opacity-10 text-secondary',
                    'ORDERED'   => 'bg-primary bg-opacity-10 text-primary',
                    'PARTIAL'   => 'bg-warning bg-opacity-10 text-warning',
                    'RECEIVED'  => 'bg-success bg-opacity-10 text-success',
                    'CANCELLED' => 'bg-danger bg-opacity-10 text-danger',
                ];
                if (empty($pos)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada Purchase Order.</td></tr>
                <?php else: ?>
                    <?php foreach ($pos as $i => $po): ?>
                    <tr>
                        <td class="text-muted"><?= $i + 1 ?></td>
                        <td><a href="/purchasing/po/show/<?= $po['id'] ?>"><?= esc($po['po_number']) ?></a></td>
                        <td><?= esc($po['supplier_name']) ?></td>
                        <td><?= $po['order_date'] ?></td>
                        <td><?= $po['expected_date'] ?? '—' ?></td>
                        <td>
                            <span class="badge <?= $statusColors[$po['status']] ?? '' ?>">
                                <?= $po['status'] ?>
                            </span>
                        </td>
                        <td>
                            <a href="/purchasing/po/show/<?= $po['id'] ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i>
                            </a>
                            <?php if ($po['status'] === 'DRAFT'): ?>
                            <a href="/purchasing/po/delete/<?= $po['id'] ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Hapus PO ini?')">
                                <i class="bi bi-trash"></i>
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
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <span class="fw-semibold">Penerimaan Barang</span>
        <a href="/purchasing/receiving/create" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Penerimaan
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>No. Penerimaan</th>
                        <th>No. PO</th>
                        <th>Supplier</th>
                        <th>Tgl Terima</th>
                        <th>No. Surat Jalan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($receivings)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data penerimaan.</td></tr>
                <?php else: ?>
                    <?php foreach ($receivings as $i => $r): ?>
                    <tr>
                        <td class="text-muted"><?= $i + 1 ?></td>
                        <td><a href="/purchasing/receiving/show/<?= $r['id'] ?>"><?= esc($r['receive_number']) ?></a></td>
                        <td><?= esc($r['po_number'] ?? '—') ?></td>
                        <td><?= esc($r['supplier_name']) ?></td>
                        <td><?= $r['receive_date'] ?></td>
                        <td><?= esc($r['delivery_note'] ?? '—') ?></td>
                        <td>
                            <span class="badge <?= $r['status'] === 'COMPLETED' ? 'badge-active' : 'bg-warning text-dark' ?>">
                                <?= $r['status'] ?>
                            </span>
                        </td>
                        <td>
                            <a href="/purchasing/receiving/show/<?= $r['id'] ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i>
                            </a>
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
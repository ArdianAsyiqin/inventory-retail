<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <span class="fw-semibold">Daftar Kategori</span>
        <a href="/master/category/create" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama Kategori</th>
                    <th>Parent</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($categories)): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data kategori.</td></tr>
            <?php else: ?>
                <?php foreach ($categories as $i => $c): ?>
                <tr>
                    <td class="text-muted"><?= $i + 1 ?></td>
                    <td><?= esc($c['name']) ?></td>
                    <td><?= esc($c['parent_name'] ?? '—') ?></td>
                    <td>
                        <a href="/master/category/edit/<?= $c['id'] ?>" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="/master/category/delete/<?= $c['id'] ?>"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Hapus kategori ini?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
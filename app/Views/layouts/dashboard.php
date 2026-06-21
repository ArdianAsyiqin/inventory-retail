<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 p-3 rounded">
                    <i class="bi bi-truck text-primary fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Supplier</div>
                    <div class="fw-bold fs-5">—</div>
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
                    <div class="text-muted small">Produk</div>
                    <div class="fw-bold fs-5">—</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-warning bg-opacity-10 p-3 rounded">
                    <i class="bi bi-geo-alt text-warning fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Lokasi</div>
                    <div class="fw-bold fs-5">—</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-danger bg-opacity-10 p-3 rounded">
                    <i class="bi bi-graph-up text-danger fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Transaksi</div>
                    <div class="fw-bold fs-5">—</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card p-4 text-center text-muted">
    <i class="bi bi-box-seam fs-1 mb-2 opacity-25"></i>
    <p>Selamat datang, <strong><?= esc(session()->get('user_name')) ?></strong>!<br>
    Silakan pilih menu di sidebar untuk mulai mengelola data.</p>
</div>

<?= $this->endSection() ?>
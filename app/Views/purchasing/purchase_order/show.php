<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header bg-white py-3 d-flex justify-content-between">
                <span class="fw-semibold">Detail Purchase Order</span>
                <span class="badge bg-primary"><?= $po['status'] ?></span>
            </div>
            <div class="card-body">
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <small class="text-muted">No. PO</small>
                        <div class="fw-semibold"><?= esc($po['po_number']) ?></div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Supplier</small>
                        <div><?= esc($po['supplier_name']) ?></div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Tanggal Order</small>
                        <div><?= $po['order_date'] ?></div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Estimasi Tiba</small>
                        <div><?= $po['expected_date'] ?? '—' ?></div>
                    </div>
                    <?php if ($po['notes']): ?>
                    <div class="col-12">
                        <small class="text-muted">Catatan</small>
                        <div><?= esc($po['notes']) ?></div>
                    </div>
                    <?php endif; ?>
                </div>

                <table class="table table-bordered table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Satuan</th>
                            <th>Qty Order</th>
                            <th>Qty Diterima</th>
                            <th>Harga</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $grandTotal = 0; foreach ($po['details'] as $d): $grandTotal += $d['line_total']; ?>
                        <tr>
                            <td><?= esc($d['product_name']) ?></td>
                            <td><?= esc($d['unit']) ?></td>
                            <td><?= $d['qty_order'] ?></td>
                            <td><?= $d['qty_received'] ?></td>
                            <td>Rp <?= number_format($d['unit_price'], 0, ',', '.') ?></td>
                            <td>Rp <?= number_format($d['line_total'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="5" class="text-end">Grand Total</th>
                            <th>Rp <?= number_format($grandTotal, 0, ',', '.') ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white py-3 fw-semibold">Aksi</div>
            <div class="card-body d-grid gap-2">
                <a href="/purchasing/receiving/create?po_id=<?= $po['id'] ?>" class="btn btn-success">
                    <i class="bi bi-inbox-fill me-1"></i>Proses Penerimaan
                </a>
                <?php if (in_array($po['status'], ['DRAFT','ORDERED'])): ?>
                <form action="/purchasing/po/status/<?= $po['id'] ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="status" value="CANCELLED">
                    <button type="submit" class="btn btn-outline-danger w-100"
                            onclick="return confirm('Batalkan PO ini?')">
                        <i class="bi bi-x-circle me-1"></i>Batalkan PO
                    </button>
                </form>
                <?php endif; ?>
                <a href="/purchasing/po" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header bg-white py-3">
        <span class="fw-semibold"><?= esc($title) ?></span>
    </div>
    <div class="card-body p-4">
        <form action="/purchasing/receiving/store" method="post">
            <?= csrf_field() ?>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Referensi PO</label>
                    <select name="po_id" id="poSelect" class="form-select">
                        <option value="">— Tanpa PO —</option>
                        <?php foreach ($pos as $po): ?>
                            <option value="<?= $po['id'] ?>"
                                <?= (service('request')->getGet('po_id') == $po['id']) ? 'selected' : '' ?>>
                                <?= esc($po['po_number']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Supplier <span class="text-danger">*</span></label>
                    <select name="supplier_id" class="form-select" required>
                        <option value="">— Pilih Supplier —</option>
                        <?php foreach ($suppliers as $s): ?>
                            <option value="<?= $s['id'] ?>"><?= esc($s['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal Terima <span class="text-danger">*</span></label>
                    <input type="date" name="receive_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">No. Surat Jalan</label>
                    <input type="text" name="delivery_note" class="form-control">
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Catatan</label>
                    <input type="text" name="notes" class="form-control">
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-semibold">Item Diterima</span>
                <button type="button" class="btn btn-outline-primary btn-sm" id="btnAddRow">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Baris
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered" id="tableItems">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th style="width:110px">Qty Terima</th>
                            <th style="width:110px">Qty Rusak</th>
                            <th style="width:130px">No. Batch</th>
                            <th style="width:140px">Tgl Expired</th>
                            <th>Lokasi Simpan</th>
                            <th style="width:50px"></th>
                        </tr>
                    </thead>
                    <tbody id="itemRows">
                        <tr class="item-row">
                            <td>
                                <input type="hidden" name="po_detail_id[]" value="">
                                <select name="product_id[]" class="form-select form-select-sm">
                                    <option value="">— Pilih Produk —</option>
                                    <?php foreach ($products as $p): ?>
                                        <option value="<?= $p['id'] ?>"><?= esc($p['name']) ?> (<?= esc($p['unit']) ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td><input type="number" name="qty_received[]" class="form-control form-control-sm" min="0" value="1"></td>
                            <td><input type="number" name="qty_damaged[]" class="form-control form-control-sm" min="0" value="0"></td>
                            <td><input type="text" name="batch_number[]" class="form-control form-control-sm"></td>
                            <td><input type="date" name="expired_date[]" class="form-control form-control-sm"></td>
                            <td>
                                <select name="location_id[]" class="form-select form-select-sm">
                                    <option value="">— Pilih Lokasi —</option>
                                    <?php foreach ($locations as $l): ?>
                                        <option value="<?= $l['id'] ?>"><?= esc($l['code']) ?> — <?= esc($l['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td><button type="button" class="btn btn-sm btn-outline-danger btn-remove"><i class="bi bi-x"></i></button></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Penerimaan</button>
                <a href="/purchasing/receiving" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
// Load items dari PO jika dipilih
document.getElementById('poSelect').addEventListener('change', function() {
    const poId = this.value;
    if (!poId) return;

    fetch(`/purchasing/receiving/po-items?po_id=${poId}`)
        .then(r => r.json())
        .then(items => {
            const tbody = document.getElementById('itemRows');
            tbody.innerHTML = '';
            items.forEach(item => {
                const remaining = item.qty_order - item.qty_received;
                if (remaining <= 0) return;
                const row = createRow(item.product_id, item.product_name, item.unit, remaining, item.po_detail_id);
                tbody.appendChild(row);
            });
        });
});

function createRow(productId, productName, unit, qty, poDetailId) {
    const tr = document.createElement('tr');
    tr.className = 'item-row';
    tr.innerHTML = `
        <td>
            <input type="hidden" name="po_detail_id[]" value="${poDetailId || ''}">
            <input type="text" class="form-control form-control-sm" value="${productName} (${unit})" readonly>
            <input type="hidden" name="product_id[]" value="${productId}">
        </td>
        <td><input type="number" name="qty_received[]" class="form-control form-control-sm" min="0" value="${qty}"></td>
        <td><input type="number" name="qty_damaged[]" class="form-control form-control-sm" min="0" value="0"></td>
        <td><input type="text" name="batch_number[]" class="form-control form-control-sm"></td>
        <td><input type="date" name="expired_date[]" class="form-control form-control-sm"></td>
        <td><?php foreach ($locations as $l): echo "<option value='{$l['id']}'>{$l['code']} — {$l['name']}</option>"; endforeach; ?></td>
        <td><button type="button" class="btn btn-sm btn-outline-danger btn-remove"><i class="bi bi-x"></i></button></td>`;
    tr.querySelector('.btn-remove').addEventListener('click', () => tr.remove());
    return tr;
}

document.getElementById('btnAddRow').addEventListener('click', () => {
    const tbody = document.getElementById('itemRows');
    const firstRow = document.querySelector('.item-row');
    const newRow = firstRow.cloneNode(true);
    newRow.querySelectorAll('input:not([type=hidden])').forEach(i => i.value = '');
    newRow.querySelector('input[name="qty_received[]"]').value = 1;
    newRow.querySelector('input[name="qty_damaged[]"]').value = 0;
    newRow.querySelector('.btn-remove').addEventListener('click', () => newRow.remove());
    tbody.appendChild(newRow);
});

document.querySelectorAll('.btn-remove').forEach(btn => {
    btn.addEventListener('click', () => btn.closest('tr').remove());
});
</script>

<?= $this->endSection() ?>
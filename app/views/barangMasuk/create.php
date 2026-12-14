<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1><?= $data['title']; ?></h1>
    </div>
  </section>

  <section class="content">
    <div class="row">
      <div class="col-sm-12"><?php Flasher::Message(); ?></div>
    </div>

    <form action="<?= base_url; ?>/barangmasuk/simpanBarangMasuk" method="POST">
      <!-- Bagian Header Transaksi -->
      <div class="card card-primary">
        <div class="card-header">
          <h3 class="card-title">Informasi Transaksi</h3>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>No. Transaksi</label>
                <input type="text" class="form-control" name="no_transaksi" value="<?= $data['no_transaksi']; ?>" readonly required>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Tanggal Masuk</label>
                <input type="date" class="form-control" name="tanggal_masuk" value="<?= date('Y-m-d'); ?>" required>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Supplier</label>
                <select name="id_supplier" class="form-control" required>
                  <option value="">-- Pilih Supplier --</option>
                  <?php foreach ($data['supplier'] as $s): ?>
                    <option value="<?= $s['id_supplier']; ?>"><?= htmlspecialchars($s['nama_supplier']); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="2" placeholder="Catatan transaksi (opsional)..."></textarea>
          </div>
        </div>
      </div>

      <!-- Bagian Detail Barang -->
      <div class="card card-info">
        <div class="card-header">
          <h3 class="card-title">Daftar Barang Masuk</h3>
          <button type="button" class="btn btn-sm btn-light float-right" id="btnTambahBaris">
            <i class="fas fa-plus"></i> Tambah Baris Barang
          </button>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered" id="tblDetail">
              <thead>
                <tr>
                  <th style="width: 35%;">Barang</th>
                  <th style="width: 12%;" class="text-center">Stok Saat Ini</th>
                  <th style="width: 15%;">Jumlah Masuk</th>
                  <th style="width: 18%;">Harga Satuan (Rp)</th>
                  <th style="width: 15%;" class="text-right">Subtotal (Rp)</th>
                  <th style="width: 5%;">Aksi</th>
                </tr>
              </thead>
              <tbody id="bodyDetail">
                <tr>
                  <td>
                    <select name="id_barang[]" class="form-control select-barang" required>
                      <option value="" data-stok="0" data-harga="0">-- Pilih Barang --</option>
                      <?php foreach ($data['barang'] as $b): ?>
                        <option value="<?= $b['id_barang']; ?>" data-stok="<?= $b['stok']; ?>" data-harga="<?= $b['harga']; ?>">
                          <?= htmlspecialchars($b['kode_barang'] . ' - ' . $b['nama_barang'] . ' (' . $b['satuan'] . ')'); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </td>
                  <td class="text-center align-middle"><span class="badge badge-secondary stok-saat-ini">0</span></td>
                  <td><input type="number" name="jumlah[]" class="form-control input-jumlah" min="1" value="1" required></td>
                  <td><input type="number" name="harga_satuan[]" class="form-control input-harga" min="0" step="0.01" value="0" required></td>
                  <td class="text-right align-middle font-weight-bold subtotal-row">0</td>
                  <td class="text-center align-middle">
                    <button type="button" class="btn btn-danger btn-sm btn-hapus-baris"><i class="fas fa-trash"></i></button>
                  </td>
                </tr>
              </tbody>
              <tfoot>
                <tr>
                  <th colspan="4" class="text-right">GRAND TOTAL (Rp)</th>
                  <th class="text-right" id="grandTotal">0</th>
                  <th></th>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Transaksi</button>
          <a href="<?= base_url; ?>/barangmasuk" class="btn btn-secondary">Batal</a>
        </div>
      </div>
    </form>
  </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const bodyDetail = document.getElementById('bodyDetail');
    const btnTambah  = document.getElementById('btnTambahBaris');

    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID').format(angka);
    }

    function hitungTotal() {
        let grandTotal = 0;
        bodyDetail.querySelectorAll('tr').forEach(row => {
            const qty   = parseFloat(row.querySelector('.input-jumlah').value) || 0;
            const harga = parseFloat(row.querySelector('.input-harga').value) || 0;
            const sub   = qty * harga;
            row.querySelector('.subtotal-row').textContent = formatRupiah(sub);
            grandTotal += sub;
        });
        document.getElementById('grandTotal').textContent = formatRupiah(grandTotal);
    }

    bodyDetail.addEventListener('change', function(e) {
        if (e.target.classList.contains('select-barang')) {
            const opt   = e.target.options[e.target.selectedIndex];
            const row   = e.target.closest('tr');
            row.querySelector('.stok-saat-ini').textContent = opt.getAttribute('data-stok') || 0;
            row.querySelector('.input-harga').value         = opt.getAttribute('data-harga') || 0;
            hitungTotal();
        }
    });

    bodyDetail.addEventListener('input', function(e) {
        if (e.target.classList.contains('input-jumlah') || e.target.classList.contains('input-harga')) {
            hitungTotal();
        }
    });

    btnTambah.addEventListener('click', function() {
        const firstRow = bodyDetail.querySelector('tr');
        const newRow   = firstRow.cloneNode(true);
        newRow.querySelector('.select-barang').value = '';
        newRow.querySelector('.stok-saat-ini').textContent = '0';
        newRow.querySelector('.input-jumlah').value = '1';
        newRow.querySelector('.input-harga').value = '0';
        newRow.querySelector('.subtotal-row').textContent = '0';
        bodyDetail.appendChild(newRow);
    });

    bodyDetail.addEventListener('click', function(e) {
        const btn = e.target.closest('.btn-hapus-baris');
        if (btn) {
            if (bodyDetail.querySelectorAll('tr').length > 1) {
                btn.closest('tr').remove();
                hitungTotal();
            } else {
                alert('Minimal harus ada 1 baris barang dalam transaksi!');
            }
        }
    });
});
</script>
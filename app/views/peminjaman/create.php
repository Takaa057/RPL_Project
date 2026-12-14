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

    <form action="<?= base_url; ?>/peminjaman/simpanPeminjaman" method="POST">
      <div class="card card-primary">
        <div class="card-header">
          <h3 class="card-title">Informasi Peminjaman</h3>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-3">
              <div class="form-group">
                <label>No. Peminjaman</label>
                <input type="text" class="form-control" name="no_peminjaman" value="<?= $data['no_peminjaman']; ?>" readonly required>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label>Peminjam</label>
                <select name="id_peminjam" class="form-control" required>
                  <option value="">-- Pilih Peminjam --</option>
                  <?php foreach ($data['peminjam'] as $pm): ?>
                    <option value="<?= $pm['id_peminjam']; ?>">
                      <?= htmlspecialchars($pm['nama_peminjam'] . ' (' . ucfirst($pm['tipe']) . ')'); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label>Tanggal Pinjam</label>
                <input type="date" class="form-control" name="tanggal_pinjam" value="<?= date('Y-m-d'); ?>" required>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label>Rencana Kembali</label>
                <input type="date" class="form-control" name="tanggal_rencana_kembali" value="<?= date('Y-m-d', strtotime('+3 days')); ?>">
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>Lokasi Penggunaan</label>
                <select name="id_lokasi" class="form-control">
                  <option value="">-- Pilih Lokasi (Opsional) --</option>
                  <?php foreach ($data['lokasi'] as $l): ?>
                    <option value="<?= $l['id_lokasi']; ?>"><?= htmlspecialchars($l['nama_lokasi']); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="col-md-8">
              <div class="form-group">
                <label>Keterangan</label>
                <input type="text" name="keterangan" class="form-control" placeholder="Keperluan peminjaman (opsional)...">
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card card-info">
        <div class="card-header">
          <h3 class="card-title">Daftar Barang yang Dipinjam</h3>
          <button type="button" class="btn btn-sm btn-light float-right" id="btnTambahBaris">
            <i class="fas fa-plus"></i> Tambah Baris Barang
          </button>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered" id="tblDetail">
              <thead>
                <tr>
                  <th style="width: 50%;">Barang</th>
                  <th style="width: 20%;" class="text-center">Stok Tersedia</th>
                  <th style="width: 20%;">Jumlah Pinjam</th>
                  <th style="width: 10%;" class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody id="bodyDetail">
                <tr>
                  <td>
                    <select name="id_barang[]" class="form-control select-barang" required>
                      <option value="" data-stok="0">-- Pilih Barang --</option>
                      <?php foreach ($data['barang'] as $b): ?>
                        <option value="<?= $b['id_barang']; ?>" data-stok="<?= $b['stok']; ?>">
                          <?= htmlspecialchars($b['kode_barang'] . ' - ' . $b['nama_barang'] . ' (' . $b['satuan'] . ')'); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </td>
                  <td class="text-center align-middle"><span class="badge badge-info stok-saat-ini">0</span></td>
                  <td><input type="number" name="jumlah[]" class="form-control input-jumlah" min="1" value="1" required></td>
                  <td class="text-center align-middle">
                    <button type="button" class="btn btn-danger btn-sm btn-hapus-baris"><i class="fas fa-trash"></i></button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Peminjaman</button>
          <a href="<?= base_url; ?>/peminjaman" class="btn btn-secondary">Batal</a>
        </div>
      </div>
    </form>
  </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const bodyDetail = document.getElementById('bodyDetail');
    const btnTambah  = document.getElementById('btnTambahBaris');

    bodyDetail.addEventListener('change', function(e) {
        if (e.target.classList.contains('select-barang')) {
            const opt  = e.target.options[e.target.selectedIndex];
            const stok = parseInt(opt.getAttribute('data-stok')) || 0;
            const row  = e.target.closest('tr');
            const qtyInput = row.querySelector('.input-jumlah');

            row.querySelector('.stok-saat-ini').textContent = stok;
            qtyInput.max = stok;
            if (parseInt(qtyInput.value) > stok) {
                qtyInput.value = stok > 0 ? stok : 1;
            }
        }
    });

    btnTambah.addEventListener('click', function() {
        const firstRow = bodyDetail.querySelector('tr');
        const newRow   = firstRow.cloneNode(true);
        newRow.querySelector('.select-barang').value = '';
        newRow.querySelector('.stok-saat-ini').textContent = '0';
        newRow.querySelector('.input-jumlah').value = '1';
        newRow.querySelector('.input-jumlah').removeAttribute('max');
        bodyDetail.appendChild(newRow);
    });

    bodyDetail.addEventListener('click', function(e) {
        const btn = e.target.closest('.btn-hapus-baris');
        if (btn) {
            if (bodyDetail.querySelectorAll('tr').length > 1) {
                btn.closest('tr').remove();
            } else {
                alert('Minimal harus ada 1 baris barang dalam transaksi!');
            }
        }
    });
});
</script>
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

    <div class="card card-warning">
      <div class="card-header">
        <h3 class="card-title">Pilih Transaksi Peminjaman Aktif</h3>
      </div>
      <div class="card-body">
        <div class="form-group mb-0">
          <label>No. Peminjaman</label>
          <select class="form-control" onchange="if(this.value) window.location='<?= base_url; ?>/pengembalian/tambah/' + this.value;">
            <option value="">-- Pilih No. Peminjaman --</option>
            <?php foreach ($data['daftar_pinjam'] as $dp): ?>
              <option value="<?= $dp['id_peminjaman']; ?>" <?= ($data['selected_id'] == $dp['id_peminjaman']) ? 'selected' : ''; ?>>
                <?= htmlspecialchars($dp['no_peminjaman'] . ' - ' . ($dp['nama_peminjam'] ?? '-') . ' (Pinjam: ' . date('d-m-Y', strtotime($dp['tanggal_pinjam'])) . ')'); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
    </div>

    <?php if (!empty($data['selected_id']) && !empty($data['items_pinjam'])): ?>
      <form action="<?= base_url; ?>/pengembalian/simpanPengembalian" method="POST">
        <input type="hidden" name="id_peminjaman" value="<?= $data['selected_id']; ?>">

        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title">Informasi & Rincian Pengembalian</h3>
          </div>
          <div class="card-body">
            <div class="row mb-3">
              <div class="col-md-4">
                <div class="form-group">
                  <label>No. Pengembalian</label>
                  <input type="text" name="no_pengembalian" class="form-control" value="<?= $data['no_pengembalian']; ?>" readonly required>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Tanggal Pengembalian</label>
                  <input type="date" name="tanggal_pengembalian" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Keterangan</label>
                  <input type="text" name="keterangan" class="form-control" placeholder="Catatan pengembalian (opsional)...">
                </div>
              </div>
            </div>

            <div class="table-responsive">
              <table class="table table-bordered table-striped">
                <thead class="thead-dark">
                  <tr>
                    <th>Barang</th>
                    <th class="text-right">Pinjam</th>
                    <th class="text-right">Sudah Kembali</th>
                    <th class="text-right">Sisa</th>
                    <th style="width:140px;">Jml Kembali</th>
                    <th style="width:170px;">Kondisi</th>
                    <th>Catatan Item</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($data['items_pinjam'] as $ip): 
                    $sisa = max(0, (int) $ip['jumlah_pinjam'] - (int) $ip['jumlah_kembali']);
                  ?>
                    <tr>
                      <td>
                        <input type="hidden" name="id_detail_pinjam[]" value="<?= $ip['id_detail_pinjam']; ?>">
                        <?= htmlspecialchars($ip['kode_barang'] . ' - ' . $ip['nama_barang']); ?>
                      </td>
                      <td class="text-right"><?= (int) $ip['jumlah_pinjam']; ?> <?= htmlspecialchars($ip['satuan']); ?></td>
                      <td class="text-right"><?= (int) $ip['jumlah_kembali']; ?></td>
                      <td class="text-right font-weight-bold"><?= $sisa; ?></td>
                      <td>
                        <input type="number" name="jumlah_kembali[]" class="form-control" min="0" max="<?= $sisa; ?>" value="<?= $sisa; ?>" <?= ($sisa == 0) ? 'readonly' : ''; ?> required>
                      </td>
                      <td>
                        <select name="kondisi[]" class="form-control" <?= ($sisa == 0) ? 'disabled' : ''; ?>>
                          <option value="baik">Baik</option>
                          <option value="rusak_ringan">Rusak Ringan</option>
                          <option value="rusak_berat">Rusak Berat</option>
                          <option value="hilang">Hilang</option>
                        </select>
                      </td>
                      <td>
                        <input type="text" name="ket_detail[]" class="form-control" placeholder="Opsional..." <?= ($sisa == 0) ? 'readonly' : ''; ?>>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
          <div class="card-footer">
            <button type="submit" class="btn btn-success"><i class="fas fa-check"></i> Simpan Pengembalian</button>
            <a href="<?= base_url; ?>/pengembalian" class="btn btn-secondary">Batal</a>
          </div>
        </div>
      </form>
    <?php else: ?>
      <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> Tidak ada transaksi peminjaman aktif yang tersedia untuk dikembalikan.
      </div>
    <?php endif; ?>
  </section>
</div>
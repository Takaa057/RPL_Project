<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1><?= $data['title']; ?></h1>
    </div>
  </section>

  <section class="content">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">No. Transaksi: <strong><?= htmlspecialchars($data['barang_keluar']['no_transaksi']); ?></strong></h3>
        <a href="<?= base_url; ?>/barangkeluar" class="btn btn-secondary btn-sm float-right">Kembali</a>
      </div>
      <div class="card-body">
        <div class="row mb-4">
          <div class="col-md-6">
            <table class="table table-sm table-borderless">
              <tr>
                <th style="width:150px">Tanggal Keluar</th>
                <td>: <?= date('d-m-Y', strtotime($data['barang_keluar']['tanggal_keluar'])); ?></td>
              </tr>
              <tr>
                <th>Penerima</th>
                <td>: <?= htmlspecialchars($data['barang_keluar']['penerima']); ?></td>
              </tr>
              <tr>
                <th>Lokasi Tujuan</th>
                <td>: <?= htmlspecialchars($data['barang_keluar']['nama_lokasi'] ?? '-'); ?></td>
              </tr>
            </table>
          </div>
          <div class="col-md-6">
            <table class="table table-sm table-borderless">
              <tr>
                <th style="width:150px">Petugas Input</th>
                <td>: <?= htmlspecialchars($data['barang_keluar']['nama_lengkap'] ?? '-'); ?></td>
              </tr>
              <tr>
                <th>Keterangan</th>
                <td>: <?= htmlspecialchars($data['barang_keluar']['keterangan'] ?? '-'); ?></td>
              </tr>
            </table>
          </div>
        </div>

        <table class="table table-bordered table-striped">
          <thead class="thead-dark">
            <tr>
              <th style="width:40px" class="text-center">No</th>
              <th>Kode Barang</th>
              <th>Nama Barang</th>
              <th class="text-right">Jumlah Keluar</th>
              <th>Satuan</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach ($data['detail'] as $d): ?>
              <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td><?= htmlspecialchars($d['kode_barang']); ?></td>
                <td><?= htmlspecialchars($d['nama_barang']); ?></td>
                <td class="text-right"><?= number_format($d['jumlah'], 0, ',', '.'); ?></td>
                <td><?= htmlspecialchars($d['satuan']); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>
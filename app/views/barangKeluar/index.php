<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1><?= $data['title']; ?></h1>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="row">
      <div class="col-sm-12"><?php Flasher::Message(); ?></div>
    </div>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title"><?= $data['title']; ?></h3>
        <a href="<?= base_url; ?>/barangkeluar/tambah" class="btn float-right btn-xs btn-primary">
          <i class="fas fa-plus"></i> Transaksi Baru
        </a>
      </div>
      <div class="card-body">
        <form action="<?= base_url; ?>/barangkeluar/cari" method="post">
          <div class="row mb-3">
            <div class="col-lg-6">
              <div class="input-group">
                <input type="text" class="form-control" name="key" placeholder="Cari no transaksi, penerima, atau lokasi...">
                <div class="input-group-append">
                  <button class="btn btn-outline-secondary" type="submit">Cari Data</button>
                  <a class="btn btn-outline-danger" href="<?= base_url; ?>/barangkeluar">Reset</a>
                </div>
              </div>
            </div>
          </div>
        </form>

        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th style="width:10px">#</th>
                <th>No Transaksi</th>
                <th>Tanggal Keluar</th>
                <th>Penerima</th>
                <th>Lokasi Tujuan</th>
                <th class="text-center">Total Item</th>
                <th class="text-right">Total Qty</th>
                <th>Petugas</th>
                <th style="width:140px">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; foreach ($data['barang_keluar'] as $row): ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><strong><?= htmlspecialchars($row['no_transaksi']); ?></strong></td>
                  <td><?= date('d-m-Y', strtotime($row['tanggal_keluar'])); ?></td>
                  <td><?= htmlspecialchars($row['penerima']); ?></td>
                  <td><?= htmlspecialchars($row['nama_lokasi'] ?? '-'); ?></td>
                  <td class="text-center"><span class="badge badge-info"><?= $row['total_item']; ?> jenis</span></td>
                  <td class="text-right"><?= number_format($row['total_qty'], 0, ',', '.'); ?></td>
                  <td><?= htmlspecialchars($row['nama_lengkap'] ?? '-'); ?></td>
                  <td>
                    <a href="<?= base_url; ?>/barangkeluar/detail/<?= $row['id_keluar'] ?>" class="badge badge-primary">Detail</a>
                    <a href="<?= base_url; ?>/barangkeluar/hapus/<?= $row['id_keluar'] ?>" class="badge badge-danger" onclick="return confirm('Hapus transaksi ini? Stok barang akan otomatis dikembalikan.');">Hapus</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>
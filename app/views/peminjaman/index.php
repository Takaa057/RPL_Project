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
        <a href="<?= base_url; ?>/peminjaman/tambah" class="btn float-right btn-xs btn-primary">
          <i class="fas fa-plus"></i> Transaksi Pinjam
        </a>
      </div>
      <div class="card-body">
        <form action="<?= base_url; ?>/peminjaman/cari" method="post">
          <div class="row mb-3">
            <div class="col-lg-6">
              <div class="input-group">
                <input type="text" class="form-control" name="key" placeholder="Cari no peminjaman, peminjam, atau status...">
                <div class="input-group-append">
                  <button class="btn btn-outline-secondary" type="submit">Cari Data</button>
                  <a class="btn btn-outline-danger" href="<?= base_url; ?>/peminjaman">Reset</a>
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
                <th>No Peminjaman</th>
                <th>Peminjam</th>
                <th>Tgl Pinjam</th>
                <th>Rencana Kembali</th>
                <th class="text-right">Dipinjam / Kembali</th>
                <th class="text-center">Status</th>
                <th style="width:140px">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; foreach ($data['peminjaman'] as $row): 
                $badge = 'badge-warning';
                if ($row['status'] == 'dikembalikan') $badge = 'badge-success';
                elseif ($row['status'] == 'sebagian') $badge = 'badge-info';
                elseif ($row['status'] == 'terlambat') $badge = 'badge-danger';
              ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><strong><?= htmlspecialchars($row['no_peminjaman']); ?></strong></td>
                  <td>
                    <?= htmlspecialchars($row['nama_peminjam'] ?? '-'); ?>
                    <?php if (!empty($row['kelas_unit'])): ?>
                      <br><small class="text-muted"><?= htmlspecialchars($row['kelas_unit']); ?></small>
                    <?php endif; ?>
                  </td>
                  <td><?= date('d-m-Y', strtotime($row['tanggal_pinjam'])); ?></td>
                  <td><?= !empty($row['tanggal_rencana_kembali']) ? date('d-m-Y', strtotime($row['tanggal_rencana_kembali'])) : '-'; ?></td>
                  <td class="text-right"><?= (int) $row['total_dipinjam']; ?> / <?= (int) $row['total_kembali']; ?></td>
                  <td class="text-center"><span class="badge <?= $badge; ?>"><?= ucfirst(htmlspecialchars($row['status'])); ?></span></td>
                  <td>
                    <a href="<?= base_url; ?>/peminjaman/detail/<?= $row['id_peminjaman'] ?>" class="badge badge-primary">Detail</a>
                    <a href="<?= base_url; ?>/peminjaman/hapus/<?= $row['id_peminjaman'] ?>" class="badge badge-danger" onclick="return confirm('Hapus transaksi peminjaman ini?');">Hapus</a>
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
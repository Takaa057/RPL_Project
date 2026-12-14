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
        <a href="<?= base_url; ?>/peminjam/tambah" class="btn float-right btn-xs btn-primary">Tambah Peminjam</a>
      </div>
      <div class="card-body">
        <form action="<?= base_url; ?>/peminjam/cari" method="post">
          <div class="row mb-3">
            <div class="col-lg-6">
              <div class="input-group">
                <input type="text" class="form-control" name="key" placeholder="Cari nama, NIS/NIP, atau kelas/unit...">
                <div class="input-group-append">
                  <button class="btn btn-outline-secondary" type="submit">Cari Data</button>
                  <a class="btn btn-outline-danger" href="<?= base_url; ?>/peminjam">Reset</a>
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
                <th>Nama Peminjam</th>
                <th>Tipe</th>
                <th>NIS / NIP</th>
                <th>Kelas / Unit</th>
                <th>No. HP</th>
                <th style="width:140px">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; foreach ($data['peminjam'] as $row): ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= htmlspecialchars($row['nama_peminjam']); ?></td>
                  <td><span class="badge badge-info"><?= ucfirst(htmlspecialchars($row['tipe'])); ?></span></td>
                  <td><?= htmlspecialchars($row['nis_nip'] ?? '-'); ?></td>
                  <td><?= htmlspecialchars($row['kelas_unit'] ?? '-'); ?></td>
                  <td><?= htmlspecialchars($row['no_hp'] ?? '-'); ?></td>
                  <td>
                    <a href="<?= base_url; ?>/peminjam/edit/<?= $row['id_peminjam'] ?>" class="badge badge-info">Edit</a>
                    <a href="<?= base_url; ?>/peminjam/hapus/<?= $row['id_peminjam'] ?>" class="badge badge-danger" onclick="return confirm('Hapus data peminjam ini?');">Hapus</a>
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
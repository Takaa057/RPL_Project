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
        <a href="<?= base_url; ?>/barang/tambah" class="btn float-right btn-xs btn-primary">Tambah Barang</a> 
        <a href="<?= base_url; ?>/barang/laporan" class="btn float-right btn-xs btn-primary mr-2">Laporan Barang</a>
        <a href="<?= base_url; ?>/barang/lihatlaporan" class="btn float-right btn-xs btn-primary mr-2">Lihat Laporan Barang</a>
      </div>
      <div class="card-body">
        <form action="<?= base_url; ?>/barang/cari" method="post">
          <div class="row mb-3">
            <div class="col-lg-6">
              <div class="input-group">
                <input type="text" class="form-control" name="key" placeholder="Cari barang...">
                <div class="input-group-append">
                  <button class="btn btn-outline-secondary" type="submit">Cari Data</button>
                  <a class="btn btn-outline-danger" href="<?= base_url; ?>/barang">Reset</a>
                </div>
              </div>
            </div>
          </div>
        </form>

        <table class="table table-bordered">
          <thead>
            <tr>
              <th style="width:10px">#</th>
              <th>Nama Barang</th>
              <th>Kategori</th>
              <th>Stok</th>
              <th>Harga</th>
              <th style="width:150px">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach ($data['barang'] as $row): ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['nama_barang']; ?></td>
                <td><?= $row['nama_kategori']; ?></td>
                <td><?= $row['stok']; ?></td>
                <td><?= $row['harga']; ?></td>
                <td>
                  <a href="<?= base_url; ?>/barang/edit/<?= $row['id_barang'] ?>" class="badge badge-info">Edit</a>
                  <a href="<?= base_url; ?>/barang/hapus/<?= $row['id_barang'] ?>" class="badge badge-danger" onclick="return confirm('Hapus data?');">Hapus</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>
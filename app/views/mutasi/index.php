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
      </div>
      <div class="card-body">
        <form action="<?= base_url; ?>/mutasi/cari" method="post">
          <div class="row mb-3">
            <div class="col-md-3 mb-2 mb-md-0">
              <select name="jenis" class="form-control">
                <?php $currJenis = $data['jenis'] ?? ''; ?>
                <option value="" <?= ($currJenis == '') ? 'selected' : ''; ?>>-- Semua Jenis Mutasi --</option>
                <option value="masuk" <?= ($currJenis == 'masuk') ? 'selected' : ''; ?>>Masuk</option>
                <option value="keluar" <?= ($currJenis == 'keluar') ? 'selected' : ''; ?>>Keluar</option>
                <option value="pinjam" <?= ($currJenis == 'pinjam') ? 'selected' : ''; ?>>Pinjam</option>
                <option value="kembali" <?= ($currJenis == 'kembali') ? 'selected' : ''; ?>>Kembali</option>
                <option value="penyesuaian" <?= ($currJenis == 'penyesuaian') ? 'selected' : ''; ?>>Penyesuaian</option>
              </select>
            </div>
            <div class="col-md-6">
              <div class="input-group">
                <input type="text" class="form-control" name="key" value="<?= htmlspecialchars($data['key'] ?? ''); ?>" placeholder="Cari kode/nama barang atau keterangan...">
                <div class="input-group-append">
                  <button class="btn btn-outline-secondary" type="submit">Filter / Cari</button>
                  <a class="btn btn-outline-danger" href="<?= base_url; ?>/mutasi">Reset</a>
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
                <th>Tanggal</th>
                <th>Barang</th>
                <th class="text-center">Jenis</th>
                <th class="text-right">Stok Awal</th>
                <th class="text-right">Masuk</th>
                <th class="text-right">Keluar</th>
                <th class="text-right">Stok Akhir</th>
                <th>Keterangan</th>
                <th style="width:70px">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; foreach ($data['mutasi'] as $row): 
                $badge = 'badge-secondary';
                if ($row['jenis'] == 'masuk' || $row['jenis'] == 'kembali') $badge = 'badge-success';
                elseif ($row['jenis'] == 'keluar' || $row['jenis'] == 'pinjam') $badge = 'badge-warning';
                elseif ($row['jenis'] == 'penyesuaian') $badge = 'badge-info';
              ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= date('d-m-Y H:i', strtotime($row['tanggal'])); ?></td>
                  <td>
                    <strong><?= htmlspecialchars($row['kode_barang'] ?? '-'); ?></strong> - <?= htmlspecialchars($row['nama_barang'] ?? '-'); ?>
                  </td>
                  <td class="text-center"><span class="badge <?= $badge; ?>"><?= ucfirst(htmlspecialchars($row['jenis'])); ?></span></td>
                  <td class="text-right"><?= number_format($row['stok_awal'], 0, ',', '.'); ?></td>
                  <td class="text-right text-success font-weight-bold">+<?= number_format($row['jumlah_masuk'], 0, ',', '.'); ?></td>
                  <td class="text-right text-danger font-weight-bold">-<?= number_format($row['jumlah_keluar'], 0, ',', '.'); ?></td>
                  <td class="text-right font-weight-bold"><?= number_format($row['stok_akhir'], 0, ',', '.'); ?></td>
                  <td><?= htmlspecialchars($row['keterangan'] ?? '-'); ?></td>
                  <td>
                    <a href="<?= base_url; ?>/mutasi/detail/<?= $row['id_mutasi']; ?>" class="badge badge-primary">Detail</a>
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
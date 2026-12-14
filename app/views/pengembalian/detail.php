<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1><?= $data['title']; ?></h1>
    </div>
  </section>

  <section class="content">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">No. Pengembalian: <strong><?= htmlspecialchars($data['pengembalian']['no_pengembalian']); ?></strong></h3>
        <a href="<?= base_url; ?>/pengembalian" class="btn btn-secondary btn-sm float-right">Kembali</a>
      </div>
      <div class="card-body">
        <div class="row mb-4">
          <div class="col-md-6">
            <table class="table table-sm table-borderless">
              <tr>
                <th style="width:160px">No. Peminjaman</th>
                <td>: <?= htmlspecialchars($data['pengembalian']['no_peminjaman'] ?? '-'); ?></td>
              </tr>
              <tr>
                <th>Peminjam</th>
                <td>: <?= htmlspecialchars($data['pengembalian']['nama_peminjam'] ?? '-'); ?></td>
              </tr>
              <tr>
                <th>Tgl Pengembalian</th>
                <td>: <?= date('d-m-Y', strtotime($data['pengembalian']['tanggal_pengembalian'])); ?></td>
              </tr>
            </table>
          </div>
          <div class="col-md-6">
            <table class="table table-sm table-borderless">
              <tr>
                <th style="width:160px">Petugas Input</th>
                <td>: <?= htmlspecialchars($data['pengembalian']['nama_lengkap'] ?? '-'); ?></td>
              </tr>
              <tr>
                <th>Keterangan</th>
                <td>: <?= htmlspecialchars($data['pengembalian']['keterangan'] ?: '-'); ?></td>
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
              <th class="text-right">Jumlah Kembali</th>
              <th>Satuan</th>
              <th class="text-center">Kondisi</th>
              <th>Keterangan</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach ($data['detail'] as $d): 
              $badge = 'badge-success';
              if ($d['kondisi'] == 'rusak_ringan') $badge = 'badge-warning';
              elseif ($d['kondisi'] == 'rusak_berat' || $d['kondisi'] == 'hilang') $badge = 'badge-danger';
            ?>
              <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td><?= htmlspecialchars($d['kode_barang']); ?></td>
                <td><?= htmlspecialchars($d['nama_barang']); ?></td>
                <td class="text-right"><?= number_format($d['jumlah_kembali'], 0, ',', '.'); ?></td>
                <td><?= htmlspecialchars($d['satuan']); ?></td>
                <td class="text-center"><span class="badge <?= $badge; ?>"><?= ucwords(str_replace('_', ' ', $d['kondisi'])); ?></span></td>
                <td><?= htmlspecialchars($d['keterangan'] ?: '-'); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1><?= $data['title']; ?></h1>
    </div>
  </section>

  <section class="content">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">No. Peminjaman: <strong><?= htmlspecialchars($data['peminjaman']['no_peminjaman']); ?></strong></h3>
        <a href="<?= base_url; ?>/peminjaman" class="btn btn-secondary btn-sm float-right">Kembali</a>
      </div>
      <div class="card-body">
        <div class="row mb-4">
          <div class="col-md-6">
            <table class="table table-sm table-borderless">
              <tr>
                <th style="width:160px">Peminjam</th>
                <td>: <?= htmlspecialchars($data['peminjaman']['nama_peminjam'] ?? '-'); ?> (<?= ucfirst(htmlspecialchars($data['peminjaman']['tipe'] ?? '-')); ?>)</td>
              </tr>
              <tr>
                <th>Tgl Pinjam</th>
                <td>: <?= date('d-m-Y', strtotime($data['peminjaman']['tanggal_pinjam'])); ?></td>
              </tr>
              <tr>
                <th>Rencana Kembali</th>
                <td>: <?= !empty($data['peminjaman']['tanggal_rencana_kembali']) ? date('d-m-Y', strtotime($data['peminjaman']['tanggal_rencana_kembali'])) : '-'; ?></td>
              </tr>
            </table>
          </div>
          <div class="col-md-6">
            <table class="table table-sm table-borderless">
              <tr>
                <th style="width:160px">Status</th>
                <td>: <strong><?= ucfirst(htmlspecialchars($data['peminjaman']['status'])); ?></strong></td>
              </tr>
              <tr>
                <th>Petugas Input</th>
                <td>: <?= htmlspecialchars($data['peminjaman']['nama_lengkap'] ?? '-'); ?></td>
              </tr>
              <tr>
                <th>Keterangan</th>
                <td>: <?= htmlspecialchars($data['peminjaman']['keterangan'] ?? '-'); ?></td>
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
              <th class="text-right">Jumlah Pinjam</th>
              <th class="text-right">Sudah Kembali</th>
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
                <td class="text-right"><?= number_format($d['jumlah_kembali'], 0, ',', '.'); ?></td>
                <td><?= htmlspecialchars($d['satuan']); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>
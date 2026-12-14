<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1><?= $data['title']; ?></h1>
    </div>
  </section>

  <section class="content">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">ID Mutasi: <strong>#<?= htmlspecialchars($data['mutasi']['id_mutasi']); ?></strong></h3>
        <a href="<?= base_url; ?>/mutasi" class="btn btn-secondary btn-sm float-right">Kembali</a>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-sm">
          <tr>
            <th style="width:180px">Tanggal & Waktu</th>
            <td><?= date('d-m-Y H:i:s', strtotime($data['mutasi']['tanggal'])); ?></td>
          </tr>
          <tr>
            <th>Barang</th>
            <td><?= htmlspecialchars(($data['mutasi']['kode_barang'] ?? '-') . ' - ' . ($data['mutasi']['nama_barang'] ?? '-') . ' (' . ($data['mutasi']['satuan'] ?? '') . ')'); ?></td>
          </tr>
          <tr>
            <th>Jenis Mutasi</th>
            <td><?= ucfirst(htmlspecialchars($data['mutasi']['jenis'])); ?></td>
          </tr>
          <tr>
            <th>Referensi</th>
            <td><?= htmlspecialchars(($data['mutasi']['ref_table'] ?? '-') . ' #' . ($data['mutasi']['ref_id'] ?? '-')); ?></td>
          </tr>
          <tr>
            <th>Stok Awal</th>
            <td><?= number_format($data['mutasi']['stok_awal'], 0, ',', '.'); ?></td>
          </tr>
          <tr>
            <th>Jumlah Masuk</th>
            <td class="text-success">+<?= number_format($data['mutasi']['jumlah_masuk'], 0, ',', '.'); ?></td>
          </tr>
          <tr>
            <th>Jumlah Keluar</th>
            <td class="text-danger">-<?= number_format($data['mutasi']['jumlah_keluar'], 0, ',', '.'); ?></td>
          </tr>
          <tr>
            <th>Stok Akhir</th>
            <td><strong><?= number_format($data['mutasi']['stok_akhir'], 0, ',', '.'); ?></strong></td>
          </tr>
          <tr>
            <th>Petugas</th>
            <td><?= htmlspecialchars($data['mutasi']['nama_lengkap'] ?? '-'); ?></td>
          </tr>
          <tr>
            <th>Keterangan</th>
            <td><?= htmlspecialchars($data['mutasi']['keterangan'] ?? '-'); ?></td>
          </tr>
        </table>
      </div>
    </div>
  </section>
</div>
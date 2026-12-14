<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1><?= $data['title']; ?></h1>
    </div>
  </section>

  <section class="content">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">No. Transaksi: <strong><?= htmlspecialchars($data['barang_masuk']['no_transaksi']); ?></strong></h3>
        <a href="<?= base_url; ?>/barangmasuk" class="btn btn-secondary btn-sm float-right">Kembali</a>
      </div>
      <div class="card-body">
        <div class="row mb-4">
          <div class="col-md-6">
            <table class="table table-sm table-borderless">
              <tr>
                <th style="width:150px">Tanggal Masuk</th>
                <td>: <?= date('d-m-Y', strtotime($data['barang_masuk']['tanggal_masuk'])); ?></td>
              </tr>
              <tr>
                <th>Supplier</th>
                <td>: <?= htmlspecialchars($data['barang_masuk']['nama_supplier'] ?? '-'); ?></td>
              </tr>
            </table>
          </div>
          <div class="col-md-6">
            <table class="table table-sm table-borderless">
              <tr>
                <th style="width:150px">Petugas Input</th>
                <td>: <?= htmlspecialchars($data['barang_masuk']['nama_lengkap'] ?? '-'); ?></td>
              </tr>
              <tr>
                <th>Keterangan</th>
                <td>: <?= htmlspecialchars($data['barang_masuk']['keterangan'] ?? '-'); ?></td>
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
              <th class="text-right">Jumlah</th>
              <th>Satuan</th>
              <th class="text-right">Harga Satuan (Rp)</th>
              <th class="text-right">Subtotal (Rp)</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; $grand_total = 0; foreach ($data['detail'] as $d): 
              $subtotal = $d['jumlah'] * $d['harga_satuan'];
              $grand_total += $subtotal;
            ?>
              <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td><?= htmlspecialchars($d['kode_barang']); ?></td>
                <td><?= htmlspecialchars($d['nama_barang']); ?></td>
                <td class="text-right"><?= number_format($d['jumlah'], 0, ',', '.'); ?></td>
                <td><?= htmlspecialchars($d['satuan']); ?></td>
                <td class="text-right"><?= number_format($d['harga_satuan'], 0, ',', '.'); ?></td>
                <td class="text-right"><?= number_format($subtotal, 0, ',', '.'); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr>
              <th colspan="6" class="text-right">GRAND TOTAL (Rp)</th>
              <th class="text-right"><?= number_format($grand_total, 0, ',', '.'); ?></th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </section>
</div>
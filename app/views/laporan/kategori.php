<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><?= $data['title']; ?></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url; ?>/home">Home</a></li>
                        <li class="breadcrumb-item active">Laporan Kategori</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <!-- Filter Periode -->
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-filter"></i> Filter Periode</h3>
                </div>
                <form method="post" action="<?= base_url; ?>/laporan/kategori">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Tanggal Awal</label>
                                    <input type="date" name="tgl_awal" class="form-control"
                                           value="<?= htmlspecialchars($data['tgl_awal']); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Tanggal Akhir</label>
                                    <input type="date" name="tgl_akhir" class="form-control"
                                           value="<?= htmlspecialchars($data['tgl_akhir']); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search"></i> Tampilkan
                                        </button>
                                        <a href="<?= base_url; ?>/laporan/pdfKategori?tgl_awal=<?= $data['tgl_awal']; ?>&tgl_akhir=<?= $data['tgl_akhir']; ?>"
                                           class="btn btn-danger" target="_blank">
                                            <i class="fas fa-file-pdf"></i> Cetak PDF
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Hasil Laporan -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        Rekap Kategori Periode
                        <?= date('d-m-Y', strtotime($data['tgl_awal'])); ?>
                        s/d
                        <?= date('d-m-Y', strtotime($data['tgl_akhir'])); ?>
                    </h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover" id="tblLaporanKategori">
                            <thead class="thead-dark">
                                <tr>
                                    <th style="width:40px" class="text-center">No</th>
                                    <th>Nama Kategori</th>
                                    <th class="text-right">Jumlah Barang</th>
                                    <th class="text-right">Total Stok</th>
                                    <th class="text-right">Total Nilai (Rp)</th>
                                    <th class="text-center">Tgl Dibuat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($data['laporan'])) : ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">
                                            <i class="fas fa-info-circle"></i> Tidak ada data pada periode ini.
                                        </td>
                                    </tr>
                                <?php else : ?>
                                    <?php
                                    $no = 1;
                                    $grand_nilai = 0;
                                    foreach ($data['laporan'] as $row) :
                                        $grand_nilai += $row['total_nilai'];
                                    ?>
                                        <tr>
                                            <td class="text-center"><?= $no++; ?></td>
                                            <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
                                            <td class="text-right"><?= number_format($row['jumlah_barang'], 0, ',', '.'); ?></td>
                                            <td class="text-right"><?= number_format($row['total_stok'], 0, ',', '.'); ?></td>
                                            <td class="text-right"><?= number_format($row['total_nilai'], 0, ',', '.'); ?></td>
                                            <td class="text-center"><?= date('d-m-Y', strtotime($row['created_at'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                            <?php if (!empty($data['laporan'])) : ?>
                            <tfoot>
                                <tr class="bg-light font-weight-bold">
                                    <td colspan="4" class="text-right">GRAND TOTAL NILAI</td>
                                    <td class="text-right"><?= number_format($grand_nilai, 0, ',', '.'); ?></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <small class="text-muted">
                        Total kategori: <strong><?= count($data['laporan']); ?></strong>
                    </small>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
$(document).ready(function () {
    $('#tblLaporanKategori').DataTable({
        "responsive": true,
        "autoWidth": false,
        "pageLength": 25,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        }
    });
});
</script>
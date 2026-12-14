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
                        <li class="breadcrumb-item active">Laporan Mutasi Stok</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-filter"></i> Filter Periode</h3>
                </div>
                <form method="post" action="<?= base_url; ?>/laporan/mutasi">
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
                                        <a href="<?= base_url; ?>/laporan/pdfMutasi?tgl_awal=<?= $data['tgl_awal']; ?>&tgl_akhir=<?= $data['tgl_akhir']; ?>"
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

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        Riwayat Mutasi Stok Periode <?= date('d-m-Y', strtotime($data['tgl_awal'])); ?> s/d <?= date('d-m-Y', strtotime($data['tgl_akhir'])); ?>
                    </h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover" id="tblLaporan">
                            <thead class="thead-dark">
                                <tr>
                                    <th style="width:40px" class="text-center">No</th>
                                    <th>Tanggal</th>
                                    <th>Nama Barang</th>
                                    <th class="text-center">Jenis</th>
                                    <th class="text-right">Stok Awal</th>
                                    <th class="text-right">Masuk</th>
                                    <th class="text-right">Keluar</th>
                                    <th class="text-right">Stok Akhir</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($data['laporan'])) : ?>
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">
                                            <i class="fas fa-info-circle"></i> Tidak ada data mutasi pada periode ini.
                                        </td>
                                    </tr>
                                <?php else : ?>
                                    <?php $no = 1; foreach ($data['laporan'] as $row) : ?>
                                        <tr>
                                            <td class="text-center"><?= $no++; ?></td>
                                            <td><?= date('d-m-Y H:i', strtotime($row['tanggal'])); ?></td>
                                            <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                                            <td class="text-center">
                                                <span class="badge badge-info"><?= ucfirst(htmlspecialchars($row['jenis'])); ?></span>
                                            </td>
                                            <td class="text-right"><?= number_format($row['stok_awal'], 0, ',', '.'); ?></td>
                                            <td class="text-right text-success">+<?= number_format($row['jumlah_masuk'], 0, ',', '.'); ?></td>
                                            <td class="text-right text-danger">-<?= number_format($row['jumlah_keluar'], 0, ',', '.'); ?></td>
                                            <td class="text-right font-weight-bold"><?= number_format($row['stok_akhir'], 0, ',', '.'); ?></td>
                                            <td><?= htmlspecialchars($row['keterangan'] ?? '-'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <small class="text-muted">Total data: <strong><?= count($data['laporan']); ?></strong> mutasi</small>
                </div>
            </div>
        </div>
    </section>
</div>
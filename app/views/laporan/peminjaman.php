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
                        <li class="breadcrumb-item active">Laporan Peminjaman</li>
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
                <form method="post" action="<?= base_url; ?>/laporan/peminjaman">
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
                                        <a href="<?= base_url; ?>/laporan/pdfPeminjaman?tgl_awal=<?= $data['tgl_awal']; ?>&tgl_akhir=<?= $data['tgl_akhir']; ?>"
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
                        Data Peminjaman Periode <?= date('d-m-Y', strtotime($data['tgl_awal'])); ?> s/d <?= date('d-m-Y', strtotime($data['tgl_akhir'])); ?>
                    </h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover" id="tblLaporan">
                            <thead class="thead-dark">
                                <tr>
                                    <th style="width:40px" class="text-center">No</th>
                                    <th>No. Pinjam</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Rencana Kembali</th>
                                    <th>Peminjam</th>
                                    <th>Nama Barang</th>
                                    <th class="text-right">Jumlah Pinjam</th>
                                    <th class="text-right">Jumlah Kembali</th>
                                    <th class="text-center">Status</th>
                                    <th>Petugas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($data['laporan'])) : ?>
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">
                                            <i class="fas fa-info-circle"></i> Tidak ada data pada periode ini.
                                        </td>
                                    </tr>
                                <?php else : ?>
                                    <?php $no = 1; foreach ($data['laporan'] as $row) : ?>
                                        <tr>
                                            <td class="text-center"><?= $no++; ?></td>
                                            <td><?= htmlspecialchars($row['no_peminjaman'] ?? '-'); ?></td>
                                            <td><?= date('d-m-Y', strtotime($row['tanggal_pinjam'])); ?></td>
                                            <td><?= !empty($row['tanggal_rencana_kembali']) ? date('d-m-Y', strtotime($row['tanggal_rencana_kembali'])) : '-'; ?></td>
                                            <td><?= htmlspecialchars($row['nama_peminjam'] ?? '-'); ?></td>
                                            <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                                            <td class="text-right"><?= number_format($row['jumlah_pinjam'], 0, ',', '.'); ?></td>
                                            <td class="text-right"><?= number_format($row['jumlah_kembali'], 0, ',', '.'); ?></td>
                                            <td class="text-center">
                                                <?php if ($row['status'] == 'kembali') : ?>
                                                    <span class="badge badge-success">Kembali</span>
                                                <?php elseif ($row['status'] == 'terlambat') : ?>
                                                    <span class="badge badge-danger">Terlambat</span>
                                                <?php else : ?>
                                                    <span class="badge badge-warning">Dipinjam</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= htmlspecialchars($row['nama_lengkap'] ?? '-'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <small class="text-muted">Total data: <strong><?= count($data['laporan']); ?></strong> peminjaman</small>
                </div>
            </div>
        </div>
    </section>
</div>
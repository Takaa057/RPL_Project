<?php

class LaporanModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    /**
     * Mengambil laporan barang berdasarkan periode tanggal update.
     * Kolom tanggal yang dipakai: created_at (sesuaikan jika nama kolom di tabel Anda berbeda).
     */
    public function getLaporanBarangPeriode($tgl_awal, $tgl_akhir)
    {
        $query = "SELECT b.*, k.nama_kategori, s.nama_supplier, l.nama_lokasi
                  FROM barang b
                  LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
                  LEFT JOIN suppliers s ON b.id_supplier = s.id_supplier
                  LEFT JOIN lokasi l ON b.id_lokasi = l.id_lokasi
                  WHERE DATE(b.created_at) BETWEEN :tgl_awal AND :tgl_akhir
                  ORDER BY b.id_barang DESC";
        $this->db->query($query);
        $this->db->bind(':tgl_awal', $tgl_awal);
        $this->db->bind(':tgl_akhir', $tgl_akhir);
        return $this->db->resultSet();
    }

    // === LAPORAN KATEGORI ===
    /**
     * Laporan kategori beserta rekap jumlah barang & total nilai stok
     * per kategori pada periode tertentu.
     */
    public function getLaporanKategoriPeriode($tgl_awal, $tgl_akhir)
    {
        $query = "SELECT
                    k.id_kategori,
                    k.nama_kategori,
                    k.created_at,
                    COUNT(b.id_barang)               AS jumlah_barang,
                    COALESCE(SUM(b.stok), 0)         AS total_stok,
                    COALESCE(SUM(b.stok * b.harga), 0) AS total_nilai
                  FROM kategori k
                  LEFT JOIN barang b
                    ON b.id_kategori = k.id_kategori
                    AND DATE(b.created_at) BETWEEN :tgl_awal AND :tgl_akhir
                  GROUP BY k.id_kategori, k.nama_kategori, k.created_at
                  ORDER BY k.nama_kategori ASC";
        $this->db->query($query);
        $this->db->bind(':tgl_awal', $tgl_awal);
        $this->db->bind(':tgl_akhir', $tgl_akhir);
        return $this->db->resultSet();
    }

// === LAPORAN SUPPLIER ===
    public function getLaporanSupplierPeriode($tgl_awal, $tgl_akhir)
    {
        $query = "SELECT
                    s.*,
                    COUNT(b.id_barang)               AS jumlah_barang,
                    COALESCE(SUM(b.stok), 0)         AS total_stok,
                    COALESCE(SUM(b.stok * b.harga), 0) AS total_nilai
                  FROM suppliers s
                  LEFT JOIN barang b
                    ON b.id_supplier = s.id_supplier
                    AND DATE(b.created_at) BETWEEN :tgl_awal AND :tgl_akhir
                  GROUP BY s.id_supplier
                  ORDER BY s.nama_supplier ASC";
        $this->db->query($query);
        $this->db->bind(':tgl_awal', $tgl_awal);
        $this->db->bind(':tgl_akhir', $tgl_akhir);
        return $this->db->resultSet();
    }

    // === LAPORAN LOKASI ===
    public function getLaporanLokasiPeriode($tgl_awal, $tgl_akhir)
    {
        $query = "SELECT
                    l.*,
                    COUNT(b.id_barang)               AS jumlah_barang,
                    COALESCE(SUM(b.stok), 0)         AS total_stok,
                    COALESCE(SUM(b.stok * b.harga), 0) AS total_nilai
                  FROM lokasi l
                  LEFT JOIN barang b
                    ON b.id_lokasi = l.id_lokasi
                    AND DATE(b.created_at) BETWEEN :tgl_awal AND :tgl_akhir
                  GROUP BY l.id_lokasi
                  ORDER BY l.nama_lokasi ASC";
        $this->db->query($query);
        $this->db->bind(':tgl_awal', $tgl_awal);
        $this->db->bind(':tgl_akhir', $tgl_akhir);
        return $this->db->resultSet();
    }

    // === LAPORAN USER ===
    public function getLaporanUser()
    {
        $query = "SELECT id_user, nama_lengkap, username, role, is_active
                  FROM users
                  ORDER BY id_user ASC";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    // === LAPORAN BARANG MASUK ===
// === LAPORAN BARANG MASUK ===
    public function getLaporanBarangMasukPeriode($tgl_awal, $tgl_akhir)
    {
        $query = "SELECT bm.id_masuk, bm.no_transaksi, bm.tanggal_masuk, bm.keterangan,
                         bmd.jumlah, bmd.harga_satuan,
                         b.kode_barang, b.nama_barang, b.satuan,
                         s.nama_supplier, u.nama_lengkap
                  FROM barang_masuk bm
                  INNER JOIN barang_masuk_detail bmd ON bm.id_masuk = bmd.id_masuk
                  LEFT JOIN barang b ON bmd.id_barang = b.id_barang
                  LEFT JOIN suppliers s ON bm.id_supplier = s.id_supplier
                  LEFT JOIN users u ON bm.id_user = u.id_user
                  WHERE DATE(bm.tanggal_masuk) BETWEEN :tgl_awal AND :tgl_akhir
                  ORDER BY bm.tanggal_masuk DESC, bm.id_masuk DESC";
        $this->db->query($query);
        $this->db->bind(':tgl_awal', $tgl_awal);
        $this->db->bind(':tgl_akhir', $tgl_akhir);
        return $this->db->resultSet();
    }

    // === LAPORAN BARANG KELUAR ===
    public function getLaporanBarangKeluarPeriode($tgl_awal, $tgl_akhir)
    {
        $query = "SELECT bk.id_keluar, bk.no_transaksi, bk.tanggal_keluar, bk.penerima, bk.keterangan,
                         bkd.jumlah,
                         b.kode_barang, b.nama_barang, b.satuan,
                         l.nama_lokasi, u.nama_lengkap
                  FROM barang_keluar bk
                  INNER JOIN barang_keluar_detail bkd ON bk.id_keluar = bkd.id_keluar
                  LEFT JOIN barang b ON bkd.id_barang = b.id_barang
                  LEFT JOIN lokasi l ON bk.id_lokasi = l.id_lokasi
                  LEFT JOIN users u ON bk.id_user = u.id_user
                  WHERE DATE(bk.tanggal_keluar) BETWEEN :tgl_awal AND :tgl_akhir
                  ORDER BY bk.tanggal_keluar DESC, bk.id_keluar DESC";
        $this->db->query($query);
        $this->db->bind(':tgl_awal', $tgl_awal);
        $this->db->bind(':tgl_akhir', $tgl_akhir);
        return $this->db->resultSet();
    }

    // === LAPORAN PEMINJAMAN ===
    public function getLaporanPeminjamanPeriode($tgl_awal, $tgl_akhir)
    {
        $query = "SELECT p.id_peminjaman, p.no_peminjaman, p.tanggal_pinjam,
                         p.tanggal_rencana_kembali, p.tanggal_kembali_aktual, p.status,
                         pd.jumlah_pinjam, pd.jumlah_kembali,
                         b.kode_barang, b.nama_barang, b.satuan,
                         pm.nama_peminjam, pm.tipe, l.nama_lokasi, u.nama_lengkap
                  FROM peminjaman p
                  INNER JOIN peminjaman_detail pd ON p.id_peminjaman = pd.id_peminjaman
                  LEFT JOIN barang b ON pd.id_barang = b.id_barang
                  LEFT JOIN peminjam pm ON p.id_peminjam = pm.id_peminjam
                  LEFT JOIN lokasi l ON p.id_lokasi = l.id_lokasi
                  LEFT JOIN users u ON p.id_user = u.id_user
                  WHERE DATE(p.tanggal_pinjam) BETWEEN :tgl_awal AND :tgl_akhir
                  ORDER BY p.tanggal_pinjam DESC, p.id_peminjaman DESC";
        $this->db->query($query);
        $this->db->bind(':tgl_awal', $tgl_awal);
        $this->db->bind(':tgl_akhir', $tgl_akhir);
        return $this->db->resultSet();
    }


    // === LAPORAN MUTASI STOK ===
    public function getLaporanMutasiPeriode($tgl_awal, $tgl_akhir)
    {
        $query = "SELECT m.*, b.kode_barang, b.nama_barang, b.satuan, u.nama_lengkap
                  FROM mutasi m
                  LEFT JOIN barang b ON m.id_barang = b.id_barang
                  LEFT JOIN users u ON m.id_user = u.id_user
                  WHERE DATE(m.tanggal) BETWEEN :tgl_awal AND :tgl_akhir
                  ORDER BY m.tanggal DESC, m.id_mutasi DESC";
        $this->db->query($query);
        $this->db->bind(':tgl_awal', $tgl_awal);
        $this->db->bind(':tgl_akhir', $tgl_akhir);
        return $this->db->resultSet();
    }

    // === LAPORAN DATA PEMINJAM ===
    public function getLaporanPeminjamPeriode($tgl_awal, $tgl_akhir)
    {
        $query = "SELECT
                    pm.*,
                    COUNT(DISTINCT p.id_peminjaman)            AS total_transaksi,
                    COALESCE(SUM(pd.jumlah_pinjam), 0)       AS total_barang_dipinjam,
                    COALESCE(SUM(pd.jumlah_kembali), 0)      AS total_barang_kembali
                  FROM peminjam pm
                  LEFT JOIN peminjaman p
                    ON p.id_peminjam = pm.id_peminjam
                    AND DATE(p.tanggal_pinjam) BETWEEN :tgl_awal AND :tgl_akhir
                  LEFT JOIN peminjaman_detail pd
                    ON p.id_peminjaman = pd.id_peminjaman
                  GROUP BY pm.id_peminjam
                  ORDER BY pm.nama_peminjam ASC";
        $this->db->query($query);
        $this->db->bind(':tgl_awal', $tgl_awal);
        $this->db->bind(':tgl_akhir', $tgl_akhir);
        return $this->db->resultSet();
    }

    // === LAPORAN PENGEMBALIAN ===
    public function getLaporanPengembalianPeriode($tgl_awal, $tgl_akhir)
    {
        $query = "SELECT pg.id_pengembalian, pg.no_pengembalian, pg.tanggal_pengembalian, pg.keterangan,
                         pgd.jumlah_kembali, pgd.kondisi, pgd.keterangan AS ket_detail,
                         p.no_peminjaman, p.tanggal_pinjam,
                         pm.nama_peminjam,
                         b.kode_barang, b.nama_barang, b.satuan,
                         u.nama_lengkap
                  FROM pengembalian pg
                  INNER JOIN pengembalian_detail pgd ON pg.id_pengembalian = pgd.id_pengembalian
                  LEFT JOIN peminjaman p ON pg.id_peminjaman = p.id_peminjaman
                  LEFT JOIN peminjam pm ON p.id_peminjam = pm.id_peminjam
                  LEFT JOIN peminjaman_detail pd ON pgd.id_detail_pinjam = pd.id_detail_pinjam
                  LEFT JOIN barang b ON pd.id_barang = b.id_barang
                  LEFT JOIN users u ON pg.id_user = u.id_user
                  WHERE DATE(pg.tanggal_pengembalian) BETWEEN :tgl_awal AND :tgl_akhir
                  ORDER BY pg.tanggal_pengembalian DESC, pg.id_pengembalian DESC";
        $this->db->query($query);
        $this->db->bind(':tgl_awal', $tgl_awal);
        $this->db->bind(':tgl_akhir', $tgl_akhir);
        return $this->db->resultSet();
    }
 
}
<?php

class BarangMasukModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    private $baseQuery = "SELECT bm.*, s.nama_supplier, u.nama_lengkap,
                                 COUNT(bmd.id_detail_masuk) AS total_item,
                                 COALESCE(SUM(bmd.jumlah), 0) AS total_qty,
                                 COALESCE(SUM(bmd.jumlah * bmd.harga_satuan), 0) AS total_nominal
                          FROM barang_masuk bm
                          LEFT JOIN suppliers s ON bm.id_supplier = s.id_supplier
                          LEFT JOIN users u ON bm.id_user = u.id_user
                          LEFT JOIN barang_masuk_detail bmd ON bm.id_masuk = bmd.id_masuk";

    public function getAllBarangMasuk()
    {
        $this->db->query($this->baseQuery . ' GROUP BY bm.id_masuk ORDER BY bm.id_masuk DESC');
        return $this->db->resultSet();
    }

    public function getBarangMasukById($id)
    {
        $this->db->query($this->baseQuery . ' WHERE bm.id_masuk = :id GROUP BY bm.id_masuk');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getDetailBarangMasuk($id_masuk)
    {
        $query = "SELECT bmd.*, b.kode_barang, b.nama_barang, b.satuan
                  FROM barang_masuk_detail bmd
                  LEFT JOIN barang b ON bmd.id_barang = b.id_barang
                  WHERE bmd.id_masuk = :id_masuk";
        $this->db->query($query);
        $this->db->bind(':id_masuk', $id_masuk);
        return $this->db->resultSet();
    }

    public function generateNoTransaksi()
    {
        $prefix = 'BM-' . date('Ymd') . '-';
        $this->db->query("SELECT no_transaksi FROM barang_masuk WHERE no_transaksi LIKE :prefix ORDER BY id_masuk DESC LIMIT 1");
        $this->db->bind(':prefix', $prefix . '%');
        $last = $this->db->single();

        if ($last) {
            $lastNum = (int) substr($last['no_transaksi'], -3);
            $nextNum = $lastNum + 1;
        } else {
            $nextNum = 1;
        }
        return $prefix . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
    }

    public function tambahBarangMasuk($data)
    {
        if (empty($data['id_barang']) || !is_array($data['id_barang'])) {
            return 0;
        }

        // 1. Simpan Header barang_masuk
        $query = "INSERT INTO barang_masuk (no_transaksi, tanggal_masuk, id_supplier, id_user, keterangan) 
                  VALUES (:no_transaksi, :tanggal_masuk, :id_supplier, :id_user, :keterangan)";
        $this->db->query($query);
        $this->db->bind(':no_transaksi', $data['no_transaksi']);
        $this->db->bind(':tanggal_masuk', $data['tanggal_masuk']);
        $this->db->bind(':id_supplier', $data['id_supplier']);
        $this->db->bind(':id_user', $data['id_user']);
        $this->db->bind(':keterangan', $data['keterangan']);
        $this->db->execute();

        $id_masuk = $this->db->lastInsertId();
        $berhasil = 0;

        // 2. Loop setiap item barang yang dimasukkan
        foreach ($data['id_barang'] as $i => $id_barang) {
            $jumlah       = (int) ($data['jumlah'][$i] ?? 0);
            $harga_satuan = (float) ($data['harga_satuan'][$i] ?? 0);

            if (empty($id_barang) || $jumlah <= 0) {
                continue;
            }

            // Ambil stok saat ini
            $this->db->query("SELECT stok FROM barang WHERE id_barang = :id_barang");
            $this->db->bind(':id_barang', $id_barang);
            $brg = $this->db->single();
            $stok_awal  = (int) ($brg['stok'] ?? 0);
            $stok_akhir = $stok_awal + $jumlah;

            // Simpan ke barang_masuk_detail
            $this->db->query("INSERT INTO barang_masuk_detail (id_masuk, id_barang, jumlah, harga_satuan) 
                              VALUES (:id_masuk, :id_barang, :jumlah, :harga_satuan)");
            $this->db->bind(':id_masuk', $id_masuk);
            $this->db->bind(':id_barang', $id_barang);
            $this->db->bind(':jumlah', $jumlah);
            $this->db->bind(':harga_satuan', $harga_satuan);
            $this->db->execute();

            // Update stok di tabel barang
            $this->db->query("UPDATE barang SET stok = :stok_akhir WHERE id_barang = :id_barang");
            $this->db->bind(':stok_akhir', $stok_akhir);
            $this->db->bind(':id_barang', $id_barang);
            $this->db->execute();

            // Catat riwayat ke tabel mutasi
            $this->db->query("INSERT INTO mutasi (id_barang, tanggal, jenis, ref_table, ref_id, jumlah_masuk, jumlah_keluar, stok_awal, stok_akhir, id_user, keterangan) 
                              VALUES (:id_barang, NOW(), 'masuk', 'barang_masuk', :ref_id, :jumlah_masuk, 0, :stok_awal, :stok_akhir, :id_user, :keterangan)");
            $this->db->bind(':id_barang', $id_barang);
            $this->db->bind(':ref_id', $id_masuk);
            $this->db->bind(':jumlah_masuk', $jumlah);
            $this->db->bind(':stok_awal', $stok_awal);
            $this->db->bind(':stok_akhir', $stok_akhir);
            $this->db->bind(':id_user', $data['id_user']);
            $this->db->bind(':keterangan', 'Barang Masuk: ' . $data['no_transaksi']);
            $this->db->execute();

            $berhasil++;
        }

        return $berhasil;
    }

    public function deleteBarangMasuk($id)
    {
        // Ambil detail item terlebih dahulu untuk mengembalikan (rollback) stok
        $details = $this->getDetailBarangMasuk($id);
        $header  = $this->getBarangMasukById($id);

        foreach ($details as $item) {
            $this->db->query("SELECT stok FROM barang WHERE id_barang = :id_barang");
            $this->db->bind(':id_barang', $item['id_barang']);
            $brg = $this->db->single();

            $stok_awal  = (int) ($brg['stok'] ?? 0);
            $stok_akhir = max(0, $stok_awal - (int) $item['jumlah']);

            // Kurangi kembali stok barang
            $this->db->query("UPDATE barang SET stok = :stok_akhir WHERE id_barang = :id_barang");
            $this->db->bind(':stok_akhir', $stok_akhir);
            $this->db->bind(':id_barang', $item['id_barang']);
            $this->db->execute();

            // Catat penyesuaian di tabel mutasi
            $this->db->query("INSERT INTO mutasi (id_barang, tanggal, jenis, ref_table, ref_id, jumlah_masuk, jumlah_keluar, stok_awal, stok_akhir, id_user, keterangan) 
                              VALUES (:id_barang, NOW(), 'penyesuaian', 'barang_masuk', :ref_id, 0, :jumlah_keluar, :stok_awal, :stok_akhir, :id_user, :keterangan)");
            $this->db->bind(':id_barang', $item['id_barang']);
            $this->db->bind(':ref_id', $id);
            $this->db->bind(':jumlah_keluar', $item['jumlah']);
            $this->db->bind(':stok_awal', $stok_awal);
            $this->db->bind(':stok_akhir', $stok_akhir);
            $this->db->bind(':id_user', $_SESSION['id_user'] ?? 1);
            $this->db->bind(':keterangan', 'Pembatalan/Hapus Barang Masuk: ' . ($header['no_transaksi'] ?? $id));
            $this->db->execute();
        }

        // Hapus detail lalu header (agar aman terhadap Foreign Key RESTRICT)
        $this->db->query('DELETE FROM barang_masuk_detail WHERE id_masuk = :id');
        $this->db->bind(':id', $id);
        $this->db->execute();

        $this->db->query('DELETE FROM barang_masuk WHERE id_masuk = :id');
        $this->db->bind(':id', $id);
        $this->db->execute();

        return $this->db->rowCount();
    }

    public function cariBarangMasuk($keyword)
    {
        $this->db->query($this->baseQuery . ' WHERE bm.no_transaksi LIKE :keyword OR s.nama_supplier LIKE :keyword GROUP BY bm.id_masuk ORDER BY bm.id_masuk DESC');
        $this->db->bind(':keyword', '%' . $keyword . '%');
        return $this->db->resultSet();
    }
}
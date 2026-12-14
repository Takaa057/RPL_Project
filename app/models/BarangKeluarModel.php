<?php

class BarangKeluarModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    private $baseQuery = "SELECT bk.*, l.nama_lokasi, u.nama_lengkap,
                                 COUNT(bkd.id_detail_keluar) AS total_item,
                                 COALESCE(SUM(bkd.jumlah), 0) AS total_qty
                          FROM barang_keluar bk
                          LEFT JOIN lokasi l ON bk.id_lokasi = l.id_lokasi
                          LEFT JOIN users u ON bk.id_user = u.id_user
                          LEFT JOIN barang_keluar_detail bkd ON bk.id_keluar = bkd.id_keluar";

    public function getAllBarangKeluar()
    {
        $this->db->query($this->baseQuery . ' GROUP BY bk.id_keluar ORDER BY bk.id_keluar DESC');
        return $this->db->resultSet();
    }

    public function getBarangKeluarById($id)
    {
        $this->db->query($this->baseQuery . ' WHERE bk.id_keluar = :id GROUP BY bk.id_keluar');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getDetailBarangKeluar($id_keluar)
    {
        $query = "SELECT bkd.*, b.kode_barang, b.nama_barang, b.satuan
                  FROM barang_keluar_detail bkd
                  LEFT JOIN barang b ON bkd.id_barang = b.id_barang
                  WHERE bkd.id_keluar = :id_keluar";
        $this->db->query($query);
        $this->db->bind(':id_keluar', $id_keluar);
        return $this->db->resultSet();
    }

    public function generateNoTransaksi()
    {
        $prefix = 'BK-' . date('Ymd') . '-';
        $this->db->query("SELECT no_transaksi FROM barang_keluar WHERE no_transaksi LIKE :prefix ORDER BY id_keluar DESC LIMIT 1");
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

    public function tambahBarangKeluar($data)
    {
        if (empty($data['id_barang']) || !is_array($data['id_barang'])) {
            return ['status' => false, 'msg' => 'Minimal pilih 1 barang!'];
        }

        // Validasi stok terlebih dahulu sebelum menyimpan apapun
        $items_valid = [];
        foreach ($data['id_barang'] as $i => $id_barang) {
            $jumlah = (int) ($data['jumlah'][$i] ?? 0);
            if (empty($id_barang) || $jumlah <= 0) {
                continue;
            }

            $this->db->query("SELECT nama_barang, stok FROM barang WHERE id_barang = :id_barang");
            $this->db->bind(':id_barang', $id_barang);
            $brg = $this->db->single();

            if (!$brg || $jumlah > (int) $brg['stok']) {
                $nama = $brg['nama_barang'] ?? 'Barang';
                $sisa = $brg['stok'] ?? 0;
                return ['status' => false, 'msg' => "Stok $nama tidak mencukupi (tersedia: $sisa)."];
            }

            $items_valid[] = [
                'id_barang' => $id_barang,
                'jumlah'    => $jumlah,
                'stok_awal' => (int) $brg['stok']
            ];
        }

        if (empty($items_valid)) {
            return ['status' => false, 'msg' => 'Pastikan minimal 1 barang dengan jumlah valid dipilih!'];
        }

        // 1. Simpan Header barang_keluar
        $query = "INSERT INTO barang_keluar (no_transaksi, tanggal_keluar, penerima, id_lokasi, id_user, keterangan) 
                  VALUES (:no_transaksi, :tanggal_keluar, :penerima, :id_lokasi, :id_user, :keterangan)";
        $this->db->query($query);
        $this->db->bind(':no_transaksi', $data['no_transaksi']);
        $this->db->bind(':tanggal_keluar', $data['tanggal_keluar']);
        $this->db->bind(':penerima', $data['penerima']);
        $this->db->bind(':id_lokasi', !empty($data['id_lokasi']) ? $data['id_lokasi'] : null);
        $this->db->bind(':id_user', $data['id_user']);
        $this->db->bind(':keterangan', $data['keterangan']);
        $this->db->execute();

        $id_keluar = $this->db->lastInsertId();

        // 2. Simpan Detail, Kurangi Stok, dan Catat Mutasi
        foreach ($items_valid as $item) {
            $stok_awal  = $item['stok_awal'];
            $stok_akhir = $stok_awal - $item['jumlah'];

            // Simpan barang_keluar_detail
            $this->db->query("INSERT INTO barang_keluar_detail (id_keluar, id_barang, jumlah) 
                              VALUES (:id_keluar, :id_barang, :jumlah)");
            $this->db->bind(':id_keluar', $id_keluar);
            $this->db->bind(':id_barang', $item['id_barang']);
            $this->db->bind(':jumlah', $item['jumlah']);
            $this->db->execute();

            // Update stok di tabel barang
            $this->db->query("UPDATE barang SET stok = :stok_akhir WHERE id_barang = :id_barang");
            $this->db->bind(':stok_akhir', $stok_akhir);
            $this->db->bind(':id_barang', $item['id_barang']);
            $this->db->execute();

            // Catat riwayat ke tabel mutasi
            $this->db->query("INSERT INTO mutasi (id_barang, tanggal, jenis, ref_table, ref_id, jumlah_masuk, jumlah_keluar, stok_awal, stok_akhir, id_user, keterangan) 
                              VALUES (:id_barang, NOW(), 'keluar', 'barang_keluar', :ref_id, 0, :jumlah_keluar, :stok_awal, :stok_akhir, :id_user, :keterangan)");
            $this->db->bind(':id_barang', $item['id_barang']);
            $this->db->bind(':ref_id', $id_keluar);
            $this->db->bind(':jumlah_keluar', $item['jumlah']);
            $this->db->bind(':stok_awal', $stok_awal);
            $this->db->bind(':stok_akhir', $stok_akhir);
            $this->db->bind(':id_user', $data['id_user']);
            $this->db->bind(':keterangan', 'Barang Keluar: ' . $data['no_transaksi'] . ' (' . $data['penerima'] . ')');
            $this->db->execute();
        }

        return ['status' => true, 'msg' => 'Transaksi Barang Keluar berhasil disimpan & stok diperbarui'];
    }

    public function deleteBarangKeluar($id)
    {
        $details = $this->getDetailBarangKeluar($id);
        $header  = $this->getBarangKeluarById($id);

        foreach ($details as $item) {
            $this->db->query("SELECT stok FROM barang WHERE id_barang = :id_barang");
            $this->db->bind(':id_barang', $item['id_barang']);
            $brg = $this->db->single();

            $stok_awal  = (int) ($brg['stok'] ?? 0);
            $stok_akhir = $stok_awal + (int) $item['jumlah'];

            // Kembalikan stok barang
            $this->db->query("UPDATE barang SET stok = :stok_akhir WHERE id_barang = :id_barang");
            $this->db->bind(':stok_akhir', $stok_akhir);
            $this->db->bind(':id_barang', $item['id_barang']);
            $this->db->execute();

            // Catat penyesuaian di tabel mutasi
            $this->db->query("INSERT INTO mutasi (id_barang, tanggal, jenis, ref_table, ref_id, jumlah_masuk, jumlah_keluar, stok_awal, stok_akhir, id_user, keterangan) 
                              VALUES (:id_barang, NOW(), 'penyesuaian', 'barang_keluar', :ref_id, :jumlah_masuk, 0, :stok_awal, :stok_akhir, :id_user, :keterangan)");
            $this->db->bind(':id_barang', $item['id_barang']);
            $this->db->bind(':ref_id', $id);
            $this->db->bind(':jumlah_masuk', $item['jumlah']);
            $this->db->bind(':stok_awal', $stok_awal);
            $this->db->bind(':stok_akhir', $stok_akhir);
            $this->db->bind(':id_user', $_SESSION['id_user'] ?? 1);
            $this->db->bind(':keterangan', 'Pembatalan/Hapus Barang Keluar: ' . ($header['no_transaksi'] ?? $id));
            $this->db->execute();
        }

        $this->db->query('DELETE FROM barang_keluar_detail WHERE id_keluar = :id');
        $this->db->bind(':id', $id);
        $this->db->execute();

        $this->db->query('DELETE FROM barang_keluar WHERE id_keluar = :id');
        $this->db->bind(':id', $id);
        $this->db->execute();

        return $this->db->rowCount();
    }

    public function cariBarangKeluar($keyword)
    {
        $this->db->query($this->baseQuery . ' WHERE bk.no_transaksi LIKE :keyword OR bk.penerima LIKE :keyword OR l.nama_lokasi LIKE :keyword GROUP BY bk.id_keluar ORDER BY bk.id_keluar DESC');
        $this->db->bind(':keyword', '%' . $keyword . '%');
        return $this->db->resultSet();
    }
}
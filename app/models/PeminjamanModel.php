<?php

class PeminjamanModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    private $baseQuery = "SELECT p.*, pm.nama_peminjam, pm.tipe, pm.nis_nip, pm.kelas_unit,
                                 l.nama_lokasi, u.nama_lengkap,
                                 COUNT(pd.id_detail_pinjam) AS total_item,
                                 COALESCE(SUM(pd.jumlah_pinjam), 0) AS total_dipinjam,
                                 COALESCE(SUM(pd.jumlah_kembali), 0) AS total_kembali
                          FROM peminjaman p
                          LEFT JOIN peminjam pm ON p.id_peminjam = pm.id_peminjam
                          LEFT JOIN lokasi l ON p.id_lokasi = l.id_lokasi
                          LEFT JOIN users u ON p.id_user = u.id_user
                          LEFT JOIN peminjaman_detail pd ON p.id_peminjaman = pd.id_peminjaman";

    public function getAllPeminjaman()
    {
        $this->db->query($this->baseQuery . ' GROUP BY p.id_peminjaman ORDER BY p.id_peminjaman DESC');
        return $this->db->resultSet();
    }

    public function getPeminjamanById($id)
    {
        $this->db->query($this->baseQuery . ' WHERE p.id_peminjaman = :id GROUP BY p.id_peminjaman');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getDetailPeminjaman($id_peminjaman)
    {
        $query = "SELECT pd.*, pd.jumlah_pinjam AS jumlah, b.kode_barang, b.nama_barang, b.satuan
                  FROM peminjaman_detail pd
                  LEFT JOIN barang b ON pd.id_barang = b.id_barang
                  WHERE pd.id_peminjaman = :id_peminjaman";
        $this->db->query($query);
        $this->db->bind(':id_peminjaman', $id_peminjaman);
        return $this->db->resultSet();
    }

    public function generateNoPeminjaman()
    {
        $prefix = 'PJM-' . date('Ymd') . '-';
        $this->db->query("SELECT no_peminjaman FROM peminjaman WHERE no_peminjaman LIKE :prefix ORDER BY id_peminjaman DESC LIMIT 1");
        $this->db->bind(':prefix', $prefix . '%');
        $last = $this->db->single();

        if ($last) {
            $lastNum = (int) substr($last['no_peminjaman'], -3);
            $nextNum = $lastNum + 1;
        } else {
            $nextNum = 1;
        }
        return $prefix . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
    }

    public function tambahPeminjaman($data)
    {
        if (empty($data['id_barang']) || !is_array($data['id_barang'])) {
            return ['status' => false, 'msg' => 'Minimal pilih 1 barang untuk dipinjam!'];
        }

        // Validasi stok terlebih dahulu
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

        $tgl_rencana = !empty($data['tanggal_rencana_kembali']) ? $data['tanggal_rencana_kembali'] : $data['tanggal_pinjam'];
        $tgl_aktual  = !empty($data['tanggal_kembali_aktual']) ? $data['tanggal_kembali_aktual'] : null;

        // 1. Simpan Header peminjaman
        $query = "INSERT INTO peminjaman 
                    (no_peminjaman, id_peminjam, tanggal_pinjam, tanggal_rencana_kembali, tanggal_kembali_aktual, status, id_lokasi, id_user) 
                  VALUES 
                    (:no_peminjaman, :id_peminjam, :tanggal_pinjam, :tanggal_rencana_kembali, :tanggal_kembali_aktual, 'dipinjam', :id_lokasi, :id_user)";
        $this->db->query($query);
        $this->db->bind(':no_peminjaman', $data['no_peminjaman']);
        $this->db->bind(':id_peminjam', $data['id_peminjam']);
        $this->db->bind(':tanggal_pinjam', $data['tanggal_pinjam']);
        $this->db->bind(':tanggal_rencana_kembali', $tgl_rencana);
        $this->db->bind(':tanggal_kembali_aktual', $tgl_aktual);
        $this->db->bind(':id_lokasi', !empty($data['id_lokasi']) ? $data['id_lokasi'] : null);
        $this->db->bind(':id_user', $data['id_user']);
        $this->db->execute();

        $id_peminjaman = $this->db->lastInsertId();

        // 2. Simpan Detail, Kurangi Stok, dan Catat Mutasi
        foreach ($items_valid as $item) {
            $stok_awal  = $item['stok_awal'];
            $stok_akhir = $stok_awal - $item['jumlah'];

            $this->db->query("INSERT INTO peminjaman_detail (id_peminjaman, id_barang, jumlah_pinjam, jumlah_kembali, kondisi_kembali) 
                              VALUES (:id_peminjaman, :id_barang, :jumlah_pinjam, 0, 'baik')");
            $this->db->bind(':id_peminjaman', $id_peminjaman);
            $this->db->bind(':id_barang', $item['id_barang']);
            $this->db->bind(':jumlah_pinjam', $item['jumlah']);
            $this->db->execute();

            $this->db->query("UPDATE barang SET stok = :stok_akhir WHERE id_barang = :id_barang");
            $this->db->bind(':stok_akhir', $stok_akhir);
            $this->db->bind(':id_barang', $item['id_barang']);
            $this->db->execute();

            $this->db->query("INSERT INTO mutasi (id_barang, tanggal, jenis, ref_table, ref_id, jumlah_masuk, jumlah_keluar, stok_awal, stok_akhir, id_user, keterangan) 
                              VALUES (:id_barang, NOW(), 'pinjam', 'peminjaman', :ref_id, 0, :jumlah_keluar, :stok_awal, :stok_akhir, :id_user, :keterangan)");
            $this->db->bind(':id_barang', $item['id_barang']);
            $this->db->bind(':ref_id', $id_peminjaman);
            $this->db->bind(':jumlah_keluar', $item['jumlah']);
            $this->db->bind(':stok_awal', $stok_awal);
            $this->db->bind(':stok_akhir', $stok_akhir);
            $this->db->bind(':id_user', $data['id_user']);
            $this->db->bind(':keterangan', 'Peminjaman: ' . $data['no_peminjaman']);
            $this->db->execute();
        }

        return ['status' => true, 'msg' => 'Transaksi Peminjaman berhasil disimpan & stok diperbarui'];
    }

    public function deletePeminjaman($id)
    {
        $details = $this->getDetailPeminjaman($id);
        $header  = $this->getPeminjamanById($id);

        foreach ($details as $item) {
            $sisa_belum_kembali = max(0, (int) $item['jumlah_pinjam'] - (int) $item['jumlah_kembali']);

            if ($sisa_belum_kembali > 0) {
                $this->db->query("SELECT stok FROM barang WHERE id_barang = :id_barang");
                $this->db->bind(':id_barang', $item['id_barang']);
                $brg = $this->db->single();

                $stok_awal  = (int) ($brg['stok'] ?? 0);
                $stok_akhir = $stok_awal + $sisa_belum_kembali;

                $this->db->query("UPDATE barang SET stok = :stok_akhir WHERE id_barang = :id_barang");
                $this->db->bind(':stok_akhir', $stok_akhir);
                $this->db->bind(':id_barang', $item['id_barang']);
                $this->db->execute();

                $this->db->query("INSERT INTO mutasi (id_barang, tanggal, jenis, ref_table, ref_id, jumlah_masuk, jumlah_keluar, stok_awal, stok_akhir, id_user, keterangan) 
                                  VALUES (:id_barang, NOW(), 'penyesuaian', 'peminjaman', :ref_id, :jumlah_masuk, 0, :stok_awal, :stok_akhir, :id_user, :keterangan)");
                $this->db->bind(':id_barang', $item['id_barang']);
                $this->db->bind(':ref_id', $id);
                $this->db->bind(':jumlah_masuk', $sisa_belum_kembali);
                $this->db->bind(':stok_awal', $stok_awal);
                $this->db->bind(':stok_akhir', $stok_akhir);
                $this->db->bind(':id_user', $_SESSION['id_user'] ?? 1);
                $this->db->bind(':keterangan', 'Pembatalan/Hapus Peminjaman: ' . ($header['no_peminjaman'] ?? $id));
                $this->db->execute();
            }
        }

        $this->db->query('DELETE FROM peminjaman_detail WHERE id_peminjaman = :id');
        $this->db->bind(':id', $id);
        $this->db->execute();

        $this->db->query('DELETE FROM peminjaman WHERE id_peminjaman = :id');
        $this->db->bind(':id', $id);
        $this->db->execute();

        return $this->db->rowCount();
    }

    public function cariPeminjaman($keyword)
    {
        $this->db->query($this->baseQuery . ' WHERE p.no_peminjaman LIKE :keyword OR pm.nama_peminjam LIKE :keyword OR p.status LIKE :keyword GROUP BY p.id_peminjaman ORDER BY p.id_peminjaman DESC');
        $this->db->bind(':keyword', '%' . $keyword . '%');
        return $this->db->resultSet();
    }
}
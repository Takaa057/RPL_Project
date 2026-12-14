<?php

class PengembalianModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    private $baseQuery = "SELECT pg.*, p.no_peminjaman, p.tanggal_pinjam, p.tanggal_rencana_kembali,
                                 pm.nama_peminjam, pm.kelas_unit, u.nama_lengkap,
                                 COUNT(pgd.id_detail_kembali) AS total_item,
                                 COALESCE(SUM(pgd.jumlah_kembali), 0) AS total_kembali
                          FROM pengembalian pg
                          LEFT JOIN peminjaman p ON pg.id_peminjaman = p.id_peminjaman
                          LEFT JOIN peminjam pm ON p.id_peminjam = pm.id_peminjam
                          LEFT JOIN users u ON pg.id_user = u.id_user
                          LEFT JOIN pengembalian_detail pgd ON pg.id_pengembalian = pgd.id_pengembalian";

    public function getAllPengembalian()
    {
        $this->db->query($this->baseQuery . ' GROUP BY pg.id_pengembalian ORDER BY pg.id_pengembalian DESC');
        return $this->db->resultSet();
    }

    public function getPengembalianById($id)
    {
        $this->db->query($this->baseQuery . ' WHERE pg.id_pengembalian = :id GROUP BY pg.id_pengembalian');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getDetailPengembalian($id_pengembalian)
    {
        $query = "SELECT pgd.*, pd.jumlah_pinjam, b.kode_barang, b.nama_barang, b.satuan
                  FROM pengembalian_detail pgd
                  LEFT JOIN peminjaman_detail pd ON pgd.id_detail_pinjam = pd.id_detail_pinjam
                  LEFT JOIN barang b ON pd.id_barang = b.id_barang
                  WHERE pgd.id_pengembalian = :id_pengembalian";
        $this->db->query($query);
        $this->db->bind(':id_pengembalian', $id_pengembalian);
        return $this->db->resultSet();
    }

    public function generateNoPengembalian()
    {
        $prefix = 'KMB-' . date('Ymd') . '-';
        $this->db->query("SELECT no_pengembalian FROM pengembalian WHERE no_pengembalian LIKE :prefix ORDER BY id_pengembalian DESC LIMIT 1");
        $this->db->bind(':prefix', $prefix . '%');
        $last = $this->db->single();

        if ($last) {
            $lastNum = (int) substr($last['no_pengembalian'], -3);
            $nextNum = $lastNum + 1;
        } else {
            $nextNum = 1;
        }
        return $prefix . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
    }

    public function getPeminjamanAktif()
    {
        $query = "SELECT p.id_peminjaman, p.no_peminjaman, p.tanggal_pinjam, p.tanggal_rencana_kembali,
                         p.status, pm.nama_peminjam, pm.kelas_unit
                  FROM peminjaman p
                  LEFT JOIN peminjam pm ON p.id_peminjam = pm.id_peminjam
                  WHERE p.status IN ('dipinjam', 'terlambat')
                  ORDER BY p.id_peminjaman DESC";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function getItemPinjamByPeminjaman($id_peminjaman)
    {
        $query = "SELECT pd.*, pd.jumlah_pinjam AS jumlah, b.kode_barang, b.nama_barang, b.satuan
                  FROM peminjaman_detail pd
                  LEFT JOIN barang b ON pd.id_barang = b.id_barang
                  WHERE pd.id_peminjaman = :id_peminjaman";
        $this->db->query($query);
        $this->db->bind(':id_peminjaman', $id_peminjaman);
        return $this->db->resultSet();
    }

    public function tambahPengembalian($data)
    {
        $id_peminjaman = (int) ($data['id_peminjaman'] ?? 0);
        $tgl_kembali   = !empty($data['tanggal_pengembalian']) ? $data['tanggal_pengembalian'] : date('Y-m-d');
        $ket_header    = $data['keterangan'] ?? '';

        if ($id_peminjaman <= 0 || empty($data['id_detail_pinjam']) || !is_array($data['id_detail_pinjam'])) {
            return ['status' => false, 'msg' => 'Data pengembalian tidak valid!'];
        }

        $this->db->query("SELECT * FROM peminjaman WHERE id_peminjaman = :id");
        $this->db->bind(':id', $id_peminjaman);
        $pinjam = $this->db->single();
        if (!$pinjam) {
            return ['status' => false, 'msg' => 'Transaksi peminjaman tidak ditemukan!'];
        }

        // Validasi jumlah kembali per detail
        $items_proses = [];
        $total_diproses = 0;

        foreach ($data['id_detail_pinjam'] as $i => $id_detail_pinjam) {
            $id_detail_pinjam = (int) $id_detail_pinjam;
            $qty_kembali_now  = (int) ($data['jumlah_kembali'][$i] ?? 0);
            $kondisi          = $data['kondisi'][$i] ?? 'baik';
            $ket_detail       = $data['ket_detail'][$i] ?? '';

            $this->db->query("SELECT * FROM peminjaman_detail WHERE id_detail_pinjam = :id_detail AND id_peminjaman = :id_peminjaman");
            $this->db->bind(':id_detail', $id_detail_pinjam);
            $this->db->bind(':id_peminjaman', $id_peminjaman);
            $dp = $this->db->single();

            if (!$dp) {
                continue;
            }

            $sisa_pinjam = max(0, (int) $dp['jumlah_pinjam'] - (int) $dp['jumlah_kembali']);
            if ($qty_kembali_now < 0) {
                return ['status' => false, 'msg' => 'Jumlah kembali tidak boleh negatif.'];
            }
            if ($qty_kembali_now > $sisa_pinjam) {
                return ['status' => false, 'msg' => "Jumlah kembali melebihi sisa pinjam ($sisa_pinjam)."];
            }

            if ($qty_kembali_now > 0) {
                $total_diproses += $qty_kembali_now;
            }

            $items_proses[] = [
                'dp'              => $dp,
                'qty_kembali_now' => $qty_kembali_now,
                'kondisi'         => $kondisi,
                'ket_detail'      => $ket_detail
            ];
        }

        if ($total_diproses <= 0) {
            return ['status' => false, 'msg' => 'Masukkan minimal 1 barang yang dikembalikan!'];
        }

        // 1. Insert Header pengembalian
        $this->db->query("INSERT INTO pengembalian (no_pengembalian, id_peminjaman, tanggal_pengembalian, id_user, keterangan)
                          VALUES (:no_pengembalian, :id_peminjaman, :tanggal_pengembalian, :id_user, :keterangan)");
        $this->db->bind(':no_pengembalian', $data['no_pengembalian']);
        $this->db->bind(':id_peminjaman', $id_peminjaman);
        $this->db->bind(':tanggal_pengembalian', $tgl_kembali);
        $this->db->bind(':id_user', $data['id_user']);
        $this->db->bind(':keterangan', $ket_header);
        $this->db->execute();

        $id_pengembalian = $this->db->lastInsertId();

        // 2. Insert pengembalian_detail, update peminjaman_detail, stok barang, dan mutasi
        $semua_selesai = true;
        $ada_hilang    = false;

        foreach ($items_proses as $row) {
            $dp              = $row['dp'];
            $qty_kembali_now = $row['qty_kembali_now'];
            $kondisi         = $row['kondisi'];
            $ket_detail      = $row['ket_detail'];

            $jumlah_pinjam      = (int) $dp['jumlah_pinjam'];
            $total_kembali_baru = (int) $dp['jumlah_kembali'] + $qty_kembali_now;

            if ($total_kembali_baru < $jumlah_pinjam) {
                $semua_selesai = false;
            }
            if ($kondisi === 'hilang' && $qty_kembali_now > 0) {
                $ada_hilang = true;
            }

            if ($qty_kembali_now > 0) {
                $this->db->query("INSERT INTO pengembalian_detail (id_pengembalian, id_detail_pinjam, jumlah_kembali, kondisi, keterangan)
                                  VALUES (:id_pengembalian, :id_detail_pinjam, :jumlah_kembali, :kondisi, :keterangan)");
                $this->db->bind(':id_pengembalian', $id_pengembalian);
                $this->db->bind(':id_detail_pinjam', $dp['id_detail_pinjam']);
                $this->db->bind(':jumlah_kembali', $qty_kembali_now);
                $this->db->bind(':kondisi', $kondisi);
                $this->db->bind(':keterangan', $ket_detail);
                $this->db->execute();
            }

            $kondisi_pinjam_detail = str_replace('_', ' ', $kondisi);
            $this->db->query("UPDATE peminjaman_detail
                              SET jumlah_kembali = :jumlah_kembali,
                                  kondisi_kembali = :kondisi_kembali
                              WHERE id_detail_pinjam = :id_detail_pinjam");
            $this->db->bind(':jumlah_kembali', $total_kembali_baru);
            $this->db->bind(':kondisi_kembali', $kondisi_pinjam_detail);
            $this->db->bind(':id_detail_pinjam', $dp['id_detail_pinjam']);
            $this->db->execute();

            // Kembalikan stok barang & catat mutasi (kecuali kondisi hilang)
            if ($qty_kembali_now > 0 && $kondisi !== 'hilang') {
                $this->db->query("SELECT stok FROM barang WHERE id_barang = :id_barang");
                $this->db->bind(':id_barang', $dp['id_barang']);
                $brg = $this->db->single();

                $stok_awal  = (int) ($brg['stok'] ?? 0);
                $stok_akhir = $stok_awal + $qty_kembali_now;

                $this->db->query("UPDATE barang SET stok = :stok_akhir WHERE id_barang = :id_barang");
                $this->db->bind(':stok_akhir', $stok_akhir);
                $this->db->bind(':id_barang', $dp['id_barang']);
                $this->db->execute();

                $this->db->query("INSERT INTO mutasi (id_barang, tanggal, jenis, ref_table, ref_id, jumlah_masuk, jumlah_keluar, stok_awal, stok_akhir, id_user, keterangan)
                                  VALUES (:id_barang, NOW(), 'kembali', 'pengembalian', :ref_id, :jumlah_masuk, 0, :stok_awal, :stok_akhir, :id_user, :keterangan)");
                $this->db->bind(':id_barang', $dp['id_barang']);
                $this->db->bind(':ref_id', $id_pengembalian);
                $this->db->bind(':jumlah_masuk', $qty_kembali_now);
                $this->db->bind(':stok_awal', $stok_awal);
                $this->db->bind(':stok_akhir', $stok_akhir);
                $this->db->bind(':id_user', $data['id_user']);
                $this->db->bind(':keterangan', 'Pengembalian: ' . $data['no_pengembalian'] . ' (' . $kondisi . ')');
                $this->db->execute();
            }
        }

        // 3. Update status & tanggal_kembali_aktual pada peminjaman
        $terlambat = (!empty($pinjam['tanggal_rencana_kembali']) && $pinjam['tanggal_rencana_kembali'] !== '0000-00-00' && $tgl_kembali > $pinjam['tanggal_rencana_kembali']);

        if (!$semua_selesai) {
            $status_baru = $terlambat ? 'terlambat' : 'dipinjam';
        } elseif ($ada_hilang) {
            $status_baru = 'hilang';
        } elseif ($terlambat) {
            $status_baru = 'terlambat';
        } else {
            $status_baru = 'kembali';
        }

        $this->db->query("UPDATE peminjaman
                          SET tanggal_kembali_aktual = :tgl_aktual,
                              status = :status
                          WHERE id_peminjaman = :id_peminjaman");
        $this->db->bind(':tgl_aktual', $tgl_kembali);
        $this->db->bind(':status', $status_baru);
        $this->db->bind(':id_peminjaman', $id_peminjaman);
        $this->db->execute();

        return ['status' => true, 'msg' => 'Transaksi Pengembalian berhasil disimpan'];
    }

    public function deletePengembalian($id)
    {
        $header  = $this->getPengembalianById($id);
        $details = $this->getDetailPengembalian($id);

        if (!$header) {
            return 0;
        }

        foreach ($details as $d) {
            $qty_kembali = (int) $d['jumlah_kembali'];
            $kondisi     = $d['kondisi'];

            // Rollback jumlah_kembali di peminjaman_detail
            $this->db->query("SELECT * FROM peminjaman_detail WHERE id_detail_pinjam = :id_dp");
            $this->db->bind(':id_dp', $d['id_detail_pinjam']);
            $dp = $this->db->single();

            if ($dp) {
                $kembali_baru = max(0, (int) $dp['jumlah_kembali'] - $qty_kembali);
                $this->db->query("UPDATE peminjaman_detail SET jumlah_kembali = :jk WHERE id_detail_pinjam = :id_dp");
                $this->db->bind(':jk', $kembali_baru);
                $this->db->bind(':id_dp', $d['id_detail_pinjam']);
                $this->db->execute();

                // Kurangi kembali stok & catat mutasi jika sebelumnya menambah stok
                if ($qty_kembali > 0 && $kondisi !== 'hilang') {
                    $this->db->query("SELECT stok FROM barang WHERE id_barang = :id_barang");
                    $this->db->bind(':id_barang', $dp['id_barang']);
                    $brg = $this->db->single();

                    $stok_awal  = (int) ($brg['stok'] ?? 0);
                    $stok_akhir = max(0, $stok_awal - $qty_kembali);

                    $this->db->query("UPDATE barang SET stok = :stok_akhir WHERE id_barang = :id_barang");
                    $this->db->bind(':stok_akhir', $stok_akhir);
                    $this->db->bind(':id_barang', $dp['id_barang']);
                    $this->db->execute();

                    $this->db->query("INSERT INTO mutasi (id_barang, tanggal, jenis, ref_table, ref_id, jumlah_masuk, jumlah_keluar, stok_awal, stok_akhir, id_user, keterangan)
                                      VALUES (:id_barang, NOW(), 'penyesuaian', 'pengembalian', :ref_id, 0, :jumlah_keluar, :stok_awal, :stok_akhir, :id_user, :keterangan)");
                    $this->db->bind(':id_barang', $dp['id_barang']);
                    $this->db->bind(':ref_id', $id);
                    $this->db->bind(':jumlah_keluar', $qty_kembali);
                    $this->db->bind(':stok_awal', $stok_awal);
                    $this->db->bind(':stok_akhir', $stok_akhir);
                    $this->db->bind(':id_user', $_SESSION['id_user'] ?? 1);
                    $this->db->bind(':keterangan', 'Pembatalan Pengembalian: ' . ($header['no_pengembalian'] ?? $id));
                    $this->db->execute();
                }
            }
        }

        // Kembalikan status peminjaman menjadi 'dipinjam'
        $this->db->query("UPDATE peminjaman SET status = 'dipinjam' WHERE id_peminjaman = :id_p");
        $this->db->bind(':id_p', $header['id_peminjaman']);
        $this->db->execute();

        $this->db->query('DELETE FROM pengembalian_detail WHERE id_pengembalian = :id');
        $this->db->bind(':id', $id);
        $this->db->execute();

        $this->db->query('DELETE FROM pengembalian WHERE id_pengembalian = :id');
        $this->db->bind(':id', $id);
        $this->db->execute();

        return $this->db->rowCount();
    }

    public function cariPengembalian($keyword)
    {
        $this->db->query($this->baseQuery . ' WHERE pg.no_pengembalian LIKE :keyword OR p.no_peminjaman LIKE :keyword OR pm.nama_peminjam LIKE :keyword GROUP BY pg.id_pengembalian ORDER BY pg.id_pengembalian DESC');
        $this->db->bind(':keyword', '%' . $keyword . '%');
        return $this->db->resultSet();
    }
}
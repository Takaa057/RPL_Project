<?php

class MutasiModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    private $baseQuery = "SELECT m.*, b.kode_barang, b.nama_barang, b.satuan, u.nama_lengkap
                          FROM mutasi m
                          LEFT JOIN barang b ON m.id_barang = b.id_barang
                          LEFT JOIN users u ON m.id_user = u.id_user";

    public function getAllMutasi($jenis = '')
    {
        if (!empty($jenis)) {
            $this->db->query($this->baseQuery . ' WHERE m.jenis = :jenis ORDER BY m.tanggal DESC, m.id_mutasi DESC');
            $this->db->bind(':jenis', $jenis);
        } else {
            $this->db->query($this->baseQuery . ' ORDER BY m.tanggal DESC, m.id_mutasi DESC');
        }
        return $this->db->resultSet();
    }

    public function getMutasiById($id)
    {
        $this->db->query($this->baseQuery . ' WHERE m.id_mutasi = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function cariMutasi($keyword, $jenis = '')
    {
        $sql = $this->baseQuery . ' WHERE (b.kode_barang LIKE :keyword OR b.nama_barang LIKE :keyword OR m.keterangan LIKE :keyword)';
        if (!empty($jenis)) {
            $sql .= ' AND m.jenis = :jenis';
        }
        $sql .= ' ORDER BY m.tanggal DESC, m.id_mutasi DESC';

        $this->db->query($sql);
        $this->db->bind(':keyword', '%' . $keyword . '%');
        if (!empty($jenis)) {
            $this->db->bind(':jenis', $jenis);
        }
        return $this->db->resultSet();
    }
}
<?php

class PeminjamModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllPeminjam()
    {
        $this->db->query('SELECT * FROM peminjam ORDER BY id_peminjam DESC');
        return $this->db->resultSet();
    }

    public function getPeminjamById($id)
    {
        $this->db->query('SELECT * FROM peminjam WHERE id_peminjam = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function tambahPeminjam($data)
    {
        $query = "INSERT INTO peminjam (nama_peminjam, tipe, nis_nip, kelas_unit, no_hp) 
                  VALUES (:nama_peminjam, :tipe, :nis_nip, :kelas_unit, :no_hp)";

        $this->db->query($query);
        $this->db->bind(':nama_peminjam', $data['nama_peminjam']);
        $this->db->bind(':tipe', $data['tipe']);
        $this->db->bind(':nis_nip', $data['nis_nip']);
        $this->db->bind(':kelas_unit', $data['kelas_unit']);
        $this->db->bind(':no_hp', $data['no_hp']);
        $this->db->execute();

        return $this->db->rowCount();
    }

    public function updateDataPeminjam($data)
    {
        $query = "UPDATE peminjam SET 
                    nama_peminjam = :nama_peminjam, 
                    tipe = :tipe, 
                    nis_nip = :nis_nip, 
                    kelas_unit = :kelas_unit, 
                    no_hp = :no_hp 
                  WHERE id_peminjam = :id";

        $this->db->query($query);
        $this->db->bind(':nama_peminjam', $data['nama_peminjam']);
        $this->db->bind(':tipe', $data['tipe']);
        $this->db->bind(':nis_nip', $data['nis_nip']);
        $this->db->bind(':kelas_unit', $data['kelas_unit']);
        $this->db->bind(':no_hp', $data['no_hp']);
        $this->db->bind(':id', $data['id_peminjam']);
        $this->db->execute();

        return $this->db->rowCount();
    }

    public function deletePeminjam($id)
    {
        $this->db->query('DELETE FROM peminjam WHERE id_peminjam = :id');
        $this->db->bind(':id', $id);
        $this->db->execute();

        return $this->db->rowCount();
    }

    public function cariPeminjam($keyword)
    {
        $this->db->query('SELECT * FROM peminjam 
                          WHERE nama_peminjam LIKE :keyword 
                             OR nis_nip LIKE :keyword 
                             OR kelas_unit LIKE :keyword 
                          ORDER BY id_peminjam DESC');
        $this->db->bind(':keyword', '%' . $keyword . '%');
        return $this->db->resultSet();
    }
}
<?php

class Peminjaman extends Controller
{
    public function __construct()
    {
        if ($_SESSION['session_login'] != 'sudah_login') {
            Flasher::setMessage('Login', 'Tidak ditemukan.', 'danger');
            header('location: ' . base_url . '/login');
            exit;
        }
    }

    public function index()
    {
        $data['title']      = 'Data Peminjaman';
        $data['peminjaman'] = $this->model('PeminjamanModel')->getAllPeminjaman();

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('peminjaman/index', $data);
        $this->view('templates/footer');
    }

    public function cari()
    {
        $data['title']      = 'Data Peminjaman';
        $data['peminjaman'] = $this->model('PeminjamanModel')->cariPeminjaman($_POST['key']);
        $data['key']        = $_POST['key'];

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('peminjaman/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        $data['title']         = 'Transaksi Peminjaman Barang';
        $data['no_peminjaman'] = $this->model('PeminjamanModel')->generateNoPeminjaman();
        $data['peminjam']      = $this->model('PeminjamModel')->getAllPeminjam();
        $data['lokasi']        = $this->model('LokasiModel')->getAllLokasi();
        $data['barang']        = $this->model('BarangModel')->getAllBarang();

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('peminjaman/create', $data);
        $this->view('templates/footer');
    }

    public function simpanPeminjaman()
    {
        $_POST['id_user'] = $_SESSION['id_user'];
        $hasil = $this->model('PeminjamanModel')->tambahPeminjaman($_POST);

        if ($hasil['status']) {
            Flasher::setMessage('Berhasil', $hasil['msg'], 'success');
            header('location: ' . base_url . '/peminjaman');
            exit;
        } else {
            Flasher::setMessage('Gagal', $hasil['msg'], 'danger');
            header('location: ' . base_url . '/peminjaman/tambah');
            exit;
        }
    }

    public function detail($id)
    {
        $data['title']      = 'Detail Transaksi Peminjaman';
        $data['peminjaman'] = $this->model('PeminjamanModel')->getPeminjamanById($id);
        $data['detail']     = $this->model('PeminjamanModel')->getDetailPeminjaman($id);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('peminjaman/detail', $data);
        $this->view('templates/footer');
    }

    public function hapus($id)
    {
        if ($this->model('PeminjamanModel')->deletePeminjaman($id) > 0) {
            Flasher::setMessage('Transaksi berhasil', 'dibatalkan & stok disesuaikan', 'success');
        } else {
            Flasher::setMessage('Transaksi gagal', 'dihapus', 'danger');
        }
        header('location: ' . base_url . '/peminjaman');
        exit;
    }
}
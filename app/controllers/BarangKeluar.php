<?php

class BarangKeluar extends Controller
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
        $data['title']         = 'Data Barang Keluar';
        $data['barang_keluar'] = $this->model('BarangKeluarModel')->getAllBarangKeluar();

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('barangkeluar/index', $data);
        $this->view('templates/footer');
    }

    public function cari()
    {
        $data['title']         = 'Data Barang Keluar';
        $data['barang_keluar'] = $this->model('BarangKeluarModel')->cariBarangKeluar($_POST['key']);
        $data['key']           = $_POST['key'];

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('barangkeluar/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        $data['title']        = 'Transaksi Barang Keluar';
        $data['no_transaksi'] = $this->model('BarangKeluarModel')->generateNoTransaksi();
        $data['lokasi']       = $this->model('LokasiModel')->getAllLokasi();
        $data['barang']       = $this->model('BarangModel')->getAllBarang();

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('barangkeluar/create', $data);
        $this->view('templates/footer');
    }

    public function simpanBarangKeluar()
    {
        $_POST['id_user'] = $_SESSION['id_user'];
        $hasil = $this->model('BarangKeluarModel')->tambahBarangKeluar($_POST);

        if ($hasil['status']) {
            Flasher::setMessage('Berhasil', $hasil['msg'], 'success');
            header('location: ' . base_url . '/barangkeluar');
            exit;
        } else {
            Flasher::setMessage('Gagal', $hasil['msg'], 'danger');
            header('location: ' . base_url . '/barangkeluar/tambah');
            exit;
        }
    }

    public function detail($id)
    {
        $data['title']         = 'Detail Transaksi Barang Keluar';
        $data['barang_keluar'] = $this->model('BarangKeluarModel')->getBarangKeluarById($id);
        $data['detail']        = $this->model('BarangKeluarModel')->getDetailBarangKeluar($id);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('barangkeluar/detail', $data);
        $this->view('templates/footer');
    }

    public function hapus($id)
    {
        if ($this->model('BarangKeluarModel')->deleteBarangKeluar($id) > 0) {
            Flasher::setMessage('Transaksi berhasil', 'dibatalkan & stok dikembalikan', 'success');
        } else {
            Flasher::setMessage('Transaksi gagal', 'dihapus', 'danger');
        }
        header('location: ' . base_url . '/barangkeluar');
        exit;
    }
}
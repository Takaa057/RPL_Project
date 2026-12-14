<?php

class BarangMasuk extends Controller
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
        $data['title']        = 'Data Barang Masuk';
        $data['barang_masuk'] = $this->model('BarangMasukModel')->getAllBarangMasuk();

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('barangmasuk/index', $data);
        $this->view('templates/footer');
    }

    public function cari()
    {
        $data['title']        = 'Data Barang Masuk';
        $data['barang_masuk'] = $this->model('BarangMasukModel')->cariBarangMasuk($_POST['key']);
        $data['key']          = $_POST['key'];

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('barangmasuk/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        $data['title']        = 'Transaksi Barang Masuk';
        $data['no_transaksi'] = $this->model('BarangMasukModel')->generateNoTransaksi();
        $data['supplier']     = $this->model('SupplierModel')->getAllSupplier();
        $data['barang']       = $this->model('BarangModel')->getAllBarang();

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('barangmasuk/create', $data);
        $this->view('templates/footer');
    }

    public function simpanBarangMasuk()
    {
        $_POST['id_user'] = $_SESSION['id_user'];

        if ($this->model('BarangMasukModel')->tambahBarangMasuk($_POST) > 0) {
            Flasher::setMessage('Transaksi Barang Masuk berhasil', 'disimpan & stok diperbarui', 'success');
            header('location: ' . base_url . '/barangmasuk');
            exit;
        } else {
            Flasher::setMessage('Transaksi Barang Masuk gagal', 'disimpan (pastikan minimal 1 barang dipilih)', 'danger');
            header('location: ' . base_url . '/barangmasuk/tambah');
            exit;
        }
    }

    public function detail($id)
    {
        $data['title']        = 'Detail Transaksi Barang Masuk';
        $data['barang_masuk'] = $this->model('BarangMasukModel')->getBarangMasukById($id);
        $data['detail']       = $this->model('BarangMasukModel')->getDetailBarangMasuk($id);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('barangmasuk/detail', $data);
        $this->view('templates/footer');
    }

    public function hapus($id)
    {
        if ($this->model('BarangMasukModel')->deleteBarangMasuk($id) > 0) {
            Flasher::setMessage('Transaksi berhasil', 'dibatalkan & stok dikembalikan', 'success');
        } else {
            Flasher::setMessage('Transaksi gagal', 'dihapus', 'danger');
        }
        header('location: ' . base_url . '/barangmasuk');
        exit;
    }
}
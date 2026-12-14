<?php

class Pengembalian extends Controller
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
        $data['title']        = 'Data Pengembalian';
        $data['pengembalian'] = $this->model('PengembalianModel')->getAllPengembalian();

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('pengembalian/index', $data);
        $this->view('templates/footer');
    }

    public function cari()
    {
        $data['title']        = 'Data Pengembalian';
        $data['pengembalian'] = $this->model('PengembalianModel')->cariPengembalian($_POST['key']);
        $data['key']          = $_POST['key'];

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('pengembalian/index', $data);
        $this->view('templates/footer');
    }

    public function tambah($id_peminjaman = null)
    {
        $model = $this->model('PengembalianModel');
        $data['title']           = 'Transaksi Pengembalian Barang';
        $data['no_pengembalian'] = $model->generateNoPengembalian();
        $data['daftar_pinjam']   = $model->getPeminjamanAktif();
        $data['selected_id']     = $id_peminjaman ?? ($_GET['id_peminjaman'] ?? (!empty($data['daftar_pinjam']) ? $data['daftar_pinjam'][0]['id_peminjaman'] : 0));
        $data['items_pinjam']    = !empty($data['selected_id'])
            ? $model->getItemPinjamByPeminjaman($data['selected_id'])
            : [];

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('pengembalian/create', $data);
        $this->view('templates/footer');
    }

    public function simpanPengembalian()
    {
        $_POST['id_user'] = $_SESSION['id_user'];
        $hasil = $this->model('PengembalianModel')->tambahPengembalian($_POST);

        if ($hasil['status']) {
            Flasher::setMessage('Berhasil', $hasil['msg'], 'success');
            header('location: ' . base_url . '/pengembalian');
            exit;
        } else {
            Flasher::setMessage('Gagal', $hasil['msg'], 'danger');
            $suffix = !empty($_POST['id_peminjaman']) ? '/' . $_POST['id_peminjaman'] : '';
            header('location: ' . base_url . '/pengembalian/tambah' . $suffix);
            exit;
        }
    }

    public function detail($id)
    {
        $data['title']        = 'Detail Transaksi Pengembalian';
        $data['pengembalian'] = $this->model('PengembalianModel')->getPengembalianById($id);
        $data['detail']       = $this->model('PengembalianModel')->getDetailPengembalian($id);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('pengembalian/detail', $data);
        $this->view('templates/footer');
    }

    public function hapus($id)
    {
        if ($this->model('PengembalianModel')->deletePengembalian($id) > 0) {
            Flasher::setMessage('Transaksi berhasil', 'dibatalkan & stok disesuaikan', 'success');
        } else {
            Flasher::setMessage('Transaksi gagal', 'dihapus', 'danger');
        }
        header('location: ' . base_url . '/pengembalian');
        exit;
    }
}
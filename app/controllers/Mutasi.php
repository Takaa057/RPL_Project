<?php

class Mutasi extends Controller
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
        $jenis = $_GET['jenis'] ?? '';
        $data['title']  = 'Riwayat Mutasi Stok';
        $data['jenis']  = $jenis;
        $data['mutasi'] = $this->model('MutasiModel')->getAllMutasi($jenis);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('mutasi/index', $data);
        $this->view('templates/footer');
    }

    public function cari()
    {
        $keyword = $_POST['key'] ?? '';
        $jenis   = $_POST['jenis'] ?? '';

        $data['title']  = 'Riwayat Mutasi Stok';
        $data['key']    = $keyword;
        $data['jenis']  = $jenis;
        $data['mutasi'] = $this->model('MutasiModel')->cariMutasi($keyword, $jenis);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('mutasi/index', $data);
        $this->view('templates/footer');
    }

    public function detail($id)
    {
        $data['title']  = 'Detail Mutasi Stok';
        $data['mutasi'] = $this->model('MutasiModel')->getMutasiById($id);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('mutasi/detail', $data);
        $this->view('templates/footer');
    }
}
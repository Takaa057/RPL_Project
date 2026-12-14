<?php

class Barang extends Controller
{

    public function __construct() {  
        if($_SESSION['session_login'] != 'sudah_login') { 
        Flasher::setMessage('Login','Tidak ditemukan.','danger'); 
        header('location: '. base_url . '/login'); 
        exit; 
        } 
    }
    public function index()
    {
        $data['title']    = 'Data Barang';
        $data['barang'] = $this->model('BarangModel')->getAllBarang();

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('barang/index', $data);
        $this->view('templates/footer');
    }

public function cari()
{
    $data['title']    = 'Data Barang';
    $data['barang'] = $this->model('BarangModel')->cariBarang($_POST['key']);
    $data['key']      = $_POST['key'];

    $this->view('templates/header', $data);
    $this->view('templates/sidebar', $data);
    $this->view('barang/index', $data);
    $this->view('templates/footer');
}
public function tambah()
{
    $data['title'] = 'Tambah Barang';
    $data['kategori']  = $this->model('KategoriModel')->getAllKategori();
    $data['supplier']  = $this->model('SupplierModel')->getAllSupplier();
    $data['lokasi']    = $this->model('LokasiModel')->getAllLokasi();
    $this->view('templates/header', $data);
    $this->view('templates/sidebar', $data);
    $this->view('barang/create', $data);
    $this->view('templates/footer');
}
public function simpanBarang()
{
    $_POST['id_user'] = $_SESSION['id_user'];
    
    if ($this->model('BarangModel')->tambahBarang($_POST) > 0) {
        Flasher::setMessage('Berhasil', 'ditambahkan', 'success');
        header('location: ' . base_url . '/barang');
        exit;
    } else {
        Flasher::setMessage('Gagal', 'ditambahkan', 'danger');
        header('location: ' . base_url . '/barang');
        exit;
    }
}
public function edit($id)
{
    $data['title']    = 'Edit Barang';
    $data['kategori']  = $this->model('KategoriModel')->getAllKategori();
    $data['supplier']  = $this->model('SupplierModel')->getAllSupplier();
    $data['lokasi']    = $this->model('LokasiModel')->getAllLokasi();
    $data['barang'] = $this->model('BarangModel')->getBarangById($id);
    $this->view('templates/header', $data);
    $this->view('templates/sidebar', $data);
    $this->view('barang/edit', $data);
    $this->view('templates/footer');
}

public function updateBarang()
{
    $_POST['id_user'] = $_SESSION['id_user'];
    
    if ($this->model('BarangModel')->updateDataBarang($_POST) > 0) {
        Flasher::setMessage('Berhasil', 'diupdate', 'success');
        header('location: ' . base_url . '/barang');
        exit;
    } else {
        Flasher::setMessage('Gagal', 'diupdate', 'danger');
        header('location: ' . base_url . '/barang');
        exit;
    }
}
public function hapus($id)
{
    if ($this->model('BarangModel')->deleteBarang($id) > 0) {
        Flasher::setMessage('Berhasil', 'dihapus', 'success');
    } else {
        Flasher::setMessage('Gagal', 'dihapus', 'danger');
    }
    header('location: ' . base_url . '/barang');
    exit;
}

    public function lihatlaporan() { 

        $data['title'] = 'Data Laporan Barang'; 
        $data['barang'] = $this->model('BarangModel')->getAllBarang(); 
        $this->view('barang/lihatlaporan', $data); 
        
        } 
            public function laporan() { 
                $data['barang'] = $this->model('BarangModel')->getAllBarang(); 
                $pdf = new FPDF('p','mm','A4'); 
                // membuat halaman baru 
                $pdf->AddPage(); 
                // setting jenis font yang akan digunakan 
                $pdf->SetFont('Arial','B',14); 
                // mencetak string  
                $pdf->Cell(190,7,'LAPORAN Barang',0,1,'C'); 
                // Memberikan space kebawah agar tidak terlalu rapat 
                $pdf->Cell(10,7,'',0,1); 
                $pdf->SetFont('Arial','B',10); 
                $pdf->Cell(85,6,'NAMA BARANG',1); 
                $pdf->Cell(30,6,'KATEGORI',1); 
                $pdf->Cell(30,6,'STOK',1); 
                $pdf->Cell(15,6,'HARGA',1); 
                $pdf->Cell(25,6,'SATUAN',1); 
                $pdf->Ln(); 
                $pdf->SetFont('Arial','',10); 
                foreach($data['barang'] as $row) { 
                $pdf->Cell(85,6,$row['nama_barang'],1); 
                $pdf->Cell(30,6,$row['nama_kategori'],1); 
                $pdf->Cell(30,6,$row['stok'],1); 
                $pdf->Cell(15,6,$row['harga'],1);  
                $pdf->Cell(25,6,$row['satuan'],1); 
                $pdf->Ln();  
                } 

            $pdf->Output('D', 'Laporan Barang.pdf', true); 
            exit;
        }
}
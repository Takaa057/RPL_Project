<?php

class Laporan extends Controller
{
    public function __construct()
    {
        if ($_SESSION['session_login'] != 'sudah_login') {
            Flasher::setMessage('Login', 'Tidak ditemukan.', 'danger');
            header('location: ' . base_url . '/login');
            exit;
        }
    }

    public function barang()
    {
        $data['title'] = 'Laporan Barang';
        $data['tgl_awal']  = isset($_POST['tgl_awal'])  ? $_POST['tgl_awal']  : date('Y-m-01');
        $data['tgl_akhir'] = isset($_POST['tgl_akhir']) ? $_POST['tgl_akhir'] : date('Y-m-d');

        $data['laporan'] = $this->model('LaporanModel')->getLaporanBarangPeriode(
            $data['tgl_awal'],
            $data['tgl_akhir']
        );

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('laporan/barang', $data);
        $this->view('templates/footer');
    }

    public function pdfbarang()
    {
        $tgl_awal  = isset($_GET['tgl_awal'])  ? $_GET['tgl_awal']  : date('Y-m-01');
        $tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-d');

        $laporan = $this->model('LaporanModel')->getLaporanBarangPeriode($tgl_awal, $tgl_akhir);

        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();

        // Header
        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(277, 7, 'LAPORAN BARANG PERIODE ' . date('d-m-Y', strtotime($tgl_awal)) . ' s/d ' . 
        date('d-m-Y', strtotime($tgl_akhir)), 0, 1, 'C');

        $pdf->Cell(10, 7, '', 0, 1);

        // Table Header
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C');
        $pdf->Cell(25, 8, 'Kode', 1, 0, 'C');
        $pdf->Cell(65, 8, 'Nama Barang', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Kategori', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Supplier', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Lokasi', 1, 0, 'C');
        $pdf->Cell(20, 8, 'Stok', 1, 0, 'C');
        $pdf->Cell(25, 8, 'Harga', 1, 0, 'C');
        $pdf->Cell(20, 8, 'Satuan', 1, 0, 'C');
        $pdf->Cell(22, 8, 'Tgl Update', 1, 1, 'C');

        // Table Body
        $pdf->SetFont('Arial', '', 9);
        $no = 1;
        foreach ($laporan as $row) {
            $pdf->Cell(10, 7, $no++, 1, 0, 'C');
            $pdf->Cell(25, 7, $row['kode_barang'], 1);
            $pdf->Cell(65, 7, $row['nama_barang'], 1);
            $pdf->Cell(30, 7, $row['nama_kategori'], 1);
            $pdf->Cell(30, 7, $row['nama_supplier'], 1);
            $pdf->Cell(30, 7, $row['nama_lokasi'], 1);
            $pdf->Cell(20, 7, $row['stok'], 1, 0, 'R');
            $pdf->Cell(25, 7, number_format($row['harga'], 0, ',', '.'), 1, 0, 'R');
            $pdf->Cell(20, 7, $row['satuan'], 1);
            $pdf->Cell(22, 7, date('d-m-Y', strtotime($row['created_at'])), 1, 1, 'C');
        }

        $pdf->Output('D', 'Laporan_Barang_Periode.pdf', true);
        exit;
    }

    public function kategori()
{
    $data['title']     = 'Laporan Kategori';
    $data['tgl_awal']  = $_POST['tgl_awal']  ?? date('Y-m-01');
    $data['tgl_akhir'] = $_POST['tgl_akhir'] ?? date('Y-m-d');
    $data['laporan']   = $this->model('LaporanModel')
                              ->getLaporanKategoriPeriode($data['tgl_awal'], $data['tgl_akhir']);

    $this->view('templates/header', $data);
    $this->view('templates/sidebar', $data);
    $this->view('laporan/kategori', $data);
    $this->view('templates/footer');
}

public function pdfKategori()
{
    $tgl_awal  = $_GET['tgl_awal']  ?? date('Y-m-01');
    $tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');

    $laporan = $this->model('LaporanModel')->getLaporanKategoriPeriode($tgl_awal, $tgl_akhir);

    $pdf = new FPDF('P', 'mm', 'A4');
    $pdf->AddPage();

    // Header
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(190, 7, 'LAPORAN KATEGORI', 0, 1, 'C');
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(190, 6, 'Periode: ' . date('d-m-Y', strtotime($tgl_awal)) . ' s/d ' . 
    date('d-m-Y', strtotime($tgl_akhir)), 0, 1, 'C');
    $pdf->Cell(10, 4, '', 0, 1);

    // Table Header
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(10, 8, 'No', 1, 0, 'C');
    $pdf->Cell(60, 8, 'Nama Kategori', 1, 0, 'C');
    $pdf->Cell(30, 8, 'Jml Barang', 1, 0, 'C');
    $pdf->Cell(30, 8, 'Total Stok', 1, 0, 'C');
    $pdf->Cell(40, 8, 'Total Nilai (Rp)', 1, 0, 'C');
    $pdf->Cell(20, 8, 'Tgl Dibuat', 1, 1, 'C');

    // Table Body
    $pdf->SetFont('Arial', '', 10);
    $no = 1;
    $grand_total_nilai = 0;
    foreach ($laporan as $row) {
        $pdf->Cell(10, 7, $no++, 1, 0, 'C');
        $pdf->Cell(60, 7, $row['nama_kategori'], 1);
        $pdf->Cell(30, 7, $row['jumlah_barang'], 1, 0, 'R');
        $pdf->Cell(30, 7, number_format($row['total_stok'], 0, ',', '.'), 1, 0, 'R');
        $pdf->Cell(40, 7, number_format($row['total_nilai'], 0, ',', '.'), 1, 0, 'R');
        $pdf->Cell(20, 7, date('d-m-Y', strtotime($row['created_at'])), 1, 1, 'C');
        $grand_total_nilai += $row['total_nilai'];
    }

    // Baris total
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(130, 8, 'GRAND TOTAL NILAI', 1, 0, 'R');
    $pdf->Cell(40, 8, number_format($grand_total_nilai, 0, ',', '.'), 1, 0, 'R');
    $pdf->Cell(20, 8, '', 1, 1);

    $pdf->Output('D', 'Laporan_Kategori.pdf', true);
    exit;
}

// ==================== SUPPLIER ====================
    public function supplier()
    {
        $data['title']     = 'Laporan Supplier';
        $data['tgl_awal']  = $_POST['tgl_awal']  ?? date('Y-m-01');
        $data['tgl_akhir'] = $_POST['tgl_akhir'] ?? date('Y-m-d');
        $data['laporan']   = $this->model('LaporanModel')
                                  ->getLaporanSupplierPeriode($data['tgl_awal'], $data['tgl_akhir']);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('laporan/supplier', $data);
        $this->view('templates/footer');
    }

    public function pdfSupplier()
    {
        $tgl_awal  = $_GET['tgl_awal']  ?? date('Y-m-01');
        $tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');
        $laporan   = $this->model('LaporanModel')->getLaporanSupplierPeriode($tgl_awal, $tgl_akhir);

        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();

        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(277, 7, 'LAPORAN SUPPLIER', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(277, 6, 'Periode: ' . date('d-m-Y', strtotime($tgl_awal)) . ' s/d ' . date('d-m-Y', strtotime($tgl_akhir)), 0, 1, 'C');
        $pdf->Cell(10, 4, '', 0, 1);

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C');
        $pdf->Cell(55, 8, 'Nama Supplier', 1, 0, 'C');
        $pdf->Cell(60, 8, 'Alamat', 1, 0, 'C');
        $pdf->Cell(32, 8, 'No. HP', 1, 0, 'C');
        $pdf->Cell(45, 8, 'Email', 1, 0, 'C');
        $pdf->Cell(20, 8, 'Jml Brg', 1, 0, 'C');
        $pdf->Cell(20, 8, 'Tot Stok', 1, 0, 'C');
        $pdf->Cell(35, 8, 'Total Nilai (Rp)', 1, 1, 'C');

        $pdf->SetFont('Arial', '', 9);
        $no = 1;
        $grand_total = 0;
        foreach ($laporan as $row) {
            $pdf->Cell(10, 7, $no++, 1, 0, 'C');
            $pdf->Cell(55, 7, $row['nama_supplier'], 1);
            $pdf->Cell(60, 7, $row['alamat'], 1);
            $pdf->Cell(32, 7, $row['hp'], 1);
            $pdf->Cell(45, 7, $row['email'], 1);
            $pdf->Cell(20, 7, $row['jumlah_barang'], 1, 0, 'R');
            $pdf->Cell(20, 7, number_format($row['total_stok'], 0, ',', '.'), 1, 0, 'R');
            $pdf->Cell(35, 7, number_format($row['total_nilai'], 0, ',', '.'), 1, 1, 'R');
            $grand_total += $row['total_nilai'];
        }

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(242, 8, 'GRAND TOTAL NILAI', 1, 0, 'R');
        $pdf->Cell(35, 8, number_format($grand_total, 0, ',', '.'), 1, 1, 'R');

        $pdf->Output('D', 'Laporan_Supplier.pdf', true);
        exit;
    }

    // ==================== LOKASI ====================
    public function lokasi()
    {
        $data['title']     = 'Laporan Lokasi';
        $data['tgl_awal']  = $_POST['tgl_awal']  ?? date('Y-m-01');
        $data['tgl_akhir'] = $_POST['tgl_akhir'] ?? date('Y-m-d');
        $data['laporan']   = $this->model('LaporanModel')
                                  ->getLaporanLokasiPeriode($data['tgl_awal'], $data['tgl_akhir']);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('laporan/lokasi', $data);
        $this->view('templates/footer');
    }

    public function pdfLokasi()
    {
        $tgl_awal  = $_GET['tgl_awal']  ?? date('Y-m-01');
        $tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');
        $laporan   = $this->model('LaporanModel')->getLaporanLokasiPeriode($tgl_awal, $tgl_akhir);

        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->AddPage();

        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(190, 7, 'LAPORAN LOKASI PENYIMPANAN', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(190, 6, 'Periode: ' . date('d-m-Y', strtotime($tgl_awal)) . ' s/d ' . date('d-m-Y', strtotime($tgl_akhir)), 0, 1, 'C');
        $pdf->Cell(10, 4, '', 0, 1);

        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C');
        $pdf->Cell(75, 8, 'Nama Lokasi', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Jml Barang', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Total Stok', 1, 0, 'C');
        $pdf->Cell(45, 8, 'Total Nilai (Rp)', 1, 1, 'C');

        $pdf->SetFont('Arial', '', 10);
        $no = 1;
        $grand_total = 0;
        foreach ($laporan as $row) {
            $pdf->Cell(10, 7, $no++, 1, 0, 'C');
            $pdf->Cell(75, 7, $row['nama_lokasi'], 1);
            $pdf->Cell(30, 7, $row['jumlah_barang'], 1, 0, 'R');
            $pdf->Cell(30, 7, number_format($row['total_stok'], 0, ',', '.'), 1, 0, 'R');
            $pdf->Cell(45, 7, number_format($row['total_nilai'], 0, ',', '.'), 1, 1, 'R');
            $grand_total += $row['total_nilai'];
        }

        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(145, 8, 'GRAND TOTAL NILAI', 1, 0, 'R');
        $pdf->Cell(45, 8, number_format($grand_total, 0, ',', '.'), 1, 1, 'R');

        $pdf->Output('D', 'Laporan_Lokasi.pdf', true);
        exit;
    }

    // ==================== USER ====================
    public function user()
    {
        $data['title']   = 'Laporan Data User';
        $data['laporan'] = $this->model('LaporanModel')->getLaporanUser();

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('laporan/user', $data);
        $this->view('templates/footer');
    }

    public function pdfUser()
    {
        $laporan = $this->model('LaporanModel')->getLaporanUser();

        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->AddPage();

        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(190, 7, 'LAPORAN DATA USER SISTEM', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(190, 6, 'Tanggal Cetak: ' . date('d-m-Y'), 0, 1, 'C');
        $pdf->Cell(10, 4, '', 0, 1);

        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(12, 8, 'No', 1, 0, 'C');
        $pdf->Cell(70, 8, 'Nama Lengkap', 1, 0, 'C');
        $pdf->Cell(48, 8, 'Username', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Role', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Status', 1, 1, 'C');

        $pdf->SetFont('Arial', '', 10);
        $no = 1;
        foreach ($laporan as $row) {
            $status = ($row['is_active'] == 1) ? 'Aktif' : 'Nonaktif';
            $pdf->Cell(12, 7, $no++, 1, 0, 'C');
            $pdf->Cell(70, 7, $row['nama_lengkap'], 1);
            $pdf->Cell(48, 7, $row['username'], 1);
            $pdf->Cell(30, 7, ucfirst($row['role']), 1, 0, 'C');
            $pdf->Cell(30, 7, $status, 1, 1, 'C');
        }

        $pdf->Output('D', 'Laporan_User.pdf', true);
        exit;
    }

    // ==================== BARANG MASUK ====================
    public function barangmasuk()
    {
        $data['title']     = 'Laporan Barang Masuk';
        $data['tgl_awal']  = $_POST['tgl_awal']  ?? date('Y-m-01');
        $data['tgl_akhir'] = $_POST['tgl_akhir'] ?? date('Y-m-d');
        $data['laporan']   = $this->model('LaporanModel')
                                  ->getLaporanBarangMasukPeriode($data['tgl_awal'], $data['tgl_akhir']);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('laporan/barangmasuk', $data);
        $this->view('templates/footer');
    }

    public function pdfBarangMasuk()
    {
        $tgl_awal  = $_GET['tgl_awal']  ?? date('Y-m-01');
        $tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');
        $laporan   = $this->model('LaporanModel')->getLaporanBarangMasukPeriode($tgl_awal, $tgl_akhir);

        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();

        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(277, 7, 'LAPORAN BARANG MASUK', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(277, 6, 'Periode: ' . date('d-m-Y', strtotime($tgl_awal)) . ' s/d ' . date('d-m-Y', strtotime($tgl_akhir)), 0, 1, 'C');
        $pdf->Cell(10, 4, '', 0, 1);

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C');
        $pdf->Cell(32, 8, 'No. Transaksi', 1, 0, 'C');
        $pdf->Cell(25, 8, 'Tanggal', 1, 0, 'C');
        $pdf->Cell(60, 8, 'Nama Barang', 1, 0, 'C');
        $pdf->Cell(45, 8, 'Supplier', 1, 0, 'C');
        $pdf->Cell(22, 8, 'Jumlah', 1, 0, 'C');
        $pdf->Cell(38, 8, 'Petugas', 1, 0, 'C');
        $pdf->Cell(45, 8, 'Keterangan', 1, 1, 'C');

        $pdf->SetFont('Arial', '', 9);
        $no = 1;
        $total_qty = 0;
        foreach ($laporan as $row) {
            $pdf->Cell(10, 7, $no++, 1, 0, 'C');
            $pdf->Cell(32, 7, $row['no_transaksi'] ?? '-', 1);
            $pdf->Cell(25, 7, date('d-m-Y', strtotime($row['tanggal_masuk'])), 1, 0, 'C');
            $pdf->Cell(60, 7, $row['nama_barang'], 1);
            $pdf->Cell(45, 7, $row['nama_supplier'] ?? '-', 1);
            $pdf->Cell(22, 7, number_format($row['jumlah'], 0, ',', '.'), 1, 0, 'R');
            $pdf->Cell(38, 7, $row['nama_lengkap'] ?? '-', 1);
            $pdf->Cell(45, 7, $row['keterangan'] ?? '-', 1, 1);
            $total_qty += $row['jumlah'];
        }

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(172, 8, 'TOTAL BARANG MASUK', 1, 0, 'R');
        $pdf->Cell(22, 8, number_format($total_qty, 0, ',', '.'), 1, 0, 'R');
        $pdf->Cell(83, 8, '', 1, 1);

        $pdf->Output('D', 'Laporan_Barang_Masuk.pdf', true);
        exit;
    }

    // ==================== BARANG KELUAR ====================
    public function barangkeluar()
    {
        $data['title']     = 'Laporan Barang Keluar';
        $data['tgl_awal']  = $_POST['tgl_awal']  ?? date('Y-m-01');
        $data['tgl_akhir'] = $_POST['tgl_akhir'] ?? date('Y-m-d');
        $data['laporan']   = $this->model('LaporanModel')
                                  ->getLaporanBarangKeluarPeriode($data['tgl_awal'], $data['tgl_akhir']);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('laporan/barangkeluar', $data);
        $this->view('templates/footer');
    }

    public function pdfBarangKeluar()
    {
        $tgl_awal  = $_GET['tgl_awal']  ?? date('Y-m-01');
        $tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');
        $laporan   = $this->model('LaporanModel')->getLaporanBarangKeluarPeriode($tgl_awal, $tgl_akhir);

        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();

        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(277, 7, 'LAPORAN BARANG KELUAR', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(277, 6, 'Periode: ' . date('d-m-Y', strtotime($tgl_awal)) . ' s/d ' . date('d-m-Y', strtotime($tgl_akhir)), 0, 1, 'C');
        $pdf->Cell(10, 4, '', 0, 1);

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C');
        $pdf->Cell(32, 8, 'No. Transaksi', 1, 0, 'C');
        $pdf->Cell(25, 8, 'Tanggal', 1, 0, 'C');
        $pdf->Cell(60, 8, 'Nama Barang', 1, 0, 'C');
        $pdf->Cell(42, 8, 'Penerima', 1, 0, 'C');
        $pdf->Cell(22, 8, 'Jumlah', 1, 0, 'C');
        $pdf->Cell(38, 8, 'Petugas', 1, 0, 'C');
        $pdf->Cell(48, 8, 'Keterangan', 1, 1, 'C');

        $pdf->SetFont('Arial', '', 9);
        $no = 1;
        $total_qty = 0;
        foreach ($laporan as $row) {
            $pdf->Cell(10, 7, $no++, 1, 0, 'C');
            $pdf->Cell(32, 7, $row['no_transaksi'] ?? '-', 1);
            $pdf->Cell(25, 7, date('d-m-Y', strtotime($row['tanggal_keluar'])), 1, 0, 'C');
            $pdf->Cell(60, 7, $row['nama_barang'], 1);
            $pdf->Cell(42, 7, $row['penerima'] ?? '-', 1);
            $pdf->Cell(22, 7, number_format($row['jumlah'], 0, ',', '.'), 1, 0, 'R');
            $pdf->Cell(38, 7, $row['nama_lengkap'] ?? '-', 1);
            $pdf->Cell(48, 7, $row['keterangan'] ?? '-', 1, 1);
            $total_qty += $row['jumlah'];
        }

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(169, 8, 'TOTAL BARANG KELUAR', 1, 0, 'R');
        $pdf->Cell(22, 8, number_format($total_qty, 0, ',', '.'), 1, 0, 'R');
        $pdf->Cell(86, 8, '', 1, 1);

        $pdf->Output('D', 'Laporan_Barang_Keluar.pdf', true);
        exit;
    }

    // ==================== PEMINJAMAN ====================
    public function peminjaman()
    {
        $data['title']     = 'Laporan Peminjaman';
        $data['tgl_awal']  = $_POST['tgl_awal']  ?? date('Y-m-01');
        $data['tgl_akhir'] = $_POST['tgl_akhir'] ?? date('Y-m-d');
        $data['laporan']   = $this->model('LaporanModel')
                                  ->getLaporanPeminjamanPeriode($data['tgl_awal'], $data['tgl_akhir']);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('laporan/peminjaman', $data);
        $this->view('templates/footer');
    }

    public function pdfPeminjaman()
    {
        $tgl_awal  = $_GET['tgl_awal']  ?? date('Y-m-01');
        $tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');
        $laporan   = $this->model('LaporanModel')->getLaporanPeminjamanPeriode($tgl_awal, $tgl_akhir);

        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();

        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(277, 7, 'LAPORAN PEMINJAMAN BARANG', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(277, 6, 'Periode: ' . date('d-m-Y', strtotime($tgl_awal)) . ' s/d ' . date('d-m-Y', strtotime($tgl_akhir)), 0, 1, 'C');
        $pdf->Cell(10, 4, '', 0, 1);

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C');
        $pdf->Cell(32, 8, 'No. Pinjam', 1, 0, 'C');
        $pdf->Cell(25, 8, 'Tgl Pinjam', 1, 0, 'C');
        $pdf->Cell(25, 8, 'Renc. Kembali', 1, 0, 'C');
        $pdf->Cell(48, 8, 'Peminjam', 1, 0, 'C');
        $pdf->Cell(40, 8, 'Nama Barang', 1, 0, 'C');
        $pdf->Cell(20, 8, 'Jumlah_pinjam', 1, 0, 'C');
        $pdf->Cell(20, 8, 'Jumlah_kembali', 1, 0, 'C');
        $pdf->Cell(25, 8, 'Status', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Petugas', 1, 1, 'C');

        $pdf->SetFont('Arial', '', 9);
        $no = 1;
        foreach ($laporan as $row) {
            $pdf->Cell(10, 7, $no++, 1, 0, 'C');
            $pdf->Cell(32, 7, $row['no_peminjaman'] ?? '-', 1);
            $pdf->Cell(25, 7, date('d-m-Y', strtotime($row['tanggal_pinjam'])), 1, 0, 'C');
            $pdf->Cell(25, 7, !empty($row['tanggal_rencana_kembali']) ? date('d-m-Y', strtotime($row['tanggal_rencana_kembali'])) : '-', 1, 0, 'C');
            $pdf->Cell(48, 7, $row['nama_peminjam'] ?? '-', 1);
            $pdf->Cell(40, 7, $row['nama_barang'], 1);
            $pdf->Cell(20, 7, $row['jumlah_pinjam'], 1, 0, 'R');
            $pdf->Cell(20, 7, $row['jumlah_kembali'], 1, 0, 'R');
            $pdf->Cell(25, 7, ucfirst($row['status']), 1, 0, 'C');
            $pdf->Cell(30, 7, $row['nama_lengkap'] ?? '-', 1, 1);
        }

        $pdf->Output('D', 'Laporan_Peminjaman.pdf', true);
        exit;
    }

    // ==================== MUTASI STOK ====================
    public function mutasi()
    {
        $data['title']     = 'Laporan Mutasi Stok';
        $data['tgl_awal']  = $_POST['tgl_awal']  ?? date('Y-m-01');
        $data['tgl_akhir'] = $_POST['tgl_akhir'] ?? date('Y-m-d');
        $data['laporan']   = $this->model('LaporanModel')
                                  ->getLaporanMutasiPeriode($data['tgl_awal'], $data['tgl_akhir']);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('laporan/mutasi', $data);
        $this->view('templates/footer');
    }

    public function pdfMutasi()
    {
        $tgl_awal  = $_GET['tgl_awal']  ?? date('Y-m-01');
        $tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');
        $laporan   = $this->model('LaporanModel')->getLaporanMutasiPeriode($tgl_awal, $tgl_akhir);

        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();

        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(277, 7, 'LAPORAN MUTASI STOK BARANG', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(277, 6, 'Periode: ' . date('d-m-Y', strtotime($tgl_awal)) . ' s/d ' . date('d-m-Y', strtotime($tgl_akhir)), 0, 1, 'C');
        $pdf->Cell(10, 4, '', 0, 1);

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C');
        $pdf->Cell(32, 8, 'Tanggal', 1, 0, 'C');
        $pdf->Cell(60, 8, 'Nama Barang', 1, 0, 'C');
        $pdf->Cell(25, 8, 'Jenis', 1, 0, 'C');
        $pdf->Cell(22, 8, 'Stok Awal', 1, 0, 'C');
        $pdf->Cell(22, 8, 'Masuk', 1, 0, 'C');
        $pdf->Cell(22, 8, 'Keluar', 1, 0, 'C');
        $pdf->Cell(22, 8, 'Stok Akhir', 1, 0, 'C');
        $pdf->Cell(62, 8, 'Keterangan', 1, 1, 'C');

        $pdf->SetFont('Arial', '', 9);
        $no = 1;
        foreach ($laporan as $row) {
            $pdf->Cell(10, 7, $no++, 1, 0, 'C');
            $pdf->Cell(32, 7, date('d-m-Y H:i', strtotime($row['tanggal'])), 1, 0, 'C');
            $pdf->Cell(60, 7, $row['nama_barang'], 1);
            $pdf->Cell(25, 7, ucfirst($row['jenis']), 1, 0, 'C');
            $pdf->Cell(22, 7, $row['stok_awal'], 1, 0, 'R');
            $pdf->Cell(22, 7, $row['jumlah_masuk'], 1, 0, 'R');
            $pdf->Cell(22, 7, $row['jumlah_keluar'], 1, 0, 'R');
            $pdf->Cell(22, 7, $row['stok_akhir'], 1, 0, 'R');
            $pdf->Cell(62, 7, $row['keterangan'] ?? '-', 1, 1);
        }

        $pdf->Output('D', 'Laporan_Mutasi_Stok.pdf', true);
        exit;
    }  
    
// ==================== PEMINJAM ====================
    public function peminjam()
    {
        $data['title']     = 'Laporan Data Peminjam';
        $data['tgl_awal']  = $_POST['tgl_awal']  ?? date('Y-m-01');
        $data['tgl_akhir'] = $_POST['tgl_akhir'] ?? date('Y-m-d');
        $data['laporan']   = $this->model('LaporanModel')
                                  ->getLaporanPeminjamPeriode($data['tgl_awal'], $data['tgl_akhir']);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('laporan/peminjam', $data);
        $this->view('templates/footer');
    }

    public function pdfPeminjam()
    {
        $tgl_awal  = $_GET['tgl_awal']  ?? date('Y-m-01');
        $tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');
        $laporan   = $this->model('LaporanModel')->getLaporanPeminjamPeriode($tgl_awal, $tgl_akhir);

        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();

        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(277, 7, 'LAPORAN DATA PEMINJAM', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(277, 6, 'Periode Aktivitas: ' . date('d-m-Y', strtotime($tgl_awal)) . ' s/d ' . date('d-m-Y', strtotime($tgl_akhir)), 0, 1, 'C');
        $pdf->Cell(10, 4, '', 0, 1);

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C');
        $pdf->Cell(55, 8, 'Nama Peminjam', 1, 0, 'C');
        $pdf->Cell(25, 8, 'Tipe', 1, 0, 'C');
        $pdf->Cell(35, 8, 'NIS / NIP', 1, 0, 'C');
        $pdf->Cell(42, 8, 'Kelas / Unit', 1, 0, 'C');
        $pdf->Cell(32, 8, 'No. HP', 1, 0, 'C');
        $pdf->Cell(24, 8, 'Jml Pinjam', 1, 0, 'C');
        $pdf->Cell(27, 8, 'Tot Pinjam', 1, 0, 'C');
        $pdf->Cell(27, 8, 'Tot Kembali', 1, 1, 'C');

        $pdf->SetFont('Arial', '', 9);
        $no = 1;
        foreach ($laporan as $row) {
            $pdf->Cell(10, 7, $no++, 1, 0, 'C');
            $pdf->Cell(55, 7, $row['nama_peminjam'], 1);
            $pdf->Cell(25, 7, ucfirst($row['tipe']), 1, 0, 'C');
            $pdf->Cell(35, 7, $row['nis_nip'] ?: '-', 1);
            $pdf->Cell(42, 7, $row['kelas_unit'] ?: '-', 1);
            $pdf->Cell(32, 7, $row['no_hp'] ?: '-', 1);
            $pdf->Cell(24, 7, number_format($row['total_transaksi'], 0, ',', '.'), 1, 0, 'R');
            $pdf->Cell(27, 7, number_format($row['total_barang_dipinjam'], 0, ',', '.'), 1, 0, 'R');
            $pdf->Cell(27, 7, number_format($row['total_barang_kembali'], 0, ',', '.'), 1, 1, 'R');
        }

        $pdf->Output('D', 'Laporan_Peminjam.pdf', true);
        exit;
    }

    // ==================== PENGEMBALIAN ====================
    public function pengembalian()
    {
        $data['title']     = 'Laporan Pengembalian';
        $data['tgl_awal']  = $_POST['tgl_awal']  ?? date('Y-m-01');
        $data['tgl_akhir'] = $_POST['tgl_akhir'] ?? date('Y-m-d');
        $data['laporan']   = $this->model('LaporanModel')
                                  ->getLaporanPengembalianPeriode($data['tgl_awal'], $data['tgl_akhir']);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('laporan/pengembalian', $data);
        $this->view('templates/footer');
    }

    public function pdfPengembalian()
    {
        $tgl_awal  = $_GET['tgl_awal']  ?? date('Y-m-01');
        $tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');
        $laporan   = $this->model('LaporanModel')->getLaporanPengembalianPeriode($tgl_awal, $tgl_akhir);

        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();

        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(277, 7, 'LAPORAN PENGEMBALIAN BARANG', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(277, 6, 'Periode: ' . date('d-m-Y', strtotime($tgl_awal)) . ' s/d ' . date('d-m-Y', strtotime($tgl_akhir)), 0, 1, 'C');
        $pdf->Cell(10, 4, '', 0, 1);

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C');
        $pdf->Cell(32, 8, 'No. Kembali', 1, 0, 'C');
        $pdf->Cell(32, 8, 'No. Pinjam', 1, 0, 'C');
        $pdf->Cell(24, 8, 'Tgl Kembali', 1, 0, 'C');
        $pdf->Cell(42, 8, 'Peminjam', 1, 0, 'C');
        $pdf->Cell(55, 8, 'Nama Barang', 1, 0, 'C');
        $pdf->Cell(18, 8, 'Jumlah', 1, 0, 'C');
        $pdf->Cell(28, 8, 'Kondisi', 1, 0, 'C');
        $pdf->Cell(36, 8, 'Petugas', 1, 1, 'C');

        $pdf->SetFont('Arial', '', 9);
        $no = 1;
        $total_kembali = 0;
        foreach ($laporan as $row) {
            $kondisi_label = ucwords(str_replace('_', ' ', $row['kondisi'] ?? '-'));
            $pdf->Cell(10, 7, $no++, 1, 0, 'C');
            $pdf->Cell(32, 7, $row['no_pengembalian'] ?: '-', 1);
            $pdf->Cell(32, 7, $row['no_peminjaman'] ?: '-', 1);
            $pdf->Cell(24, 7, date('d-m-Y', strtotime($row['tanggal_pengembalian'])), 1, 0, 'C');
            $pdf->Cell(42, 7, $row['nama_peminjam'] ?: '-', 1);
            $pdf->Cell(55, 7, $row['nama_barang'] ?: '-', 1);
            $pdf->Cell(18, 7, number_format($row['jumlah_kembali'], 0, ',', '.'), 1, 0, 'R');
            $pdf->Cell(28, 7, $kondisi_label, 1, 0, 'C');
            $pdf->Cell(36, 7, $row['nama_lengkap'] ?: '-', 1, 1);
            $total_kembali += $row['jumlah_kembali'];
        }

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(195, 8, 'TOTAL BARANG DIKEMBALIKAN', 1, 0, 'R');
        $pdf->Cell(18, 8, number_format($total_kembali, 0, ',', '.'), 1, 0, 'R');
        $pdf->Cell(64, 8, '', 1, 1);

        $pdf->Output('D', 'Laporan_Pengembalian.pdf', true);
        exit;
    }

}
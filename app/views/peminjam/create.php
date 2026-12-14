<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1><?= $data['title']; ?></h1>
    </div>
  </section>

  <section class="content">
    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title"><?= $data['title']; ?></h3>
      </div>
      <form action="<?= base_url; ?>/peminjam/simpanPeminjam" method="POST">
        <div class="card-body">
          <div class="form-group">
            <label>Nama Peminjam</label>
            <input type="text" class="form-control" name="nama_peminjam" placeholder="Masukkan nama lengkap peminjam..." required>
          </div>
          <div class="form-group">
            <label>Tipe Peminjam</label>
            <select name="tipe" class="form-control" required>
              <option value="siswa">Siswa</option>
              <option value="guru">Guru</option>
              <option value="karyawan">Karyawan</option>
              <option value="lainnya">Lainnya</option>
            </select>
          </div>
          <div class="form-group">
            <label>NIS / NIP</label>
            <input type="text" class="form-control" name="nis_nip" placeholder="Masukkan NIS atau NIP (opsional)...">
          </div>
          <div class="form-group">
            <label>Kelas / Unit / Bagian</label>
            <input type="text" class="form-control" name="kelas_unit" placeholder="Contoh: XII RPL 1 / Tata Usaha...">
          </div>
          <div class="form-group">
            <label>No. HP / WhatsApp</label>
            <input type="text" class="form-control" name="no_hp" placeholder="Contoh: 081234567890">
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="<?= base_url; ?>/peminjam" class="btn btn-secondary">Batal</a>
        </div>
      </form>
    </div>
  </section>
</div>
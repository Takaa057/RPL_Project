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
      <form action="<?= base_url; ?>/peminjam/updatePeminjam" method="POST">
        <input type="hidden" name="id_peminjam" value="<?= $data['peminjam']['id_peminjam']; ?>">
        <div class="card-body">
          <div class="form-group">
            <label>Nama Peminjam</label>
            <input type="text" class="form-control" name="nama_peminjam" value="<?= htmlspecialchars($data['peminjam']['nama_peminjam']); ?>" required>
          </div>
          <div class="form-group">
            <label>Tipe Peminjam</label>
            <select name="tipe" class="form-control" required>
              <option value="siswa" <?= ($data['peminjam']['tipe'] == 'siswa') ? 'selected' : ''; ?>>Siswa</option>
              <option value="guru" <?= ($data['peminjam']['tipe'] == 'guru') ? 'selected' : ''; ?>>Guru</option>
              <option value="karyawan" <?= ($data['peminjam']['tipe'] == 'karyawan') ? 'selected' : ''; ?>>Karyawan</option>
              <option value="lainnya" <?= ($data['peminjam']['tipe'] == 'lainnya') ? 'selected' : ''; ?>>Lainnya</option>
            </select>
          </div>
          <div class="form-group">
            <label>NIS / NIP</label>
            <input type="text" class="form-control" name="nis_nip" value="<?= htmlspecialchars($data['peminjam']['nis_nip'] ?? ''); ?>">
          </div>
          <div class="form-group">
            <label>Kelas / Unit / Bagian</label>
            <input type="text" class="form-control" name="kelas_unit" value="<?= htmlspecialchars($data['peminjam']['kelas_unit'] ?? ''); ?>">
          </div>
          <div class="form-group">
            <label>No. HP / WhatsApp</label>
            <input type="text" class="form-control" name="no_hp" value="<?= htmlspecialchars($data['peminjam']['no_hp'] ?? ''); ?>">
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Update</button>
          <a href="<?= base_url; ?>/peminjam" class="btn btn-secondary">Batal</a>
        </div>
      </form>
    </div>
  </section>
</div>
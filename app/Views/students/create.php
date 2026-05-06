<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <h2>Tambah Data Mahasiswa</h2>
    <hr>
    <form action="/students/save" method="post">
        <?= csrf_field(); ?>
        <div class="mb-3">
            <label class="form-label">NIM</label>
            <input type="text" class="form-control" name="nim" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" class="form-control" name="name" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Gender (L/P)</label>
            <input type="text" class="form-control" name="gender">
        </div>
        <div class="mb-3">
            <label class="form-label">Tempat Lahir</label>
            <input type="text" class="form-control" name="pob">
        </div>
        <div class="mb-3">
            <label class="form-label">Tanggal Lahir</label>
            <input type="date" class="form-control" name="dob">
        </div>
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea class="form-control" name="address"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Mahasiswa</button>
        <a href="/students" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?= $this->endSection() ?>
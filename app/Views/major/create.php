<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <h2>Tambah Program Studi Baru</h2>
    <hr>
    <form action="/major/save" method="post">
        <?= csrf_field(); ?>
        <div class="mb-3">
            <label for="major_name" class="form-label">Nama Program Studi</label>
            <input type="text" class="form-control" id="major_name" name="major_name" required autofocus>
        </div>
        <button type="submit" class="btn btn-success">Simpan Data</button>
        <a href="/major" class="btn btn-secondary">Kembali</a>
    </form>
</div>
<?= $this->endSection() ?>
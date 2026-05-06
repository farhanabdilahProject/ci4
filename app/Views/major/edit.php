<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <h2>Edit Program Studi</h2>
    <hr>
    <form action="/major/update/<?= $major['id']; ?>" method="post">
        <?= csrf_field(); ?>
        <div class="mb-3">
            <label class="form-label">Nama Program Studi</label>
            <input type="text" class="form-control" name="major_name" value="<?= $major['major_name']; ?>" required autofocus>
        </div>
        <button type="submit" class="btn btn-warning">Update Data</button>
        <a href="/major" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?= $this->endSection() ?>
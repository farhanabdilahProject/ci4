<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Program Studi</h2>
        <a href="/major/create" class="btn btn-primary">Tambah Jurusan</a>
    </div>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th width="50">No</th>
                <th>Nama Program Studi</th>
                <th width="200">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; foreach ($majors as $m) : ?>
            <tr>
                <td><?= $i++; ?></td>
                <td><?= $m['major_name']; ?></td>
                <td>
                    <a href="/major/edit/<?= $m['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <form action="/major/delete/<?= $m['id']; ?>" method="post" class="d-inline">
                        <?= csrf_field(); ?>
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
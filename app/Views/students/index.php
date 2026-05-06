<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Mahasiswa</h2>
        <a href="/students/create" class="btn btn-primary">Tambah Data</a>
    </div>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>L/P</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; foreach ($students as $s) : ?>
            <tr>
                <td><?= $i++; ?></td>
                <td><?= $s['nim']; ?></td>
                <td><?= $s['name']; ?></td>
                <td><?= $s['gender']; ?></td>
                <td><?= $s['pob']; ?></td>
                <td><?= $s['dob']; ?></td>
                <td><?= $s['address']; ?></td>
                <td>
                    <a href="/students/edit/<?= $s['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <form action="/students/delete/<?= $s['id']; ?>" method="post" class="d-inline">
                        <?= csrf_field(); ?>
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
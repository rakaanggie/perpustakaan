<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Buku Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

    <div class="container">

        <a class="navbar-brand" href="<?= base_url('buku') ?>">
            Sistem Manajemen Buku Perpustakaan
        </a>

    </div>

</nav>

<div class="container mt-4">

    <?php if(session()->getFlashdata('success')) : ?>

        <div class="alert alert-success alert-dismissible fade show">

            <?= session()->getFlashdata('success') ?>

            <button class="btn-close" data-bs-dismiss="alert"></button>

        </div>

    <?php endif; ?>


    <?php if(session()->getFlashdata('error')) : ?>

        <div class="alert alert-danger alert-dismissible fade show">

            <?= session()->getFlashdata('error') ?>

            <button class="btn-close" data-bs-dismiss="alert"></button>

        </div>

    <?php endif; ?>


    <div class="card shadow">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <h4 class="mb-0">Data Buku</h4>

            <a href="<?= base_url('buku/tambah') ?>" class="btn btn-light">
                Tambah Buku
            </a>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover">

                    <thead class="table-dark">

                        <tr>
                            <th width="60">No</th>
                            <th>ISBN</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th width="100">Tahun</th>
                            <th width="80">Stok</th>
                            <th width="170">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php if(empty($buku)) : ?>

                        <tr>

                            <td colspan="7" class="text-center">
                                Data buku belum tersedia.
                            </td>

                        </tr>

                    <?php else : ?>

                        <?php $no = 1; ?>

                        <?php foreach($buku as $item) : ?>

                            <tr>

                                <td><?= $no++ ?></td>

                                <td><?= esc($item['isbn']) ?></td>

                                <td><?= esc($item['judul']) ?></td>

                                <td><?= esc($item['penulis']) ?></td>

                                <td><?= esc($item['tahun']) ?></td>

                                <td><?= esc($item['stok']) ?></td>

                                <td>

                                    <a href="<?= base_url('buku/edit/'.$item['isbn']) ?>"
                                       class="btn btn-warning btn-sm">

                                        Edit

                                    </a>

                                    <form action="<?= base_url('buku/hapus/'.$item['isbn']) ?>"
                                          method="post"
                                          class="d-inline">

                                        <?= csrf_field(); ?>

                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')">

                                            Hapus

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
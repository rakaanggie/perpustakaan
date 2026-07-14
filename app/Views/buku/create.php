<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku</title>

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

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h4 class="mb-0">Tambah Buku</h4>

        </div>

        <div class="card-body">

            <form action="<?= base_url('buku/simpan') ?>" method="post">

                <?= csrf_field(); ?>

                <div class="mb-3">
                    <label class="form-label">ISBN</label>
                    <input
                        type="text"
                        name="isbn"
                        class="form-control <?= session('validation') && session('validation')->hasError('isbn') ? 'is-invalid' : '' ?>"
                        value="<?= old('isbn') ?>">

                    <div class="invalid-feedback">
                        <?= session('validation') ? session('validation')->getError('isbn') : '' ?>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input
                        type="text"
                        name="judul"
                        class="form-control <?= session('validation') && session('validation')->hasError('judul') ? 'is-invalid' : '' ?>"
                        value="<?= old('judul') ?>">

                    <div class="invalid-feedback">
                        <?= session('validation') ? session('validation')->getError('judul') : '' ?>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                    <input
                        type="text"
                        name="penulis"
                        class="form-control <?= session('validation') && session('validation')->hasError('penulis') ? 'is-invalid' : '' ?>"
                        value="<?= old('penulis') ?>">

                    <div class="invalid-feedback">
                        <?= session('validation') ? session('validation')->getError('penulis') : '' ?>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tahun</label>
                    <input
                        type="number"
                        name="tahun"
                        class="form-control <?= session('validation') && session('validation')->hasError('tahun') ? 'is-invalid' : '' ?>"
                        value="<?= old('tahun') ?>">

                    <div class="invalid-feedback">
                        <?= session('validation') ? session('validation')->getError('tahun') : '' ?>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input
                        type="number"
                        name="stok"
                        min="0"
                        class="form-control <?= session('validation') && session('validation')->hasError('stok') ? 'is-invalid' : '' ?>"
                        value="<?= old('stok') ?>">

                    <div class="invalid-feedback">
                        <?= session('validation') ? session('validation')->getError('stok') : '' ?>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="<?= base_url('buku') ?>" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
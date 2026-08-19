<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Kelas Bakti Timah Medika</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="row mx-3 my-3">
            <?php if (!empty($kelas_materi)): ?>
                <?php foreach ($kelas_materi as $kelas): ?>
                    <div class="col-xl-4 col-md-6 mb-4 mt-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    <div class="h5 mb-0 font-weight-bold text-success"><?= $kelas->nama_kelas ?></div>
                                </div>
                                <div class="text-center mb-3">
                                    <div class="d-flex justify-content-center">
                                        <img src="<?= base_url('./assets/gambar_kelas/' . $kelas->gambar) ?>" class="img-fluid img-thumbnail" alt="Gambar Kelas" style="height: 200px; object-fit: cover;">
                                    </div>
                                </div>
                                <div class="text-center">
                                    <a href="<?= base_url('materi/materi?kategori_kelas=' . urlencode($kelas->nama_kelas)) ?>" class="btn btn-success btn-icon-split">
                                        <span class="icon text-white-50">
                                            <i class="fas fa-arrow-right"></i>
                                        </span>
                                        <span class="text">Buka Kelas</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info" role="alert">Tidak ada data kelas materi.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

<!-- End of Main Content -->
</div>
<!-- End of Page Wrapper -->

<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<!-- Bootstrap core JavaScript-->
<script src="<?= base_url('vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

<!-- Core plugin JavaScript-->
<script src="<?= base_url('vendor/jquery-easing/jquery.easing.min.js') ?>"></script>

<!-- Custom scripts for all pages-->
<script src="<?= base_url('js/sb-admin-2.min.js') ?>"></script>

</body>
</html>

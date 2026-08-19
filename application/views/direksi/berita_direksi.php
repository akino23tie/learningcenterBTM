<!-- Begin Page Content -->
<div class="container-fluid">

	<!-- Page Heading -->
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Berita Bakti Timah Medika</h1>
	</div>
	<!-- <div class="d-sm-flex  mb-4">
            <div class="card me-3 my-2">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <img src="<?= base_url('/assets/Icon/book.svg') ?>" alt="Book Icon" class="me-3" style="width:30px">
                        <div>
                            <p class="fw-bold text-success mb-0 fs-5">Jumlah Materi per kelas</p>
                            <small class="fw-bold text-primary"><?php echo $jumlahMateri['jumlah_materi']; ?>/<?php echo $jumlahKelas['jumlah_kelas']; ?></small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card me-3 my-2">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <img src="<?= base_url('/assets/Icon/people.svg') ?>" alt="People Icon" class="me-3" style="width:30px">
                        <div>
                            <p class="fw-bold text-success mb-0 fs-5">Jumlah kelulusan</p>
                            <small class="fw-bold text-primary"><?php echo $jumlahLulus['jumlah_lulus']; ?>/<?php echo $jumlahPegawai['jumlah_pegawai']; ?></small>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
	<div class="card shadow mb-4">

		<div class="row mx-3 my-3">

			<?php if (!empty($berita)): ?>
			<?php foreach ($berita as $brt): ?>
			<div class="col-xl-6 col-md-6 mb-4">
				<div class="card shadow mb-4 h-100">
					<div class="card-header py-2">
						<h6 class="m-0 font-weight-bold text-success"><?= $brt->judul_berita ?></h6>
					</div>
					<div class="card-body d-flex">
						<div class="mr-3 mt-2">
							<img src="<?= base_url('assets/gambar_berita/' . $brt->gambar_berita) ?>" class="img-fluid"
								style="width: 700px;" alt="Gambar Berita">
						</div>
						<div class="flex-grow-1">
							<?= $brt->deskripsi_berita ?><br>
							<a target="_blank" rel="nofollow" href="<?= $brt->link_berita ?>">Baca Selengkapnya di sini
								&rarr;</a>
						</div>
					</div>

				</div>
			</div>
			<?php endforeach; ?>
			<?php else: ?>
			<div class="col-12">
				<div class="alert alert-info" role="alert">Tidak ada data berita.</div>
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

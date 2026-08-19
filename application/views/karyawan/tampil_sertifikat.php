<!-- Begin Page Content -->
<div class="container-fluid">

	<!-- Page Heading -->
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Sertifikat Bakti Timah Medika</h1>
	</div>

	<div class="card shadow mb-4">

		<div class="row mx-3 my-3">
			<?php if (!empty($materi)): ?>
			<?php foreach ($materi as $item): ?>
			<div class="col-xl-4 col-md-6 mb-4">
				<div class="card border-left-success shadow h-100 py-2">
					<div class="card-body">
						<div class="text-center">
							<div class="h5 mb-0 font-weight-bold text-success"><?= $item->judul ?></div>
							<a href="<?= base_url('#') ?>" class="btn btn-info btn-icon-split">
								<span class="text">Edit</span>
							</a>
							<a href="<?= base_url('hcd/hapus_materi/' . $item->id_materi) ?>"
								class="btn btn-danger btn-icon-split">
								<span class="text">Delete</span>
							</a>
							<a href="<?= base_url('hcd/posttest_hcd?materi_id=' . $item->id_materi) ?>" class="btn btn-success btn-icon-split">
								<span class="text">Post-test</span>
							</a>
						</div>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
			<?php else: ?>
			<div class="col-12">
				<div class="alert alert-info" role="alert">
					Tidak ada materi yang ditemukan.
				</div>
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

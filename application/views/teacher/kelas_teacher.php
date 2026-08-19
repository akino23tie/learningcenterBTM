<!-- Begin Page Content -->
<div class="container-fluid">

	<!-- Page Heading -->
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Kelas Bakti Timah Medika</h1>
	</div>

	<div class="card shadow mb-4">

		<div class="dataTables_length ml-2 mt-2 mb-3" id="datable_length" style="display: flex;">
			<a href="<?= base_url('/hcd/tambah_kelas') ?>" class="btn btn-success mt-2 ml-3">
				<span class="icon text-white-50"></span>
				<span class="text">Tambah Kelas</span>
			</a>
		</div>

		<div class="row mt-3 ml-3">

			<div class="row mt-2 ml-2">
				<?php if (!empty($kelas_materi)): ?>
				<?php foreach ($kelas_materi as $kelas): ?>
				<div class="col-xl-4 col-md-6 mb-4">
					<div class="card border-left-success shadow h-100 py-2">
						<div class="card-body">
							<div class="row no-gutters align-items-center">
								<div class="col-md-12 mb-3 text-center">
									<div class="h5 mb-0 font-weight-bold text-success"><?= $kelas->nama_kelas ?></div>
								</div>
								<!-- <div class="col-md-12 mb-3">
									<p><?= $kelas->deskripsi ?></p>
								</div> -->
								<div class="col-md-12 mb-3 text-center">
									<img src="<?= base_url('./assets/gambar_kelas/' . $kelas->gambar) ?>"
										class="img-fluid" alt="Gambar Kelas">
								</div>


								<div class="col-md-12 text-center">
									<a href="<?= base_url('/hcd/tampil_materi_kelas') ?>"
										class="btn btn-success btn-icon-split">
										<span class="icon text-white-50">
											<i class="fas fa-arrow-right"></i>
										</span>
										<span class="text">Buka Kelas</span>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
				<?php endforeach; ?>
				<?php else: ?>
				<div>Tidak ada data kelas materi.</div>
				<?php endif; ?>
			</div>


		</div>

	</div>

</div>
<!-- /.container-fluid -->

</div>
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

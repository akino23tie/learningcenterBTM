<!-- Begin Page Content -->
<div class="container-fluid">

<!-- <?php if (!empty($kelas_materi)): ?>
    <?php foreach ($kelas_materi as $kelas): ?>
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><?= htmlspecialchars($kelas->nama_kelas) ?></h1>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Data kelas tidak ditemukan.</p>
<?php endif; ?> -->

	<div class="card shadow mb-4">

		<div class="row justify-content ml-2 ">
			<div class="col-xl-3 col-md-6 mb-4 mt-5">
				<div class="card border-left-success shadow h-100 py-2">
					<div class="card-body">
						<div class="row no-gutters align-items-center">
							<div class="col mr-2">
								<div class="h5 mb-0 font-weight-bold text-success text-center">Upload Materi</div><br>
								<div class="d-flex justify-content-center">
									<a href="<?= base_url('/hcd/upload_materi_hcd') ?>"
										class="btn btn-success btn-icon-split">
										<span class="icon text-white-50">
											<i class="fa fa-th-list" style="font-size:24px"></i>
										</span>
										<span class="text">Upload di sini!</span>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="col-xl-3 col-md-6 mb-4 mt-5">
				<div class="card border-left-success shadow h-100 py-2">
					<div class="card-body">
						<div class="row no-gutters align-items-center">
							<div class="col mr-2">
								<div class="h5 mb-0 font-weight-bold text-success text-center">Upload Post-Test</div>
								<br>
								<div class="d-flex justify-content-center">
									<a href="<?= base_url('/hcd/posttest_hcd') ?>"
										class="btn btn-success btn-icon-split">
										<span class="icon text-white-50">
											<i class="fa fa-tasks" style="font-size:24px"></i>
										</span>
										<span class="text">Upload di sini!</span>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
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
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Core plugin JavaScript-->
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>

<!-- Custom scripts for all pages-->
<script src="js/sb-admin-2.min.js"></script>

</body>

</html>

<!-- Begin Page Content -->
<div class="container-fluid">

	<!-- Page Heading -->
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<!-- <h1 class="h3 mb-0 text-gray-800">Kedisiplinan</h1> -->
	</div>

	<div class="row">

		<div class="col-lg-6">

			<!-- Default Card Example -->
			<div class="card mb-4">
				<div class="card-header">
					<h6 class="m-0 font-weight-bold text-success text-center">Materi Video</h6>
				</div>
				<div class="col-auto">
					<i class="fas fa-video mt-2" style="font-size:40px;color:green"></i>
					<div class="card-body">
						<?php if(isset($videos)): ?>
						<?php foreach ($videos as $video): ?>
						<div class="row">
							<div class="col-6">
								<h5 class=""><?=$video['judul']?></h5>
							</div>
							<div class="col-6 d-flex justify-content-end">
								<a href="<?= base_url('video/video_disiplin/?id_vidio='.$video['id_materi']); ?>">Lihat video di sini &rarr;</a>
							</div>
						</div>
						<?php endforeach; ?>
						<?php else: ?>
						<p>No videos available.</p>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<div class="card mb-4">
				<div class="card-header">
					<h6 class="m-0 font-weight-bold text-success text-center">Post-Test</h6>
				</div>
				<div class="col-auto">
					<i class="fa fa-tasks mt-2" style="font-size:40px;color:green"></i>
					<div class="card-body">
						<?php if(isset($materi)): ?>
						<?php foreach ($materi as $materi): ?>
						<div class="row">
							<div class="col-6">
								<h5 class=""><?=$materi['judul']?></h5>
							</div>
							<div class="col-6 d-flex justify-content-end">
								<a href="<?= base_url('karyawan/posttest_k/?id_postTest='.$materi['id_materi']); ?>">Lihat Post-test di sini &rarr;</a>
							</div>
						</div>
						<?php endforeach; ?>
						<?php else: ?>
						<p>No PDFs available.</p>
						<?php endif; ?>
					</div>
				</div>
			</div>

		</div>

		<div class="col-lg-6">

			<!-- Dropdown Card Example -->
			<div class="card mb-4">
				<div class="card-header">
					<h6 class="m-0 font-weight-bold text-success text-center">Materi PDF</h6>
				</div>
				<div class="col-auto">
					<i class="fas fa-book fa-3x mt-2" style="font-size:40px;color:green"></i>
					<div class="card-body">
						<?php if(isset($pdfs)): ?>
						<?php foreach ($pdfs as $pdf): ?>
						<div class="row">
							<div class="col-6">
								<h5 class=""><?=$pdf['judul']?></h5>
							</div>
							<div class="col-6 d-flex justify-content-end">
								<a href="<?= base_url('pdf/pdf_disiplin/?id_pdf='.$pdf['id_materi']); ?>">Lihat materi pdf di sini &rarr;</a>
							</div>
						</div>
						<?php endforeach; ?>
						<?php else: ?>
						<p>No PDFs available.</p>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<!-- Collapsable Card Example -->
			<!-- <div class="card mb-4">
				<div class="card-header">
					<h6 class="m-0 font-weight-bold text-success text-center">Nilai</h6>
				</div>
				<div class="col-auto">
					<i class="fa fa-edit fa-3x mt-2" style="font-size:40px;color:green"></i>
					<div class="card-body">
						<?php if(isset($pdfs)): ?>
						<?php foreach ($pdfs as $pdf): ?>
						<div class="row">
							<div class="col-6">
								<h5 class=""><?=$pdf['judul']?></h5>
							</div>
							<div class="col-6 d-flex justify-content-end">
								<a href="<?= base_url('materi/nilai/?id_postTest='.$materi['id_materi']); ?>">Lihat nilai di sini &rarr;</a>
							</div>
						</div>
						<?php endforeach; ?>
						<?php else: ?>
						<p>No PDFs available.</p>
						<?php endif; ?>
					</div>
				</div>
			</div> -->

		</div>

		<div class="col-lg-6">

			<!-- Dropdown Card Example -->
			<!-- <div class="card mb-4 mx-auto">
				<div class="card-header">
					<h6 class="m-0 font-weight-bold text-success text-center">Sertifikat</h6>
				</div>
				<div class="col-auto">
					<i class="fas fa-certificate fa-3x mt-2" style="font-size:40px;color:green"></i>
					<div class="card-body">
						<?php if(isset($pdfs)): ?>
						<?php foreach ($pdfs as $pdf): ?>
						<div class="row">
							<div class="col-6">
								<h5 class=""><?=$pdf['judul']?></h5>
							</div>
							<div class="col-6 d-flex justify-content-end">
								<a href="<?= base_url('sertifikat/tampil_sertifikat/'); ?>">Lihat sertifikat di sini &rarr;</a>
							</div>
						</div>
						<?php endforeach; ?>
						<?php else: ?>
						<p>No PDFs available.</p>
						<?php endif; ?>
					</div>
				</div>
			</div> -->

		</div>
	</div>

</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

<!-- Footer -->
<footer class="sticky-footer bg-white">
	<div class="container my-auto">
		<div class="copyright text-center my-auto">
			<span>Copyright &copy; Your Website 2020</span>
		</div>
	</div>
</footer>
<!-- End of Footer -->

</div>
<!-- End of Content Wrapper -->

</div>
<!-- End of Page Wrapper -->

<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
	<i class="fas fa-angle-up"></i>
</a>

<!-- Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
	aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
				<button class="close" type="button" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
			<div class="modal-footer">
				<button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
				<a class="btn btn-primary" href="login.html">Logout</a>
			</div>
		</div>
	</div>
</div>

<!-- Bootstrap core JavaScript-->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Core plugin JavaScript-->
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>

<!-- Custom scripts for all pages-->
<script src="js/sb-admin-2.min.js"></script>

</body>

</html>

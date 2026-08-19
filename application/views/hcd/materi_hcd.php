<!-- Begin Page Content -->
<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-2 text-gray-800">Upload Materi Bakti Timah Medika</h1>

	<!-- DataTales Example -->
	<div class="card shadow mb-4">
		<!-- <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Judul Materi</h6>
        </div> -->
		<div class="card-body">
			<div class="table-responsive">
				<form method="POST" action="<?=base_url('/hcd/upload_materi_hcd2')?>" enctype="multipart/form-data">
					<div class="input-container">
						<label for="judul_materi">Judul Materi : </label>
						<input type="text" class="form-control" placeholder="Masukkan Judul Materi" id="judul"
							name="judul" value="<?php echo set_value('judul'); ?>"><br>
						<?php echo form_error('judul'); ?>
					</div>

					<label for="kategori_kelas">Kategori Kelas : </label><br>
					<select class="form-control" name="kategori_Kelas" id="kategori_Kelas" required>
						<?php foreach($kelas as $item): ?>
						<option value="<?= $item->nama_kelas ?>"><?= $item->nama_kelas ?></option>
						<?php endforeach; ?>
					</select><br>
					<div class="input-container">
						<label for="judul">KKM Materi : </label>
						<input type="text" class="form-control" placeholder="Masukkan Nilai KKM" id="kkm"
							name="kkm" value="<?= isset($materi) ? $materi->kkm : set_value('kkm'); ?>"><br>
						<?php echo form_error('kkm'); ?>
					</div>
					<!-- <div class="mb-3">
						<label for="formFile" class="form-label">Default file input example</label>
						<input class="form-control" type="file" id="formFile">
					</div> -->

					<!-- <label for="formFile" class="form-label">Default file input example</label>
					<input class="form-control" type="file" id="formFile"> -->

					<label>Upload File PDF Materi : </label>
					<input type="file" name="file_pdf" accept=".pdf" required><br><br>

					<div class="input-container">
						<label for="videoInput">Upload File Video Materi : </label>
						<input type="file" id="videoInput" name="file_video" accept="video/*" required>
					</div><br>

					<button type="submit" class="btn btn-success btn-anim btn-sm ml-20 mt-2"><i
							class="icon-rocket"></i><span class="btn-text">SIMPAN</span></button>
				</form>
			</div>
		</div>
	</div>
</div>
<!-- /.container-fluid -->

<!-- Footer -->
<footer class="sticky-footer bg-white">
	<div class="container my-auto">
		<div class="copyright text-center my-auto">
			<!-- <span>Copyright &copy; Your Website 2020</span> -->
		</div>
	</div>
</footer>
<!-- End of Footer -->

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

<!-- Page level plugins -->
<script src="vendor/datatables/jquery.dataTables.min.js"></script>
<script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

<!-- Page level custom scripts -->
<script src="js/demo/datatables-demo.js"></script>

</body>

</html>

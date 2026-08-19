<!-- Begin Page Content -->
<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-2 text-gray-800">Ubah Materi Bakti Timah Medika</h1>

	<!-- DataTales Example -->
	<div class="card shadow mb-4">
		<div class="card-body">
			<div class="table-responsive">
				<form method="POST" action="<?= base_url('/hcd/ubah_materi_hcd2') ?>" enctype="multipart/form-data">
					<input type="hidden" name="id" value="<?= isset($materi) ? $materi->id_materi : ''; ?>">
					<div class="input-container">
						<label for="judul">Judul Materi : </label>
						<input type="text" class="form-control" placeholder="Masukkan Judul Materi" id="judul"
							name="judul" value="<?= isset($materi) ? $materi->judul : set_value('judul'); ?>"><br>
						<?php echo form_error('judul'); ?>
					</div>

					<label for="kategori_kelas">Kategori Kelas : </label><br>
					<select class="form-control" name="kategori_kelas" id="kategori_kelas" required>
						<?php foreach($kelas as $item): ?>
						<option value="<?= $item->nama_kelas ?>"
							<?= isset($materi) && $materi->kategori_kelas == $item->id_kelas ? 'selected' : ''; ?>>
							<?= $item->nama_kelas ?></option>
						<?php endforeach; ?>
					</select><br>
					<div class="input-container">
						<label for="judul">KKM Materi : </label>
						<input type="text" class="form-control" placeholder="Masukkan Nilai KKM" id="kkm"
							name="kkm" value="<?= isset($materi) ? $materi->kkm : set_value('kkm'); ?>"><br>
						<?php echo form_error('kkm'); ?>
					</div>
					<?php if(isset($materi) && $materi->file_pdf): ?>
					<p>File PDF saat ini : <a href="<?= base_url('assets/materi/pdf/' . $materi->file_pdf) ?>"
							target="_blank"><?= $materi->file_pdf ?></a></p>
					<?php endif; ?>
					<input type="file" name="file_pdf" accept=".pdf"><br><br>

					<div class="input-container">
						<?php if(isset($materi) && $materi->file_video): ?>
						<p>File Video saat ini : <a href="<?= base_url('assets/materi/Video/' . $materi->file_video) ?>"
								target="_blank"><?= $materi->file_video ?></a></p>
						<?php endif; ?>
						<input type="file" id="file_video" name="file_video" accept="video/*">
					</div><br>
					<button type="submit" class="btn btn-success btn-anim btn-sm ml-20 mt-2"><i
							class="icon-rocket"></i><span class="btn-text">SIMPAN</span></button>
			</div>
		</div>
	</div>

	<div class="card shadow mb-4">
		<div class="card-body">
			<div class="table-responsive">
				<?php if (isset($materi)): ?>
				<div class="d-flex p-2">
					<div class="col-6">
						<?php if ($materi->file_pdf): ?>
						<h5>Materi PDF:</h5>
						<div style="position: relative; width: 100%; height: 0; padding-bottom: 75%;">
							<iframe id="pdfFrame" src="<?= base_url('assets/materi/pdf/' . $materi->file_pdf) ?>"
								style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"
								frameborder="0"></iframe>
						</div>
						<?php endif; ?>
					</div>
					<div class="col-6">
						<?php if ($materi->file_video): ?>
						<h5>Materi Video:</h5>
						<video width="570px" height="430px" controls>
							<source src="<?= base_url('assets/materi/Video/' . $materi->file_video) ?>"
								type="video/mp4">
						</video>
						<?php endif; ?>
					</div>
				</div>
				<?php endif; ?>

			</div>
		</div>
	</div>
	</form>
	<!-- </div> -->
	<!-- </div> -->
	<!-- </div> -->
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
<script src="<?= base_url('vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

<!-- Core plugin JavaScript-->
<script src="<?= base_url('vendor/jquery-easing/jquery.easing.min.js') ?>"></script>

<!-- Custom scripts for all pages-->
<script src="<?= base_url('js/sb-admin-2.min.js') ?>"></script>

<!-- Page level plugins -->
<script src="<?= base_url('vendor/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('vendor/datatables/dataTables.bootstrap4.min.js') ?>"></script>

<!-- Page level custom scripts -->
<script src="<?= base_url('js/demo/datatables-demo.js') ?>"></script>

</body>

</html>

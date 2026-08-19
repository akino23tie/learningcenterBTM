<!-- Begin Page Content -->
<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-2 text-gray-800">Edit Berita Bakti Timah Medika</h1>

	<!-- DataTales Example -->
	<div class="card shadow mb-4">

		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
					<div class="form-container">
						<!-- <h1>Input Soal, Kunci Jawaban, dan Nilai</h1> -->
						<!-- form action tetap sama -->
						<?php foreach($berita as $item): ?>
						<form action="" method="post"
							enctype="multipart/form-data">
							<label for="judul_berita">Judul Berita : </label><br>
							<input type="text" class="form-control" value="<?= $item['judul_berita'] ?>"
								name="judul_berita" id="judul_berita" required><br>

							<label for="deskripsi_berita">Deskripsi Berita :</label><br>
							<input type="text" class="form-control" value="<?= $item['deskripsi_berita'] ?>"
								name="deskripsi_berita" id="deskripsi_berita" required><br>

							<label for="link_berita">Link Berita :</label><br>
							<input type="text" class="form-control" value="<?= $item['link_berita'] ?>"
								name="link_berita" id="link_berita" required><br>

							<div class="input-container">
								<label for="file_name">Upload Gambar : </label>
								<input type="file" id="file_name" name="gambar_berita" accept="image/*">
								<p>Gambar saat ini: <?= $item['gambar_berita'] ?></p>
							</div><br>

							<button type="submit" class="btn btn-success btn-anim btn-sm ml-20 mt-2"><i
									class="icon-rocket"></i><span class="btn-text">SIMPAN</span></button>
						</form>
						<?php endforeach ?>	
				</table>
			</div>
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
			<!-- <span>Copyright &copy; Your Website 2020</span> -->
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

<!-- Page level plugins -->
<script src="vendor/datatables/jquery.dataTables.min.js"></script>
<script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

<!-- Page level custom scripts -->
<script src="js/demo/datatables-demo.js"></script>

</body>

</html>

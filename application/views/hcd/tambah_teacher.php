<!-- Begin Page Content -->
<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-2 text-gray-800">Tambah Teacher Bakti Timah Medika</h1>

	<!-- DataTales Example -->
	<div class="card shadow mb-4">

		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
					<div class="form-container">
						<!-- <h1>Input Soal, Kunci Jawaban, dan Nilai</h1> -->
						<form action="<?= base_url('hcd/simpanAkunTeacher') ?>" method="post">
							<label for="namaLengkap">Nama Lengkap : </label><br>
							<input type="text" class="form-control" placeholder="Masukkan Nama Lengkap" name="namaLengkap"
								id="namaLengkap" required><br>

							<label for="emailPegawai">Email Pegawai :</label><br>
							<input type="text" class="form-control" placeholder="Masukkan Email Pegawai" name="emailPegawai"
								id="emailPegawai" required><br>

							<label for="password">Password :</label><br>
							<input type="password" class="form-control" placeholder="Masukkan Password" name="password"
								id="password" required><br>

							<label for="jenisKelamin">Jenis Kelamin : </label><br>
							<select class="form-control" name="jenisKelamin" id="jenisKelamin" required>
								<option value="Laki-laki">Laki-laki</option>
								<option value="Perempuan">Perempuan</option>
							</select><br>

							<!-- <label for="kategoriKelas">Kelas : </label><br>
							<select class="form-control" name="kategoriKelas" id="kategoriKelas" required>
								<option value="Kedisiplinan">Kedisiplinan</option>
								<option value="Kepemimpinan">Kepemimpinan</option>
								<option value="Keakhlakan">Keakhlakan</option>
							</select><br> -->

							<label for="kategoriKelas">Kelas : </label><br>
                            <select class="form-control" name="kategoriKelas" id="kategoriKelas" required>
                                <?php foreach($kelas as $item): ?>
                                    <option value="<?= $item->nama_kelas ?>"><?= $item->nama_kelas ?></option>
                                <?php endforeach; ?>
                            </select><br>

							<!-- <label for="unit">Unit : </label><br>
							<input type="text" class="form-control" placeholder="Masukkan Option C" name="unit"
								id="unit" required><br> -->

							<button type="submit" class="btn btn-success btn-anim btn-sm ml-20 mt-2"><i
									class="icon-rocket"></i><span class="btn-text">SIMPAN</button>
						</form>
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

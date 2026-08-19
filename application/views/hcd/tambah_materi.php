<!-- Begin Page Content -->
<div class="container-fluid">

	<!-- Page Heading -->
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Materi Bakti Timah Medika</h1>
	</div>

	<div class="card shadow mb-4">

		<div class="d-flex align-items-center justify-content-start p-3">
			<a href="<?= base_url('/hcd/upload_materi_hcd') ?>" class="btn btn-success">
				<span class="icon text-white-50"></span>
				<span class="text">Tambah Materi</span>
			</a>
		</div>

		<div class="row mx-3 my-3">
			<?php if (!empty($materi)): ?>
				<div class="col-12 mb-4">
					<input type="text" id="searchInput" class="form-control" placeholder="Cari judul materi..." onkeyup="searchMateri()">
				</div>
			<?php foreach ($materi as $item): ?>
				
			<?php 
				$queryForGetCountSuccesExam = $this->db->query("SELECT COUNT(*) as total FROM nilai WHERE id_materi = ? AND status = 'Lulus'", $item->id_materi);
				$result = $queryForGetCountSuccesExam->row_array(); // Mengambil satu baris hasil
				$countSuccessExam = $result['total']; // Ambil nilai total dari hasil query
				$queryForGetCountfailExam = $this->db->query("SELECT COUNT(*) as total FROM nilai WHERE id_materi = ? AND status = 'Tidak Lulus'", $item->id_materi); 
				$resultfailExam = $queryForGetCountfailExam->row_array(); // Mengambil satu baris hasil
				$countfailExam = $resultfailExam['total']; // Ambil nilai total dari hasil query
			?>
			<div class="col-xl-4 col-md-6 mb-4 materi-item">
				<div class="card border-left-success shadow h-100 py-2">
					<div class="card-header">
						<div class="col-12 d-flex justify-content-end">
							<small class="text-secondary"><?=date('d F Y', strtotime($item->tanggal_input))  ?></small>
						</div>
						<div class="d-flex flex-row">
							<div class="me-3">
								<small class="form-label text-secondary">Jumlah Kelulusan</small>
								<div>
									<h3 class="text-success fw-bold"><?php echo $countSuccessExam ?></h3>
								</div>
							</div>
							<div>
								<small class="form-label text-secondary">Jumlah Gagal</small>
								<div>
									<h3 class="text-danger fw-bold"><?php echo $countfailExam ?></h3>
								</div>
							</div>
						</div>
					</div>
					<div class="card-body">
						<div class="text-center">
							
							<div class="h5 mb-0 font-weight-bold text-success materi-judul"><?= $item->judul ?></div>
							<a href="<?= base_url('hcd/ubah_materi/' . $item->id_materi) ?>"
								class="btn btn-info btn-icon-split">
								<span class="text">Edit</span>
							</a>
							<a href="<?= base_url('hcd/hapus_materi') ?>?materi_id=<?= $item->id_materi ?>&kategori_kelas=<?= urlencode($item->kategori_kelas) ?>"
								class="btn btn-danger btn-icon-split">
								<span class="text">Delete</span>
							</a>


							<a href="<?= base_url('hcd/posttest_hcd?materi_id=' . $item->id_materi . '&kategori_kelas=' . $item->kategori_kelas) ?>"
								class="btn btn-success btn-icon-split">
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
<script>
	function searchMateri() {
		// Ambil input dari user
		var input = document.getElementById("searchInput").value.toLowerCase();
		// Ambil semua elemen yang berisi materi
		var materiItems = document.getElementsByClassName("materi-item");

		// Loop semua elemen materi
		for (var i = 0; i < materiItems.length; i++) {
			var materiJudul = materiItems[i].getElementsByClassName("materi-judul")[0];
			// Cek apakah judul materi mengandung input pencarian
			if (materiJudul.innerHTML.toLowerCase().indexOf(input) > -1) {
				materiItems[i].style.display = ""; // Tampilkan elemen jika cocok
			} else {
				materiItems[i].style.display = "none"; // Sembunyikan elemen jika tidak cocok
			}
		}
	}
</script>
</body>

</html>

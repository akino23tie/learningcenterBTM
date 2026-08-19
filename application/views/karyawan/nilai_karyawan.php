<!-- Begin Page Content -->
<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-2 text-gray-800">Nilai</h1>

	<!-- DataTables Example -->
	<div class="card shadow mb-4">

		<!-- <div class="dataTables_length ml-4 mt-2" id="datable_length" style="display: flex;">
			<div style="margin-right: 20px;">
				<label for="bulan">Bulan:</label><br>
				<select class="form-select" name="bulan" id="bulan_select" style="width: 150px;" onchange="changeDataByMonth()" required>
					<option value="" disabled selected>Pilih Bulan</option>
					<option value="January">Januari</option>
					<option value="February">Februari</option>
					<option value="March">Maret</option>
					<option value="April">April</option>
					<option value="May">Mei</option>
					<option value="June">Juni</option>
					<option value="July">Juli</option>
					<option value="August">Agustus</option>
					<option value="September">September</option>
					<option value="October">Oktober</option>
					<option value="November">November</option>
					<option value="December">Desember</option>
				</select>
			</div>
			<div style="margin-right: 20px;">
				<label for="kelas">Kelas:</label><br>
				<select class="form-control" name="kelas" id="kelas_select" style="width: 150px;" onchange="changeDataByClass()" required>
					<?php $no = 1; foreach($nilai as $n): ?>
					<option value="<?= $n['kategori_kelas']; ?>"><?= $n['kategori_kelas']; ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		</div> -->

		<div class="card-body">
			<div class="table-responsive">
				<table id="example" class="table table-striped" style="width:100%">
					<thead>
						<tr>
							<th style="text-align: center;">No.</th>
							<th style="text-align: center;">Kelas</th>
							<th style="text-align: center;">Materi</th>
							<th style="text-align: center;">Tanggal</th>
							<th style="text-align: center;">Nilai</th>
							<th style="text-align: center;">Status</th>
						</tr>
					</thead>
					<tbody>
						<?php $no = 1; foreach($nilai as $n): ?>
						<tr>
							<td style="text-align: center;"><?= $no++; ?></td>
							<td style="text-align: center;"><?= $n['kategori_kelas']; ?></td>
							<td style="text-align: center;"><?= $n['judul']; ?></td>
							<td style="text-align: center;"><?= date('d F Y', strtotime($n['tgl_input'])); ?></td>
							<td style="text-align: center;"><?= $n['nilai']; ?></td>
							<td style="text-align: center;"><?= $n['status']; ?></td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-xl-12 col-lg-7">
			<div class="card shadow mb-4">
				<!-- Card Header - Dropdown -->
				<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
					<h6 class="m-0 font-weight-bold text-primary">Grafik Pencapaian</h6>
					<div class="dropdown no-arrow">
						<a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown"
							aria-haspopup="true" aria-expanded="false">
							<i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
						</a>
					</div>
				</div>
				<!-- Card Body -->
				<div class="card-body">
					<div>
						<canvas id="myChart"></canvas>
					</div>
				</div>
			</div>
		</div>
	</div>

</div>
<!-- /.container-fluid -->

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

<!-- Page level plugins -->
<script src="vendor/datatables/jquery.dataTables.min.js"></script>
<script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

<!-- Page level custom scripts -->
<script src="js/demo/datatables-demo.js"></script>
<script>
	$(document).ready(function() {
            var table = $('#example').DataTable();

            window.changeDataByMonth = function() {
                var selectedMonth = $('#bulan_select').val();
                
                // Menentukan bulan untuk filter
                if (selectedMonth) {
                    table.columns(3).search(selectedMonth).draw(); // Kolom tanggal diindeks dengan 3
                } else {
                    table.columns(3).search('').draw(); // Hapus filter jika tidak ada bulan yang dipilih
                }
            };
			window.changeDataByClass = function() {
				var selectedClass = $('#kelas_select').val();
				if(selectedClass) {
					table.columns(2).search(selectedClass).draw();
				} else {
					table.columns(2).search('').draw();
				}
			}
			const ctx = document.getElementById('myChart');
			new Chart(ctx, {
				type: 'bar',
				data: {
				labels: [<?php foreach($dataKelas as $dataKelas){?>'<?php echo $dataKelas['nama_kelas'];?>',<?php }?>],
				datasets: [{
					label: '# of Votes',
					data: [<?php foreach($dataNilaiRataRataKelas as $item){?>'<?php echo $item['rata_rata_nilai'];?>',<?php }?>],
					borderWidth: 1
				}]
				},
				options: {
				scales: {
					y: {
					beginAtZero: true
					}
				}
				}
			});
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>

</html>

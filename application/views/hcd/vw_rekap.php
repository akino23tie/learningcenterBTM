<!-- Begin Page Content -->
<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-2 text-gray-800">Rekap Laporan Selesai</h1>

	<!-- DataTables Example -->
	<div class="card shadow mb-4">

		<!-- <div class="dataTables_length ml-2 mt-2" id="datable_length" style="display: flex;">
			<div style="margin-right: 20px;">
				<label for="kelas" class="mt-2 ml-2">Kelas:</label><br>
				<select class="form-control" name="kelas" id="kelas_select" style="width: 150px;" onchange="changeDataByClass()" required>
					<?php foreach ($nilai as $row): ?>
						<option value="<?= $row['kategori_kelas']; ?>"><?= $row['kategori_kelas']; ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		</div> -->

		<div class="card-body">
			<div class="table-responsive">
				<table id="example" class="table table-striped" style="width:100%">
					<thead>
						<tr>
							<th style="text-align: center;">No</th>
							<th style="text-align: center;">Nama Pegawai</th>
							<th style="text-align: center;">Kelas</th>
							<th style="text-align: center;">Materi</th>
							<th style="text-align: center;">Nilai Post-Test</th>
							<th style="text-align: center;">Tanggal</th>
						</tr>
					</thead>
					<tbody>
						<?php $no = 1; ?>
						<?php foreach ($nilai as $row): ?>
						<tr>
							<td style="text-align: center;"><?= $no++; ?></td>
							<td style="text-align: center;"><?= $row['nama_pegawai']; ?></td>
							<td style="text-align: center;"><?= $row['kategori_kelas']; ?></td>
							<td style="text-align: center;"><?= $row['judul']; ?></td>
							<td style="text-align: center;"><?= $row['nilai']; ?></td>
							<td style="text-align: center;"><?= date('d M Y', strtotime($row['tgl_input'])); ?></td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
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
		new DataTable('#example');
		var table = $('#example').DataTable();
		console.log(table);
		window.changeDataByClass= function() {
				
		}
            
    });
	function changeDataByClass() {
		var table = $('#example').DataTable();	
		var selectedClass = $('#kelas_select').val();
		if(selectedClass) {
					table.columns(2).search(selectedClass).draw();
				} else {
					table.columns(2).search('').draw();
				}

	}
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>

</html>
<!-- Begin Page Content -->
<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-2 text-gray-800">Rekap Laporan Selesai</h1>

	<!-- DataTales Example -->
	<div class="card shadow mb-4">

		<!-- <div class="dataTables_length ml-2 mt-2" id="datable_length" style="display: flex;">
			<div style="margin-right: 20px;">
				<label for="kelas" class="mt-2 ml-2"> Kelas : </label><br>
				<select class="form-control text-center ml-2" name="kelas" id="kelas" style="width: 160px;" required>
					<option value="Kedisiplinan">Kedisiplinan</option>
					<option value="Kepemimpinan">Kepemimpinan</option>
					<option value="Keakhlakan">Keakhlakan</option>
				</select>
			</div>
			<div>
				<label for="status" class="mt-2 ml-2"> Status : </label><br>
				<select class="form-control text-center" name="status" id="status" style="width: 195px;" required>
					<option value="Sudah Selesai">Sudah Selesai</option>
					<option value="Sedang Berjalan">Sedang Berjalan</option>
					<option value="Belum Dilaksanakan">Belum Dilaksanakan</option>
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
							<!-- <th style="text-align: center;">Status</th> -->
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
							<!-- <td style="display: flex; align-items: center; justify-content: center;">
								<select class="form-control text-center" name="status" id="status" style="width: 195px;" required>
									<option value="Sudah Selesai">Sudah Selesai</option>
									<option value="Sedang Berjalan">Sedang Berjalan</option>
									<option value="Belum Dilaksanakan">Belum Dilaksanakan</option>
								</select>
								<a href="#" class="btn btn-warning btn-circle ml-2" style="margin-left: 10px;">
									<i class="fa fa-bell"></i>
								</a>
							</td> -->
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>

</div>
 <!-- jQuery -->
 <script src="https://code.jquery.com/jquery-3.7.1.js"></script>

<!-- Bootstrap Bundle with Popper -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/2.1.3/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.1.3/js/dataTables.bootstrap5.js"></script>

<!-- Initialize DataTable -->
<script>
	$(document).ready(function() {
		$('#example').DataTable();
	});
</script>
</body>
</html>
<!-- /.container-fluid -->

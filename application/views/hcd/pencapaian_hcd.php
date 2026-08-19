<!-- Begin Page Content -->
<div class="container-fluid">

	<!-- Page Heading -->
	<h1 class="h3 mb-2 text-gray-800">Nilai</h1>

	<!-- DataTables Example -->
	<div class="card shadow mb-4">

		<!-- <div class="dataTables_length ml-4 mt-2" id="datable_length" style="display: flex;">
			<div style="margin-right: 20px;">
				<label for="bulan">Bulan:</label><br>
				<select class="form-control" name="bulan" id="bulan_select" style="width: 150px;" required>
					<option value="Januari">Januari</option>
					<option value="Februari">Februari</option>
					<option value="Maret">Maret</option>
					<option value="April">April</option>
					<option value="Mei">Mei</option>
					<option value="Juni">Juni</option>
					<option value="Juli">Juli</option>
					<option value="Agustus">Agustus</option>
					<option value="September">September</option>
					<option value="Oktober">Oktober</option>
					<option value="November">November</option>
					<option value="Desember">Desember</option>
				</select>
			</div>
			<div style="margin-right: 20px;">
				<label for="kelas">Kelas:</label><br>
				<select class="form-control" name="kelas" id="kelas_select" style="width: 150px;" required>
					<option value="Kedisiplinan">Kedisiplinan</option>
					<option value="Kepemimpinan">Kepemimpinan</option>
					<option value="Keakhlakan">Akhlak</option>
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
							<th style="text-align: center;">Nilai Rata-rata</th>
						</tr>
					</thead>
					<tbody>
						<?php $no = 1; ?>
						<?php foreach ($dataKelas as $row): ?>
						<tr>
							<td style=""> <?= $no++; ?></td>
							<td style=""><?php echo $row['nama_kelas']; ?></td>
							<td style="">
								<?php foreach ($dataMateri as $materi): ?>
									<?php if ($materi['kategori_kelas'] == $row['nama_kelas']): ?>
										<ul>
											<li><?php echo $materi['judul']; ?></li>
										</ul>
									<?php endif; ?>
								<?php endforeach; ?>
							</td>
							<td style="">
								<?php foreach ($dataMateri as $materi): ?>
									<?php if ($materi['kategori_kelas'] == $row['nama_kelas']): ?>
										<ul>
											<li><?=$materi['tanggal_input']  ?></li>
										</ul>
									<?php endif; ?>
								<?php endforeach; ?>
							</td>
							<td style="">
								<?php foreach ($dataMateri as $materi): ?>
									<?php if ($materi['kategori_kelas'] == $row['nama_kelas']): ?>
										<?php $total = 0; ?>
										<?php $index = 0; ?>
										<?php foreach ($dataNilai as $nilai): ?>
											<?php if ($materi['id_materi'] == $nilai['id_materi']): ?>
												<?php $total += $nilai['nilai']; ?>
												<?php $index++; ?>

											<?php endif; ?>
										<?php endforeach; ?>
										<?php if ($index != 0): ?>
											<?php $avg = $total / $index; ?>
											<ul>
												<li><?= $avg; ?></li>
											</ul>
										<?php endif; ?>
									<?php endif; ?>
								<?php endforeach; ?>
							</td>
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
					<div>
						<h3>
							Grafik Pencapaian Per Materi
							<small class="text-body-secondary">Tampillan hasil dari setiap kategori materi</small>
						</h3>
					</div>
					<div class="dropdown no-arrow">
						<a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown"
							aria-haspopup="true" aria-expanded="false">
							<i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
						</a>
					</div>
				</div>
				<!-- Card Body -->
				<div class="card-body">
					<!-- <div>
						<canvas id="myChart"></canvas>
					</div> -->
					<?php foreach($dataMateri as $itemMateri): ?>
					<div class="my-5">
						<h5 class="mb-3"><?php echo $itemMateri['judul']; ?></h5>
						<div class="d-flex justify-content-around">
							<div class="col-3">
								<canvas id="myChart-<?php echo $itemMateri['id_materi']; ?>"></canvas>
								<div id="body-<?php echo $itemMateri['id_materi']; ?>" style="position:absolute, widht: 100px; height:100px, border:1px solid black">
								</div>
							</div>
							<div class="ms-3">
								<h6>Perbandingan lulus dan tidak lulus</h6>
								<?php
									// Query untuk menghitung jumlah yang lulus
									$queryJumlahLulus = $this->db->query("SELECT COUNT(*) AS jumlah FROM nilai WHERE status = 'Lulus' AND id_materi = ?;", array($itemMateri['id_materi']));
									$resultJumlahLulus = $queryJumlahLulus->row_array(); // Mengambil satu row sebagai array
									
									// Query untuk menghitung jumlah yang tidak lulus
									$queryJumlahTidakLulus = $this->db->query("SELECT COUNT(*) AS jumlah FROM nilai WHERE status = 'Tidak Lulus' AND id_materi = ?;", array($itemMateri['id_materi']));
									$resultJumlahTidakLulus = $queryJumlahTidakLulus->row_array(); // Mengambil satu row sebagai array
								?>

								<?php if($resultJumlahLulus != null && $resultJumlahTidakLulus != null):?>
								<div id="jmlhLulus-<?php echo $itemMateri['id_materi']; ?>">
									Lulus : <span class="badge text-bg-success"><?php echo $resultJumlahLulus['jumlah']?> orang</span>
								</div>
								<div id="jmlhTidakLulus-<?php echo $itemMateri['id_materi']; ?>">
									Tidak Lulus : <span class="badge text-bg-danger"><?php echo $resultJumlahTidakLulus['jumlah']?> orang</span>
								</div>
								<?php endif; ?>
							</div>

						</div>
					</div>
					<?php endforeach;?>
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
</script>>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  $(document).ready(function() {
    <?php foreach($dataMateri as $index => $itemMateri): ?>
		<?php 
      // Query untuk mendapatkan data chart
      $queryDataChart = $this->db->query("
        SELECT n.id_materi, n.nilai, GROUP_CONCAT(p.nama ORDER BY p.nama SEPARATOR ', ') AS siswa
        FROM nilai n
        JOIN pegawai p ON n.id_pegawai = p.id_pegawai
        WHERE n.id_materi = " . $itemMateri['id_materi'] . "
        GROUP BY n.id_materi, n.nilai
        ORDER BY n.id_materi, n.nilai
      ");
      $dataToArray = $queryDataChart->result_array();
    ?>
	<?php if($dataToArray != null):?>
	const labels<?php echo $index; ?> = [<?php foreach($dataToArray as $item) { echo '"' . $item['nilai'] . '",'; } ?>];
	const data<?php echo $index; ?> = [<?php foreach($dataToArray as $item) { echo '"' . $item['nilai'] . '",'; } ?>];
	const backgroundColors<?php echo $index; ?> = ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#F7464A', '#8E5EA2'];
    const ctx<?php echo $index; ?> = document.getElementById('myChart-<?php echo $itemMateri['id_materi']; ?>');
    new Chart(ctx<?php echo $index; ?>, {
        type: 'doughnut',
        data: {
			labels: labels<?php echo $index; ?>, // Pengelompokan nilai
            datasets: [{
                label: '# Nilai Rata-rata',
				data: data<?php echo $index; ?>, // Jumlah siswa per nilai
                borderWidth: 1,
                backgroundColor: backgroundColors<?php echo $index; ?>, // Warna pada chart
            }]
        },
        options: {
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            // Menampilkan nama siswa di tooltip
							const nilai = tooltipItem.label;
                                    let siswa = [];
                                    <?php foreach($dataToArray as $item) { ?>
                                      if (nilai === '<?php echo $item['nilai']; ?>') {
                                          siswa = '<?php echo $item['siswa']; ?>'.split(', ');
                                      }
                                    <?php } ?>
                                    return 'Nilai ' + nilai + ': ' + siswa.join(', ');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
	<?php else: ?>
		const ctx<?php echo $index; ?> = document.getElementById('myChart-<?php echo $itemMateri['id_materi']; ?>');
		new Chart(ctx<?php echo $index; ?>, {
			type: 'doughnut',
			data: {
				labels: ['Tidak Ada pencapaian'], // Pengelompokan nilai
				datasets: [{
					label: '# Tidak Ada pencapaian',
					data: [0], // Jumlah siswa per nilai
					borderWidth: 1,
					backgroundColor: ['#FF6384'], // Warna pada chart
				}]
			},
			options: {
				plugins: {
					tooltip: {
						callbacks: {
							
						}
					}
				},
				scales: {
					y: {
						beginAtZero: true
					}
				}
			}
		});
	<?php endif ?>
    <?php endforeach; ?>
  });
</script>
</body>

</html>

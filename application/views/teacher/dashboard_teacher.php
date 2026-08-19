<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Charts</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>
<body>
<!-- Begin Page Content -->
<div class="container-fluid">

	<!-- Page Heading -->
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Selamat Datang Teacher!</h1>
		<!-- <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
				class="fas fa-download fa-sm text-white-50"></i> Generate Report</a> -->
	</div>

	<!-- Content Row -->

	<div class="d-sm-flex  mb-4">
            <div class="card me-3 my-2">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <img src="<?= base_url('/assets/Icon/book.svg') ?>" alt="Book Icon" class="me-3" style="width:30px">
                        <div>
                            <p class="fw-bold text-success mb-0 fs-5">Jumlah Materi</p>
                            <small class="fw-bold text-primary"><?php echo $jumlahMateri['jumlah_materi']; ?></small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card me-3 my-2">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <img src="<?= base_url('/assets/Icon/people.svg') ?>" alt="People Icon" class="me-3" style="width:30px">
                        <div>
                            <p class="fw-bold text-success mb-0 fs-5">Jumlah kelulusan</p>
                            <small class="fw-bold text-primary"><?php echo $jumlahLulus['jumlah_lulus']; ?></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

	<div class="row">

		<!-- Area Chart -->
		<div class="card shadow mb-4">
			<div class="card-header py-3">
				<h6 class="m-0 font-weight-bold text-primary">Grafik Penilaian</h6>
			</div>
			<div class="card-body">
				<div class="col-12">
					<canvas id="myChart"></canvas>
				</div>
				<hr>
				Styling for the bar chart can be found in the
				<code>/js/demo/chart-bar-demo.js</code> file.
			</div>
		</div>

		<div class="col-xl-6 col-lg-6">
			<div class="card shadow mb-4">
				<!-- Card Header - Dropdown -->
				<!-- <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
					<h6 class="m-0 font-weight-bold text-primary">Informasi Berita</h6>
					<div class="dropdown no-arrow"></div>
					<div class="text-center">
						<a class="small" href="<?= base_url('Karyawan/berita_k'); ?>">Lihat Semua (5)</a>
					</div>
				</div> -->
				<!-- Card Container -->
				<!-- <div class="row">
					
					<div class="col-xl-6 col-md-6 mb-2">
						<div class="card-body p-2">
							<div class="row no-gutters align-items-center text-center">
								<div class="col">
									<a href="<?=base_url('/materi/materi_disiplin')?>">
										<img class="img-fluid mt-3 mb-2" style="width: 80%;"
											src="<?= base_url('assets/images/kepemimpinan.png') ?>">
									</a>
									<p>This card uses Bootstrap's default</p>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-6 col-md-6 mb-2">
						<div class="card-body p-2">
							<div class="row no-gutters align-items-center text-center">
								<div class="col">
									
									<a href="<?=base_url('/materi/materi_disiplin')?>">
										<img class="img-fluid mt-3 mb-2" style="width: 80%;"
											src="<?= base_url('assets/images/akhlak2.png') ?>">
									</a>
									<p>This card uses Bootstrap's default</p>
								</div>
							</div>
						</div>
					</div>
				</div> -->
			</div>
		</div>
	</div>
</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

</div>
<!-- End of Content Wrapper -->

</div>
<!-- End of Page Wrapper -->

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>
    <script src="js/demo/chart-bar-demo.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

	<script>
	const ctxi = document.getElementById('myChart');

	new Chart(ctxi, {
		type: 'bar',
        data: {
            labels: [<?php echo implode(',', array_map(function($item) { return "'" . addslashes($item['label']) . "'"; }, $karyawan)); ?>],
            datasets: [{
                label: '# rata-rata pencapaian',
                data: [<?php echo implode(',', array_map(function($item) { return (int)$item['data']; }, $karyawan)); ?>],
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
	</script>
</body>

</html>

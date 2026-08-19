<!DOCTYPE html>
<html lang="en">

<head>

	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="">
	<meta name="author" content="">

	<title>learning center</title>

	<!-- Custom fonts for this template -->
	<link href="<?= base_url('') ?>assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
	<link
		href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
		rel="stylesheet">

	<!-- Custom styles for this template -->
	<link href="<?= base_url('') ?>assets/css/sb-admin-2.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdn.datatables.net/2.1.3/css/dataTables.bootstrap5.css" rel="stylesheet">
	<!-- Custom styles for this page -->
	<link href="<?= base_url('') ?>assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
	<!-- Menyertakan jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>

    <!-- Menyertakan Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <!-- Menyertakan DataTables JS -->
    <script src="https://cdn.datatables.net/2.1.3/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.1.3/js/dataTables.bootstrap5.js"></script>

</head>

<body id="page-top">

	<!-- Page Wrapper -->
	<div id="wrapper">

		<!-- Sidebar -->
		<ul class="navbar-nav bg-gradient-success sidebar sidebar-dark accordion" id="accordionSidebar">

			<!-- Sidebar - Brand -->
			<!-- <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html"> -->
			<div class="sidebar-brand-icon ">
				<img style="width :250px;" src="<?= base_url('') ?>assets/images/logorsbt.png">
			</div>
			<!-- <div class="sidebar-brand-text mx-1">Learning Center</div> -->
			</a>

			<!-- Divider -->
			<hr class="sidebar-divider my-0">

			<!-- Nav Item - Dashboard -->
			<li class="nav-item active">
				<a class="nav-link" href="<?= base_url('Hcd/kelas_materi') ?>">
					<i class="fas fa-fw fa-th-list" style="font-size:20px"></i>
					<span>Kelas</span></a>
			</li>

			<li class="nav-item active">
				<a class="nav-link" href="<?= base_url('Hcd/berita_hcd') ?>">
					<i class="fas fa-fw fas fa-newspaper" style="font-size:20px"></i>
					<span>Berita</span></a>
			</li>

            <li class="nav-item active">
				<a class="nav-link" href="<?= base_url('Hcd/rekap_hcd') ?>">
					<i class="fas fa-fw fa-table" style="font-size:20px"></i>
					<span>Rekap Laporan</span></a>
			</li>

			<li class="nav-item active">
				<a class="nav-link" href="<?= base_url('hcd/pencapaian_hcd') ?>">
					<i class="fas fa-fw fa fa-tasks" style="font-size:20px"></i>
					<span>Rekap Pencapaian</span></a>
			</li>

			<li class="nav-item">
				<a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
					aria-expanded="true" aria-controls="collapseTwo">
					<i class="fa fa-users" style="font-size:20px"></i>
					<span>Pendaftaran Akun</span>
				</a>
				<div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
					<div class="bg-white py-2 collapse-inner rounded">
						<a class="collapse-item" href="<?= base_url('Hcd/daftar_akun') ?>">Direksi & Karyawan</a>
						<a class="collapse-item" href="<?= base_url('Hcd/daftar_teacher') ?>">Teacher</a>
					</div>
				</div>
			</li>

			<li class="nav-item active">
				<a class="nav-link" href="<?= site_url('Auth/logout') ?>">
					<i class="fas fa-sign-out-alt" style="font-size:20px"></i>
					<span>Logout</span></a>
			</li>
		</ul>
		<!-- End of Sidebar -->

		<!-- Content Wrapper -->
		<div id="content-wrapper" class="d-flex flex-column">

			<!-- Main Content -->
			<div id="content">

				<!-- Topbar -->
				<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

					<!-- Sidebar Toggle (Topbar) -->
					<form class="form-inline">
						<button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
							<i class="fa fa-bars"></i>
						</button>
					</form>

					<!-- Topbar Search -->
					<form
						class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
						<div class="input-group">
							<input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
								aria-label="Search" aria-describedby="basic-addon2">
							<div class="input-group-append">
								<button class="btn btn-success" type="button">
									<i class="fas fa-search fa-sm"></i>
								</button>
							</div>
						</div>
					</form>

					<!-- Topbar Navbar -->
					<ul class="navbar-nav ml-auto">
						<li class="nav-item no-arrow">
							<a class="nav-link" href="<?= base_url('profil/profil_hcd') ?>" id="userDropdown"
								role="button" aria-haspopup="true" aria-expanded="false">
								<span class="mr-2 d-none d-lg-inline text-gray-600 big">
									<?php 
									$namauser = $this->session->userdata('nama_user');
									echo htmlspecialchars($namauser, ENT_QUOTES, 'UTF-8'); 
									?>
								</span>
								<?php
								$foto = isset($pegawai['foto']) ? $pegawai['foto'] : 'profil.png';
								?>
								<img class="img-profile rounded-circle"
									src="<?php echo base_url('assets/images/profil/' . $pegawai['foto']); ?>"  alt="Gambar Profil">
							</a>
						</li>
					</ul>
				</nav>
				<!-- End of Topbar -->

				<!-- Bootstrap core JavaScript -->
				<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
				<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

				<!-- Core plugin JavaScript -->
				<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>

				<!-- Custom scripts for all pages -->
				<script src="<?= base_url('') ?>assets/js/sb-admin-2.min.js"></script>

				<!-- Page level plugins -->
				<script src="<?= base_url('') ?>assets/vendor/chart.js/Chart.min.js"></script>

				<!-- Page level custom scripts -->
				<script src="<?= base_url('') ?>assets/js/demo/chart-area-demo.js"></script>
				<script src="<?= base_url('') ?>assets/js/demo/chart-pie-demo.js"></script>

				<script>
					$(document).ready(function () {
						$('.nav-link.collapsed').click(function () {
							var target = $(this).data('target');
							$(target).collapse('toggle');
						});
					});

				</script>

</body>

</html>

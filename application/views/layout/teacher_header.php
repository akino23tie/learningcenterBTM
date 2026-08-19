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
			<!-- Nav Item - Tables -->
			<li class="nav-item active">
				<a class="nav-link" href="<?= base_url('Teacher/dashboard_t') ?>">
					<i class="fas fa-fw fa fa-home" style="font-size:20px"></i>
					<span>Dashboard</span></a>
			</li>

			<li class="nav-item active">
				<a class="nav-link" href="<?= base_url('Teacher/tambah_materi_t') ?>">
					<i class="fa fa-tasks" style="font-size:20px"></i>
					<span>Materi & Post-test</span></a>
			</li>

			<!-- <li class="nav-item">
				<a class="nav-link collapsed" href="<?= base_url('Teacher/tambah_materi_t') ?>" data-toggle="collapse" data-target="#collapseTwo"
					aria-expanded="true" aria-controls="collapseTwo">
					<i class="fa fa-tasks" style="font-size:20px"></i>
					<span>Materi & Post-test</span>
				</a>
				<div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
					<div class="bg-white py-2 collapse-inner rounded">
						<a class="collapse-item" href="<?= base_url('Teacher/tambah_materi_t') ?>">Materi & Post-test</a>
						
					</div>
				</div>
			</li> -->

			<li class="nav-item active">
				<a class="nav-link" href="<?= base_url('Teacher/berita_t') ?>">
					<i class="fas fa-fw fas fa-newspaper" style="font-size:20px"></i>
					<span>Berita</span></a>
			</li>

			<li class="nav-item active">
				<a class="nav-link" href="<?= base_url('Teacher/pencapaian_t') ?>">
					<i class="fa fa-star" style="font-size:20px"></i>
					<span>Pencapaian Nilai</span></a>
			</li>

			<li class="nav-item active">
				<a class="nav-link" href="<?= site_url('Auth/logout') ?>">
					<i class="fas fa-sign-out-alt" style="font-size:20px"></i>
					<span>Logout</span></a>
			</li>

		</ul>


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
								<button class="btn btn-primary" type="button">
									<i class="fas fa-search fa-sm"></i>
								</button>
							</div>
						</div>
					</form>

					<!-- Topbar Navbar -->
					<ul class="navbar-nav ml-auto">

						<!-- Nav Item - Search Dropdown (Visible Only XS) -->
						<li class="nav-item dropdown no-arrow d-sm-none">
							<a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
								data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								<i class="fas fa-search fa-fw"></i>
							</a>
							<!-- Dropdown - Messages -->
							<div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
								aria-labelledby="searchDropdown">
								<form class="form-inline mr-auto w-100 navbar-search">
									<div class="input-group">
										<input type="text" class="form-control bg-light border-0 small"
											placeholder="Search for..." aria-label="Search"
											aria-describedby="basic-addon2">
										<div class="input-group-append">
											<button class="btn btn-primary" type="button">
												<i class="fas fa-search fa-sm"></i>
											</button>
										</div>
									</div>
								</form>
							</div>
						</li>


						<div class="topbar-divider d-none d-sm-block"></div>

						<!-- Nav Item - User Information -->
						<li class="nav-item no-arrow">
							<a class="nav-link" href="<?= base_url('profil/profil_teacher') ?>" id="userDropdown"
								role="button" aria-haspopup="true" aria-expanded="false">
								<span class="mr-2 d-none d-lg-inline text-gray-600 big">
									<?php 
									// Ambil nama pengguna dari session
									$namauser = $this->session->userdata('nama_user');
									echo htmlspecialchars($namauser, ENT_QUOTES, 'UTF-8'); // Gunakan htmlspecialchars untuk mencegah XSS
									?>
								</span>
								<?php
								// Ambil nama file gambar dari data pegawai
								$foto = isset($pegawai['foto']) ? $pegawai['foto'] : 'profil.png';
								?>
								
							</a>
						</li>

					</ul>

				</nav>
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
				<!-- End of Topbar -->

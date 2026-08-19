<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Pendaftaran Akun Bakti Timah Medika</h1>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">

        <div class="dataTables_length ml-2 mt-2" id="datable_length" style="display: flex;">
            <a href="<?=base_url('/hcd/tambah_akun')?>" class="btn btn-success mt-2 ml-2">
                <span class="icon text-white-50"></span>
                <span class="text">Tambah Akun</span>
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th style="text-align: center;">No.</th>
                            <th style="text-align: center;">Nama Pegawai</th>
                            <th style="text-align: center;">Email</th>
                            <th style="text-align: center;">Jenis Kelamin</th>
                            <th style="text-align: center;">No. Telepon</th>
                            <th style="text-align: center;">Posisi</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($pegawai as $item): ?>
                        <tr>
                            <td style="text-align: center;"><?= $no++; ?></td>
                            <td style="text-align: center;"><?= $item['nama']; ?></td>
                            <td style="text-align: center;"><?= $item['email']; ?></td>
                            <td style="text-align: center;"><?= $item['jenis_kelamin']; ?></td>
                            <td style="text-align: center;"><?= $item['no_telp']; ?></td>
                            <td style="text-align: center;"><?= $item['role']; ?></td>
                            <td style="text-align: center;">
							<a href="<?= base_url('hcd/deleteAkun/' . $item['id_pegawai']) ?>"
									class="btn btn-danger btn-circle"><i class="fas fa-trash"></i></a>

								<a href="<?= base_url('hcd/editAkun/' . $item['id_pegawai']) ?>"
									class="btn btn-warning btn-circle">
									<i class="fas fa fa-edit"></i>
								</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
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

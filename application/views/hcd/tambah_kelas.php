<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta tags, title, and other head content -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
</head>
<body>
    <!-- Begin Page Content -->
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-2 text-gray-800">Tambah Kelas Bakti Timah Medika</h1>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">

            <div class="card-body">
                <div class="table-responsive">
                    <div class="form-container">
                    <?php if($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger">
                            <?php echo $this->session->flashdata('error'); ?>
                        </div>
                    <?php endif; ?>

                        <form id="kelasForm" action="<?= base_url('/hcd/tambah_kelas2') ?>" method="post" enctype="multipart/form-data">
                            <label for="nama_kelas">Nama Kelas : </label><br>
                            <input type="text" class="form-control" placeholder="Masukkan Nama Kelas" name="nama_kelas" id="nama_kelas" required><br>

                            <label for="deskripsi">Deskripsi Kelas :</label><br>
                            <input type="text" class="form-control" placeholder="Masukkan Deskripsi Kelas" name="deskripsi" id="deskripsi" required><br>

                            <div class="input-container">
                                <label for="file_name">Upload Gambar Kelas : </label>
                                <input type="file" id="file_name" name="gambar" accept="image/*" required>
                            </div><br>

                            <button type="submit" class="btn btn-success btn-anim btn-sm ml-20 mt-2"><i class="icon-rocket"></i><span class="btn-text">SIMPAN</span></button>
                        </form>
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
                <!-- <span>Copyright &copy; Your Website 2020</span> -->
            </div>
        </div>
    </footer>
    <!-- End of Footer -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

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

    <!-- SweetAlert2 script -->
    <script>
        document.getElementById('kelasForm').addEventListener('submit', function(e) {
            e.preventDefault(); // Mencegah pengiriman form default

            Swal.fire({
                title: 'Konfirmasi',
                text: 'Apakah Anda yakin ingin menyimpan data ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, simpan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Kirim form jika user mengkonfirmasi
                    this.submit();
                }
            });
        });
    </script>
</body>
</html>

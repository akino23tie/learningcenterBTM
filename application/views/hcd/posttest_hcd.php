<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Soal</h1>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <form id="dynamicForm" action="<?= base_url('hcd/simpan_soal') ?>" method="post">
                        <div id="elementBodySoal">
                            <div class="form-container" style="padding-bottom: 5px; margin-bottom: 5px;">
                                <div class="d-lg-flex">
                                    <div class="col-lg-6">
                                        <label for="soal" class="fw-bold">Soal:</label><br>
                                        <input type="text" class="form-control inputSoal" placeholder="Masukkan Soal" name="soal" required><br>
                                        <input type="hidden" class="form-control inputSoal" name="id_materi" value="<?= $id_materi ?>" required><br>
                                        <input type="hidden" class="form-control inputSoal" name="kategori_kelas" value="<?= $kategori_kelas ?>" required><br>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="option_a">Option A:</label><br>
                                        <input type="text" class="form-control" placeholder="Masukkan Option A" name="option_a" required><br>

                                        <label for="option_b">Option B:</label><br>
                                        <input type="text" class="form-control" placeholder="Masukkan Option B" name="option_b" required><br>

                                        <label for="option_c">Option C:</label><br>
                                        <input type="text" class="form-control" placeholder="Masukkan Option C" name="option_c" required><br>

                                        <label for="option_d">Option D:</label><br>
                                        <input type="text" class="form-control" placeholder="Masukkan Option D" name="option_d" required><br>

                                        <label for="kuncijawab">Kunci Jawaban:</label><br>
                                        <select class="form-control" name="kuncijawab" required>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                        </select><br>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success btn-anim btn-sm ml-20 mt-2 w-100">
                            <i class="icon-rocket"></i><span class="btn-text">Simpan</span>
                        </button>
                    </form>

                    <?php if (!empty($data_soal)): ?>
                    <?php $i = 1; ?>
                    <?php foreach ($data_soal as $item): ?>
                    <div class="p-2"> <!-- Mengurangi padding di sini -->
                        <div class="d-flex justify-content-between">
                            <h5></h5>
                            <div class="px-3">
                                <!-- <button type="button" data-toggle="modal" data-target="#editSoalModal" class="btn btn-info" >Edit</button>
                                  -->
                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                    data-target="#modalEdit"
                                    onclick="editSoal('<?= $item->id_posttest ?>', '<?= $item->soal ?>', '<?= $item->option_a ?>', 
                                    '<?= $item->option_b ?>', '<?= $item->option_c ?>', '<?= $item->option_d ?>', '<?= $item->kuncijawab ?>', '<?= $item->materi_id ?>')">Edit</button>
                                <a href="<?= base_url('hcd/hapus_soal/' . $item->id_posttest) . '?materi_id=' . $id_materi . '&kategori_kelas=' . $kategori_kelas ?>"
                                    class="btn btn-danger">
                                    <span class="text">Delete</span>
                                </a>
                            </div>
                        </div>
                        <p><strong><?= $i ?>. <?= $item->soal ?></strong></p>
                        <div>
                            <p>A. <?= $item->option_a ?></p>
                            <p>B. <?= $item->option_b ?></p>
                            <p>C. <?= $item->option_c ?></p>
                            <p>D. <?= $item->option_d ?></p>
                        </div>
                        <div>
                            <p><strong>Kunci jawaban</strong>: <?= $item->kuncijawab ?></p>
                        </div>
                    </div>
                    <?php $i++; ?>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <div class="col-9 mt-2">
                        <div class="alert alert-info" role="alert">
                            Tidak ada soal yang ditemukan.
                        </div>
                    </div>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->


<!-- Modal Edit soal -->
<div class="modal fade" id="modalEdit" tabindex="-1" role="dialog" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditLabel">Edit Soal</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('hcd/update_soal') ?>" method="post">
                <div class="modal-body">

                    <input type="hidden" id="editIdPosttest" name="id_posttest">
                    <div class="form-group">
                        <label for="editSoal">Soal</label>
                        <input type="text" class="form-control" id="editSoal" name="soal" required>
                        <input type="hidden" class="form-control" id="materi_id" name="materi_id" required>
                    </div>
                    <div class="form-group">
                        <label for="editOptionA">Option A</label>
                        <input type="text" class="form-control" id="editOptionA" name="option_a" required>
                    </div>
                    <div class="form-group">
                        <label for="editOptionB">Option B</label>
                        <input type="text" class="form-control" id="editOptionB" name="option_b" required>
                    </div>
                    <div class="form-group">
                        <label for="editOptionC">Option C</label>
                        <input type="text" class="form-control" id="editOptionC" name="option_c" required>
                    </div>
                    <div class="form-group">
                        <label for="editOptionD">Option D</label>
                        <input type="text" class="form-control" id="editOptionD" name="option_d" required>
                    </div>
                    <div class="form-group">
                        <label for="editKunciJawaban">Kunci Jawaban</label>
                        <select class="form-control" id="editKunciJawaban" name="kuncijawab" required>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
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
<script src="<?= base_url('vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

<!-- Core plugin JavaScript-->
<script src="<?= base_url('vendor/jquery-easing/jquery.easing.min.js') ?>"></script>

<!-- Custom scripts for all pages-->
<script src="<?= base_url('js/sb-admin-2.min.js') ?>"></script>

<!-- Page level plugins -->
<script src="<?= base_url('vendor/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('vendor/datatables/dataTables.bootstrap4.min.js') ?>"></script>

<!-- Page level custom scripts -->
<script src="<?= base_url('js/demo/datatables-demo.js') ?>"></script>

<script>
    function tambahSoal() {
        const bodySoalTambah = `
            <div class="form-container" style="border-bottom: 2px solid #758694; padding-bottom: 10px; margin-bottom: 10px;">
                <label for="soal[]" class="fw-bold">Soal:</label><br>
                <input type="text" class="form-control" placeholder="Masukkan Soal" name="soal[]" required><br>

                <label for="option_a[]">Option A:</label><br>
                <input type="text" class="form-control" placeholder="Masukkan Option A" name="option_a[]" required><br>

                <label for="option_b[]">Option B:</label><br>
                <input type="text" class="form-control" placeholder="Masukkan Option B" name="option_b[]" required><br>

                <label for="option_c[]">Option C:</label><br>
                <input type="text" class="form-control" placeholder="Masukkan Option C" name="option_c[]" required><br>

                <label for="option_d[]">Option D:</label><br>
                <input type="text" class="form-control" placeholder="Masukkan Option D" name="option_d[]" required><br>

                <label for="kuncijawab[]">Kunci Jawaban:</label><br>
                <select class="form-control" name="kuncijawab[]" required>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                </select><br>
            </div>
        `;
        document.getElementById('elementBodySoal').innerHTML += bodySoalTambah;
    }

    function submitForm() {
        document.getElementById("dynamicForm").submit();
    }

    function editSoal(id, soal, optionA, optionB, optionC, optionD, kunciJawaban, materi_id) {
        // Populate modal fields with passed data
        document.getElementById('editIdPosttest').value = id;
        document.getElementById('editSoal').value = soal;
        document.getElementById('editOptionA').value = optionA;
        document.getElementById('editOptionB').value = optionB;
        document.getElementById('editOptionC').value = optionC;
        document.getElementById('editOptionD').value = optionD;
        document.getElementById('editKunciJawaban').value = kunciJawaban;
        document.getElementById('materi_id').value = materi_id;

    }

</script>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
    integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
    integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
    integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous">
</script>
</body>

</html>

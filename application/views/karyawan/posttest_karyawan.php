<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Post-test Bakti Timah Medika</h1>
    </div>
    
    <div class="card shadow mb-4">
        <div class="row mx-3 my-3">
        <form action="<?php echo site_url('karyawan/posttest_k'); ?>" method="post">
            <?php if ($checkSudahMengerjakanSoal): ?>
                <div class="col-12">
                    <div class="alert alert-info" role="alert">
                        Anda telah mengisi Post test silahkan lihat di menu nilai.
                        <a href="<?php echo base_url('/Karyawan/nilai_k'); ?>">Lihat Nilai</a>
                    </div>
                    <button type="button" onclick="lihatSertifikat()" id="myBtn" class="btn btn-success btn-anim btn-sm ml-20 mt-2">
                        <i class="icon-rocket"></i>
                        <span class="btn-text">LIHAT SERTIFIKAT</span>
                    </button>    
                </div>
            <?php else: ?>
                <?php if ($soal): ?>
                
                <?php 
                // Mengacak array soal
                shuffle($soal); 
                $i = 1; 
                ?>
                <?php foreach ($soal as $item): ?>
                <div class="question">
                    <p><?= $i ?>. <?php echo htmlspecialchars($item['soal']); ?></p>
                    <input type="hidden" name="kunci_<?php echo $item['id_posttest']; ?>"
                        value="<?php echo $item['kuncijawab']; ?>" />

                    <?php foreach ($opsi as $opsi_item): ?>
                    <?php if ($opsi_item['id_posttest'] == $item['id_posttest']): ?>
                    <label>
                        <input type="radio" name="jawaban_<?php echo $item['id_posttest']; ?>" value="A" onChange="checkRadioSelection()">
                        <?php echo htmlspecialchars($opsi_item['option_a']); ?><br>
                        <input type="radio" name="jawaban_<?php echo $item['id_posttest']; ?>" value="B"onChange="checkRadioSelection()">
                        <?php echo htmlspecialchars($opsi_item['option_b']); ?><br>
                        <input type="radio" name="jawaban_<?php echo $item['id_posttest']; ?>" value="C" onChange="checkRadioSelection()">
                        <?php echo htmlspecialchars($opsi_item['option_c']); ?><br>
                        <input type="radio" name="jawaban_<?php echo $item['id_posttest']; ?>" value="D" onChange="checkRadioSelection()">
                        <?php echo htmlspecialchars($opsi_item['option_d']); ?>
                    </label><br>
                    <?php $i++; ?>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <br>
                <?php endforeach; ?>

                <button onClick="nilaiSoal()" type="button" id="simpan" class="btn btn-success btn-anim btn-sm ml-20 mt-2" disabled>
                    <i class="icon-rocket"></i>
                    <span class="btn-text">SIMPAN</span>
                </button>
               

                <div id="modalSimpan" class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog"
                    aria-labelledby="mySmallModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            Berhasil Disimpan
                        </div>
                    </div>
                </div>

            <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info" role="alert">Tidak ada data kelas materi.</div>
            </div>
            
            <?php endif ?>
            <?php endif ?>
            </form>    
        </div>
    </div>

</div>
<!-- /.container-fluid -->

<div id="myModal" class="modal">

                    
<div class="modal-content">
    <iframe id="certificatePdf" src="" style="width:100%; height:100%;"></iframe>
    <button type="button" onClick="closeBtnModalSertifikat()" class="btn btn-success btn-anim btn-sm mt-2">Tutup</button>
</div>

</div>
<!-- End of Main Content -->
</div>
<!-- End of Page Wrapper -->

<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<!-- Bootstrap core JavaScript-->
<script src="<?= base_url('vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

<!-- Core plugin JavaScript-->
<script src="<?= base_url('vendor/jquery-easing/jquery.easing.min.js') ?>"></script>

<!-- Custom scripts for all pages-->
<script src="<?= base_url('js/sb-admin-2.min.js') ?>"></script>
<script src="https://unpkg.com/pdf-lib/dist/pdf-lib.min.js"></script>
<style>
    /* The Modal (background) */
    .modal {
        display: none;
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgb(0, 0, 0);
        background-color: rgba(0, 0, 0, 0.4);
    }

    /* Modal Content */
    .modal-content {
        position: absolute;
        background-color: #fefefe;
        margin: auto;
        padding: 20px;
        border: 1px solid #888;
        width: 70%;
        height: 80%;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
    }

    /* The Close Button */
    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }

    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }
</style>

<script>
    // Function to close the modal and reload the page
function closeBtnModalSertifikat(){
    modal.style.display = "none";
    iframe.src = ""; // Clear the src to stop the PDF from playing
}

// Get the modal elements
var modal = document.getElementById("myModal");
var modalSimpan = document.getElementById("modalSimpan");

// Get the buttons that open and close the modal
var btn = document.getElementById("myBtn");
var btnSimpan = document.getElementById("simpan");
var span = document.getElementsByClassName("close")[0];

// Get the iframe to display the PDF
var iframe = document.getElementById("certificatePdf");

// Function to display the modal with the certificate PDF
btn.onclick = async function () {
    const userName = document.getElementById('userName').value;
    const url = "<?php echo base_url('/assets/sertifikat/sertif2.pdf'); ?>";
    const existingPdfBytes = await fetch(url).then(res => res.arrayBuffer());

    const { PDFDocument, rgb } = PDFLib;
    const pdfDoc = await PDFDocument.load(existingPdfBytes);

    const signatureUrl = "<?php echo base_url('/assets/images/ttd.png'); ?>";
    const signatureImageBytes = await fetch(signatureUrl).then(res => res.arrayBuffer());
    const signatureImage = await pdfDoc.embedPng(signatureImageBytes);

    const page = pdfDoc.getPage(0);

    // Add text to the PDF
    page.drawText(userName, {
        x: 250,
        y: 280,
        size: 30,
        color: rgb(0, 0, 0)
    });
    page.drawText('Terima Kasih Karena Telah Berpartisipasi Dalam Mengerjakan Kelas Ini', {
        x: 60,
        y: 240,
        size: 15,
        color: rgb(0, 0, 0)
    });
    page.drawText('Yan Irawan', {
        x: 55,
        y: 86,
        size: 15,
        color: rgb(0, 0, 0)
    });

    // Add the signature image to the PDF
    const signatureDims = signatureImage.scale(0.2); // Adjust the scale as needed
    page.drawImage(signatureImage, {
        x: 55,
        y: 115, // Adjust position as needed
        width: signatureDims.width,
        height: signatureDims.height
    });

    const pdfBytes = await pdfDoc.save();
    const blob = new Blob([pdfBytes], { type: 'application/pdf' });
    const pdfUrl = URL.createObjectURL(blob);

    // Set the source of the PDF file
    iframe.src = pdfUrl;

    // Display the modal
    modal.style.display = "block";
}

// Close the modal when the close button or <span> is clicked
span.onclick = closeBtn.onclick = function () {
    closeBtnModalSertifikat();
}

// Close the modal when clicking outside of it
window.onclick = function (event) {
    if (event.target == modal) {
        closeBtnModalSertifikat();
    }
}
    const radioButtons = document.querySelectorAll('input[type="radio"]');
    const buttonSimpan = document.getElementById('simpan');

    // Fungsi untuk memeriksa apakah salah satu radio button dipilih
    function checkRadioSelection() {
        const radioButtons = document.querySelectorAll('input[type="radio"][name="jawaban_<?php echo $item['id_posttest']; ?>"]');
        const buttonSimpan = document.getElementById('simpan');
        
        // Mengecek apakah ada radio button yang dipilih
        let isChecked = Array.from(radioButtons).some(radio => radio.checked);
        
        if (isChecked) {
            buttonSimpan.removeAttribute('disabled');  // Aktifkan tombol jika ada yang dipilih
        } else {
            buttonSimpan.setAttribute('disabled', 'true');  // Nonaktifkan tombol jika tidak ada yang dipilih
        }
    }







    function nilaiSoal() {
    Swal.fire({
        text: "Apakah kamu yakin untuk menyimpan jawaban?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Ya, Simpan!"
    }).then((result) => {
        if (result.isConfirmed) {

            let answers = {};
            let correctAnswers = {};
            let score = 0;

            // Mengambil semua elemen input radio yang dipilih
            let selectedOptions = document.querySelectorAll('input[type="radio"]:checked');
            // const radioButtons = document.querySelectorAll('input[type="radio"]');
            // let isChecked = Array.from(radioButtons).some(radio => radio.checked);

            // if(isChecked) {
            //     const buttonSimpan = document.getElementById('simpan');
            //     buttonSimpan.removeAttribute('disabled');  // Menghapus atribut disabled
            // }
            selectedOptions.forEach(function (option) {
                let questionId = option.name.split('_')[1]; // Mengambil ID posttest dari nama input
                answers[questionId] = option.value;
            });
            console.log(answers);
            // Mengambil semua kunci jawaban yang tersembunyi
            let keys = document.querySelectorAll('input[type="hidden"]');
            keys.forEach(function (key) {
                let questionId = key.name.split('_')[1];
                correctAnswers[questionId] = key.value;
            });
            console.log(correctAnswers);

            // Membandingkan jawaban yang dipilih dengan kunci jawaban
            for (let questionId in answers) {
                if (answers[questionId] === correctAnswers[questionId]) {
                    score++;
                }
            }

            let totalQuestions = keys.length;
            let percentage = (score / totalQuestions) * 100;

            console.log("Score: " + score);
            console.log("Total Questions: " + totalQuestions);
            console.log("Percentage: " + percentage + "%");
            console.log(<?php echo json_encode($materi_id); ?>);
            // Mengirim data ke controller
            $.ajax({
                url: 'https://hc.baktitimah.co.id/learningcenter/Materi/postNilai',
                type: 'POST',
                data: {
                    percentage: percentage,
                    id_materi: <?php echo json_encode($materi_id); ?>

                },
                success: function(response) {
                    Swal.fire({
                        title: "Nilai Anda",
                        html: "Jawaban benar: " + score + "<br>Total Soal: " + totalQuestions +
                            "<br>Persentase: " + percentage.toFixed(2) + "%",
                        icon: "success"
                    }).then(function() {
                        location.reload();
                    });
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error: ' + status + error);
                }
            });
        }
    });
}

</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Hidden input to store user name -->
<div style="display: none;">
    <input type="text" id="userName" value="<?= htmlspecialchars($user_name) ?>">
</div>

</body>
</html>

<!-- Begin Page Content -->
<div class="container-fluid">

	<!-- Page Heading -->
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Dashboard Direksi</h1>
	</div>
	<div class="d-sm-flex  mb-4">
            <!-- <div class="card me-3 my-2">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <img src="<?= base_url('/assets/Icon/book.svg') ?>" alt="Book Icon" class="me-3" style="width:30px">
                        <div>
                            <p class="fw-bold text-success mb-0 fs-5">Jumlah Materi per kelas</p>
                            <small class="fw-bold text-primary"><?php echo $jumlahMateri['jumlah_materi']; ?>/<?php echo $jumlahKelas['jumlah_kelas']; ?></small>
                        </div>
                    </div>
                </div>
            </div> -->
            <div class="card me-3 my-2">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <img src="<?= base_url('/assets/Icon/people.svg') ?>" alt="People Icon" class="me-3" style="width:30px">
                        <div>
                            <p class="fw-bold text-success mb-0 fs-5">Jumlah kelulusan</p>
                            <small class="fw-bold text-primary"><?php echo $jumlahLulus['jumlah_lulus']; ?> Orang</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
		<div class="col-12 my-2  ">
    <div class="col-12 my-2">
        <div class="card">
            <div class="card-body">
                <div>
                    <canvas id="myChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 h-full">
        <div class="card">
            <div class="card-body">
                <div>
                    <h6 class="text-secondary fw-bold">Data post test yang dikerjakan terakhir</h6>
                </div>
                <hr>
                <?php
                    $queryDataPostTest = $this->db->query("SELECT pegawai.nama AS nama_karyawan, materi.judul AS materi, nilai.nilai AS nilai
                      FROM nilai 
                      JOIN pegawai ON nilai.id_pegawai = pegawai.id_pegawai 
                      JOIN materi ON nilai.id_materi = materi.id_materi;
                      ");
                    $resultDataPostTest = $queryDataPostTest->result_array();  
                ?>

              <div class="table-responsive">
                    <table id="example" class="table table-striped" style="width:100%">
                      <thead>
                        <tr>
                          <th style="text-align: center;">No</th>
                          <th style="text-align: center;">Nama Pegawai</th>
                          <th style="text-align: center;">Materi</th>
                          <th style="text-align: center;">Nilai Post-Test</th>
                          <!-- <th style="text-align: center;">Status</th> -->
                        </tr>
                      </thead>
                      <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($nilai as $row): ?>
                        <tr>
                          <td style="text-align: center;"><?= $no++; ?></td>
                          <td style="text-align: center;"><?= $row['nama_pegawai']; ?></td>
                          <td style="text-align: center;"><?= $row['judul']; ?></td>
                          <td style="text-align: center;"><?= $row['nilai']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
			          </div>
            </div>
        </div>
    </div>
</div>

</div>
<!-- /.container-fluid -->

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
<script src="https://cdnjs.com/libraries/Chart.js"></script>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>

<!-- Bootstrap Bundle with Popper -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/2.1.3/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.1.3/js/dataTables.bootstrap5.js"></script>

<script>
  const ctx = document.getElementById('myChart');

new Chart(ctx, {
  type: 'bar', // Tetap tipe bar untuk grafik batang
  data: {
    labels: [
      <?php 
        $labels = [];
        foreach($resultDataPostTest as $item) {
            $labels[] = '"' . $item['nama_karyawan'] . '"';
        }
        echo implode(',', $labels); 
      ?>
    ],
    datasets: [
      {
        label: '# Rata-Rata Nilai Postest yang Dikerjakan',
        data: [
          <?php 
            $data = [];
            foreach($resultDataPostTest as $item) {
                $data[] = $item['nilai'];
            }
            echo implode(',', $data);
          ?>
        ],
        backgroundColor: [
          <?php 
            $colors = ['#FFBE98', '#F05A7E', '#125B9A', '#0B8494', '#FFEAC5', '#6C4E31'];
            $colorOutput = [];
            foreach ($resultDataPostTest as $index => $item) {
                $colorOutput[] = '"' . $colors[$index % count($colors)] . '"';
            }
            echo implode(',', $colorOutput);
          ?>
        ],
        borderWidth: 1,
        type: 'bar' // Pastikan ini adalah 'bar' untuk dataset grafik batang
      },
      {
        label: 'Tren Nilai', // Label untuk line chart
        data: [
          <?php 
            // Tambahkan data tren, misalnya data prediksi atau data sebelumnya
            $trendData = [];
            foreach($resultDataPostTest as $item) {
                // Anda bisa menambahkan nilai tren yang sesuai dengan logika Anda
                $trendData[] = $item['nilai']; // Contoh saja, tambahkan logika Anda di sini
            }
            echo implode(',', $trendData);
          ?>
        ],
        borderColor: 'red', // Warna garis untuk tren
        backgroundColor: 'transparent', // Background di line chart transparan
        type: 'line', // Tambahkan line chart
        fill: false, // Tidak diisi
        borderWidth: 2, // Ketebalan garis
        tension: 0.4, // Membuat garis sedikit melengkung
        pointBackgroundColor: 'red', // Warna titik pada line chart
        pointBorderColor: 'red', // Warna border titik
      }
    ]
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
<script>
	$(document).ready(function() {
		$('#example').DataTable();
	});
</script>

</body>

</html>

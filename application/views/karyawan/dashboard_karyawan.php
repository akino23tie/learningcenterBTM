<!-- Area Chart -->
<div class="ps-3">
    <h3>
    Dashboard Karyawan
    <small class="text-body-secondary">Ringkasan aktivitas dan informasi karyawan</small>
    </h3>
</div>
<div class="col-12">
    <div class="alert alert-info" role="alert">
    <strong>Portal Postest Karyawan</strong> - Anda berada di halaman <strong>ujian karyawan</strong> untuk mengevaluasi pengetahuan dan keterampilan Anda. Harap siapkan diri dan <em>periksa kembali</em> informasi sebelum memulai ujian.
    </div>
</div>

<div class="col-12 d-flex  my-3">
    <div class="alert alert-light me-2" role="alert">
            <div>
                <small class="fw-bold text-secondary">Test Selesai</small>
                <div class="d-flex  align-items-center">
                    <?php
                        $idPegawai = $this->session->userdata('user_id');
                        // Melakukan query untuk menghitung jumlah 'Lulus' berdasarkan id_pegawai
                        $queryJumlahtest = $this->db->query("SELECT COUNT(*) as total_test FROM nilai WHERE id_pegawai = ?", array($idPegawai));
                        // Mengambil hasil query
                        $resultJumlahTest = $queryJumlahtest->row_array();
                    ?>
                    <h4 class="fw-bold text-secondary"><?php echo $resultJumlahTest['total_test']; ?><i class="ph-bold ph-clipboard-text"></i></h4>
                    
                </div>
            </div>
    </div>
    <div class="alert alert-success me-2" role="alert">
            <div>
                <small class="fw-bold text-success">Test Lulus</small>
                <div class="d-flex  align-items-center">
                    <?php
                        $idPegawai = $this->session->userdata('user_id');
                        // Melakukan query untuk menghitung jumlah 'Lulus' berdasarkan id_pegawai
                        $queryJumlahLulus = $this->db->query("SELECT COUNT(*) as total_lulus FROM nilai WHERE id_pegawai = ? AND status = 'Lulus';", array($idPegawai));
                        // Mengambil hasil query
                        $resultJumlahLulus = $queryJumlahLulus->row_array();
                    ?>
                    <!-- Menampilkan jumlah 'Lulus' -->
                    <h4 class="fw-bold text-success"><?php echo $resultJumlahLulus['total_lulus']; ?><i class="ph-bold ph-clipboard-text"></i></h4>
                </div>
            </div>
    </div>
    <div class="alert alert-danger" role="alert">
            <div>
                <small class="fw-bold text-danger">Test Gagal</small>
                <div class="d-flex  align-items-center">
                    <?php
                        $idPegawai2 = $this->session->userdata('user_id');
                        // Melakukan query untuk menghitung jumlah 'Lulus' berdasarkan id_pegawai
                        $queryJumlahGagal = $this->db->query("SELECT COUNT(*) as total_gagal FROM nilai WHERE id_pegawai = ? AND status = 'Tidak Lulus';", array($idPegawai));
                        // Mengambil hasil query
                        $resultJumlahGagal = $queryJumlahGagal->row_array();
                    ?>
                    <h4 class="fw-bold text-danger"><?php echo $resultJumlahGagal['total_gagal']; ?><i class="ph-bold ph-clipboard-text"></i></h4>
                    
                </div>
            </div>
    </div>
</div>
<div class="col-12 my-2 d-flex align-items-stretch ">
    <div class="col-6">
        <div class="card">
            <div class="card-body">
                <div>
                    <canvas id="myChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 h-full">
        <div class="card">
            <div class="card-body">
                <div>
                    <h6 class="text-secondary fw-bold">Data post test yang dikerjakan terakhir</h6>
                </div>
                <hr>
                <?php
                    $idPegawai3 = $this->session->userdata('user_id');
                    $queryDataPostTest = $this->db->query("SELECT materi.judul as judul, nilai.nilai  FROM nilai JOIN materi ON nilai.id_materi = materi.id_materi WHERE nilai.id_pegawai = ?;",$idPegawai3);
                    $resultDataPostTest = $queryDataPostTest->result_array();  
                ?>

                <?php foreach($resultDataPostTest as $item): ?>
                    <div class="my-2">
                        <?php echo $item['judul']?>
                        <div>
                            <h6><span class="badge text-bg-secondary">Nilai : <?php echo $item['nilai']; ?></span></h6>
                        </div>
                    </div>
                <?php endforeach ?>
            </div>
        </div>
    </div>
</div>
<div class="col-xl-12 col-lg-12">
    <div class="card shadow mb-4 h-100">
        <!-- Card Header - Dropdown -->
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="h6 m-0 font-weight-bold text-primary">Lanjutkan Belajar!</h6>
            <div class="text-center">
                <a class="small" href="<?= base_url('Karyawan/kelas_materi'); ?>">Lihat Kelas yang Lain!</a>
            </div>
        </div>
        <!-- Card Content -->
        <div class="row d-flex justify-content-around p-3">
            <!-- Card 1 -->
            <div class="col-xl-5 col-md-5 mb-2">
                <div class="card-body p-2 text-center">
                    <div class="h6 mb-2 font-weight-bold text-primary">Kedisiplinan</div>
                    <a href="#">
                        <img class="img-fluid mb-2" style="width: 80%;" src="<?= base_url('assets/images/disiplin.png') ?>">
                    </a>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="col-xl-5 col-md-5 mb-2">
                <div class="card-body p-2 text-center">
                    <div class="h6 mb-2 font-weight-bold text-success">Kepemimpinan</div>
                    <a href="#">
                        <img class="img-fluid mb-2" style="width: 80%;" src="<?= base_url('assets/images/kepemimpinan.png') ?>">
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-xl-12 col-lg-12">
    <div class="card shadow mb-4 h-100">
        <!-- Card Header - Dropdown -->
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Informasi Berita</h6>
            <div class="text-center">
                <a class="small" href="<?= base_url('Karyawan/berita_k'); ?>">Lihat Semua Berita Lain..</a>
            </div>
        </div>
        <!-- Card Content -->
        <div class="row d-flex justify-content-around p-3">
            <!-- Card 1 -->
            <div class="col-xl-5 col-md-5 mb-2">
                <div class="card-body p-2 text-center">
                    <a href="<?=base_url('/materi/materi_disiplin')?>">
                        <img class="img-fluid mb-2" style="width: 80%;" src="<?= base_url('assets/images/kepemimpinan.png') ?>">
                    </a>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="col-xl-5 col-md-5 mb-2">
                <div class="card-body p-2 text-center">
                    <a href="<?=base_url('/materi/materi_disiplin')?>">
                        <img class="img-fluid mb-2" style="width: 80%;" src="<?= base_url('assets/images/akhlak2.png') ?>">
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('myChart');

  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: [<?php 
          $labels = [];
          foreach($resultDataPostTest as $item) {
              $labels[] = '"' . $item['judul'] . '"';
          }
          echo implode(',', $labels);
      ?>],
      datasets: [{
        label: '#nilai postest yang dikerjakan',
        data: [<?php 
          $data = [];
          foreach($resultDataPostTest as $item) {
              $data[] = $item['nilai'];
          }
          echo implode(',', $data);
        ?>],
        backgroundColor: ['#FFBE98', '#F05A7E', '#125B9A', '#0B8494', '#FFEAC5', '#6C4E31'],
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
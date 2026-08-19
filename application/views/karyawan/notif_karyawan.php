<div class="p-3">
    <!-- Alert Sukses -->
    <?php if (!empty($notifikasi)) : ?>
        <?php foreach($notifikasi as $item) : ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <h4 class="alert-heading">Well done!</h4>
                <div class="d-flex justify-content-between align-items-center">
                    <p class="mb-0">Anda telah menyelesaikan materi <?= $item['pesan_notif']; ?></p>
                    <a href="<?=base_url('/karyawan/sudahLihatNotif?id_notif='.$item['id_notif'])?>" type="button" class="btn btn-success" data-bs-dismiss="alert" aria-label="Close">Tutup</a>
                </div>  
                <hr>
            </div>
        <?php endforeach; ?>
    <?php else : ?>
        <div class="alert alert-info" role="alert">
            Tidak ada notifikasi untuk ditampilkan.
        </div>
    <?php endif; ?>
</div>

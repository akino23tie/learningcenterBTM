<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- <h1 class="h3 mb-4 text-gray-800"><?= $judul; ?></h1> -->
    <div class="card p-3" style="max-width: 540px;">
        <div class="row no-gutters">
            
            <div class="col-md-8">
                <div class="card-body">
                    <?= form_open_multipart('profil/update_profil_teacher'); ?>
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" class="form-control" placeholder="Masukkan Email" name="email" id="email" value="<?= set_value('email', $pegawai['emailPegawai']) ?>">
                        </div>
                        <div class="form-group">
                            <label for="nama">Nama:</label>
                            <input type="text" class="form-control" placeholder="Masukkan Nama Lengkap" name="nama" id="nama" value="<?= set_value('nama', $pegawai['namaLengkap']) ?>">
                        </div>
                        <div class="form-group">
                            <!-- <label for="foto">Foto:</label>
                            <input type="file" id="foto" name="foto" accept="image/*"> -->
                            <!-- Menyimpan nama file foto yang ada sebelumnya -->
                            <input type="hidden" name="id_teacher" value="<?= $pegawai['id_teacher']; ?>">
                        </div>
                        <button type="submit" class="btn btn-success btn-sm mt-2"><i class="icon-rocket"></i><span class="btn-text">Simpan Perubahan</span></button>
                       
                    <?= form_close(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

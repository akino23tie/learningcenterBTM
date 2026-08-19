<body class="bg-gradient-success">
<div class="container">
    <div class="card o-hidden border-0 shadow-lg my-5 col-lg-7 mx-auto">
        <div class="card-body p-0">
            <!-- Nested Row within Card Body -->
            <div class="row">
                <div class="col-lg">
                    <div class="p-5">
                        <div class="text-center">
                            <h1 class="h4 text-gray-900 mb-4">Buat Akun</h1>
                        </div>
                        <form class="user" method="POST" action="<?= base_url('auth/regis'); ?>">
                            <form class="user">
                                <div class="form-group">
                                    <input type="text" value="<?= set_value('nama'); ?>" name="nama" class="form-control form-control-user" id="nama" placeholder="Nama Lengkap">
                                    <?= form_error('nama', '<small class="text-danger pl-3">', '</small>'); ?>
                                </div>
                                <div class="form-group">
                                    <input type="text" value="<?= set_value('email'); ?>" class="form-control form-control-user" id="email" name="email" placeholder="Email">
                                    <?= form_error('email', '<small class="text-danger pl-3">', '</small>'); ?>
                                </div>
                                <div class="form-group">
                                    <input type="text" value="<?= set_value('unit'); ?>" class="form-control form-control-user" id="unit" name="unit" placeholder="Unit">
                                    <?= form_error('unit', '<small class="text-danger pl-3">', '</small>'); ?>
                                </div>
                                <div class="form-group">
                                    <input type="text" value="<?= set_value('no_telp'); ?>" class="form-control form-control-user" id="no_telp" name="no_telp" placeholder="Nomer Telepon">
                                    <?= form_error('no_telp', '<small class="text-danger pl-3">', '</small>'); ?>
                                </div>
                                <div class="form-group">
                                    <input type="text" value="<?= set_value('tipe'); ?>" class="form-control form-control-user" id="tipe" name="tipe" placeholder="Tipe">
                                    <?= form_error('tipe', '<small class="text-danger pl-3">', '</small>'); ?>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input type="password" value="<?= set_value('password'); ?>"class="form-control form-control-user" id="password" name="password" placeholder="Password">
                                        <?= form_error('password', '<small class="text-danger pl-3">', '</small>'); ?>

                                    </div>
                                    <div class="col-sm-6">
                                        <input type="password" value="<?= set_value('password2'); ?>" class="form-control form-control-user" id="password2" name="password2" placeholder="Ulangi Password">
                                        <?= form_error('password2', '<small class="text-danger pl-3">', '</small>'); ?>

                                    </div>
                                </div>
                                <button type="submit" class="btn btn-success btn-user btn-block">
                                    Daftar Akun
                                </button>
                                
                            </form>
                            <hr>
                            <div class="text-center">
                                <a class="small" href="<?= base_url('Auth/login'); ?>">Sudah Punya Akun? Login!!</a>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
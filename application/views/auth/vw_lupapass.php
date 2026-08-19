<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            background: url('<?= base_url("assets/images/background.jpg"); ?>') no-repeat center center fixed;
            background-size: cover;
        }

        .header {
            background-color: #40A578;
            color: white;
            padding: 10px 20px;
            /* text-align: center; */
            display: flex;
            /* align-items: center; */
            /* justify-content: center; */
            border-radius: 0 0 10px 10px;
        }

        .header i {
            margin-right: 10px;
            font-size: 2rem; /* Atur ukuran ikon di sini */
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .form-control-user {
            border-radius: 20px;
        }

        .btn-user {
            border-radius: 20px;
        }

        .container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 90vh;
        }

        .card-body {
            padding: 2rem;
        }

        .text-center img {
            margin-top: -30px;
            margin-bottom: 20px;
        }

        .text-center h4 {
            margin-bottom: 1rem;
        }
    </style>
</head>

<body>
    <div class="header">
        <i class="fa fa-university"></i>
        <h4>Learning Center</h4>
    </div>
    <div class="container">
        <div class="card o-hidden border-0 shadow-lg">
            <div class="card-body p-0">
                <div class="row">
                    <div class="col-lg">
                        <div class="p-5 mt-0">
                            <div class="text-center">
                                <img src="<?= base_url('assets/images/logorsbt.png'); ?>" alt="Learning Center" class="img-fluid ml-5" style="max-width: 400px;">
                                <h4 class="text-gray-900 mb-4">Lupa Password?</h4>
                                <p>Masukkan email dan password baru agar dapat masuk kembali ke learning center</p>
                            </div>
                            <?= $this->session->flashdata('message'); ?>
                            <form class="user" action="<?= base_url('Auth/lupa_password') ?>" method="post">
                                <div class="form-group">
                                    <input type="email" class="form-control form-control-user text-center" name="email" id="email" aria-describedby="email" placeholder="Masukkan Email">
                                    <?= form_error('email', '<small class="text-danger pl-3">', '</small>'); ?>
                                </div>
                                <div class="form-group">
                                    <input type="password" class="form-control form-control-user text-center" name="password" id="password" aria-describedby="password" placeholder="Masukkan Password Baru">
                                </div>
                                <div class="form-group">
                                    <input type="password" class="form-control form-control-user text-center" name="ulangiPassword" id="ulangiPassword" aria-describedby="ulangiPassword" placeholder="Ulangi Password Baru">
                                </div>
                                <button type="submit" class="btn btn-success btn-user btn-block">
                                    Simpan
                                </button>
                            </form>
                            <hr>
                            <div class="text-center">
                                <a class="small" href="<?= base_url('Auth/login') ?>">Kembali ke Login</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

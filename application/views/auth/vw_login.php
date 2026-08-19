<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BTM Learning Center</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Poppins,sans-serif}
body{
background:url('<?= base_url("assets/images/background.jpg"); ?>') center/cover no-repeat fixed;
min-height:100vh;
position:relative;
}
body:before{
content:"";
position:absolute;inset:0;
background:rgba(15,23,42,.72);
}
.wrapper{position:relative;z-index:2;display:flex;min-height:100vh;}
.left{
flex:1;
display:flex;
align-items:center;
padding:80px;
color:#fff;
}
.left h1{font-size:52px;font-weight:700;margin-bottom:20px}
.left p{font-size:18px;line-height:1.8;max-width:550px}
.right{
width:480px;
display:flex;
align-items:center;
justify-content:center;
padding:40px;
}
.card-login{
width:100%;
background:rgba(255,255,255,.95);
border-radius:24px;
padding:40px;
box-shadow:0 20px 60px rgba(0,0,0,.3);
}
.logo{display:block;margin:auto;width:220px;margin-bottom:20px}
.title{text-align:center;font-size:28px;font-weight:700;color:#0f172a}
.sub{text-align:center;color:#64748b;margin-bottom:30px}
.input-group-text,.form-control{background:#f1f5f9;border:none;height:54px}
.input-group-text{border-radius:14px 0 0 14px}
.form-control{border-radius:0 14px 14px 0}
.form-control:focus{box-shadow:none;background:#f1f5f9}
.btn-login{
height:54px;border:none;border-radius:14px;
background:#2563eb;color:#fff;font-weight:600;
}
.btn-login:hover{background:#1d4ed8}
.links{display:flex;justify-content:space-between;margin-top:20px;font-size:14px}
.footer{text-align:center;margin-top:20px;color:#94a3b8;font-size:13px}
@media(max-width:992px){
.left{display:none}
.right{width:100%}
}
</style>
</head>
<body>

<div class="wrapper">

<div class="left">
<div>
<h1>Belajar Hari Ini,<br>Melayani Lebih Baik Besok.</h1>
<p>
Selamat datang di <b>BTM Learning Center</b>.<br>
Platform pembelajaran digital PT Bakti Timah Medika untuk meningkatkan kompetensi seluruh pegawai.
</p>
</div>
</div>

<div class="right">

<div class="card-login">

<img src="<?= base_url('assets/images/logorsbt.png'); ?>" class="logo">

<div class="title">BTM Learning Center</div>
<div class="sub">Learn • Grow • Excel</div>

<?= $this->session->flashdata('message'); ?>

<form action="<?= base_url('')?>" method="post">

<div class="mb-3">
<div class="input-group">
<span class="input-group-text"><i class="bi bi-person"></i></span>
<input type="email" name="email" value="<?= set_value('email'); ?>" class="form-control" placeholder="Email">
</div>
<?= form_error('email','<small class="text-danger">','</small>'); ?>
</div>

<div class="mb-3">
<div class="input-group">
<span class="input-group-text"><i class="bi bi-lock"></i></span>
<input type="password" id="password" name="password" class="form-control" placeholder="Password">
<button class="btn btn-light border-0" type="button" onclick="togglePassword()"><i id="eye" class="bi bi-eye"></i></button>
</div>
<?= form_error('password','<small class="text-danger">','</small>'); ?>
</div>

<button class="btn btn-login w-100" type="submit">Masuk</button>

</form>

<div class="links">
<a href="<?= base_url('Auth/loginTeacher')?>">Login Teacher</a>
<a href="<?= base_url('Auth/lupapass')?>">Lupa Password?</a>
</div>

<div class="footer">
Versi 2.0<br>
© <?= date('Y') ?> PT Bakti Timah Medika
</div>

</div>

</div>

</div>

<script>
function togglePassword(){
const p=document.getElementById('password');
const e=document.getElementById('eye');
if(p.type==='password'){
 p.type='text';
 e.className='bi bi-eye-slash';
}else{
 p.type='password';
 e.className='bi bi-eye';
}
}
</script>

</body>
</html>

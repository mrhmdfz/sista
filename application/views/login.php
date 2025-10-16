<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$title;?> - <?=$website_name;?></title>
    <link rel="shortcut icon" href="<?=base_url('assets/img/default.png');?>" type="image/png">
    <link rel="stylesheet" href="<?=base_url('assets/mazer/');?>compiled/css/app.css">
    <link rel="stylesheet" href="<?=base_url('assets/mazer/');?>compiled/css/app-dark.css">
    <link rel="stylesheet" href="<?=base_url('assets/mazer/');?>compiled/css/auth.css">
    <!-- Toastify -->
    <link rel="stylesheet" href="<?=base_url('assets/mazer/');?>extensions/toastify-js/src/toastify.css">
    <style>
    #auth #auth-right {
        height: 100%;
        background: #0A6847;
    }
    </style>
</head>

<body>
    <script src="<?=base_url('assets/mazer/');?>static/js/initTheme.js"></script>
    <div id="auth" class="">
        <div class=" row h-100 d-flex justify-content-center">
            <div class="col-md-6">
                <div id="auth-left">
                    <div class="d-flex justify-content-center">
                        <img style="
                            width: 150px;
                            height: 150px;
                            object-fit: cover;
                        " src="<?=base_url('assets/img/default.png');?>" alt="">
                    </div>
                    <p class="mt-3 font-bold text-center auth-subtitle text-primary"><?=$website_name;?>
                    </p>
                    <form action="<?=base_url('auth/login');?>" method="POST">
                        <div class="mb-4 form-group position-relative has-icon-left">
                            <input name="username" type="text" class="form-control form-control-xl"
                                placeholder="Username">
                            <div class="form-control-icon">
                                <i class="bi bi-person"></i>
                            </div>
                        </div>
                        <div class="mb-4 form-group position-relative has-icon-left">
                            <input name="password" type="password" class="form-control form-control-xl"
                                placeholder="Password">
                            <div class="form-control-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                        </div>
                        <button style="background-color: <?=$warna;?>"
                            class="mt-1 font-bold text-white shadow-lg btn btn-block btn-lg">Masuk</button>
                        <br>
                        <br>
                        <a href="<?= base_url();?>">Kembali ke beranda.</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Toastify -->
    <script src=" <?=base_url('assets/mazer/');?>extensions/toastify-js/src/toastify.js"></script>
    <script src="<?=base_url('assets/mazer/');?>static/js/pages/toastify.js"></script>
    <!-- Notify -->
    <?php if ($this->session->flashdata('success')) { ?>
    <script>
    Toastify({
        text: "<?=$this->session->flashdata('success');?> ",
        duration: 3000,
        close: true,
        gravity: "bottom",
        position: "center",
        backgroundColor: "#A1DD70",
    }).showToast()
    </script>
    <?php } else if($this->session->flashdata('danger')){ ?>
    <script>
    Toastify({
        text: "<?=$this->session->flashdata('danger');?> ",
        duration: 3000,
        close: true,
        gravity: "bottom",
        position: "center",
        backgroundColor: "#FF204E",
    }).showToast()
    </script>
    <?php } else if($this->session->flashdata('warning')){ ?>
    <script>
    Toastify({
        text: "<?=$this->session->flashdata('warning');?> ",
        duration: 3000,
        close: true,
        gravity: "bottom",
        position: "center",
        backgroundColor: "#FDDE55",
    }).showToast()
    </script>
    <?php } else if($this->session->flashdata('info')){ ?>
    <script>
    Toastify({
        text: "<?=$this->session->flashdata('info');?> ",
        duration: 3000,
        close: true,
        gravity: "bottom",
        position: "center",
        backgroundColor: "#615EFC",
    }).showToast()
    </script>
    <?php } ?>
</body>

</html>
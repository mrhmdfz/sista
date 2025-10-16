<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$title;?> - <?=$website_name;?></title>
    <link rel="shortcut icon" href="<?=base_url('assets/img/default.png');?>" type="image/png">
    <link rel="stylesheet" href="<?=base_url('assets/mazer/');?>compiled/css/app.css">
    <link rel="stylesheet" href="<?=base_url('assets/mazer/');?>compiled/css/error.css">
</head>

<body>
    <script src="<?=base_url('assets/mazer/');?>assets/static/js/initTheme.js"></script>
    <div id="error">
        <div class="error-page container">
            <div class="col-md-8 col-12 offset-md-2">
                <div class="text-center">
                    <img class="img-error" src="<?=base_url('assets/mazer/');?>compiled/svg/error-404.svg"
                        alt="Not Found">
                    <h1 class="error-title">404</h1>
                    <p class='fs-5 text-gray-600'><?=$title;?></p>
                    <a href="<?=base_url('admin/dashboard');?>" class="btn btn-lg btn-outline-primary mt-3">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
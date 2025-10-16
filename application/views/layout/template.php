<!DOCTYPE html>
<html lang="id" data-theme="dark">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= $title; ?> - <?= $website_name;?></title>
    <link rel="stylesheet" href="<?=base_url('assets/css/style.css');?>">
    <link rel="shortcut icon" href="<?=base_url('assets/img/default.png');?>" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap"
        rel="stylesheet">
    <style>
    html {
        scroll-behavior: smooth;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    </style>

    </style>
</head>

<body>

    <?php require_once 'header.php';?>

    <?=$contents;?>

    <?php require_once 'footer.php';?>

</body>

</html>
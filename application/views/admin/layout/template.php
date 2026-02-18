<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$title;?> - <?=$website_name;?></title>
    <!-- Icon -->
    <link rel="shortcut icon" href="<?=base_url("assets/img/default.png");?>" type="image/png">
    <!-- CSS Styling -->
    <link rel="stylesheet" href="<?=base_url('assets/mazer/');?>compiled/css/app.css">
    <link rel="stylesheet" href="<?=base_url('assets/mazer/');?>compiled/css/app-dark.css">
    <link rel="stylesheet" href="<?=base_url('assets/mazer/');?>compiled/css/iconly.css">
    <!-- Fontawesome Icons -->
    <link rel="stylesheet" href="<?=base_url('assets/mazer/');?>extensions/fontawesome/css/all.min.css">
    <!-- Toastify -->
    <link rel="stylesheet" href="<?=base_url('assets/mazer/');?>extensions/toastify-js/src/toastify.css">
    <!-- Datepicker -->
    <link rel="stylesheet" href="<?=base_url('assets/mazer/');?>extensions/flatpickr/flatpickr.min.css">
    <!-- Datatable -->
    <link rel="stylesheet" href="<?=base_url('assets/mazer/');?>extensions/datatables/datatables.min.css">
    <link rel="stylesheet"
        href="<?=base_url('assets/mazer/');?>extensions/datatables/Select-1.2.4/css/select.bootstrap4.min.css">
    <link rel="stylesheet"
        href="<?=base_url('assets/mazer/');?>extensions/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
    <!-- Multitag -->
    <link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet">
    <!-- Date -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <style>
    #fileNamePreview {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 250px;
    }

    .table td,
    .table th {
        vertical-align: middle;
    }

    .table-hover tbody tr:hover {
        background-color: #f9fafb;
    }

    .hover-scale:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    </style>

</head>

<body>

    <script src="<?=base_url('assets/mazer/');?>static/js/initTheme.js"></script>

    <div id="app">
        <?php require_once 'sidebar.php'?>
        <div id="main">
            <?php require_once 'header.php'?>
            <?=$contents;?>
            <?php require_once 'footer.php'?>
        </div>
    </div>
    <!-- Styling -->
    <script src="<?=base_url('assets/mazer/');?>static/js/components/dark.js"></script>
    <script src="<?=base_url('assets/mazer/');?>extensions/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="<?=base_url('assets/mazer/');?>compiled/js/app.js"></script>
    <script src="<?=base_url('assets/mazer/');?>extensions/jquery/jquery.min.js"></script>
    <!-- AI -->
    <script>
    $(document).ready(function() {
        $('#btnGenerate').click(function() {
            $('#generatorResult').html(`
          <div class="text-center py-4">
            <div class="spinner-border text-primary mb-2" role="status"></div>
            <p class="text-muted small">Sedang mencari ide judul terbaik untuk kamu...</p>
          </div>
        `);

            $.ajax({
                url: '<?= base_url("mahasiswa/api/judulgenerator/generate"); ?>',
                method: 'GET',
                success: function(response) {
                    $('#generatorResult').hide(); // untuk animasi fadeIn
                    if (response.result) {
                        let cleanText = response.result
                            .replace(/\n{2,}/g, '<br>')
                            .replace(/\n/g, '<br>')
                            .replace(/([0-9]+\.)/g, '<b>$1</b>');

                        $('#generatorResult').html(`
                        <div class="alert alert-light border-start border-3 border-primary shadow-sm p-3" style="animation: fadeIn 0.5s ease;">
                            ${cleanText}
                        </div>
                    `).fadeIn(400);
                    } else {
                        $('#generatorResult').html(`
                        <div class="alert alert-danger shadow-sm" style="animation: fadeIn 0.5s ease;">
                            <i class="bi bi-exclamation-triangle"></i> ${response.error || 'Terjadi kesalahan saat memuat ide.'}
                        </div>
                    `).fadeIn(400);
                    }
                },
                error: function(xhr) {
                    let msg = 'Gagal terhubung ke server.';
                    if (xhr.status === 429) msg =
                        'Gagal terhubung ke server.';
                    if (xhr.status >= 500) msg =
                        'Gagal terhubung ke server.';

                    $('#generatorResult').html(`
                    <div class="alert alert-danger shadow-sm" style="animation: fadeIn 0.5s ease;">
                        <i class="bi bi-wifi-off"></i> ${msg}
                    </div>
                `);
                }
            });
        });

        // Klik nomor judul → isi otomatis
        $(document).on('click', '#generatorResult b', function() {
            const selectedText = $(this).nextUntil('b').text().trim();
            if (selectedText) {
                $('#judul').val(selectedText);
                $('html, body').animate({
                    scrollTop: $('#judul').offset().top - 100
                }, 'smooth');
                $('#judul').focus();
                $('#judul').addClass('border-success shadow-sm');
                setTimeout(() => $('#judul').removeClass('border-success shadow-sm'), 1000);
            }
        });
    });
    $('<style>@keyframes fadeIn {from {opacity: 0;} to {opacity: 1;}}</style>').appendTo('head');
    </script>

    <!-- Date -->
    <script>
    flatpickr("#exportTanggal", {
        dateFormat: "d/m/Y", // tampilan dd/mm/yyyy
        altInput: true,
        altFormat: "d/m/Y",
    });
    </script>
    <!-- Multitag -->
    <script src="<?=base_url('assets/js/');?>tagify.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const bidang = <?= json_encode($data_bidang ?? []); ?>;
        const whitelist = bidang.map(b => b.bidang_keahlian);
        const input = document.querySelector('#bidang_keahlian');

        const existingValue = input.value;

        input.value = "";

        const tagify = new Tagify(input, {
            whitelist: whitelist,
            enforceWhitelist: false,
            originalInputValueFormat: valuesArr => valuesArr.map(v => v.value).join(', '),
            dropdown: {
                enabled: 1,
                maxItems: 10,
                classname: 'tags-look',
                fuzzySearch: true,
                position: 'input',
                highlightFirst: true
            }
        });

        if (existingValue) {
            const tags = existingValue.split(',')
                .map(t => t.trim())
                .filter(t => t.length > 0);
            tagify.addTags(tags);
        }

        console.log('Whitelist:', whitelist);
    });
    </script>

    <!-- Datatable -->
    <script src="<?=base_url('assets/mazer/');?>extensions/datatables/datatables.min.js"></script>
    <script
        src="<?=base_url('assets/mazer/');?>extensions/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js">
    </script>
    <script src="<?=base_url('assets/mazer/');?>extensions/datatables/Select-1.2.4/js/dataTables.select.min.js">
    </script>
    <script>
    $(document).ready(function() {
        $('[id^=table_]')
            .DataTable();
    });
    </script>
    <!-- Toastify -->
    <script src="<?=base_url('assets/mazer/');?>extensions/toastify-js/src/toastify.js"></script>
    <script src="<?=base_url('assets/mazer/');?>static/js/pages/toastify.js"></script>
    <!-- Notify -->
    <?php if ($this->session->flashdata('success')) { ?>
    <script>
    Toastify({
        text: "<?=$this->session->flashdata('success');?> ",
        duration: 3000,
        close: true,
        gravity: "top",
        position: "right",
        backgroundColor: "#A1DD70",
    }).showToast()
    </script>
    <?php } else if($this->session->flashdata('danger')){ ?>
    <script>
    Toastify({
        text: "<?=$this->session->flashdata('danger');?> ",
        duration: 3000,
        close: true,
        gravity: "top",
        position: "right",
        backgroundColor: "#FF204E",
    }).showToast()
    </script>
    <?php } else if($this->session->flashdata('warning')){ ?>
    <script>
    Toastify({
        text: "<?=$this->session->flashdata('warning');?> ",
        duration: 3000,
        close: true,
        gravity: "top",
        position: "right",
        backgroundColor: "#FDDE55",
    }).showToast()
    </script>
    <?php } else if($this->session->flashdata('info')){ ?>
    <script>
    Toastify({
        text: "<?=$this->session->flashdata('info');?> ",
        duration: 3000,
        close: true,
        gravity: "top",
        position: "right",
        backgroundColor: "#615EFC",
    }).showToast()
    </script>
    <?php } ?>
    <!-- Datepicker -->
    <script src="<?=base_url('assets/mazer/');?>extensions/flatpickr/flatpickr.min.js"></script>
    <!-- <script src="<?=base_url('assets/mazer/');?>static/js/pages/date-picker.js"></script> -->
    <script>
    flatpickr(".flatpickr-range-preloaded", {
        locale: {
            rangeSeparator: ' to '
        },
        dateFormat: "Y-m-d",
        mode: "range",
        defaultDate: ["2023-01-01T00:00:00Z", "2023-01-07T00:00:00Z"],
    });
    </script>
    <!-- Chart -->
    <script src="<?=base_url('assets/mazer/');?>extensions/apexcharts/apexcharts.min.js"></script>
    <script>
    var options = {
        series: [{
            name: 'Statistik Produk',
            data: [
                <?php foreach ($total_stok as $stok) : ?> {
                    x: '<?= $stok['nama_produk']; ?>',
                    y: <?= $stok['total_stok']; ?>
                },
                <?php endforeach; ?>
            ]
        }],
        chart: {
            type: 'bar',
            height: 350
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '55%',
                endingShape: 'rounded'
            },
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            show: true,
            width: 2,
            colors: ['transparent']
        },
        xaxis: {
            categories: [
                <?php foreach ($total_stok as $stok) : ?> '<?= $stok['nama_produk']; ?>',
                <?php endforeach; ?>
            ],
        },
        yaxis: {
            title: {
                text: 'Stok'
            }
        },
        fill: {
            opacity: 1
        },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + " items"
                }
            }
        }
    };

    var chart = new ApexCharts(document.querySelector("#chart-total-product"), options);
    chart.render();
    </script>
    <!-- Main Dashboard -->
    <script src="<?=base_url('assets/mazer/');?>static/js/pages/dashboard.js"></script>
</body>

</html>
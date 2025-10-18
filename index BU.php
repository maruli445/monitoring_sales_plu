<?php
session_start();
require_once '../include/my-function.php';

// Reset session data CSV
if (isset($_POST['hapus_csv'])) {
    unset($_SESSION['csv_data']);
    session_destroy();
}

// Upload CSV
if (isset($_POST['upload_csv'])) {
    $tanggal_awal = $_POST['tanggal_awal'];
    $tanggal_akhir = $_POST['tanggal_akhir'];
    $format_tanggal_awal = date('Ymd', strtotime($tanggal_awal));
    $format_tanggal_akhir = date('Ymd', strtotime($tanggal_akhir));
    $periode_tanggal = $format_tanggal_awal . ' s/d ' . $format_tanggal_akhir;

    $file = $_FILES['csv_file']['tmp_name'];
    if (is_uploaded_file($file)) {
        $handle = fopen($file, 'r');
        if ($handle) {
            if (($headers = fgetcsv($handle, 1000, ',')) !== FALSE) {
                $csv_data = [];
                while (($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
                    if (array_filter($data)) {
                        $csv_data[] = $data;
                    }
                }
                fclose($handle);
                $_SESSION['csv_data'] = [
                    'headers' => $headers,
                    'rows' => $csv_data,
                    'periode_tanggal' => $periode_tanggal
                ];
                $_SESSION['upload_success'] = "Data CSV berhasil di upload, silakan proses Data "; 
            } else {
                echo "<script>alert('File CSV kosong atau format salah.')</script>";
            }
        } else {
            echo "<script>alert('Gagal membuka file CSV.')</script>";
        }
    } else {
        echo "<script>alert('Tidak ada file yang diunggah.')</script>";
    }
}

// Pesan keberhasilan upload
if (isset($_SESSION['upload_success'])) {
    $popup_message = $_SESSION['upload_success'];
    unset($_SESSION['upload_success']);
}
?>

<!-- --- end of script form csv ---- -->

<?php require_once '../_/connection.php'; ?>

<?php $title_caption = 'Monitoring Sales PLU'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include '../include/my-head.php'; ?>
    <?php include '../include/menu_bar.php'; ?>
    <style>
        /* tambahan style jika diperlukan */
        .download-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border-radius: 5px;
            font-weight: bold;
            text-decoration: none;
            transition: background 0.3s;
        }
        .download-btn:hover {
            background-color: #0069d9;
        }
        .card {
            margin-top: 30px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        .card-header {
            background-color: #4d94ff;
            color: #fff;
            text-align: center;
            padding: 20px;
        }
        .card-body {
            background-color: #f9f9f9;
            padding: 30px;
        }
        .box {
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body class="igr-form">
<div class="container">

<!-- Form utama untuk laporan (bagian lain tetap) -->
<form role="form" method="get" action="report.php" onsubmit="syncTanggal()">
    <fieldset>
        <div class="panel panel-default">
            <div class="panel-heading" style="background-color:white;">
                <h2><font color="#4d94ff">
                    <span class="glyphicon glyphicon-list-alt"></span> <b>Monitoring Grafik Sales PLU</b></font></h2>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <?php include '../includes-add-on/periodeTanggal.php'; ?>
                </div>
                <div class="col-md-3">
                    <?php include '../includes-add-on/pilihanProdukStockharian.php'; ?>
                </div>
                <div class="col-md-3">
                    <div class="panel panel-default">
                        <div class="panel-heading" style="background-color:white;"><b>Jenis Laporan</b></div>
                        <div class="panel-body">
                            <select class="form-control" name="jenisLaporan" id="jenisLaporan">
                                <option value="2">1. Chart Per-Produk</option>
                                <option value="1">2. Tabel Per-Produk</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="panel-footer" style="background-color:white;">
                <div class="row">
                    <p class="text-right">
                        <button type="reset" class="btn btn-round btn-default">
                            <b><span class="glyphicon glyphicon-trash" aria-hidden="true"></span>&nbsp;Bersihkan</b>
                        </button>
                        <button type="submit" class="btn btn-round btn-default" style="background-color:#4d94ff;">
                            <font color="white"><span class="glyphicon glyphicon-ok" aria-hidden="true"></span>&nbsp;Tampilkan Laporan</font>
                        </button>
                    </p>
                </div>
            </div>
        </div>
    </fieldset>
</form>

<!-- Program Upload CSV -->
<h3 style="color:red;">* Program Upload CSV, Masih Tahap Develop, Silakan Gunakan Menu Per-PLU Diatas</h3>
<h4 style="font-weight: bolder;">TTD Programmer Paok</h4>

<div class="card">
    <div class="card-header" style="background-color:#4d94ff; color:#fff; text-align:center; padding:20px;">
        <h3 style="margin:0; font-family:Arial, sans-serif;">Upload CSV Nya Gess..</h3>
    </div>
    <div class="card-body" style="background-color:#f9f9f9; padding:30px;">
        <!-- Form Upload CSV -->
        <form method="post" enctype="multipart/form-data" action="" style="display:flex; flex-direction:column; align-items:center;">
            <!-- Input File -->
            <div style="width:100%; margin-bottom:20px;">
                <label for="csv_file" style="display:block; margin-bottom:8px; font-weight:bold;">Pilih File CSV</label>
                <input 
                    type="file" 
                    id="csv_file" 
                    name="csv_file" 
                    accept=".csv" 
                    required 
                    style="width:100%; padding:12px; font-size:16px; border:2px dashed #ccc; border-radius:8px; cursor:pointer; transition:border-color 0.3s;"
                    onmouseover="this.style.borderColor='#4d94ff';"
                    onmouseout="this.style.borderColor='#ccc';"
                >
            </div>
            <!-- Periode Tanggal -->
            <div style="width:100%; margin-bottom:20px;">
                <label style="display:block; margin-bottom:8px; font-weight:bold;">Periode Tanggal</label>
                <div style="display:flex; gap:10px; align-items:center; justify-content:space-between;">
                    <input 
                        type="date" 
                        id="tanggal_awal" 
                        name="tanggal_awal" 
                        required 
                        style="flex:1; padding:12px; font-size:16px; border:2px solid #ccc; border-radius:8px;"
                        value="<?php echo isset($_POST['tanggal_awal']) ? $_POST['tanggal_awal'] : date('Y-m-d'); ?>"
                    >
                    <span style="white-space: nowrap; font-weight:bold;">S/D</span>
                    <input 
                        type="date" 
                        id="tanggal_akhir" 
                        name="tanggal_akhir" 
                        required 
                        style="flex:1; padding:12px; font-size:16px; border:2px solid #ccc; border-radius:8px;"
                        value="<?php echo isset($_POST['tanggal_akhir']) ? $_POST['tanggal_akhir'] : date('Y-m-d'); ?>"
                    >
                </div>
            </div>
            <!-- Tombol Upload -->
            <button 
                type="submit" 
                name="upload_csv" 
                style="background-color:#4d94ff; color:#fff; padding:14px 30px; font-size:16px; border:none; border-radius:8px; cursor:pointer; transition:background 0.3s, transform 0.2s;"
                onmouseover="this.style.backgroundColor='#357edd'; this.style.transform='scale(1.05)';"
                onmouseout="this.style.backgroundColor='#4d94ff'; this.style.transform='scale(1)';"
            >
                Upload Nggak Ya ?
            </button>
        </form>
    </div>
    <!-- Tombol download contoh CSV -->
    <div style="text-align:center; margin-top:10px; padding-bottom:15px;">
        <a href="?download_contoh=1" style="text-decoration:none; padding:10px 20px; background-color:#007bff; color:#fff; border-radius:5px; font-weight:bold; transition:background 0.3s;">
            Download Contoh Format CSV
        </a>
    </div>
</div>

<!-- Tombol Proses dan Hapus Data CSV -->
<?php if (isset($_SESSION['csv_data'])): ?>
<div class="box" style="text-align:center; margin-top:20px;">
    <!-- Proses Data -->
    <form method="post" action="proses_grafik_upload.php" style="display:inline-block;">
        <input type="hidden" name="csv_uploaded" value="1" />
        <button type="submit" style="background-color:#2ecc71; color:#fff; border:none; padding:12px 20px; border-radius:5px; cursor:pointer; font-size:16px; transition:background 0.3s, transform 0.2s;"
        onclick="return confirm('Yakin mau proses data?')">
            Proses Data
        </button>
    </form>
    <!-- Hapus Data -->
    <form method="post" style="display:inline-block; margin-left:10px;">
        <button type="submit" name="hapus_csv" onclick="return confirm('Yakin Nih.. Mau Hapus Aku ??');" style="background-color:#e74c3c; color:#fff; border:none; padding:12px 20px; border-radius:5px; cursor:pointer; font-size:16px; transition:background 0.3s, transform 0.2s;">
            Hapus Data
        </button>
    </form>
</div>
<script>
<?php if (isset($popup_message)) { echo "alert('".$popup_message."');"; } ?>
</script>
<?php endif; ?>

</div>  

<?php 
include '../include/footer.php';
include '../include/script-js.php'; 
?>

<!-- Jika ingin menambahkan fungsi sinkronisasi tanggal, uncomment berikut -->
<!--
<script>
function syncTanggal() {
    document.getElementById('tanggalMulai').value = document.getElementById('tanggal_awal').value;
    document.getElementById('tanggalSelesai').value = document.getElementById('tanggal_akhir').value;
}
</script>
-->
</body>
</html>
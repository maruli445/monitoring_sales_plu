<?php
session_start();
require_once '../include/my-function.php';

//Reset data CSV jika diinginkan
if (isset($_POST['hapus_csv'])) {
    unset($_SESSION['csv_data']);
    session_destroy();
}

// if (isset($_POST['hapus_csv'])) {
//     // Hancurkan seluruh session
//     session_destroy();
// }

// Upload CSV
if (isset($_POST['upload_csv'])) {
    $file = $_FILES['csv_file']['tmp_name'];
    if (is_uploaded_file($file)) {
        $handle = fopen($file, 'r');
        if ($handle) {
            if (($headers = fgetcsv($handle, 1000, ',')) !== FALSE) {
                $csv_data = [];
                while (($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
                    $csv_data[] = $data;
                }
                fclose($handle);
                $_SESSION['csv_data'] = [
                    'headers' => $headers,
                    'rows' => $csv_data
                ];
                $_SESSION['upload_success'] = "Data CSV berhasil diunggah. Silakan proses data.";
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

// Ambil pesan keberhasilan
if (isset($_SESSION['upload_success'])) {
    $popup_message = $_SESSION['upload_success'];
    unset($_SESSION['upload_success']);
}

// Download contoh format CSV
if (isset($_GET['download_contoh'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="contoh_format.csv"');

    $delimiter = '|';
    $output = fopen('php://output', 'w');

    // Header kolom
    $headers = ['plu'];
    fputcsv($output, $headers, $delimiter);

    // Contoh data
    $data = [
        ['1708740'],
        ['0000390'],
        ['0000400'],
    ];
    foreach ($data as $row) {
        fputcsv($output, $row, $delimiter);
    }

    fclose($output);
    exit; // Pastikan tidak ada output lain setelah download
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <?php include '../include/my-head.php'; ?>
<link rel="stylesheet" href="css/index.css">
</head>
<body>
  <?php include '../include/menu_bar.php'; ?>

  <div class="container">
    <?php if (isset($popup_message)): ?>
      <script>
        alert("<?php echo addslashes($popup_message); ?>");
      </script>
    <?php endif; ?>

   <!-- Form utama untuk laporan -->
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


    <!-- Form Upload CSV -->
    <div class="card">
      <div class="card-body">
        <h3 style="text-align:center;">Upload CSV File</h3>
       
        <form method="post" enctype="multipart/form-data" style="display:flex; flex-direction:column; align-items:center; text-align:center;">
          <input 
            type="file" 
            name="csv_file" 
            accept=".csv" 
            required 
            style="margin-bottom:15px; padding:10px; font-size:16px; border:2px solid #ccc; border-radius:5px; width:100%; max-width:400px;"
          >
          <button 
            type="submit" 
            name="upload_csv" 
            style="font-size:14px; padding:12px 30px; cursor:pointer; background-color:#28a745; color:#fff; border:none; border-radius:5px; transition:background 0.3s, transform 0.2s;"
            onmouseover="this.style.backgroundColor='#218838'; this.style.transform='scale(1.10)';"
            onmouseout="this.style.backgroundColor='#28a745'; this.style.transform='scale(1)';"
          >
            UPLOAD CSV GAK SIH
          </button>
        </form>
      </div>
       <!-- Tombol download contoh CSV -->
        <div style="text-align:center; margin-top:10px;">
          <a href="?download_contoh=1" class="download-btn">Download Contoh CSV</a>
        </div>
    </div>

    <!-- Tombol Proses dan Hapus Data CSV -->
    <?php if (isset($_SESSION['csv_data'])): ?>
      <div class="box" style="text-align:center; margin-top:20px;">
        <form method="post" action="proses_grafik_upload.php" style="display:inline-block;">
          <input type="hidden" name="csv_uploaded" value="1" />
          <button type="submit" style="background-color:#3498db; color:#fff; border:none; padding:12px 20px; border-radius:5px; cursor:pointer; font-size:16px; transition:background 0.3s, transform 0.2s;">
            Proses Data
          </button>
        </form>
        <form method="post" style="display:inline-block; margin-left:10px;">
          <button type="submit" name="hapus_csv" class="btn btn-danger" onclick="return confirm('Yakin hapus data?');">
            Hapus Data
          </button>
        </form>
      </div>
    <?php endif; ?>

  </div>
</body>
</html>
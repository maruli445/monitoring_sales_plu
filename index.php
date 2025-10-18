<?php
session_start();
require_once '../include/my-function.php';

// Reset data CSV jika diinginkan
if (isset($_POST['hapus_csv'])) {
    unset($_SESSION['csv_data']);
    unset($_SESSION['plu']); 
    session_destroy();
}

// Upload CSV
if (isset($_POST['upload_csv'])) {
    $file = $_FILES['csv_file']['tmp_name'];
    if (is_uploaded_file($file)) {
        $handle = fopen($file, 'r');
        if ($handle) {
            if (($headers = fgetcsv($handle, 1000, ',')) !== FALSE) {
                $csv_data = [];
                $plu_list = []; // Untuk sinkronisasi dengan proses_grafik_upload
                $plu_check = []; // Untuk mengecek duplikasi PLU
                $row_count = 0;
                $has_duplicate = false;
                
                while (($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
                    $row_count++;
                    
                    // Cek limit 50 row
                    if ($row_count > 51) {
                        $_SESSION['error'] = "Batas PLU upload adalah 50 PLU. File Anda melebihi batas.";
                        fclose($handle);
                        header("Location: ".$_SERVER['HTTP_REFERER']);
                        exit;
                    }
                    
                    $csv_data[] = $data;
                    // Ekstrak PLU untuk session yang konsisten
                    $plu = trim($data[0]);
                    if ($plu != '') {
                        // Cek PLU duplikat
                        if (in_array($plu, $plu_check)) {
                            $has_duplicate = true;
                            $_SESSION['error'] = "Data gagal disimpan karena PLU '$plu' dobleh, upload ulang yaa..";
                            fclose($handle);
                            
                            // Hapus data yang sudah tersimpan di session
                            unset($_SESSION['csv_data']);
                            unset($_SESSION['uploaded_plu']);
                            
                            header("Location: ".$_SERVER['HTTP_REFERER']);
                            exit;
                        }
                        
                        $plu_list[] = $plu;
                        $plu_check[] = $plu; // Tambahkan ke array pengecekan
                    }
                }
                fclose($handle);
                
                // Jika semua validasi berhasil
                $_SESSION['csv_data'] = [
                    'headers' => $headers,
                    'rows' => $csv_data
                ];
                
                // Simpan PLU list untuk proses_grafik_upload
                $_SESSION['uploaded_plu'] = $plu_list;
                
                $_SESSION['upload_success'] = "Data CSV berhasil diunggah (" . count($csv_data) . " PLU). Silakan proses data.";
                
            } else {
                $_SESSION['error'] = "File CSV kosong atau format salah.";
            }
        } else {
            $_SESSION['error'] = "Gagal membuka file CSV.";
        }
    } else {
        $_SESSION['error'] = "Tidak ada file yang diunggah.";
    }
    
    // Redirect kembali ke halaman sebelumnya
    header("Location: ".$_SERVER['HTTP_REFERER']);
    exit;
}

// Pesan keberhasilan atau error
if (isset($_SESSION['upload_success'])) {
    $popup_message = $_SESSION['upload_success'];
    unset($_SESSION['upload_success']);
}
if (isset($_SESSION['error'])) {
    $error_message = $_SESSION['error'];
    unset($_SESSION['error']);
}

// Download contoh format CSV
if (isset($_GET['download_contoh'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="contoh_format.csv"');

    $delimiter = '|';
    $output = fopen('php://output', 'w');

    // Header kolom
    fputcsv($output, ['plu'], $delimiter);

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
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
 
  <?php include '../include/my-head.php'; ?>
  
</head>
<body>
  <?php include '../include/menu_bar.php'; ?>
<link rel="stylesheet" href="index-setail.css">
  <div class="container">
    <!-- Pesan pop-up -->
    <?php if (isset($popup_message)): ?>
      <script>
        alert("<?php echo addslashes($popup_message); ?>");
      </script>
    <?php endif; ?>
    <?php if (isset($error_message)): ?>
      <script>
        alert("<?php echo addslashes($error_message); ?>");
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
    <div class="card" style="margin-top:30px;">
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
            UPLOAD CSV
          </button>
        </form>
      </div>
      <!-- Tombol download contoh CSV -->
      <div style="text-align:center; margin-top:10px;">
        <a href="?download_contoh=1" class="download-btn" style="text-decoration:none; color:#fff; background-color:#007bff; padding:8px 15px; border-radius:5px;">Download Contoh CSV</a>
      </div>
    </div>

    <!-- Tombol Proses dan Hapus Data CSV -->
    <?php if (isset($_SESSION['csv_data']) || isset($_SESSION['uploaded_plu'])): ?>
      <div class="box" style="text-align:center; margin-top:20px;">
        <!-- Form proses data -->
        <form method="post" action="proses_grafik_upload.php" style="display:inline-block;">
          <input type="hidden" name="csv_uploaded" value="1" />
          <button type="submit" style="background-color:#3498db; color:#fff; border:none; padding:12px 20px; border-radius:5px; cursor:pointer; font-size:16px; transition:background 0.3s, transform 0.2s;">
            Proses Data
          </button>
        </form>
        <!-- Form hapus data -->
        <form method="post" style="display:inline-block; margin-left:10px;">
            <button type="submit" name="hapus_csv" class="btn btn-danger" onclick="return confirm('Yakin hapus data?');" style="padding:12px 20px; border:none; border-radius:5px; cursor:pointer;">
              Hapus Data
            </button>
          </form>
      </div>
      
      <!-- Debug info -->
      <div style="margin-top:20px; padding:10px; background:#f8f9fa; border-radius:5px;">
        <h4>Data CSV yang Diunggah:</h4>
        <pre><?php 
        if (isset($_SESSION['csv_data'])) {
            echo "Total rows: " . count($_SESSION['csv_data']['rows']) . "\n";
            echo "PLU List: " . implode(', ', $_SESSION['uploaded_plu'] ?? []);
        } else {
            echo "Tidak ada data CSV";
        }
        ?></pre>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
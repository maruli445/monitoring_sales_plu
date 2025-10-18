<?php
$title_caption = 'Service Level';

// Atur nilai default tanggal
$tanggalMulai   = date("Ymd");
$tanggalSelesai = date("Ymd");
$tanggalHariIni = date("Ymd");

// Ambil dari URL 
if (isset($_GET['tanggalMulai']) && $_GET['tanggalMulai'] != "") {
    $tanggalMulai = $_GET['tanggalMulai'];
}
if (isset($_GET['tanggalSelesai']) && $_GET['tanggalSelesai'] != "") {
    $tanggalSelesai = $_GET['tanggalSelesai'];
}

// Views

include '../views/view_stock_harian_chart.php';
include '../includes-add-on/terimaVariableDariForm.php';

// Variabel lain
$orderToko = 0; 
$orderNoPb = 0;
$orderItem = 0;
$orderQty = 0;
$orderRph = 0;

$realToko = 0;
$realNoPb = 0;
$realItem = 0;
$realQty = 0;
$realRph = 0;

// Kode toko dan barang
$kodeTokoOMI = "All";
$kodeMonitoringPLU = "All";
$namaBarang = "All";
$kodePLU = "All";
$kodeBarcode = "All";
$kodeTag = "All";

// Divisi, departemen, kategori
$kodeDivisi = "All";
$kodeDepartemen = "All";
$kodeKategoriBarang = "All";

// Supplier
$kodeSupplier = "All";
$namaSupplier = "All";
$kodeMonitoringSupplier = "All";

// Laporan dan export
$exportExcel = "Off";
$jenisLaporan = "All";
$sortBy = "All";

require_once '../include/constant.php';
require_once '../include/my-function.php';

// Ambil dari GET 
if (isset($_GET['kodeTokoOMI']) && $_GET['kodeTokoOMI'] != "") {
    $kodeTokoOMI = $_GET['kodeTokoOMI'];
}
if (isset($_GET['kodeMonitoringPLU']) && $_GET['kodeMonitoringPLU'] != "") {
    $kodeMonitoringPLU = $_GET['kodeMonitoringPLU'];
}
if (isset($_GET['namaBarang']) && $_GET['namaBarang'] != "") {
    $namaBarang = $_GET['namaBarang'];
}
if (isset($_GET['kodePLU']) && $_GET['kodePLU'] != "") {
    $kodePLU = $_GET['kodePLU'];
}
if (isset($_GET['kodeBarcode']) && $_GET['kodeBarcode'] != "") {
    $kodeBarcode = $_GET['kodeBarcode'];
}
if (isset($_GET['kodeTag']) && $_GET['kodeTag'] != "") {
    $kodeTag = $_GET['kodeTag'];
}
if (isset($_GET['kodeDivisi']) && $_GET['kodeDivisi'] != "") {
    $kodeDivisi = $_GET['kodeDivisi'];
}
if (isset($_GET['kodeDepartemen']) && $_GET['kodeDepartemen'] != "") {
    $kodeDepartemen = $_GET['kodeDepartemen'];
}
if (isset($_GET['kodeKategoriBarang']) && $_GET['kodeKategoriBarang'] != "") {
    $kodeKategoriBarang = $_GET['kodeKategoriBarang'];
}
if (isset($_GET['kodeSupplier']) && $_GET['kodeSupplier'] != "") {
    $kodeSupplier = $_GET['kodeSupplier'];
}
if (isset($_GET['namaSupplier']) && $_GET['namaSupplier'] != "") {
    $namaSupplier = $_GET['namaSupplier'];
}
if (isset($_GET['kodeMonitoringSupplier']) && $_GET['kodeMonitoringSupplier'] != "") {
    $kodeMonitoringSupplier = $_GET['kodeMonitoringSupplier'];
}
if (isset($_GET['exportExcel']) && $_GET['exportExcel'] != "") {
    $exportExcel = $_GET['exportExcel'];
}
if (isset($_GET['jenisLaporan']) && $_GET['jenisLaporan'] != "") {
    $jenisLaporan = $_GET['jenisLaporan'];
}
if (isset($_GET['sortBy']) && $_GET['sortBy'] != "") {
    $sortBy = $_GET['sortBy'];
}

// Ganti spasi menjadi % untuk pencarian
$namaBarang = str_replace(" ", "%", $namaBarang);
$namaSupplier = str_replace(" ", "%", $namaSupplier);
$exportExcel = strtoupper($exportExcel);



switch ($jenisLaporan) {
    case "1":
        include 'query-per-produk.php';
        break;
    case "2":
        include 'query-chart-per-produk.php';
        break;
    case "2B":
        include 'query-per-departemen.php';
        break;
    case "2C":
        include 'query-per-kategori.php';
        break;
    case "6":
        include 'query-per-supplier.php';
        break;
    default:
       
        $query = ""; 
        break;
}




include '../_/connection.php';


$result = pg_query($conn, $query);


if (!$result) {
    echo "Error in query execution: " . pg_last_error($conn);
}


?>
<html lang="en">
<head>
<?php include '../include/my-head.php'; ?>
<?php include '../include/menu_bar.php'; ?>
</head>
<body class="igr-report">
<div class="container-fluid">
  <div class="row">
    <div class="col-lg-12">
      <div class="panel panel-default" style="padding:3px;overflow:auto;width:auto;height:auto;border:5px solid grey" >
        <div class="panel-heading"></div>
        <div class="panel-body">
          <?php
       
          switch ($jenisLaporan) {
              case "1":
                  include 'tabel-per-produk.php';
                  break;
              case "2":
                  include 'chart-per-produk.php';
                  break;
              case "2B":
                  include 'tabel-per-departemen.php';
                  break;
              case "2C":
                  include 'tabel-per-kategori.php';
                  break;
              case "6":
                  include 'tabel-per-supplier.php';
                  break;
              default:
                  echo "Jenis laporan tidak dikenali.";
                  break;
          }
          ?>
        </div><!-- panel-body -->
      </div><!-- panel -->
    </div><!-- col -->
  </div><!-- row -->
</div><!-- container -->


<?php include '../include/script-js.php'; 
include '../include/footer.php';
?>

</body>
</html>
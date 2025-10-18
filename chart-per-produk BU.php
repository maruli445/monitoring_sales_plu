<!DOCTYPE html>
<html>
<head>
    <title>Stock Harian <small>per Produk</small></title>
   
</head>
<body>
<h1>Stock Harian <small>per Produk</small></h1>

<?php




// tampilin data
$dataStock = [];
while ($row = pg_fetch_assoc($result)) {
    $dataStock[] = $row;
}

// Konversi data ke JSON biar bisa dikirim
$jsonStock = json_encode($dataStock);
?>

<!-- Tampilkan tabel data -->
<div class="table-responsive">
    <table class="table table-striped table-hover table-bordered table-nonfluid bayang hidden">
        <thead>
            <tr class="active">
                <th rowspan="2" class="text-center">No</th>
                <th rowspan="2" class="text-center">Tanggal</th>
                <th colspan="3" class="text-center">Divisi</th>
                <th colspan="7" class="text-center">Produk</th>
                <th rowspan="2" class="text-center">Average Cost</th>
                <th colspan="8" class="text-center">Stock Qty (in pcs)</th>
                <th rowspan="2" class="text-center">Saldo Rupiah</th>
                <th rowspan="2" class="text-center">Keterangan</th>					  	
            </tr>
            <tr class="active">
                <th class="text-center">D</th>
                <th class="text-center">Dp</th>
                <th class="text-center">Kb</th>			
                <th class="text-center">PLU</th>
                <th class="text-center">PLU IDM</th>
                <th class="text-center">Nama</th>
                <th class="text-center">Unit</th>
                <th class="text-center">Frac</th>
                <th class="text-center">Tag</th>
                <th class="text-center">Tag IDM</th>
                <th class="text-center">Awal</th>
                <th class="text-center">Terima</th>
                <th class="text-center">Keluar</th>
                <th class="text-center">Sales</th>
                <th class="text-center">Retur</th>
                <th class="text-center">Adj</th>
                <th class="text-center">Intransit</th>
                <th class="text-center">Akhir</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $noUrut = 0;
            // Reset result pointer agar bisa digunakan lagi
            pg_result_seek($result, 0);
            while ($row = pg_fetch_array($result)) {
                $noUrut++;
                if ($noUrut > 10000) { break; }

                echo '<tr>';
                echo '<td align="center">' . $noUrut . '</td>';
                echo '<td align="center" class="text-nowrap">' . $row['sth_periode'] . '</td>';					   					   
                echo '<td align="center">' . $row['sth_k_div'] . '</td>';
                echo '<td align="center">' . $row['sth_k_dep'] . '</td>';
                echo '<td align="center">' . $row['sth_k_kat'] . '</td>';
                echo '<td align="center">' . $row['sth_prdcd'] . '</td>';
                echo '<td align="center">' . $row['prc_pluidm'] . '</td>'; 
                echo '<td align="left" class="text-nowrap">' . $row['sth_nama_barang'] . '</td>';
                echo '<td align="center">' . $row['sth_unit'] . '</td>';
                echo '<td align="right">' . $row['sth_frac'] . '</td>';
                echo '<td align="center">' . $row['sth_tag'] . '</td>';
                echo '<td align="center">' . $row['prc_kodetag'] . '</td>';
                echo '<td align="right">' . number_format($row['sth_avgcost'], 2, '.', ',') . '</td>';
                echo '<td align="right">' . number_format($row['sth_saldoawal'], 0, '.', ',') . '</td>';
                echo '<td align="right">' . number_format($row['sth_trfin'], 0, '.', ',') . '</td>';
                echo '<td align="right">' . number_format($row['sth_trfout'], 0, '.', ',') . '</td>';
                echo '<td align="right">' . number_format($row['sth_sales'], 0, '.', ',') . '</td>';
                echo '<td align="right">' . number_format($row['sth_retur'], 0, '.', ',') . '</td>';
                echo '<td align="right">' . number_format($row['sth_adj'], 0, '.', ',') . '</td>';
                echo '<td align="right">' . number_format($row['sth_intransit'], 0, '.', ',') . '</td>';
                echo '<td align="right">' . number_format($row['sth_saldoakhir'], 0, '.', ',') . '</td>';
                echo '<td align="right">' . number_format($row['sth_saldoakhir_rp'], 0, '.', ',') . '</td>';
                echo '<td align="center"></td>';
                echo '</tr>';
            }
            ?>
        </tbody>
    </table>
</div><!-- close table-responsive -->

<!-- Pilihan tipe chart -->
<h1>Grafik Stock Harian per Produk</h1>
<label for="chartType">Pilih tipe chart:</label>
<select id="chartType" onchange="updateChart()">
    <option value="line" selected>Line</option>
    <option value="bar">Bar</option>
    <option value="pie">Pie</option>
    <option value="doughnut">Doughnut</option>
    <option value="radar">Radar</option>
</select>

<!-- Canvas Chart -->
<canvas id="stockChart" width="1800" height="600"></canvas>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const stockData = <?php echo $jsonStock; ?>;

// ambil data dan taruh di ember
let currentChart = null;

function createChart(chartType) {
    const labels = [...new Set(stockData.map(item => item.sth_periode))];
    const productCodes = [...new Set(stockData.map(item => item.sth_prdcd))];

 const colors = [
    'rgba(0, 51, 102, 0.5)', // biru tua 
    'rgba(0, 51, 102, 0.5)',
    'rgba(0, 51, 102, 0.5)',
   
];

    const datasets = productCodes.map((prd, index) => {
        const dataPerProd = stockData
            .filter(item => item.sth_prdcd === prd)
            .sort((a, b) => new Date(a.sth_periode) - new Date(b.sth_periode));
        const dataValues = dataPerProd.map(item => parseFloat(item.sth_saldoakhir));

        // Untuk chart tipe pie/doughnut, harus satu dataset per produk dan sesuai
        // Untuk line/bar, multiple datasets
        return {
            label: prd,
            data: dataValues,
            borderColor: colors[index % colors.length],
            backgroundColor: colors[index % colors.length],
            fill: chartType === 'line' || chartType === 'bar' ? false : true,
            tension: 0.1
        };
    });

    // Jika chart sudah ada, destroy dulu
    if (currentChart) {
        currentChart.destroy();
    }

    // Buat chart baru
    const ctx = document.getElementById('stockChart').getContext('2d');
    currentChart = new Chart(ctx, {
        type: chartType,
        data: {
            labels: labels,
            datasets: datasets
        },
        options: {
            responsive: false, //agar sesuai dengan ukuran canvas
            maintainAspectRatio: false, //agar sesuai dengan ukuran css
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'Stock Harian per Produk'
                }
            },
            scales: chartType !== 'pie' && chartType !== 'doughnut' ? {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Saldo Akhir'
                    }
                }
            } : {}
        }
    });
}

// pilih chart
function updateChart() {
    const chartType = document.getElementById('chartType').value;
    createChart(chartType);
}

// buat tampil chart
window.onload = function() {
    createChart(document.getElementById('chartType').value);
};
</script>

</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Monitoring Sales PLU <small>per Produk</small></title>
    <style>
        /* Styling optional */
        .table-responsive {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 4px 8px;
            border: 1px solid #ccc;
        }
        canvas {
            margin-bottom: 30px;
        }
        h3 {
            font-weight: bold;
        }
    </style>
    <!-- Pastikan Chart.js dimasukkan terlebih dahulu -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<h1>Monitoring Sales PLU</h1>

<?php include 'filter-tag.php'; ?>

<p></p>

<div class="table-responsive">
    <table class="table table-striped table-hover table-bordered table-nonfluid bayang" hidden>
        <thead>
            <tr class="active">
                <th>No</th>
                <th>Tanggal</th>
                <th>PLU</th>
                <th>Nama Produk</th>
                <th>Member</th>
                <th>Jumlah Member</th>
                <th>Netto</th>
                <th>Margin</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $noUrut = 0;
            $dataByMember = [];

            $result = pg_query($conn, $query);
            while ($row = pg_fetch_assoc($result)) {
                $noUrut++;
                echo "<tr>";
                echo "<td align='center'>{$noUrut}</td>";
                echo "<td align='center'>{$row['dtl_tanggal']}</td>";
                echo "<td align='center'>{$row['dtl_prdcd_ctn']}</td>";
                echo "<td align='left'>{$row['prd_deskripsipanjang']}</td>";
                echo "<td align='center'>{$row['member']}</td>";
                echo "<td align='right'>".number_format($row['jml_member'],0,'.',',')."</td>";
                echo "<td align='right'>".number_format($row['dtl_netto'],0,'.',',')."</td>";
                echo "<td align='right'>".number_format($row['dtl_margin'],0,'.',',')."</td>";
                echo "</tr>";

                // Simpan data untuk grafik per member
                if (!isset($dataByMember[$row['member']])) {
                    $dataByMember[$row['member']] = [];
                }
                $dataByMember[$row['member']][] = [
                    'dtl_tanggal' => $row['dtl_tanggal'],
                    'dtl_netto' => floatval($row['dtl_netto']),
                    'dtl_margin' => floatval($row['dtl_margin']),
                    'jml_member' => floatval($row['jml_member']),
                    'prd_deskripsipanjang' => $row['prd_deskripsipanjang']
                ];
            }
            $jsonDataByMember = json_encode($dataByMember);
            ?>
        </tbody>
    </table>
</div>

<h2>Grafik Monitoring Sales Per Member</h2>

<?php
// Fungsi buat warna berbeda
function generateColor() {
    $r = rand(0,255);
    $g = rand(0,255);
    $b = rand(0,255);
    return ["rgba($r, $g, $b, 0.5)", "rgba($r, $g, $b, 1)"];
}

// Loop tiap member
foreach ($dataByMember as $member => $dataMember) {
    $canvasId = 'salesChart_' . preg_replace('/\s+/', '_', strtolower($member));
    echo "<h3>Member: {$member}</h3>";

    // Siapkan data
    $dates = [];
    $nettoData = [];
    $marginData = [];
    $jmlMemberData = [];
    $deskripsiProduk = '';

    foreach ($dataMember as $index => $item) {
        $dates[] = $item['dtl_tanggal'];
        $nettoData[] = floatval($item['dtl_netto']);
        $marginData[] = floatval($item['dtl_margin']);
        $jmlMemberData[] = floatval($item['jml_member']);

        if ($index === 0) {
            $deskripsiProduk = $item['prd_deskripsipanjang'];
        }
    }

    $jsonDates = json_encode($dates);
    $jsonNetto = json_encode($nettoData);
    $jsonMargin = json_encode($marginData);
    $jsonJmlMember = json_encode($jmlMemberData);

    // Warna
    list($colorNetto, $borderColorNetto) = generateColor();
    list($colorMargin, $borderColorMargin) = generateColor();
    list($colorMember, $borderColorMember) = generateColor();

    // Tampilkan deskripsi di atas grafik
    echo "<h3>{$deskripsiProduk}</h3>";

    // Canvas untuk chart
    echo "<canvas id='{$canvasId}' style='width: 1800px; height: 600px;'></canvas>";

    // Script chart
    echo "<script>
        const ctx_{$canvasId} = document.getElementById('{$canvasId}').getContext('2d');
        const labels_{$canvasId} = {$jsonDates};
        const dataNetto_{$canvasId} = {$jsonNetto};
        const dataMargin_{$canvasId} = {$jsonMargin};
        const dataJmlMember_{$canvasId} = {$jsonJmlMember};
        new Chart(ctx_{$canvasId}, {
            type: 'bar',
            data: {
                labels: labels_{$canvasId},
                datasets: [
                    {
                        label: 'Netto',
                        data: dataNetto_{$canvasId},
                        backgroundColor: '{$colorNetto}',
                        borderColor: '{$borderColorNetto}',
                        borderWidth: 1
                    },
                    {
                        label: 'Margin',
                        data: dataMargin_{$canvasId},
                        backgroundColor: '{$colorMargin}',
                        borderColor: '{$borderColorMargin}',
                        borderWidth: 1
                    },
                    {
                        label: 'Jumlah Member',
                        data: dataJmlMember_{$canvasId},
                        type: 'line',
                        borderColor: '{$borderColorMember}',
                        backgroundColor: '{$colorMember}',
                        fill: false,
                        tension: 0.4,
                        yAxisID: 'y2'
                    }
                ]
            },
            options: {
                responsive: false,
                maintainAspectRatio: false,
                plugins: {
                    title: {
                        display: true,
                        text: 'Sales, Margin, dan Jumlah Member untuk Member: {$member}'
                    }
                },
                scales: {
                    y: {
                        type: 'linear',
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Nilai'
                        }
                    },
                    y2: {
                        type: 'linear',
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Jumlah Member'
                        },
                        grid: {
                            drawOnChartArea: false
                        }
                    }
                }
            }
        });
    </script>";
}
?>
</body>
</html>
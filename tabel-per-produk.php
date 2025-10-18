<!DOCTYPE html>
<html>
<head>
    <title>Monitoring Sales PLU <small>per Produk</small></title>
</head>
<body>
<h1>Monitoring Sales PLU </h1>

<?php include 'filter-tag.php'; 
?>
<p></p>

<div class="table-responsive">
    <table class="table table-striped table-hover table-bordered table-nonfluid bayang">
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

            // jalankan query PostgreSQL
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
            }
            ?>
        </tbody>
        <?php echo $query?>
        
    </table>
</div>
</body>
</html>

<?php
session_start();

// Proses upload CSV dan simpan PLU ke session
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['csvfile']) && $_FILES['csvfile']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['csvfile']['tmp_name'];
        $fileName = $_FILES['csvfile']['name'];

        $ext = pathinfo($fileName, PATHINFO_EXTENSION);
        if (strtolower($ext) !== 'csv') {
            echo "Hanya file CSV yang diizinkan.";
            exit;
        }

        $csvData = [];
        if (($handle = fopen($fileTmpPath, 'r')) !== false) {
            while (($data = fgetcsv($handle, 1000, ",")) !== false) {
                // Asumsikan PLU di kolom pertama (index 0)
                $plu = trim($data[0]);
                if ($plu != '') {
                    $csvData[] = $plu;
                }
            }
            fclose($handle);
        }
        $_SESSION['uploaded_plu'] = $csvData;
        echo "Data CSV berhasil diupload dan disimpan ke session.";
    } else {
        echo "Gagal mengupload file.";
    }
}

// Debug: tampilkan session PLU
echo "<pre>Session PLU: ";
print_r(isset($_SESSION['uploaded_plu']) ? $_SESSION['uploaded_plu'] : 'Session PLU kosong');
echo "</pre>";

// Ambil data PLU dari session jika ada
$pluList = [];
if (isset($_SESSION['uploaded_plu']) && is_array($_SESSION['uploaded_plu'])) {
    $pluList = $_SESSION['uploaded_plu'];
}

// Inisialisasi variabel filter tanggal
$tanggalMulai = '';
$tanggalSelesai = '';

if (isset($_GET['tanggalMulai']) && $_GET['tanggalMulai'] != "" && isset($_GET['tanggalSelesai']) && $_GET['tanggalSelesai'] != "") {
    $tanggalMulai = $_GET['tanggalMulai'];
    $tanggalSelesai = $_GET['tanggalSelesai'];

    // Jika PLU tersedia, proses query data dari database
    if (count($pluList) > 0) {
        require_once '../_/connection-aseli.php';

        // Escape PLU untuk query
        $escapedPLU = array_map('pg_escape_string', $pluList);
        $pluInClause = "'" . implode("', '", $escapedPLU) . "'";

        // Query data berdasarkan PLU dan tanggal
        $query = "select member,to_char(dtl_tanggal, 'DD MON YY') as dtl_tanggal,
        dtl_prdcd_ctn, prd_deskripsipanjang,dtl_netto,dtl_margin,jml_member from
        (select dtl_tanggal,case when coalesce(dtl_memberkhusus, 'N') = 'Y' then 'MERAH' ELSE 'BIRU' END AS Member,
        dtl_prdcd_ctn,
              count(distinct(dtl_cusno))                     as jml_member,
              count(distinct(dtl_struk))                     as struk,
              sum(dtl_qty_pcs)                               as qty_in_pcs,
              trunc(sum(dtl_netto))                          as dtl_netto,
              trunc(sum(dtl_margin))                         as dtl_margin
              from 
              (select 
  dtl_rtype,
  dtl_tanggal,
  dtl_jam,
  dtl_struk,
  dtl_stat,
  dtl_kasir,
  dtl_no_struk,
  dtl_seqno,
  dtl_prdcd_ctn,
  dtl_prdcd,
  dtl_nama_barang,
  dtl_unit,
  dtl_frac,
  dtl_tag,
  dtl_bkp,
  dtl_qty_pcs,
  dtl_qty,
  dtl_harga_jual,
  dtl_diskon,
  case
    when dtl_rtype='S' then dtl_gross
    else dtl_gross * -1
  end as dtl_gross,
  case
    when dtl_rtype='R' then (dtl_netto * -1)
    else dtl_netto
  end as dtl_netto,
  case
    when dtl_rtype='R' then (dtl_hpp * -1)
    else dtl_hpp
  end as dtl_hpp,
  case
    when dtl_rtype='S' then dtl_netto - dtl_hpp
    else (dtl_netto - dtl_hpp) * -1
  end as dtl_margin,
  dtl_k_div,
  dtl_nama_div,
  dtl_k_dept,
  dtl_nama_dept,
  dtl_k_katb,
  dtl_nama_katb,
  dtl_cusno,
  dtl_namamember,
  dtl_memberkhusus,
  dtl_outlet,
  dtl_suboutlet,
  dtl_kategori,
  dtl_sub_kategori,
  dtl_idsegment,
  dtl_nmasegmentasi,
  dtl_tipemember,
  dtl_nohp,
   dtl_belanja_pertama,
   dtl_belanja_terakhir,
   dtl_klikbelanja_pertama,
    dtl_klikbelanja_terakhir,
  dtl_group_member,hgb_kodesupplier as dtl_kodesupplier,
    sup_namasupplier as dtl_namasupplier
from (  select 
    date_trunc('day', trjd_transactiondate) as dtl_tanggal,
    to_char(trjd_transactiondate, 'hh24:mi:ss') as dtl_jam,
    to_char(trjd_transactiondate, 'yyyymmdd') || trjd_create_by || trjd_transactionno || trjd_transactiontype as dtl_struk,
    trjd_cashierstation as dtl_stat,
    trjd_create_by as dtl_kasir,
    trjd_transactionno as dtl_no_struk,
    substr(trjd_prdcd, 1, 6) || '0' as dtl_prdcd_ctn,
    trjd_prdcd as dtl_prdcd,
    prd_deskripsipanjang as dtl_nama_barang,
    prd_unit as dtl_unit,
    prd_frac as dtl_frac,
    coalesce(prd_kodetag, ' ') as dtl_tag,
    trjd_flagtax1 as dtl_bkp,
    trjd_transactiontype as dtl_rtype,
    trim(trjd_divisioncode) as dtl_k_div,
    div_namadivisi as dtl_nama_div,
    substr(trjd_division, 1, 2) as dtl_k_dept,
    dep_namadepartement as dtl_nama_dept,
    substr(trjd_division, 3, 2) as dtl_k_katb,
    kat_namakategori as dtl_nama_katb,
    trjd_cus_kodemember as dtl_cusno,
    cus_namamember as dtl_namamember,
    cus_hpmember as dtl_nohp,
    cus_flagmemberkhusus as dtl_memberkhusus,
    cus_kodeoutlet as dtl_outlet,
    akt.jh_belanja_pertama          as dtl_belanja_pertama,
    akt.jh_belanja_terakhir         as dtl_belanja_terakhir,	
    klik.klik_belanja_pertama          as dtl_klikbelanja_pertama,
    klik.klik_belanja_terakhir         as dtl_klikbelanja_terakhir,
    upper(cus_kodesuboutlet) as dtl_suboutlet,
    crm_kategori as dtl_kategori,
    crm_subkategori as dtl_sub_kategori,
    crm_idsegment as dtl_idsegment,
    seg_nama as dtl_nmasegmentasi,
    trjd_quantity as dtl_qty,
    trjd_unitprice as dtl_harga_jual,
    trjd_discount as dtl_diskon,
    trjd_seqno as dtl_seqno,
    case
      when cus_jenismember = 'T' then 'TMI'
      when cus_flagmemberkhusus = 'Y' then 'KHUSUS'
      when trjd_create_by in ('IDM', 'ID1', 'ID2') then 'IDM'
      when trjd_create_by in ('OMI', 'BKL') then 'OMI'
      else 'REGULER'
    end as dtl_tipemember,
    case
      when cus_flagmemberkhusus = 'Y' then 'GROUP_1_KHUSUS'
      when trjd_create_by = 'IDM' then 'GROUP_2_IDM'
      when trjd_create_by in ('OMI', 'BKL') then 'GROUP_3_OMI'
      when cus_flagmemberkhusus is null and cus_kodeoutlet = '6' then 'GROUP_4_END_USER'
      else 'GROUP_5_OTHERS'
    end as dtl_group_member,
    case
      when prd_unit = 'KG' and prd_frac = 1000 then trjd_quantity
      else trjd_quantity * prd_frac
    end as dtl_qty_pcs,
    case
      when trjd_flagtax1 = 'Y' and trjd_create_by in ('IDM', 'OMI', 'BKL') then trjd_nominalamt * 11.1 / 10
      else trjd_nominalamt
    end as dtl_gross,
    case
      when trjd_divisioncode = '5' and substr(trjd_division, 1, 2) = '39' then
        case
          when 'Y' = 'Y' then trjd_nominalamt
        end
      else
        case
          when coalesce(tko_kodesbu, 'z') in ('O', 'I') then
            case
              when tko_tipeomi in ('HE', 'HG') then
                trjd_nominalamt - (
                  case
                    when trjd_flagtax1 = 'Y' and coalesce(trjd_flagtax2, 'z') in ('Y', 'z') and coalesce(prd_kodetag, 'zz') <> 'Q' then
                      (trjd_nominalamt - (trjd_nominalamt / (1 + (coalesce(prd_ppn, 10) / 100))))
                    else 0
                  end
                )
              else trjd_nominalamt
            end
          else
            trjd_nominalamt - (
              case
                when substr(trjd_create_by, 1, 2) = 'EX' then 0
                else
                  case
                    when trjd_flagtax1 = 'Y' and coalesce(trjd_flagtax2, 'z') in ('Y', 'z') and coalesce(prd_kodetag, 'zz') <> 'Q' then
                      (trjd_nominalamt - (trjd_nominalamt / (1 + (coalesce(prd_ppn, 10) / 100))))
                    else 0
                  end
              end
            )
        end
    end as dtl_netto,
    case
      when trjd_divisioncode = '5' and substr(trjd_division, 1, 2) = '39' then
        case
          when 'Y' = 'Y' then
            trjd_nominalamt - (
              case
                when prd_markupstandard is null then (5 * trjd_nominalamt) / 100
                else (prd_markupstandard * trjd_nominalamt) / 100
              end
            )
        end
      else
        (trjd_quantity / case when prd_unit = 'KG' then 1000 else 1 end) * trjd_baseprice
    end as dtl_hpp
  from 
    tbtr_jualdetail
    left join tbmaster_prodmast on trjd_prdcd = prd_prdcd
    left join tbmaster_tokoigr on trjd_cus_kodemember = tko_kodecustomer
    left join tbmaster_customer on trjd_cus_kodemember = cus_kodemember
    left join tbmaster_customercrm on trjd_cus_kodemember = crm_kodemember
    left join tbmaster_divisi on trjd_division = div_kodedivisi
    left join tbmaster_departement on substr(trjd_division, 1, 2) = dep_kodedepartement
    left join tbmaster_segmentasi on crm_idsegment = seg_id
    left join (select jh_cus_kodemember,
        min(jh_transactiondate) as jh_belanja_pertama,
        max(jh_transactiondate) as jh_belanja_terakhir
        from tbtr_jualheader
        where jh_cus_kodemember is not null
        group by jh_cus_kodemember) akt on trjd_cus_kodemember = akt.jh_cus_kodemember
    left join (select jh_cus_kodemember,
        min(jh_transactiondate) as klik_belanja_pertama,
        max(jh_transactiondate) as klik_belanja_terakhir
        from tbtr_jualheader
        where jh_cus_kodemember is not null
        and JH_CASHIERID in ('ONL') or JH_CASHIERSTATION = '78'
        group by jh_cus_kodemember) klik on trjd_cus_kodemember = klik.jh_cus_kodemember                 
    left join tbmaster_kategori on trjd_division = kat_kodedepartement || kat_kodekategori
    ) dtl
 where to_char(dtl_tanggal,'yyyymmdd') between '" . $tanggalMulai . "' and '" . $tanggalSelesai . "'
 AND dtl_prdct_ctn IN ({$pluInClause})
 --and coalesce(dtl_memberkhusus, 'N') = 'Y'
 --and coalesce(dtl_outlet, ' ') in ('6', ' ')
 AND dtl_tipemember != 'IDM'
 GROUP BY case when coalesce(dtl_memberkhusus, 'N') = 'Y' then 'MERAH' ELSE 'BIRU' END,
 dtl_tanggal,
 dtl_prdcd_ctn
 HAVING coalesce(SUM(dtl_netto),0) <> 0
) x
left join tbmaster_prodmast on dtl_prdcd_ctn=prd_prdcd
        ";

        // Eksekusi query
        $result = pg_query($conn, $query);

        // Proses data hasil query
        $dataPerPLU = [];
        while ($row = pg_fetch_assoc($result)) {
            $plu = $row['dtl_prdcd_ctn'];
            $member = $row['member'];
            if (!isset($dataPerPLU[$plu])) {
                $dataPerPLU[$plu] = [];
            }
            if (!isset($dataPerPLU[$plu][$member])) {
                $dataPerPLU[$plu][$member] = [];
            }
            $dataPerPLU[$plu][$member][] = [
                'dtl_tanggal' => $row['dtl_tanggal'],
                'dtl_netto' => floatval($row['dtl_netto']),
                'dtl_margin' => floatval($row['dtl_margin']),
                'jml_member' => floatval($row['jml_member']),
                'prd_deskripsipanjang' => $row['prd_deskripsipanjang']
            ];
        }
    } else {
        $dataPerPLU = [];
    }
}

// Fungsi untuk generate warna acak
function generateColor() {
    $r = rand(0,255);
    $g = rand(0,255);
    $b = rand(0,255);
    return ["rgba($r, $g, $b, 0.5)", "rgba($r, $g, $b, 1)"];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Grafik Sales PLU per Produk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .filter-form {
            margin-bottom: 20px;
            padding: 10px;
            border: 1px solid #ccc;
            display: inline-block;
            background: #f9f9f9;
        }
        .all-grafik {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .plu-container {
            flex: 1 1 400px;
            border: 1px solid #ccc;
            padding: 10px;
            box-sizing: border-box;
        }
        .plu-title {
            font-weight: bold;
            margin-bottom: 8px;
            font-size: 16px;
        }
        canvas {
            width: 350px !important;
            height: 250px !important;
        }
        .members {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
        }
        .member-box {
            width: 48%;
        }
        .member-title {
            font-weight: bold;
            margin-bottom: 4px;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<h1>Monitoring Sales PLU</h1>

<!-- Form filter tanggal -->
<form method="get" action="" class="filter-form">
    <label for="tanggalMulai">Tanggal Mulai:</label>
    <input type="date" id="tanggalMulai" name="tanggalMulai" required value="<?php echo htmlspecialchars($_GET['tanggalMulai'] ?? ''); ?>">

    <label for="tanggalSelesai">Tanggal Selesai:</label>
    <input type="date" id="tanggalSelesai" name="tanggalSelesai" required value="<?php echo htmlspecialchars($_GET['tanggalSelesai'] ?? ''); ?>">

    <button type="submit">Tampilkan Grafik</button>
</form>

<?php
// Tampilkan grafik jika tanggal diisi dan ada data
if ($tanggalMulai != '' && $tanggalSelesai != ''):
    if (count($pluList) > 0):
        ?>
        <h2>Grafik Sales per PLU dan Member</h2>
        <div class="all-grafik">
        <?php foreach ($pluList as $plu): ?>
            <?php
            $membersData = $dataPerPLU[$plu] ?? [];
            $deskripsiProduk = '';
            if (isset($membersData['MERAH'])) {
                $firstData = reset($membersData['MERAH']);
                $deskripsiProduk = $firstData['prd_deskripsipanjang'];
            } elseif (isset($membersData['BIRU'])) {
                $firstData = reset($membersData['BIRU']);
                $deskripsiProduk = $firstData['prd_deskripsipanjang'];
            }
            ?>
            <div class="plu-container">
                <div class="plu-title">PLU: <?php echo htmlspecialchars($plu); ?> - <?php echo htmlspecialchars($deskripsiProduk); ?></div>
                <div class="members">
                    <!-- Member MERAH -->
                    <?php if (isset($membersData['MERAH'])):
                        $datas = $membersData['MERAH'];
                        $dates = [];
                        $nettoData = [];
                        $marginData = [];
                        $jmlMemberData = [];
                        foreach ($datas as $item) {
                            $dates[] = $item['dtl_tanggal'];
                            $nettoData[] = $item['dtl_netto'];
                            $marginData[] = $item['dtl_margin'];
                            $jmlMemberData[] = $item['jml_member'];
                        }
                        $jsonDates = json_encode($dates);
                        $jsonNetto = json_encode($nettoData);
                        $jsonMargin = json_encode($marginData);
                        $jsonJmlMember = json_encode($jmlMemberData);
                        list($colorNetto, $borderColorNetto) = generateColor();
                        list($colorMargin, $borderColorMargin) = generateColor();
                        list($colorMember, $borderColorMember) = generateColor();
                        $canvasId_merah = 'chart_merah_' . preg_replace('/\s+/', '_', strtolower($plu));
                        ?>
                        <div class="member-box">
                            <div class="member-title">Member MERAH</div>
                            <canvas id="<?php echo $canvasId_merah; ?>"></canvas>
                        </div>
                        <script>
                        const ctx_<?php echo $canvasId_merah; ?> = document.getElementById('<?php echo $canvasId_merah; ?>').getContext('2d');
                        const labels_<?php echo $canvasId_merah; ?> = <?php echo $jsonDates; ?>;
                        const dataNetto_<?php echo $canvasId_merah; ?> = <?php echo $jsonNetto; ?>;
                        const dataMargin_<?php echo $canvasId_merah; ?> = <?php echo $jsonMargin; ?>;
                        const dataJmlMember_<?php echo $canvasId_merah; ?> = <?php echo $jsonJmlMember; ?>;
                        new Chart(ctx_<?php echo $canvasId_merah; ?>, {
                            type: 'bar',
                            data: {
                                labels: labels_<?php echo $canvasId_merah; ?>,
                                datasets: [
                                    { label: 'Netto', data: dataNetto_<?php echo $canvasId_merah; ?>, backgroundColor: '<?php echo $colorNetto; ?>', borderColor: '<?php echo $borderColorNetto; ?>', borderWidth: 1, yAxisID: 'y' },
                                    { label: 'Margin', data: dataMargin_<?php echo $canvasId_merah; ?>, backgroundColor: '<?php echo $colorMargin; ?>', borderColor: '<?php echo $borderColorMargin; ?>', borderWidth: 1, yAxisID: 'y' },
                                    { label: 'Jumlah Member', data: dataJmlMember_<?php echo $canvasId_merah; ?>, type: 'line', borderColor: '<?php echo $borderColorMember; ?>', backgroundColor: '<?php echo $colorMember; ?>', fill: false, tension: 0.4, yAxisID: 'y2' }
                                ]
                            },
                            options: {
                                responsive: false,
                                maintainAspectRatio: false,
                                scales: {
                                    y: { type: 'linear', position: 'left', title: { display: true, text: 'Nilai' } },
                                    y2: { type: 'linear', position: 'right', title: { display: true, text: 'Jumlah Member' }, grid: { drawOnChartArea: false } }
                                }
                            }
                        });
                        </script>
                    <?php endif; ?>

                    <!-- Member BIRU -->
                    <?php if (isset($membersData['BIRU'])):
                        $datas = $membersData['BIRU'];
                        $dates = [];
                        $nettoData = [];
                        $marginData = [];
                        $jmlMemberData = [];
                        foreach ($datas as $item) {
                            $dates[] = $item['dtl_tanggal'];
                            $nettoData[] = $item['dtl_netto'];
                            $marginData[] = $item['dtl_margin'];
                            $jmlMemberData[] = $item['jml_member'];
                        }
                        $jsonDates = json_encode($dates);
                        $jsonNetto = json_encode($nettoData);
                        $jsonMargin = json_encode($marginData);
                        $jsonJmlMember = json_encode($jmlMemberData);
                        list($colorNetto, $borderColorNetto) = generateColor();
                        list($colorMargin, $borderColorMargin) = generateColor();
                        list($colorMember, $borderColorMember) = generateColor();
                        $canvasId_biru = 'chart_biru_' . preg_replace('/\s+/', '_', strtolower($plu));
                        ?>
                        <div class="member-box">
                            <div class="member-title">Member BIRU</div>
                            <canvas id="<?php echo $canvasId_biru; ?>"></canvas>
                        </div>
                        <script>
                        const ctx_<?php echo $canvasId_biru; ?> = document.getElementById('<?php echo $canvasId_biru; ?>').getContext('2d');
                        const labels_<?php echo $canvasId_biru; ?> = <?php echo $jsonDates; ?>;
                        const dataNetto_<?php echo $canvasId_biru; ?> = <?php echo $jsonNetto; ?>;
                        const dataMargin_<?php echo $canvasId_biru; ?> = <?php echo $jsonMargin; ?>;
                        const dataJmlMember_<?php echo $canvasId_biru; ?> = <?php echo $jsonJmlMember; ?>;
                        new Chart(ctx_<?php echo $canvasId_biru; ?>, {
                            type: 'bar',
                            data: {
                                labels: labels_<?php echo $canvasId_biru; ?>,
                                datasets: [
                                    { label: 'Netto', data: dataNetto_<?php echo $canvasId_biru; ?>, backgroundColor: '<?php echo $colorNetto; ?>', borderColor: '<?php echo $borderColorNetto; ?>', borderWidth: 1, yAxisID: 'y' },
                                    { label: 'Margin', data: dataMargin_<?php echo $canvasId_biru; ?>, backgroundColor: '<?php echo $colorMargin; ?>', borderColor: '<?php echo $borderColorMargin; ?>', borderWidth: 1, yAxisID: 'y' },
                                    { label: 'Jumlah Member', data: dataJmlMember_<?php echo $canvasId_biru; ?>, type: 'line', borderColor: '<?php echo $borderColorMember; ?>', backgroundColor: '<?php echo $colorMember; ?>', fill: false, tension: 0.4, yAxisID: 'y2' }
                                ]
                            },
                            options: {
                                responsive: false,
                                maintainAspectRatio: false,
                                scales: {
                                    y: { type: 'linear', position: 'left', title: { display: true, text: 'Nilai' } },
                                    y2: { type: 'linear', position: 'right', title: { display: true, text: 'Jumlah Member' }, grid: { drawOnChartArea: false } }
                                }
                            }
                        });
                        </script>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p style='color: red;'>Tidak ada data untuk rentang tanggal dan PLU yang dipilih.</p>
    <?php endif;
else:
    echo "<p style='color: red;'>Silakan isi tanggal mulai dan selesai untuk menampilkan grafik.</p>";
endif;
?>

</body>
</html>
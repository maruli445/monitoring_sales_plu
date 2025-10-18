<?php
session_start();

// Proses data dari index.php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['csv_uploaded'])) {
    // Data sudah tersimpan di session dari proses upload di index.php
    // Tidak perlu upload ulang, langsung gunakan data dari session
    echo "<div style='background:#d4edda; padding:10px; border-radius:5px; margin:10px 0;'>Data CSV sudah tersedia di session.</div>";
}

// Ambil data PLU dari session (konsisten dengan index.php)
$pluList = [];
if (isset($_SESSION['uploaded_plu']) && is_array($_SESSION['uploaded_plu'])) {
    $pluList = $_SESSION['uploaded_plu'];
}

// Inisialisasi variabel filter tanggal
$tanggalMulai = '';
$tanggalSelesai = '';

// Proses filter tanggal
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
						from   tbtr_jualheader
						where  jh_cus_kodemember is not null
						group  by jh_cus_kodemember)akt on trjd_cus_kodemember = akt.jh_cus_kodemember
    left join (select jh_cus_kodemember,
						       min(jh_transactiondate) as klik_belanja_pertama,
						       max(jh_transactiondate) as klik_belanja_terakhir
						from   tbtr_jualheader
						where  jh_cus_kodemember is not null
            and JH_CASHIERID in ('ONL') or JH_CASHIERSTATION = '78'
						group  by jh_cus_kodemember)klik on trjd_cus_kodemember = klik.jh_cus_kodemember                 
    left join tbmaster_kategori  on trjd_division = kat_kodedepartement || kat_kodekategori)sls
    left join (select m.hgb_prdcd hgb_prdcd,
       m.hgb_kodesupplier,
       s.sup_namasupplier
from tbmaster_hargabeli m
left join tbmaster_supplier s
on m.hgb_kodesupplier = s.sup_kodesupplier
where m.hgb_tipe = '2'
and m.hgb_recordid is null)gb on dtl_prdcd_ctn=hgb_prdcd)dtl
 where to_char(dtl_tanggal,'yyyymmdd') between '" . $tanggalMulai . "' and '" . $tanggalSelesai . "'
            and dtl_prdcd_ctn in (" . $pluInClause . ")
--and coalesce(dtl_memberkhusus, 'N') = 'Y'
		        and dtl_tipemember != 'IDM'
		       -- and coalesce(dtl_outlet, ' ') in ('6', ' ')
		GROUP BY case when coalesce(dtl_memberkhusus, 'N') = 'Y' then 'MERAH' ELSE 'BIRU' END,
         dtl_tanggal,
		dtl_prdcd_ctn
        HAVING coalesce(SUM(dtl_netto),0) <> 0)x
left join tbmaster_prodmast on dtl_prdcd_ctn=prd_prdcd
";

        // Eksekusi query
        $result = pg_query($conn, $query);

        // Proses data hasil query
        $dataPerPLU = [];
        if ($result) {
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
            echo "<div style='color:red;'>Error dalam query: " . pg_last_error($conn) . "</div>";
        }
    } else {
        $dataPerPLU = [];
        echo "<div style='color:orange;'>Tidak ada data PLU dalam session. Silakan upload CSV terlebih dahulu.</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Grafik Sales PLU per Produk</title>
   <link rel="stylesheet" href="setail.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <!-- <script src="pup.js"></script>  File JavaScript terpisah -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<h1>Monitoring Grafik Sales PLU</h1>

<a href="index.php" style="text-decoration:none; color:#007bff; font-weight:bold;">
  ← BACK TO INDEX
</a>


<!-- Debug Session Data -->
<!-- <div class="debug-info">
    <h3>Debug Info:</h3>
    <p>Jumlah PLU dalam session: <?php echo count($pluList); ?></p>
    <p>PLU List: <?php echo implode(', ', $pluList); ?></p>
</div> -->

<!-- Form filter tanggal -->
<form method="get" action="" class="filter-form">
  <label for="tanggalMulai">Tanggal Mulai:</label>
  <div class="input-wrapper">
    <input 
      type="text" 
      id="tanggalMulai" 
      name="tanggalMulai" 
      required 
      placeholder="Pilih tanggal mulai"
      value="<?php echo htmlspecialchars($tanggalMulai); ?>"
    >
    <i class="fas fa-calendar-alt date-icon"></i>
  </div>

  <label for="tanggalSelesai">Tanggal Selesai:</label>
  <div class="input-wrapper">
    <input 
      type="text" 
      id="tanggalSelesai" 
      name="tanggalSelesai" 
      required 
      placeholder="Pilih tanggal selesai"
      value="<?php echo htmlspecialchars($tanggalSelesai); ?>"
    >
    <i class="fas fa-calendar-alt date-icon"></i>
  </div>

  <button type="submit">Tampilkan Grafik</button>
</form>

<script>
flatpickr("#tanggalMulai", { dateFormat: "Y-m-d" });
flatpickr("#tanggalSelesai", { dateFormat: "Y-m-d" });
</script>


<?php
// Tampilkan grafik jika tanggal diisi dan ada data
if ($tanggalMulai != '' && $tanggalSelesai != ''):
    if (count($pluList) > 0 && !empty($dataPerPLU)):
        ?>
        <h2>Grafik Sales per PLU dan Member</h2>
        <div class="main-content">
        <div class="all-grafik">
        <?php foreach ($pluList as $plu): ?>
            <?php
            $membersData = $dataPerPLU[$plu] ?? [];
            if (!empty($membersData)):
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
                            $canvasId_merah = 'chart_merah_' . preg_replace('/[^a-zA-Z0-9]/', '_', $plu);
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
                                        { 
                                            label: 'Netto', 
                                            data: dataNetto_<?php echo $canvasId_merah; ?>, 
                                            backgroundColor: 'rgba(255, 99, 132, 0.5)', 
                                            borderColor: 'rgba(255, 99, 132, 1)', 
                                            borderWidth: 1, 
                                            yAxisID: 'y' 
                                        },
                                        { 
                                            label: 'Margin', 
                                            data: dataMargin_<?php echo $canvasId_merah; ?>, 
                                            backgroundColor: 'rgba(54, 162, 235, 0.5)', 
                                            borderColor: 'rgba(54, 162, 235, 1)', 
                                            borderWidth: 1, 
                                            yAxisID: 'y' 
                                        },
                                        { 
                                            label: 'Jumlah Member', 
                                            data: dataJmlMember_<?php echo $canvasId_merah; ?>, 
                                            type: 'line', 
                                            borderColor: 'rgba(75, 192, 192, 1)', 
                                            backgroundColor: 'rgba(75, 192, 192, 0.2)', 
                                            fill: false, 
                                            tension: 0.4, 
                                            yAxisID: 'y2' 
                                        }
                                    ]
                                },
                                options: {
                                    responsive: false,
                                    maintainAspectRatio: false,
                                    scales: {
                                        y: { 
                                            type: 'linear', 
                                            position: 'left', 
                                            title: { display: true, text: 'Nilai' } 
                                        },
                                        y2: { 
                                            type: 'linear', 
                                            position: 'right', 
                                            title: { display: true, text: 'Jumlah Member' }, 
                                            grid: { drawOnChartArea: false } 
                                        }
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
                            $canvasId_biru = 'chart_biru_' . preg_replace('/[^a-zA-Z0-9]/', '_', $plu);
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
                                        { 
                                            label: 'Netto', 
                                            data: dataNetto_<?php echo $canvasId_biru; ?>, 
                                            backgroundColor: 'rgba(153, 102, 255, 0.5)', 
                                            borderColor: 'rgba(153, 102, 255, 1)', 
                                            borderWidth: 1, 
                                            yAxisID: 'y' 
                                        },
                                        { 
                                            label: 'Margin', 
                                            data: dataMargin_<?php echo $canvasId_biru; ?>, 
                                            backgroundColor: 'rgba(255, 159, 64, 0.5)', 
                                            borderColor: 'rgba(255, 159, 64, 1)', 
                                            borderWidth: 1, 
                                            yAxisID: 'y' 
                                        },
                                        { 
                                            label: 'Jumlah Member', 
                                            data: dataJmlMember_<?php echo $canvasId_biru; ?>, 
                                            type: 'line', 
                                            borderColor: 'rgba(255, 205, 86, 1)', 
                                            backgroundColor: 'rgba(255, 205, 86, 0.2)', 
                                            fill: false, 
                                            tension: 0.4, 
                                            yAxisID: 'y2' 
                                        }
                                    ]
                                },
                                options: {
                                    responsive: false,
                                    maintainAspectRatio: false,
                                    scales: {
                                        y: { 
                                            type: 'linear', 
                                            position: 'left', 
                                            title: { display: true, text: 'Nilai' } 
                                        },
                                        y2: { 
                                            type: 'linear', 
                                            position: 'right', 
                                            title: { display: true, text: 'Jumlah Member' }, 
                                            grid: { drawOnChartArea: false } 
                                        }
                                    }
                                }
                            });
                            </script>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
        </div>
                            </div>
    <?php else: ?>
        <p style='color: red;'>Input Periode Tanggalnya Boss.</p>
    <?php endif;
else:
    if ($tanggalMulai == '' && $tanggalSelesai == '') {
        echo "<p>* Silakan isi tanggal mulai dan selesai untuk menampilkan grafik.</p>";
    }
endif;
?>

</body>
</html>

<!-- <script src="pup.js"></script> -->
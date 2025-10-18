<?php


	
	// filter : kode monitoring plu
	if ($kodeMonitoringPLU != "All" AND $kodeMonitoringPLU != "") {
		$query .= " where in( substr(dtl_prdcd_ctn,1,6) || '0') ";
	}

	

	// filter : nama barang
	if ($namaBarang != "All" AND $namaBarang != "") {
		$query .= " AND UPPER(prd_deskripsipanjang) like upper('$namaBarang%')";
	}
	
	// filter : kode kode plu
	if ($kodePLU != "All" AND $kodePLU != "") {

		$kodePLU = substr('0000000' . $kodePLU, -7);
		
		$query .= " where substr(dtl_prdcd_ctn, 1, 6) || '0' = '$kodePLU' ";

	}

	// 	if ($kodePLU != "All" AND $kodePLU != "") {

	// 	$kodePLU = substr('00000000' . $kodePLU, -7);

	// 	$query .= " AND dtl_prdcd_ctn like '$kodePLU'";
	// }
	
	// filter : kode barcode
	if ($kodeBarcode != "All" AND $kodeBarcode != "") {
		$query .= " AND substr(sth_prdcd,1,6) || '0' in (select substr(brc_prdcd,1,6) || '0' 
			                         from tbmaster_barcode where brc_barcode = :bv_kodeBarcode) ";
	}


	// filter : kode divisi
	if ($kodeDivisi != "All" AND $kodeDivisi != "") {
		$query .= " AND sth_k_div = :bv_kodeDivisi ";
	}

	// filter : kode departemen
	if ($kodeDepartemen != "All" AND $kodeDepartemen != "") {
		$query .= " AND sth_k_dep = :bv_kodeDepartemen ";
	}

	// filter : kode kategori
	if ($kodeKategoriBarang != "All" AND $kodeKategoriBarang != "") {
		$query .= " AND sth_k_dep || sth_k_kat = :bv_kodeKategori ";
	}

	// filter : kode tag
	if ($kodeTag != "All" AND $kodeTag != "") {
		$query .= " AND NVL(sth_tag,' ') = :bv_kodeTag ";
	}

	
	
	// filter : kode supplier
	if ($kodeSupplier != "All" AND $kodeSupplier != "") {
		$query .= " AND pbo_kode_supplier like :bv_kodeSupplier ";
	}

	// filter : nama supplier
	if ($namaSupplier != "All" AND $namaSupplier != "") {
		$query .= " AND pbo_nama_supplier like :bv_namaSupplier ";
	}

	// filter : kode monitoring supplier
	if ($kodeMonitoringSupplier != "All" AND $kodeMonitoringSupplier != "") {
		$query .= " AND pbo_kode_supplier IN (select distinct msu_kodesupplier 
										   from tbtr_monitoringsupplier 
										  where msu_kodemonitoring = :bv_kodeMonitoringSupplier) ";
	}

?>

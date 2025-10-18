<?php
	
	// binding : tanggal mulai
	if ($tanggalMulai != "All" AND $tanggalMulai != "") {
		oci_bind_by_name($stid, ":bv_tanggalMulai", $tanggalMulai);
	}
	
		// binding : tanggal mulai
	if ($tanggalSelesai != "All" AND $tanggalSelesai != "") {
		oci_bind_by_name($stid, ":bv_tanggalSelesai", $tanggalSelesai);
	}
	
		
	// binding : kode toko OMI
	if ($kodeTokoOMI != "All" AND $kodeTokoOMI != "") {
		
		oci_bind_by_name($stid, ":bv_kodeTokoOMI", $kodeTokoOMI);
	}
	

	

	// binding : nama barang
	if ($namaBarang != "All" AND $namaBarang != "") {
		$namaBarang = '%' . strtoupper($namaBarang) .'%' ;
		oci_bind_by_name($stid, ":bv_namaBarang", $namaBarang);
	}
	
	

	// binding : kode kode plu
	if ($kodePLU != "All" AND $kodePLU != "") {
		oci_bind_by_name($stid, ":bv_kodePLU", $kodePLU);
	}
	

	// binding : kode barcode
	if ($kodeBarcode != "All" AND $kodeBarcode != "") {
		oci_bind_by_name($stid, ":bv_kodeBarcode", $kodeBarcode);
	}

	// binding : kode monitoring plu
	if ($kodeMonitoringPLU != "All" AND $kodeMonitoringPLU != "") {
		$kodeMonitoringPLU = strtoupper($kodeMonitoringPLU);
		oci_bind_by_name($stid, ":bv_kodeMonitoringPLU", $kodeMonitoringPLU);
	}

	
	// binding : kode divisi
	if ($kodeDivisi != "All" AND $kodeDivisi != "") {
		oci_bind_by_name($stid, ":bv_kodeDivisi", $kodeDivisi);
	}

	// binding : kode depatemen
	if ($kodeDepartemen != "All" AND $kodeDepartemen != "") {
		oci_bind_by_name($stid, ":bv_kodeDepartemen", $kodeDepartemen);
	}

		// binding : kode kategori
	if ($kodeKategoriBarang != "All" AND $kodeKategoriBarang != "") {
		oci_bind_by_name($stid, ":bv_kodeKategori", $kodeKategoriBarang);
	}
	
	
	// binding : kode tag
	if ($kodeTag != "All" AND $kodeTag != "") {
		oci_bind_by_name($stid, ":bv_kodeTag", $kodeTag);
	}
	

	// binding : kode supplier
	if ($kodeSupplier != "All" AND $kodeSupplier != "") {
		$kodeSupplier = '%' . strtoupper($kodeSupplier) .'%' ;
		oci_bind_by_name($stid, ":bv_kodeSupplier", $kodeSupplier);
	}

	

	// binding : nama supplier
	if ($namaSupplier != "All" AND $namaSupplier != "") {
		$namaSupplier = '%' . strtoupper($namaSupplier) .'%' ;
		oci_bind_by_name($stid, ":bv_namaSupplier", $namaSupplier);
	}
	
	// binding : kode monitoring supplier
	if ($kodeMonitoringSupplier != "All" AND $kodeMonitoringSupplier != "") {
		// kodeMonitoringSupplier hanya 1 char
  		$kodeMonitoringSupplier = substr(ltrim(strtoupper($kodeMonitoringSupplier)),0,1);
		oci_bind_by_name($stid, ":bv_kodeMonitoringSupplier", $kodeMonitoringSupplier);
	}

?>

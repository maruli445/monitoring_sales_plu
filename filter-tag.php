<?php
	echo '<p> Periode: ';
    echo '<span class="badge">' . tanggalIND($tanggalMulai) . '</span>';
    echo ' s.d. ';
    echo '<span class="badge">' . tanggalIND($tanggalSelesai) . '</span>';
    


    // tag : kode toko OMI
	if ($kodeTokoOMI != "All" AND $kodeTokoOMI != "") {
		echo ' <span class="badge">Kode OMI: ' . $kodeTokoOMI . '</span>';
	}
	
	// tag : kode monitoring plu
	if ($kodeMonitoringPLU != "All" AND $kodeMonitoringPLU != "") {
		echo ' <span class="badge"> Monitoring PLU: ' . $kodeMonitoringPLU . '</span>';
	}

	// tag : nama barang
	if ($namaBarang != "All" AND $namaBarang != "") {
		echo ' <span class="badge">Nama Barang: ' . $namaBarang . '</span>';
	}
	
	// tag : kode kode plu
	if ($kodePLU != "All" AND $kodePLU != "") {
		echo ' <span class="badge">PLU: ' . $kodePLU . '</span>';
	}
	
	// tag : kode barcode
	if ($kodeBarcode != "All" AND $kodeBarcode != "") {
		echo ' <span class="badge">Barcode: ' . $kodeBarcode . '</span>';
	}


	// tag : kode divisi
	if ($kodeDivisi != "All" AND $kodeDivisi != "") {
		echo ' <span class="badge">Divisi: ' . $kodeDivisi . '</span>';
	}

	// tag : kode departemen
	if ($kodeDepartemen != "All" AND $kodeDepartemen != "") {
		echo ' <span class="badge">Departemen: ' . $kodeDepartemen . '</span>';
	}


	// tag : kode kategori
	if ($kodeKategoriBarang != "All" AND $kodeKategoriBarang != "") {
		echo ' <span class="badge">Kategori: ' . substr($kodeKategoriBarang,2,2) . '</span>';
	}



	// tag : kode tag
	if ($kodeTag != "All" AND $kodeTag != "") {
		echo ' <span class="badge">Kode Tag: ' . $kodeTag . '</span>';
	}

	// tag : kode supplier
	if ($kodeSupplier != "All" AND $kodeSupplier != "") {
		echo ' <span class="badge">Kode Supplier: ' . $kodeSupplier . '</span>';
	}

	// tag : nama supplier
	if ($namaSupplier != "All" AND $namaSupplier != "") {
		echo ' <span class="badge">Nama Supplier: ' . $namaSupplier . '</span>';
	}

	// tag : kode monitoring supplier
	if ($kodeMonitoringSupplier != "All" AND $kodeMonitoringSupplier != "") {
		echo ' <span class="badge">Monitoring Supplier: ' . $kodeMonitoringSupplier . '</span>';
	}
	
	echo '</p>';
?>
<?php
	$query = "SELECT 
				  pbo_div,
				  pbo_dept,
				  pbo_katb,
				  pbo_pluigr,
				  pbo_nama_barang,
				  pbo_unit,
				  pbo_frac,
				  pbo_tag,
				  pbo_kode_supplier,
				  pbo_nama_supplier,
				  COUNT(distinct (pbo_kode_omi))                         AS pbo_toko_order,
				  SUM(CASE WHEN pbo_recordid >= '4' THEN 1 ELSE 0 END)   AS pbo_toko_real,
				  ROUND(COUNT(distinct (CASE WHEN pbo_recordid >= '4' THEN pbo_kode_omi END)) 
				  	  / COUNT(distinct (pbo_kode_omi))  * 100)           AS pbo_toko_pct,
				  SUM(pbo_qtyorder)                                      AS pbo_qty_order,
				  SUM(pbo_qtyrealisasi)                                  AS pbo_qty_real,
				  ROUND(SUM(pbo_qtyrealisasi) / SUM(pbo_qtyorder) * 100) AS pbo_qty_pct,
				  SUM(pbo_nilaiorder)                                    AS pbo_rph_order,
				  SUM(pbo_ttlnilai)                                      AS pbo_rph_real,
				  ROUND(SUM(pbo_ttlnilai) / SUM(pbo_nilaiorder) * 100)   AS pbo_rph_pct,
				  MIN(pbo_stock) AS pbo_stock,
				  MIN(pbo_pkmt)  AS pbo_pkmt,
				  MIN(pbo_po_outstanding) AS pbo_po_outstanding
				FROM  {$viewServiceLevelOmi} 
				WHERE  pbo_qtyrealisasi = 0 ";

	
	include 'filter-query.php';
	$query .= "	GROUP BY pbo_div,pbo_dept,pbo_katb,pbo_pluigr,pbo_nama_barang,pbo_unit,pbo_frac,pbo_tag, pbo_kode_supplier, pbo_nama_supplier ";
	$query .= "	ORDER BY pbo_div,pbo_dept,pbo_katb,pbo_nama_barang ";
	

?>
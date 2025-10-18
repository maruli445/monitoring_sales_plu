<?php
	$query = "SELECT pbo_tanggal,
				  COUNT(distinct (pbo_kode_omi))                         AS pbo_toko_order,
				  COUNT(pbo_pluigr)                                      AS pbo_item_order,
				  SUM(CASE WHEN pbo_recordid >= '4' THEN 1 ELSE 0 END)   AS pbo_item_real,
				  ROUND(SUM(CASE WHEN pbo_recordid >= '4' THEN 1 ELSE 0 END) / COUNT(pbo_pluigr)  * 100) as pbo_item_pct,
				  SUM(pbo_qtyorder)                                      AS pbo_qty_order,
				  SUM(pbo_qtyrealisasi)                                  AS pbo_qty_real,
				  ROUND(SUM(pbo_qtyrealisasi) / SUM(pbo_qtyorder) * 100) AS pbo_qty_pct,
				  SUM(pbo_nilaiorder)                                    AS pbo_rph_order,
				  SUM(pbo_ttlnilai)                                      AS pbo_rph_real,
				  ROUND(SUM(pbo_ttlnilai) / SUM(pbo_nilaiorder) * 100)   AS pbo_rph_pct
				FROM  {$viewServiceLevelOmi} 
				WHERE  pbo_tanggal IS NOT NULL ";

	
	include 'filter-query.php';
	$query .= "	GROUP BY pbo_tanggal ";
	$query .= "	ORDER BY pbo_tanggal ";
	

?>
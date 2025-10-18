<h1>Service Level OMI <small>per Tanggal</small></h1>
          
	<!-- tampilkan tag filter -->  
	<?php include 'filter-tag.php'; ?>

	<p></p>



      	<div class="table-responsive">
            <table class="table table-striped table-hover table-bordered table-nonfluid bayang">
            	

				<thead>

					<tr class="active">
					  	<th rowspan="2" class="text-center">#</th>
					  	<th rowspan="2" class="text-center">Tanggal</th>
					  	<th rowspan="2" class="text-center">Toko</th>

					  	<th colspan="3" class="text-center">Item</th>
					  	<th colspan="3" class="text-center">Qty</th>
					  	<th colspan="3" class="text-center">Rupiah</th>
					  	<th rowspan="2" class="text-center">Keterangan</th>
					  	
				  	</tr>




				  <tr class="active">
				  
				  

				  <th class="text-center">Order</th>
				  <th class="text-center">Realisasi</th>
				  <th class="text-center">%</th>

				  <th class="text-center">Order</th>
				  <th class="text-center">Realisasi</th>
				  <th class="text-center">%</th>

				  <th class="text-center">Order</th>
				  <th class="text-center">Realisasi</th>
				  <th class="text-center">%</th>

				  </tr>
				</thead> 
				
				<tbody>
				  <?php
				  
					// Fetch each row in an associative array
					$noUrut = 0;
					


					while ($row = oci_fetch_array($stid, OCI_RETURN_NULLS+OCI_ASSOC)) {
					  $noUrut ++;
					  
					   print '<tr>';
					   echo '<td align="right">'  . $noUrut . '</td>';
					   echo '<td align="center">' . $row['PBO_TANGGAL'] . '</td>';
					   echo '<td align="right">' . $row['PBO_TOKO_ORDER'] . '</td>';
					   //echo '<td align="center">' . $row['PBO_KODE_OMI'] . '</td>';
					   //echo '<td align="left">' . $row['PBO_NAMA_OMI'] . '</td>';
					   
					   echo '<td align="right">'  . number_format($row['PBO_ITEM_ORDER'], 0, '.', ',') . '</td>';
					   echo '<td align="right">'  . number_format($row['PBO_ITEM_REAL'], 0, '.', ',') . '</td>';
					   echo '<td align="right">'  . number_format($row['PBO_ITEM_PCT'], 0, '.', ',') . '</td>';

					   echo '<td align="right">'  . number_format($row['PBO_QTY_ORDER'], 0, '.', ',') . '</td>';
					   echo '<td align="right">'  . number_format($row['PBO_QTY_REAL'], 0, '.', ',') . '</td>';
					   echo '<td align="right">'  . number_format($row['PBO_QTY_PCT'], 0, '.', ',') . '</td>';

					   echo '<td align="right">'  . number_format($row['PBO_RPH_ORDER'], 0, '.', ',') . '</td>';
					   echo '<td align="right">'  . number_format($row['PBO_RPH_REAL'], 0, '.', ',') . '</td>';
					   echo '<td align="right">'  . number_format($row['PBO_RPH_PCT'], 0, '.', ',') . '</td>';
					   
					   echo '<td align="center">&nbsp</td>';

					    $orderToko    += $row['PBO_TOKO_ORDER'];
					   	$orderItem    += $row['PBO_ITEM_ORDER'];
					    $orderQty     += $row['PBO_QTY_ORDER'];
					    $orderRph     += $row['PBO_RPH_ORDER'];

					    $realItem     += $row['PBO_ITEM_REAL'];    
					    $realQty      += $row['PBO_QTY_REAL'];
					    $realRph      += $row['PBO_RPH_REAL'];

					   }

					  print '</tr>';

				  ?>
				</tbody>

				<tfoot>

					<tr class="active">
						<td colspan="2" align="center">Total</td>
						<?php
							if ($orderItem > 0) {
								echo '<td align="right">'  . number_format($orderToko, 0, '.', ',') . '</td>';						
								echo '<td align="right">'  . number_format($orderItem, 0, '.', ',') . '</td>';
								echo '<td align="right">'  . number_format($realItem, 0, '.', ',') . '</td>';
								echo '<td align="right">'  . number_format(round($realItem/$orderItem * 100), 0, '.', ',') . '</td>';

								echo '<td align="right">'  . number_format($orderQty, 0, '.', ',') . '</td>';						
								echo '<td align="right">'  . number_format($realQty, 0, '.', ',') . '</td>';
								echo '<td align="right">'  . number_format(round($realQty/$orderQty * 100), 0, '.', ',') . '</td>';

								echo '<td align="right">'  . number_format($orderRph, 0, '.', ',') . '</td>';						
								echo '<td align="right">'  . number_format($realRph, 0, '.', ',') . '</td>';
								echo '<td align="right">'  . number_format(round($realRph/$orderRph * 100), 0, '.', ',') . '</td>';
							}
						?>
						<td colspan="1" align="center">&nbsp;</td>
					</tr>

				</tfoot>

            </table>
      	</div><!-- close table-responsive -->

      	
    

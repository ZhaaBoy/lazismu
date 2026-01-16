<?php include 'head_admin.php';
	 include 'config/config.php'; 

	$result=tampildatatransaksi();
	$result2=tampiljumlahtransaksiperid();
?>

<link rel="stylesheet" type="text/css" href="media/css/dataTables.bootstrap.css">

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    

    <!-- Main content -->
   <section class="content">

	<h3>Tabel data transaksi</h3>
			
	<!-- <?php while ($d = mysqli_fetch_assoc($result2)) { ?> -->
			
		<h3>Total Pemasukan Zakat Rp. <?= rupiah($d['jumlah']);?></h3>
			
		<?php
			// Query SQL untuk menghitung jumlah baris data pada tabel
			$sql = "SELECT COUNT(*) as total FROM transaksi";
			$result3 = $konek->query($sql);

			// Ambil nilai total dari hasil query
			if ($result->num_rows > 0) {
				$row = $result3->fetch_assoc();
				$total_data = $row["total"];
			} else {
				$total_data = 0;
			}

			// Tutup koneksi ke database (tidak diperlukan jika menggunakan include)
			$konek->close();

			// Tampilkan jumlah data
			echo "<b>Total Jumlah transaksi : <b>" . $total_data;
				
		?>

	<?php } ?>

				<div class="well">	
					<table id="muzakki" class="table table-bordered">
		                <thead>
		                    <tr>
		                        <th>No.</th>
		                        <th>Nomor Transaksi</th>
		                        <th>Nama Muzakki</th>
		                        <th>Jenis Transaksi Zakat</th>
		                        <th>Jumlah Pembayaran</th>
		                        <th>Status</th>
								<th>Keterangan</th>
		                        <th>Cek Pembayaran</th>

		                    </tr>
		                </thead>
		                
		                 <tbody>
			                <?php

			                $no = 1;
			                while ($a = mysqli_fetch_assoc($result)) {
			                
			                ?>
		 
		                <tr>
		                    <td><?php echo  $no;?></td>
		                    <td><?php echo  $a['no_transaksi']; ?></td>		                   
		                    <td><?php echo  $a['nama']; ?></td>
		                    <td><?php echo  $a['jenis_transaksi']; ?></td>
							<td>Rp. <?php echo  rupiah($a['jumlah_bayar']); ?></td>

		                    

							<td>
								<?php if($a['status']=="1"){
									echo "<span style='background-color: #ffc107; color: #fff; padding: 5px 10px; border-radius: 5px;'>Konfirmasi</span>";
								} elseif($a['status']=="2"){
									echo "<span style='background-color: #28a745; color: #fff; padding: 5px 10px; border-radius: 5px;'>Lunas</span>";
								} else {
									echo "<span style='background-color: #dc3545; color: #fff; padding: 5px 10px; border-radius: 5px;'>Ditolak</span>";
								} ?>
							</td>

							
							<!-- <td><?php echo  $a['keterangan']; ?></td> -->

							<td><?php echo  $a['keterangan']; ?></td>
		                    <td><a href="cek_transaksi.php?id=<?= $a['id'];?>" class="btn btn-primary btn-primary"><span class="glyphicon glyphicon-edit"></span> Periksa</a></td>
		                </tr>
		                    <?php
		                    $no++;
		                    }
		                    ?>

		                </tbody>
		            </table>  
				</div>


   </section>


</div>

        <script src="media/js/jquery.dataTables.min.js"></script>
        <script src="media/js/dataTables.bootstrap.js"></script>
        <script>
            $(document).ready( function () {
    			$('#muzakki').DataTable({
    				responsive:true
    			});
			} );
        </script> 


<?php include 'foot_admin.php'; ?>
<?php
	include 'head_user.php';
	include 'phpqrcode/qrlib.php';

	if(empty($_SESSION['iduser'])){ ?>
  	<script>document.location.href = 'index.php';</script>
<?php }else{

unset($_SESSION['a']);

$id=$_SESSION['iduser'];
$result=tampilprofil($id);
$result2=tampiltransaksiperid($id);
$result3=tampiljumlahbayarperid($id);
$result4=tampiltransaksikonfirmasi($id);
$result5=tampiltransaksigagal($id);
?>
<style>
	.profil{
		clear: both;
	}

	#profile {
		background-color: #00aeef;
		border:0px;
		}

	.well{
		background-color: white;
		border: 1px solid black;
	}

	#edit{
		background-color: #022646;
	}

	.col-sm-5 {
		display: none;
	}

	.nav-tabs>li.active>a, .nav-tabs>li.active>a:focus, .nav-tabs>li.active>a:hover{
		background-color: #42b549;
		color: white;
	}
</style>

<link rel="stylesheet" type="text/css" href="admin/media/css/dataTables.bootstrap.css">

<?php
	$tempdir = "img/qrcode/"; //<-- Nama Folder file QR Code kita nantinya akan disimpan
	if (!file_exists($tempdir))#kalau folder belum ada, maka buat.
		mkdir($tempdir);
?>

<ul class="nav nav-tabs">
    <!-- <li class="active"><a data-toggle="tab" href="#home">Transaksi Anda</a></li>  -->
	<li class="active"><a data-toggle="tab" href="#menu1">Transaksi Anda <b>:</b> <?php $total=mysqli_num_rows($result2); echo "<strong>".$total."</strong>"; ?></a></li>
							
	<li><a data-toggle="tab" href="#menu2">Menunggu Konfirmasi <b>:</b> <?php $total=mysqli_num_rows($result4); echo "<strong>".$total."</strong>"; ?></a></li>
    
	<li><a data-toggle="tab" href="#menu3">Transaksi Ditolak <b>:</b> <?php $total=mysqli_num_rows($result5); echo "<strong>".$total."</strong>"; ?></a></li>
	
</ul>
<br>
<div class="tab-content">
	<div id="menu1" class="tab-pane fade in active">
		<!-- <div id="menu1" class="tab-pane fade"> -->
			<?php while ($d = mysqli_fetch_assoc($result3)) { ?>
			<div class="panel panel-default">
				<div class="panel-heading">Total Transaksi Anda Rp. <?= rupiah($d['jumlah']);?>
					<?php } ?>
				</div>
				<div class="panel-body">
					<table id="transaksi" class="table table-bordered">
						<thead>
							<tr>
								<th>No</th>
								<th>Nomor Transaksi</th>
								<th>Nama</th>
								<th>Jenis Transaksi</th>
								<th>jumlah Bayar</th>
								<th>Status</th>
							</tr>
						</thead>
						
						<tbody>
							<?php
							$no = 1;
							while ($a = mysqli_fetch_assoc($result2)) {?>
							<tr>
								<td><?php echo  $no;?></td>
								<td><?php echo  $qr=$a['no_transaksi']; ?></td>
								<td><?php echo  $a['nama']; ?></td>
								<td><?php echo  $a['jenis_transaksi']; ?></td>
								<td>Rp. <?php echo  rupiah($a['jumlah_bayar']); ?></td>
								<td><?php if($a['status']=="2"){ ?>
									<style>
										@keyframes blink-animation {
											0% { opacity: 1; }
											50% { opacity: 0; }
											100% { opacity: 1; }
										}

										.blink-button {
											animation: blink-animation 2s infinite; /* Durasi animasi 2 detik */
										}
										</style>
									<a data="<?php 
										echo 
										"No Transaksi		: ".$a['no_transaksi']."<br>".
										"Nama				: ".$a['nama']."<br>".
										"Jenis Transaksi	: ".$a['jenis_transaksi']."<br>".
										"Jumlah Bayar		: Rp. ".rupiah($a['jumlah_bayar'])."<br>".
										"Nama Bank	: ".$a['nama_bank']."<br>".
										"Dari Rekening	: ".$a['no_rekening']."<br>".
										"Pembayaran Atas Nama	: ".$a['atas_nama']."<br>".
										"Bank Tujuan	: ".$a['rekening_bank_tujuan']."<br>".
										"Tanggal Pembayaran	: ".$a['tgl_bayar']."<br>".
										"Keterangan	: ".$a['keterangan']."<br>".

										"<hr>".
										"<center>"."<img width='15%' src='img/qrcode/$qr.jpg'>"."<br>".
										"<b>LazisMu - Kota Tangerang"."<br>".
										date_default_timezone_set("Asia/Jakarta").date('Y-m-d h:i:sa')."<br/>".
										"<a target=blank href='cetakbuktitransaksi.php?no=$a[no_transaksi]' class='btn btn-success'><span class='glyphicon glyphicon-print'></span> Cetak</a>";

										
										
										?>" class="btn btn-info aku blink-button"><span class="glyphicon glyphicon-ok"></span> Lunas</a>
										
										<?php }?>	

										<?php

										$isi_teks = $qr;
										$namafile = $qr.".jpg";
										$quality = 'H'; //ada 4 pilihan, L (Low), M(Medium), Q(Good), H(High)
										$ukuran = 5; //batasan 1 paling kecil, 10 paling besar
										$padding = 0;

										QRCode::png($isi_teks,$tempdir.$namafile,$quality,$ukuran,$padding);
										?>

								</td>
							</tr>
								<?php
								$no++;
								}
								?>

						</tbody>
					
					</table> 
					<p>" klik tanda  <b>Lunas</b> untuk mencetak <b>Bukti Transaksi</b></p>

				</div>
		</div> 
		<script>
			$(function(){
			$(document).on('click','.aku',function(e){
			e.preventDefault();
			$("#myModal").modal('show');
			$.post('tampilmodal.php',
			{id:$(this).attr('data')},
			function(html){
				$(".modal-body").html(html);
			}   
			);
			});
			});
		</script>

		<div id="myModal" class="modal fade" role="dialog">
		  	<div class="modal-dialog">
			<!-- Modal content-->
		    <div class="modal-content">
		      <div class="modal-header">
		        <button type="button" class="close" data-dismiss="modal">&times;</button>
		        <h4 class="modal-title">Bukti Transaksi</h4>
		    </div>
		    <div class="modal-body">
		       
		    </div>
		    
		</div>

		</div>
		</div>
    </div>

    <div id="menu2" class="tab-pane fade">
	
	    <div class="panel panel-default">
	  	<div class="panel-heading">Konfirmasi Pembayaran Anda</div>
	  		<div class="panel-body">

			  <!-- <table class="table table-striped table-bordered table-sm">
				<table border="1" style="width: 100%"> -->
			  
			<table id="konfirmasi" class="table table-striped table-bordered table-sm" style="width: 100%">
		            <thead >

						<tr style="background-color: lightgrey">
							<th width="1%">No.</th>
						
							<th width="10%">Nomor Transaksi</th>
							<th width="50%">Nama</th>
							<th width="auto">Jenis Transaksi</th>
							<th width="40%">jumlah Bayar</th>
							<th width="1%">Status</th>
						</tr>
		            </thead>
		            
					<tbody>
			        	<?php
							$no = 1;
							while ($a = mysqli_fetch_assoc($result4)) {
			            ?>
		 
		                <tr>
		                    <td><?php echo  $no;?></td>
		                    <td><?php echo  $a['no_transaksi']; ?></td>
		                    <td><?php echo  $a['nama']; ?></td>
		                    <td><?php echo  $a['jenis_transaksi']; ?></td>
		                    <td>Rp. <?php echo  rupiah($a['jumlah_bayar']); ?></td>
		                
							<td>
								
								<style>
									@keyframes blink-animation {
										25% { opacity: 1; }
										50% { opacity: 0; }
										100% { opacity: 1; }
									}

									.btn-blink {
										animation: blink-animation 2s infinite;
									}
								</style>

								<?php if($a['status'] == "1") { ?>
									<a href='konfirmasi_bayar.php' class='btn btn-warning '>Tunggu Konfirmasi</a>
								<?php } ?>
							</td>
		                </tr>
		                
						<?php
		                $no++;
		                }
		                ?>

		            </tbody>
		        </table>
	  		</div>
		</div>
    </div>

    <div id="menu3" class="tab-pane fade">
	 <div class="panel panel-default">
  			<div class="panel-heading">Pembayaran Ditolak</div>
  			<div class="panel-body">
  				<!-- <table id="ditolak" class="table table-bordered"> -->
				  <table id="ditolak" class="table table-bordered" class="table table-bordered" style="width: 100%">
		                <thead>
		                    <tr>
		                        <th>No</th>
		                        <th>Nomor Transaksi</th>
		                        <th>Nama</th>
		                        <th>Jenis Transaksi</th>
		                        <th>jumlah Bayar</th>
		                        <th>Status</th>
		                    </tr>
		                </thead>
		                
		                 <tbody>
			                <?php

			                $no = 1;
			                while ($a = mysqli_fetch_assoc($result5)) {
			                
			                ?>
		 
		                <tr>
		                    <td><?php echo  $no;?></td>
		                    <td><?php echo  $a['no_transaksi']; ?></td>
		                    <td><?php echo  $a['nama']; ?></td>
		                    <td><?php echo  $a['jenis_transaksi']; ?></td>
		                    <td>Rp. <?php echo  rupiah($a['jumlah_bayar']); ?></td>
		                    <td><?php if($a['status']=="3"){
		                    	echo "<p class='btn btn-danger'><span class='glyphicon glyphicon-remove'></span>Di Tolak</a>"; 
		                    }?>	
		                    </td>
		                </tr>
		                    <?php
		                    $no++;
		                    }
		                    ?>

		                </tbody>
		            </table>
  			</div>
		</div>
    </div> 
  </div>


<!--<img src="img/qrcode/coba.png" alt="">-->

			
				
				<?php include 'sidebar.php'; ?>
				</div>
				</div>
				</div>



		

        <script src="admin/media/js/jquery.dataTables.min.js"></script>
        <script src="admin/media/js/dataTables.bootstrap.js"></script>
        <script>
            $(document).ready( function () {
    			$('#transaksi').DataTable({
    				
    			});
			} );

			$(document).ready( function () {
    			$('#konfirmasi').DataTable({
    				
    			});
			} );

			$(document).ready( function () {
    			$('#ditolak').DataTable({
    				
    			});
			} );
        </script>


<?php } include 'foot_user.php'; ?>
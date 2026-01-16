<?php include 'config/config.php';
if(empty($no=$_GET['no'])){
	echo "<script>window.location.href='profil.php'</script>";
}
$result=tampilpernotransaksi($no);
?>
<script>
  function loadprint(){
  window.print();
}
</script>

<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>LazisMu Tangerang</title>
    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="js/jquery.min.js"></script>
    <!-- Bootstrap -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  </head>
	<body onload="loadprint()">
 
				<div class="container">
				<?php
					while ($a = mysqli_fetch_assoc($result)) {
			    ?>


    <img src="img/kop.png" alt="Logo Kop Surat" style="width: 1300px; height: 150; margin-bottom: 1px; margin-top: 0px;">


<!-- <h4>Bukti Pembayaran No :<?= $a['no_transaksi']?></h4> -->

			    Assalamualaikum : <?= ucwords($a['nama']) ?>
			    <p>Terima kasih atas kepercayaan Anda bertransaksi melalui LazisMu berikut data bukti pembayaran : </p>
				<div class="panel panel-default">
				<div class="panel-heading"><b>Bukti Pembayaran No : <b><?= $a['no_transaksi']?></div>
				<div class="panel-body">

					<table class="table table-striped">

			                <tr>
			                	<td>Nama :  </td>
		                    	<td><?= $a['nama'] ?></td>
		                    </tr>

		                    <tr>
		                    	<td>Jenis Transaksi</td>
		                    	<td><?= $a['jenis_transaksi'] ?></td>
		                    </tr>

		                    <tr>
		                    	<td>Jumlah Pembayaran</td>
		                    	<td>Rp. <?= rupiah($a['jumlah_bayar']) ?></td>
		                    </tr>

		                    <tr>
		                    	<td>Nama Bank</td>
		                    	<td><?= $a['nama_bank'] ?></td>
		                    </tr>

		                    <tr>
		                    	<td>No rekening</td>
		                    	<td><?= $a['no_rekening'] ?></td>
		                    </tr>

		                    <tr>
		                    	<td>Atas Nama</td>
		                    	<td><?= $a['atas_nama'] ?></td>
		                    </tr>

		                    <tr>
		                    	<td>Bank Tujuan</td>
		                    	<td><?= $a['rekening_bank_tujuan'] ?></td>
		                    </tr>

		                    <tr>
		                    	<td>Tanggal Pembayaran</td>
		                    	<!-- <?php $tgl = date('d-m-Y', strtotime($row['tgl_bayar'])); ?> -->
							
								<td><?= $a['tgl_bayar'] ?></td>
		                    </tr>

		                    <tr>
		                    	<td>Keterangan</td>
		                    	<td><?= $a['keterangan'] ?></td>
		                    </tr>

		                    <?php
		         		    }
		                    ?>
		            </table> 
		          </div>

		        </div>
		
		          <b>Catatan</b>
		          <p>Bukti Transaksi ini adalah sah dicetak oleh sistem LazisMu tanpa perlu tanda tangan</p>

		          <p>Di Cetak Pada <?php date_default_timezone_set("Asia/Jakarta");
 echo date('Y-m-d h:i:s') ?></p>
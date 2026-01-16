<?php 
// include 'head_admin.php';
include 'config/config.php'; 

$result=tampilmuzakki();
?>

<!-- <script src="dist/sweet/sweetalert.min.js"></script>
<link rel="stylesheet" href="dist/sweet/sweetalert.css"> -->
<link rel="stylesheet" type="text/css" href="media/css/dataTables.bootstrap.css">
<!-- <style>
        @media print {
            .url-element, .browser-name {
                display: none;
            }
        }
    </style> -->
<center> 

<!-- Content Header (Page header) -->
<div class="content-wrapper">
    <img src="img/kop.png" alt="Logo Kop Surat" style="width: 1300px; height: 180; margin-bottom: 1px; margin-top: 1px;">
</div>
    
<!-- Main content -->
<section class="content">

	
		<h3>LAPORAN DAFTAR MUZAKKI</h3>
		<h4>PT. ABDUL JAYA PERKASA</h4>
		
	

	<div class="table-responsive">
		<table class="table table-striped table-bordered table-sm">
			<table border="1" style="width: 90%">
				<!-- <div class="well">	
				<center>	
				<table id="muzakki" class="table table-bordered"> -->
				<thead>
					<tr style="background-color: aqua;">
					<tr>
						<th>No.</th>
						<th>Nama Lengkap</th>
						<th>Email</th>
						<th>Alamat</th>
						<th>No Telepon</th>
						<th>Tanggal Daftar</th>
					</tr>
				</thead>
							
				<tbody>
					<?php
						$no = 1;
						while ($a = mysqli_fetch_assoc($result)) {
					?>
			
					<tr>
						<td><?php echo  $no;?></td>
						<td><?php echo  $a['namalengkap']; ?></td>
						<td><?php echo  $a['email']; ?></td>
						<td><?php echo  $a['alamat']; ?></td>
						<!-- <td><?php echo  $a['no_tlp']; ?></td> -->
						<td><?php echo str_pad($a['no_tlp'], 12, '0', STR_PAD_LEFT); ?></td>

						<!-- <td><?php echo  $a['tgl_daftar']; ?></td> -->
						<td><?php echo date('d-m-Y', strtotime($a['tgl_daftar'])); ?></td>

						<!-- <td><a href="hapusmuzakki.php?id=<?php echo  $a['id_user'];?>" class="btn btn-primary btn-danger delete-link"><span class="glyphicon glyphicon-remove"></span> Hapus</a></td> -->
					</tr>
					
					<?php
						$no++;
						}
					?>

				</tbody>
			</table>  
				
	</div>
	</center>
</section>


<script>
    window.print();
</script>


 <script>
        jQuery(document).ready(function($){
            $('.delete-link').on('click',function(){
                var getLink = $(this).attr('href');
                swal({
                        title: 'Hapus Data',
                        text: 'Anda yakin ingin menghapus data ?',
                        html: true,
                        type: "warning",
                        confirmButtonColor: '#d9534f',
                        showCancelButton: true,
                        },function(){
                        window.location.href = getLink
                    });
                return false;
            });
        });
    </script>

        <script src="media/js/jquery.dataTables.min.js"></script>
        <script src="media/js/dataTables.bootstrap.js"></script>
        <script>
            $(document).ready( function () {
    			$('#muzakki').DataTable({
    				responsive:true
    			});
			} );
        </script> 


 
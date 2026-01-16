<?php
  include 'head_user.php';

  if(empty($_SESSION['iduser'])){ 
    echo "<script>document.location.href = 'login.php';</script>";
  }else{
    if(isset($_POST['bayar'])){
      $notransaksi=$_POST['notransaksi'];
      $nama_user=$_POST['nama'];
      $jeniszakat=$_POST['jeniszakat'];
      $jumlahbayar=$_POST['jumlahbayar'];
      
      $namabank=$_POST['namabank'];
      $norekuser=$_POST['norek_user'];
      $atasnama=$_POST['atasnama'];

      $rek_tujuan=$_POST['rekening_bank_tujuan'];
      $jumlahbayar_user=$_POST['jumlahbayar_user'];
      $tgl_bayar=$_POST['tgl_bayar'];
      $ket=$_POST['ket'];
      
      $id_user=$_SESSION['iduser'];
      // $status=1;
      
      $nama   = $_FILES['gambar']['name'];
      $size   = $_FILES['gambar']['size'];
      $error  = $_FILES['gambar']['error'];
      $asal = $_FILES['gambar']['tmp_name'];
        
      $lokasi="img/bukti_transfer/" . $nama;
      $format = pathinfo($nama, PATHINFO_EXTENSION);

      if($error === 0){
        
        if ($size > 9000){ 
            
          if($format === "jpg" || $format === "png" || $format === "JPG" || $format === "PNG" ){
            
            $status=1;
            if(simpantransaksi($id_user,$notransaksi,$nama_user,$jeniszakat,$lokasi,$jumlahbayar,$namabank,$norekuser,$atasnama,$rek_tujuan,$jumlahbayar,$tgl_bayar,$ket,$status)){
                echo "<script>alert('Proses Transaksi sukses')</script>";
                echo "<script>window.location.href='profil.php'</script>";
              }else{
                echo "Error: " ."<br>" . mysqli_error($konek);
            } 
                    
            move_uploaded_file($asal, "img/bukti_transfer/".$nama);
            }else{
              echo "Maaf format filenya harus jpg/png ";
           }
      
        }else{
          echo "file terlalu besar";
        }
    }else "Ada kesalahan saat upload"; 
  }
?>

<style>
  #cara{
    background-color: #eee;
  }

  #form{
    background-color: white;
  }
</style>


<div class="page-header">
  <center><h2>Input Pembayaran</h2></center>
</div>
  
<form method="post" action=""  enctype="multipart/form-data">

  <div class="form-group" >
    <label>No Transaksi</label>
    <?php
      global $konek;
      $sql=mysqli_query($konek, "SELECT * FROM transaksi ORDER BY id DESC");
      $row=mysqli_fetch_array($sql);
      $a=$row['id']+1;
    ?>
    <input type="text" class="form-control" name="notransaksi" value= "<?php echo date('ymdhis').$a; ?>" readonly="readonly" >
  </div>
        
  <div class="form-group">
    <label>Nama</label>
    <input type="text" class="form-control" name="nama" value="<?php echo $_SESSION['namalengkap'];?>" readonly>
  </div>

  <div class="form-group">
    <label>Jenis Pembayaran</label>
    <div>
      <select class="form-control" name="jeniszakat">
        <option value="-">-- Pilih jenis yang akan dibayar --</option>
        <option value="Zakat Emas">Zakat Emas</option>
        <option value="Zakat Perak">Zakat Perak</option>
        <option value="Zakat Pertanian">Zakat pertanian dan buah-buahan</option>
        <option value="Zakat Perdagangan">Zakat Perdagangan</option>
        <option value="Zakat Hewan Ternak">Zakat Hewan ternak</option>
        <option value="Zakat Fitrah">Zakat Fitrah</option>
        <option value="Infaq">Infaq</option>
        <option value="Sedekah">Sedekah</option>
      </select>
    </div>
  </div>
  
  <div class="form-group">
    <label for="exampleInputPassword1">Jumlah yang dibayarkan</label>
    <input type="number" class="form-control" name="jumlahbayar" value="<?php if (empty($_SESSION['a'])) {
      echo '0';
    }else{
      echo $_SESSION['a'];
    } ?>">        
  </div>

  <div class="form-group">
    <label for="sel1">Jenis Transaksi</label>
    <select name="namabank" class="form-control" id="sel1">
      <option value="0">Pilih Jenis Transaksi Pembayaran</option>
      <option value="BSI">Transfer Bank BSI </option>
      <option value="MANDIRI">Transfer Bank MANDIRI</option>
      <option value="BNI">Transfer Bank BNI</option>
      <option value="BCA">Transfer Bank BCA</option>
      <option value="BUKOPIN">Transfer Bank BUKOPIN</option>
      <option value="BRI">Transfer Bank BRI</option>
      <option value="Ovo">Transfer Via OVO</option>
      <option value="Dana">Transfer Via Dana</option>
      <option value="Tunai">Pembayaran Tunai</option>
    </select>
  </div>

  <div class="form-group">
    <label>No.rek / No.id</label>
    <input type="number" name="norek_user" class="form-control">
  </div>

  <div class="form-group">
    <label>Atas Nama</label>
    <input type="text" name="atasnama" class="form-control">
  </div>

  <div class="form-group">
    <label for="sel1">Dibayarkan ke :</label>
    <select name="rekening_bank_tujuan" class="form-control" id="sel1">
    <option value="0">Pilih Jenis Rek Tujuan </option>
      <option value="BSI">Bank B S I - No.Rek : 1234567 / An : Lazismu Kota Tangerang</option>   
      <option value="MANDIRI">Bank MANDIRI - No.Rek : 1234567 / An : Lazismu Kota Tangerang</option>   
      <option value="BNI">Bank B N I - No.Rek : 1234567 / An : Lazismu Kota Tangerang</option>   
      <option value="BCA">Bank B C A - No.Rek : 1234567 / An : Lazismu Kota Tangerang</option>   
      <option value="BUKOPIN">Bank BUKOPIN - No.Rek : 1234567 / An : Lazismu Kota Tangerang</option>   
      <option value="BRI">Bank BRI - No.Rek : 1234567 / An : Lazismu Kota Tangerang</option>   
      <option value="Ovo">O V O - No.id : 081290595505 - / An : Lazismu Kota Tangerang</option>
      <option value="Dana">D a n a - No.id : 081290595505 - / An : Lazismu Kota Tangerang</option>
      <option value="Tunai">Tunai ke Amil Lazismu Lazismu Kota Tangerang</option>

    </select>
  </div>

  <div class="form-group">
        <label>Tanggal Pembayaran</label>
        <input type="date" name="tgl_bayar" class="form-control">
    </div>

    <div class="form-group">
    <label class="control-label">Upload Bukti Pembayaran</label>
    <input type="file" name="gambar">
  </div>

  <div class="form-group">
      <label>Keterangan</label>
      <input type="text" name="ket" class="form-control">
  </div>

  <button type="submit" name="bayar" class="btn btn-block btn-success">B a y a r</button>
  
  <hr>
</form>
        
<?php include 'sidebar.php'; ?>
<!-- </div>
</div> -->

<?php }include 'foot_user.php';?>
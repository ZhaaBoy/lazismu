<?php include 'head_user.php'; 

  if(isset($_POST['daftar'])){

    $foto='img/foto_profil/foto_profil.png';
    $nama=$_POST['username'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $alamat = $_POST['alamat'];
    $kode=$_POST['kode'];
    $password_confirm=$_POST['password_confirm'];
    $no_tlp=$_POST['no_tlp'];
    $tgl_daftar=date('Y-m-d');
    global $konek;

    $sql="SELECT email FROM muzakki WHERE email='$email'";
    $result=mysqli_query($konek,$sql);
    $cek_email=mysqli_num_rows($result);

    if($cek_email == 0){
      
      if($password === $password_confirm){
        // $password=sha1($password);

        if($kode===$_SESSION["Captcha"]){
                                        
          if(simpanpendaftaranuser($nama,$email,$password,$alamat,$no_tlp,$tgl_daftar)){
            echo "<div class='alert alert-success fade in'>
                    <a href='login.php' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                    Alhamdulillah Pendaftaran berhasil, Silahkan <a href='login.php'>Masuk</a>
                  </div>";
          }else{
            echo "gagal";
          }
          
        }else{
        echo "<div class='alert alert-danger fade in'>
                <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                Kode yang anda masukan salah !
            </div>";
        }

      }else{
        echo "<div class='alert alert-danger fade in'>
              <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
              Password Confirm anda tidak sama
              </div>";
      }

    }else{
      echo "<div class='alert alert-danger'>
        <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
        Email sudah pernah di daftarkan, silahkan gunakan email yang lain
      </div>";
    }
  }

?>

<h1><center>Form Pendaftaran</center></h1>
<hr>

<form class="form-horizontal" role="form" method="post" action="">
  
  <div class="form-group">
      <label class="control-label col-sm-2" for="username">Nama Lengkap</label>
      <div class="col-sm-10">
        <input type="text" class="form-control" name="username" placeholder="Hamba Allah" required="">
      </div>
    </div>

     <div class="form-group">
      <label class="control-label col-sm-2" for="alamat">Alamat</label>
      <div class="col-sm-10"> 
        <input type="text" class="form-control" name="alamat" placeholder="masukan alamat" required="">
      </div>
    </div>
     
    <div class="form-group">
      <label class="control-label col-sm-2" for="no_tlp">No. Telpon (WhatsApp)</label>
      <div class="col-sm-10"> 
        <input type="number" class="form-control" name="no_tlp" placeholder="No. telepon" required="">
      </div>
    </div>


    <div class="form-group">
      <label class="control-label col-sm-2" for="email">Email</label>
      <div class="col-sm-10"> 
        <input type="email" class="form-control" name="email" placeholder="Email" required="">
      </div>
    </div>
    
    <div class="form-group">
      <label class="control-label col-sm-2" for="pwd">Password</label>
      <div class="col-sm-10"> 
        <input type="password" class="form-control" name="password" placeholder="Masukan Password" required="">
      </div>
    </div>

    <div class="form-group">
      <label class="control-label col-sm-2" for="pwd">Konfirmasi Password</label>
      <div class="col-sm-10"> 
        <input type="password" class="form-control" name="password_confirm" placeholder="Konfirmasi Password" required="">
      </div>
    </div>

    <div class="form-group">
      <label class="control-label col-sm-2" for="pwd">Kode</label>
      <div class="col-sm-10"> 
        <img src="captcha.php" alt="">
      </div>
    </div>

    <div class="form-group">
      <label class="control-label col-sm-2" for="pwd">Masukan Kode</label>
      <div class="col-sm-10"> 
        <input type="text" class="form-control" name="kode" placeholder="Masukan Kode" required="">
      </div>
    </div>

    <div class="form-group"> 
      <div class="col-sm-offset-2 col-sm-10">
        <button type="submit" name="daftar" class="btn btn-primary">Daftar</button>
      </div>
    </div>
  </div>
</form>

<?php include 'sidebar.php'; ?>

<?php include 'foot_user.php'; ?>

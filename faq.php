<?php
include 'head_user.php';
/*
if(empty($_SESSION['iduser'])){ ?>
  <script>document.location.href = 'index.php';</script>
<?php }else{
*/
?>

<style>

  .kosong{
    color: red;
  }

  .well {
    background: #eee;
    border-radius: 0px;
}
</style>


<div class=container>


        <div class="col-md-9">
          <div class="well" style="background-color:white">


          <link rel="stylesheet" href="css/jquery-ui.css">
          <script src="js/jquery-ui.js"></script>

          <script>
          $(function() {
            $( "#accordion" ).accordion();
          });
          </script>
 
<div id="accordion">
  <h3>Visi - Misi - Tujuan :</h3>
  <div>
    <p>
      VISI <bt>
      <br>Menjadi Lembaga Amil Zakat Terpercaya
      <br>
      <br>
      MISI 
      <br>1. Meningkatkan kualitas pengelolaan ZIS yang amanah, profesional, dan transparan
      <br>2. Meningkatkan pendayagunaan ZIS yang kreatif, inovatif, dan produktif
      <br>3. Meningkatkan pelayanan donatur
    </p>
  </div>
  
<h3>STRUKTUR ORGANISASI LAZISMU
</h3>
  <div>
    <p>
    Dewan Syari'ah : <br>
    <br>Ketua     :  Drs. H Sahlani, M.Pd.I 
    <br>Anggota  :  Dr. Eko Sudarmanto, S.E., MM., MBA     
    <br>Drs. H. Achmad Haromain, M.I.Kom     
    <br>H. Mujakir, S.IP., MM     
    <br>Ali Mubin,  MA     
    <br>Hasan Agrubie, SE., MM     
    <br>Muskin     
    <br>Nisin Sutisna 
    
    </p>
  </div>
  <h3>Apa tujuan E-zakat ?</h3>
  <div>
    <p>
    Dengan segala kemudahannya e-zakat memiliki tujuan agar masyarak muslim tidak lupa atau bingung lagi dalam membayar atau menghitung zakatnya
    </p>
  </div>
  <h3>Apakah setiap transaksi zakat kena biaya lebih ?</h3>
  <div>
    <p>
    Tentu saja tidak, kalaupun anda mentransfer pembayaran zakat anda lebih dari yang seharusnya anda transfer kami kan tetap salurkan dana tersebut ke mustahiq yang membutuhkan
    </p>
  </div>
   <h3>Saya masih ada pertanyaan lain?</h3>
  <div>
    <p>
    Jika masih ada pertanyaan lain silahkan hubungi kami di tanyazakat@ezakat.com
    </p>
  </div>
</div>
 

        </div>
      </div>
    </div>

<?php 
include 'sidebar.php'; ?>
</div>
</div>
</div>
<?php
include 'foot_user.php'; ?>
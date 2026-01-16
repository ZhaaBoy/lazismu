<?php
include 'head_user.php';

if(empty($_SESSION['iduser'])){ 
    echo "<script>document.location.href = 'login.php';</script>";
} else {
    if(isset($_POST['bayar'])){
        $notransaksi=$_POST['notransaksi'];
        $nama_user=$_POST['nama'];
        $jeniszakat=$_POST['jeniszakat'];
        $jumlahbayar=$_POST['jumlahbayar'];
        $namabank=$_POST['namabank'];
        $norekuser=$_POST['norek_user'];
        $atasnama=$_POST['atasnama'];
        $rek_tujuan=$_POST['rek_tujuan'];
        $jumlahbayar_user=$_POST['jumlahbayar_user'];
        $tgl_bayar=$_POST['tgl_bayar'];
        $ket=$_POST['ket'];
        $id_user=$_SESSION['iduser'];
        $status=0;

        // Fungsi simpantransaksi yang sesuai dengan struktur tabel dan kebutuhan aplikasi Anda
        // function simpantransaksi($id_user, $notransaksi, $nama_user, $jeniszakat, $jumlahbayar, $namabank, $norekuser, $atasnama, $status, $rek_tujuan, $jumlahbayar_user, $tgl_bayar, $ket) {
        //    Implementasi penyimpanan transaksi ke dalam database
        // }

        if(simpantransaksi($id_user, $notransaksi, $nama_user, $jeniszakat, $jumlahbayar, $namabank, $norekuser, $atasnama, $status, $rek_tujuan, $jumlahbayar_user, $tgl_bayar, $ket)){
            echo "<script>alert('Proses Transaksi sukses')</script>";
            echo "<script>window.location.href='profil.php'</script>";
        } else {
            echo "Error: " . "<br>" . mysqli_error($konek);
        }
    }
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
    <h1>Input Pembayaran</h1>
</div>

<form method="post" action="" enctype="multipart/form-data">

    <div class="form-group">
        <label>No Transaksi</label>
        <!-- Kode untuk menghasilkan nilai no transaksi -->
        <input type="text" class="form-control" name="notransaksi" value="<?php echo date('ymdhis') . $a; ?>" readonly="readonly">
    </div>

    <div class="form-group">
        <label>Nama</label>
        <input type="text" class="form-control" name="nama" value="<?php echo $_SESSION['namalengkap']; ?>" readonly>
    </div>

    <div class="form-group">
        <label>Jenis Pembayaran</label>
        <div>
            <select class="form-control" name="jeniszakat">
                <option value="-">-- Pilih jenis Pembayaran --</option>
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
        <label for="exampleInputPassword1">Jumlah Bayar</label>
        <input type="number" class="form-control" name="jumlahbayar" value="<?php if (empty($_SESSION['a'])) {
            echo '0';
        } else {
            echo $_SESSION['a'];
        } ?>">
    </div>

    <div class="form-group">
        <label for="sel1">Nama Bank</label>
        <select name="namabank" class="form-control" id="sel1">
            <option value="0">Pilih Bank</option>
            <option value="BSI">BSI</option>
            <option value="MANDIRI">MANDIRI</option>
            <option value="BNI">BNI</option>
            <option value="BCA">BCA</option>
            <option value="BUKOPIN">BUKOPIN</option>
            <option value="BRI">BRI</option>
        </select>
    </div>

    <div class="form-group">
        <label>No Rekening</label>
        <input type="number" name="norek_user" class="form-control">
    </div>

    <div class="form-group">
        <label>Atas Nama</label>
        <input type="text" name="atasnama" class="form-control">
    </div>

    <div class="form-group">
    <label>Rekening Tujuan</label>
    <select name="rek_tujuan" class="form-control">
    <option value="0">Pilih Bank</option>
            <option value="BSI">BSI</option>
            <option value="MANDIRI">MANDIRI</option>
            <option value="BNI">BNI</option>
            <option value="BCA">BCA</option>
            <option value="BUKOPIN">BUKOPIN</option>
            <option value="BRI">BRI</option>
    </select>
    </div>


    <div class="form-group">
        <label>Jumlah Bayar User</label>
        <input type="number" name="jumlahbayar_user" class="form-control">
    </div>

    <div class="form-group">
        <label>Tanggal Pembayaran</label>
        <input type="date" name="tgl_bayar" class="form-control">
    </div>

    <div class="form-group">
        <label>Keterangan</label>
        <textarea name="ket" class="form-control"></textarea>
    </div>

    <input type="hidden" name="status" value="1">

    <button type="submit" name="bayar" class="btn btn-block btn-success">Bayar</button>
</form>

<?php include 'sidebar.php'; ?>
<?php include 'foot_user.php';?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST["nama"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    $alamat = $_POST["alamat"];
    $telpon = $_POST["telpon"];

    // Validation logic for password match
    if ($password != $confirm_password) {
        echo "Password dan konfirmasi password tidak cocok.";
    } else {
        // Database connection
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "izakat";

        $conn = mysqli_connect($servername, $username, $password, $dbname);

        // Check connection
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // SQL query for insertion (using mysqli to prevent SQL injection)
        $sql = "INSERT INTO muzaki (nama, email, password, alamat, telpon) VALUES ('$nama', '$email', '$password', '$alamat', '$telpon')";

        if (mysqli_query($conn, $sql)) {
            echo "Data muzaki berhasil disimpan ke database.";
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }

        // Close the database connection
        mysqli_close($conn);
    }
}
?>

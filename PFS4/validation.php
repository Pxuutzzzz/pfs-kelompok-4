<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menyimpan Data</title>
</head>

<body>
    <?php
    include "config.php";

    $nama = $_POST['nama_lengkap'];
    $alamat = $_POST['alamat'];
    $umur = $_POST['umur'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $kpassword = $_POST['konfirmasi_password'];

    $sql = "INSERT INTO user (nama, alamat, umur, email, password, kpassword) VALUES ('$nama', '$alamat', '$umur', '$email', '$password', '$kpassword')";
    $result = mysqli_query($config, $sql);

    if ($result) {
        echo "<h2>Sukses Menyimpan Data</h2>";
    }
    ?>
</body>

</html>
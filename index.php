<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan | SMK negeri 1 Sayung</title>
</head>
<body>
    <h2><Center>Aplikasi Perpustakaan</center></h2>
    <h3><center>SMK Negeri 1 Sayung</center><h3>
    <?php
    if(isset($_GET['pesan'])){
        if($_GET['pesan']=='gagal'){
            echo "Gagal Login, username atau password salah";
        }
        else
            if($_GET['pesan']=='logout'){
                echo "Anda sudah Logout";
            }
            if($_GET['pesan']=='belum_login'){
                echo "Anda harus login dahulu untuk masuk Admin";
            }
    }
    ?>
    <form action="Login_aksi.php" method="post" name="formlogin">
        <table align="center">
            <tr>
                <td>Username</td>
                <td><input type="text" name="user" placeholder="Masukkan Username"></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password" name="pass" placeholder="Masukkan Password"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="tombologin" value="LOGIN"></td>
            </tr>
        </table>
    </form>
</body>
</html>
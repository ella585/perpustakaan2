<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan | SMK Negeri 1 Sayung</title>
</head>
<body>
    <h3>From Petugas</h3>
    <br>
    <form action="halaman/petugas/petugastambah_aksi.php" method="post">
        <table>
            <tr>
                <td>ID petugas</td>
                <td><input type="text" name="idpetugas" placeholder="Masukkan ID petugas"></td>
            </tr>
            <tr>
                 <td>nama petugas</td>
                <td><input type="text" name="namapetugas" placeholder="Masukkan nama petugas"></td>
            </tr>
            <tr>
                 <td>Hp</td>
                <td><input type="text" name="hp" placeholder=" Masukkan hp"></td>
            </tr>
            <tr>
                 <td>Username</td>
                <td><input type="text" name="username" placeholder="Masukkan username"></td>
            </tr>
             <tr>
                 <td>Password</td>
                <td><input type="text" name="password" placeholder="Masukkan password"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="tomboltambah" value="Tambah"></td>
            </tr>
        </table>
    </form>
</body>
</html>
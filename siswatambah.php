<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan | SMK Negeri 1 Sayung</title>
</head>
<body>
    <h3>From Tambah Siswa</h3>
    <br>
    <form action="halaman/siswa/siswatambah_aksi.php" method="post">
        <table>
            <tr>
                <td>ID Siswa</td>
                <td><input type="text" name="idsiswa" placeholder="Masukkan ID siswa"></td>
            </tr>
            <tr>
                 <td>nis</td>
                <td><input type="text" name="nis" placeholder="Masukkan nis"></td>
            </tr>
            <tr>
                 <td>Nama Siswa</td>
                <td><input type="text" name="namasiswa" placeholder=" Masukkan nama siswa"></td>
            </tr>
            <tr>
                 <td>kelas</td>
                <td><input type="text" name="kelas" placeholder="Masukkan kelas"></td>
            </tr>
             <tr>
                 <td>alamat</td>
                <td><input type="text" name="alamat" placeholder="Masukkan alamat"></td>
            </tr>
             <tr>
                 <td>hp</td>
                <td><input type="text" name="hp" placeholder="Masukkan hp"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="tomboltambah" value="Tambah"></td>
            </tr>
        </table>
    </form>
</body>
</html>
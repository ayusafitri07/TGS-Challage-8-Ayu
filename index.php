<!DOCTYPE html>
<html lang="id">
<head>
    <title>Challenge Backend PHP</title>
</head>
<body>
    <h2>👇Form Pendaftaran👇</h2>
    <form action="submit.php" method="POST">
        <label>Nama:</label><br>
        <input type="text" name="nama"><br><br>

        <label>Tanggal Lahir:</label><br>
        <input type="date" name="tanggal_lahir"><br><br>

        <label>Email (Harus @gmail):</label><br>
        <input type="text" name="email"><br><br>

        <label>Nomor HP (Harus Angka):</label><br>
        <input type="number" name="no_hp"><br><br>
        
        <label>Alamat Lengkap:</label><br>
        <textarea name="alamat" rows="4" cols="30"></textarea><br><br>

        <button type="submit">Kirim Data</button>
    </form>

    <hr>
    <p>Coba API JSON: <a href="api.php">Klik di sini untuk Root API</a></p>
</body>
</html>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST['nama']);
    $tgl_lahir = $_POST['tanggal_lahir'];
    $email = trim($_POST['email']);
    $no_hp = trim($_POST['no_hp']);
    $alamat = isset($_POST['alamat']) ? trim($_POST['alamat']) : "";

    $errors = [];

    // Validasi Dasar sesuai tantangan video
    if (empty($nama)) {
        $errors[] = "Nama tidak boleh kosong!";
    }
        if (empty($tgl_lahir)) {
        $errors[] = "Tanggal lahir wajib diisi!";
    }
    if (!str_contains($email, '@gmail')) {
        $errors[] = "Email harus memiliki unsur '@gmail'!";
    }
    if (!is_numeric($no_hp)) {
        $errors[] = "Nomor HP harus berupa angka!";
    }
    if (empty($alamat)) {
        $errors[] = "Alamat tidak boleh kosong!";
    }


    if (count($errors) > 0) {
        echo "<h3>Terjadi Kesalahan:</h3><ul>";
        foreach ($errors as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul><a href='index.php'>Kembali ke Form</a>";
    } else {

        echo "<h2>Data Berhasil Divalidasi😁👍</h2>";
        echo "Nama: " . htmlspecialchars($nama) . "<br>";
        echo "Tgl Lahir: " . htmlspecialchars($tgl_lahir) . "<br>";
        echo "Email: " . htmlspecialchars($email) . "<br>";
        echo "No HP: " . htmlspecialchars($no_hp) . "<br>";
        echo "Alamat: " . htmlspecialchars($alamat) . "<br>";
    }
} else {
    echo "Metode request tidak valid";
}
?>
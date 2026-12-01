<?php
require_once "koneksi.php";

$id    = isset($_POST["id"])    ? trim($_POST["id"])    : "";
echo "ID yang diterima: " . htmlspecialchars($id) . "<br>";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    // Handle jika diakses bukan via POST jika diperlukan
}

// Mengambil ID anggota
$id = $_POST['id'];

// Memeriksa ID
//if (!isset($id) || !ctype_digit((string) $id)) {
//    die("ID anggota tidak valid.");
//}

// Membuat query DELETE
$query = "DELETE FROM anggota WHERE id = ?";
// Menyiapkan prepared statement
$stmt = mysqli_prepare($koneksi, $query);
// Mengikat parameter
mysqli_stmt_bind_param($stmt, "i", $id);

// Menjalankan query DELETE
if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: data.php");
    exit();
} else {
    die("Gagal menghapus data anggota: " . mysqli_stmt_error($stmt));
}
?>
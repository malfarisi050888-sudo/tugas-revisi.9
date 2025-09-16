<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $judul = $_POST['judul'];
    $stok = $_POST['stok'];
    $kategori = $_POST['kategori'];
    $umur = $_POST['umur'];

    $sql = "INSERT INTO pasien (judul, stok, kategori, umur) VALUES ('$judul','$stok','$kategori','$umur')";
    if (mysqli_query($koneksi, $sql)) {
        header("Location: index.php");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pasien</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center min-h-screen">
    <div class="bg-white p-6 rounded-xl shadow-lg w-full max-w-md">
        <h2 class="text-xl font-bold mb-4">Tambah Pasien</h2>
        <form method="POST" class="space-y-4">
            <div>
                <label class="block mb-1">Judul</label>
                <input type="text" name="judul" class="w-full border px-3 py-2 rounded-lg" required>
            </div>
            <div>
                <label class="block mb-1">Stok</label>
                <input type="number" name="stok" class="w-full border px-3 py-2 rounded-lg" required>
            </div>
            <div>
                <label class="block mb-1">Kategori</label>
                <input type="text" name="kategori" class="w-full border px-3 py-2 rounded-lg" required>
            </div>
            <div>
                <label class="block mb-1">Umur</label>
                <input type="number" name="umur" class="w-full border px-3 py-2 rounded-lg" required>
            </div>
            <div class="flex justify-between">
                <a href="index.php" class="text-gray-600 hover:underline">Kembali</a>
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</body>
</html>

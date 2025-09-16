<?php
include "koneksi.php";

$id = $_GET['id'];
$sql = "SELECT * FROM pasien WHERE id_pasien=$id";
$result = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $judul = $_POST['judul'];
    $stok = $_POST['stok'];
    $kategori = $_POST['kategori'];
    $umur = $_POST['umur'];

    $update = "UPDATE pasien SET judul='$judul', stok='$stok', kategori='$kategori', umur='$umur' WHERE id_pasien=$id";
    if (mysqli_query($koneksi, $update)) {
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
    <title>Ubah Pasien</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center min-h-screen">
    <div class="bg-white p-6 rounded-xl shadow-lg w-full max-w-md">
        <h2 class="text-xl font-bold mb-4">Ubah Pasien</h2>
        <form method="POST" class="space-y-4">
            <div>
                <label class="block mb-1">Judul</label>
                <input type="text" name="judul" value="<?= $data['judul'] ?>" class="w-full border px-3 py-2 rounded-lg" required>
            </div>
            <div>
                <label class="block mb-1">Stok</label>
                <input type="number" name="stok" value="<?= $data['stok'] ?>" class="w-full border px-3 py-2 rounded-lg" required>
            </div>
            <div>
                <label class="block mb-1">Kategori</label>
                <input type="text" name="kategori" value="<?= $data['kategori'] ?>" class="w-full border px-3 py-2 rounded-lg" required>
            </div>
            <div>
                <label class="block mb-1">Umur</label>
                <input type="number" name="umur" value="<?= $data['umur'] ?>" class="w-full border px-3 py-2 rounded-lg" required>
            </div>
            <div class="flex justify-between">
                <a href="index.php" class="text-gray-600 hover:underline">Kembali</a>
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">Update</button>
            </div>
        </form>
    </div>
</body>
</html>

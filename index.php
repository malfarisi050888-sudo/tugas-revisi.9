<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pasien</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center py-10">
    <div class="w-full max-w-4xl bg-white p-6 rounded-xl shadow-lg">
        <h2 class="text-2xl font-bold mb-4 text-gray-800">Data Pasien</h2>
        <a href="tambah.php" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg inline-block mb-4">+ Tambah Pasien</a>
        
        <table class="table-auto w-full border-collapse border border-gray-300 text-left">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border border-gray-300 px-3 py-2">ID</th>
                    <th class="border border-gray-300 px-3 py-2">Judul</th>
                    <th class="border border-gray-300 px-3 py-2">Stok</th>
                    <th class="border border-gray-300 px-3 py-2">Kategori</th>
                    <th class="border border-gray-300 px-3 py-2">Umur</th>
                    <th class="border border-gray-300 px-3 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $sql = "SELECT * FROM pasien";
            $result = mysqli_query($koneksi, $sql);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr class='hover:bg-gray-100'>
                            <td class='border px-3 py-2'>".$row['id_pasien']."</td>
                            <td class='border px-3 py-2'>".$row['judul']."</td>
                            <td class='border px-3 py-2'>".$row['stok']."</td>
                            <td class='border px-3 py-2'>".$row['kategori']."</td>
                            <td class='border px-3 py-2'>".$row['umur']."</td>
                            <td class='border px-3 py-2'>
                                <a href='ubah.php?id=".$row['id_pasien']."' class='text-yellow-500 hover:underline'>Ubah</a> | 
                                <a href='hapus.php?id=".$row['id_pasien']."' onclick='return confirm(\"Yakin hapus?\")' class='text-red-500 hover:underline'>Hapus</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='text-center p-4'>Tidak ada data</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php
include "Database.php";
include "Mobil.php";

$db = new Database();
$conn = $db->connect();

$mobil = new Mobil($conn);
$data = $mobil->getAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Rental Mobil</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Daftar Mobil Rental</h2>

<div class="container">
<table>
    <tr>
        <th>ID</th>
        <th>Nama Mobil</th>
        <th>Tipe</th>
        <th>Harga Sewa</th>
        <th>Status</th>
    </tr>

    <?php while ($row = $data->fetch_assoc()) : ?>
    <tr>
        <td><?= $row['id']; ?></td>
        <td><?= $row['nama_mobil']; ?></td>
        <td><?= $row['tipe']; ?></td>
        <td>Rp <?= number_format($row['harga_sewa']); ?></td>
        <td class="<?= strtolower($row['status_mobil']); ?>">
            <?= $row['status_mobil']; ?>
        </td>
    </tr>
    <?php endwhile; ?>

</table>
</div>

</body>
</html>
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "testdb";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// ambil keyword dari form pencarian
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : "";

// SQL dasar
$sql = "
    SELECT h.hobi, COUNT(DISTINCT h.person_id) AS jumlah_person
    FROM hobi h
    JOIN person p ON p.id = h.person_id
";

// filter jika ada pencarian
if (!empty($search)) {
    $sql .= " WHERE h.hobi LIKE '%$search%'";
}

$sql .= " GROUP BY h.hobi ORDER BY jumlah_person DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Hobi</title>
    <style>
        table {
            border-collapse: collapse;
            width: 400px;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px 12px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        .search-box {
            text-align: center;
            margin: 20px;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Laporan Jumlah Person per Hobi</h2>

    <div class="search-box">
        <form method="get">
            <input type="text" name="search" placeholder="Cari hobi..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Search</button>
            <a href="soal3c.php">Reset</a>
        </form>
    </div>

    <table>
        <tr>
            <th>Hobi</th>
            <th>Jumlah Person</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['hobi']) ?></td>
                    <td><?= $row['jumlah_person'] ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="2">Tidak ada data</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>

<?php
$conn->close();
?>

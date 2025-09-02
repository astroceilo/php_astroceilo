<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "testdb";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

$search = isset($_GET['search']) ? $_GET['search'] : "";

// Query laporan
$sql = "SELECT hobi, COUNT(DISTINCT person_id) as jumlah_person
        FROM hobi
        WHERE hobi LIKE ?
        GROUP BY hobi
        ORDER BY jumlah_person DESC";

$stmt = $conn->prepare($sql);
$like = "%" . $search . "%";
$stmt->bind_param("s", $like);
$stmt->execute();
$result = $stmt->get_result();
?>

<form method="get">
    <label>Cari berdasarkan hobi: </label>
    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Search</button>
</form>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Hobi</th>
        <th>Jumlah Person</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['hobi']) ?></td>
            <td><?= $row['jumlah_person'] ?></td>
        </tr>
    <?php endwhile; ?>
</table>
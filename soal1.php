<?php
if (isset($_POST['baris']) && isset($_POST['kolom']) && !isset($_POST['data'])) {
    $baris = intval($_POST['baris']);
    $kolom = intval($_POST['kolom']);
?>

    <form method="post">
        <input type="hidden" name="baris" value="<?= $baris ?>">
        <input type="hidden" name="kolom" value="<?= $kolom ?>">

        <?php for ($i = 1; $i <= $baris; $i++): ?>
            <div style="margin-bottom:10px;">
                <?php for ($j = 1; $j <= $kolom; $j++): ?>
                    <?= $i . "." . $j ?>:
                    <input type="text" name="data[<?= $i ?>][<?= $j ?>]" style="margin-right:10px;">
                <?php endfor; ?>
            </div>
        <?php endfor; ?>

        <button type="submit">SUBMIT</button>
    </form>

<?php
} elseif (isset($_POST['data'])) {
    $data = $_POST['data'];
    foreach ($data as $i => $row) {
        foreach ($row as $j => $val) {
            echo "<b>$i.$j :</b> " . htmlspecialchars($val) . "<br>";
        }
    }
} else {
?>
    <form method="post">
        <label>Inputkan Jumlah Baris: </label>
        <input type="number" name="baris" required>

        <label>Inputkan Jumlah Kolom: </label>
        <input type="number" name="kolom" required>

        <button type="submit">SUBMIT</button>
    </form>
<?php
}
?>
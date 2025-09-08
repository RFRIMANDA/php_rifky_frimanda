<!DOCTYPE html>
<html>
<head>
    <title>Soal 1A - Dinamis Form</title>
    <style>
        .form-box {
            border: 1px solid #000;
            padding: 20px;
            width: fit-content;
            margin: 20px auto;
            text-align: center;
        }
        table {
            margin: auto;
        }
        td {
            padding: 5px;
        }
    </style>
</head>
<body>

<?php
// STEP 1: Form input baris & kolom
if (!isset($_POST['step'])) {
?>
    <div class="form-box">
        <form method="post" action="">
            <table>
                <tr>
                    <td>Inputkan Jumlah Baris:</td>
                    <td><input type="number" name="baris" required></td>
                    <td>Contoh : 1</td>
                </tr>
                <tr>
                    <td>Inputkan Jumlah Kolom:</td>
                    <td><input type="number" name="kolom" required></td>
                    <td>Contoh : 3</td>
                </tr>
                <tr>
                    <td colspan="3" style="text-align:center;">
                        <input type="hidden" name="step" value="1">
                        <input type="submit" value="SUBMIT">
                    </td>
                </tr>
            </table>
        </form>
    </div>
<?php
}

// STEP 2: Generate form input sesuai baris x kolom
elseif ($_POST['step'] == 1) {
    $baris = (int) $_POST['baris'];
    $kolom = (int) $_POST['kolom'];
?>
    <div class="form-box">
        <form method="post" action="">
            <table>
                <?php
                for ($i = 1; $i <= $baris; $i++) {
                    echo "<tr>";
                    for ($j = 1; $j <= $kolom; $j++) {
                        echo "<td><b>$i:$j</b></td>";
                        echo "<td><input type='text' name='cell[$i][$j]'></td>";
                    }
                    echo "</tr>";
                }
                ?>
                <tr>
                    <td colspan="3" style="text-align:center;">
                        <input type="hidden" name="step" value="2">
                        <input type="submit" value="SUBMIT">
                    </td>
                </tr>
            </table>
        </form>
    </div>
<?php
}

// STEP 3: Tampilkan hasil input
elseif ($_POST['step'] == 2) {
    $data = $_POST['cell'];
    echo "<h3>Hasil Input:</h3>";
    echo "<table border='1' cellpadding='10' cellspacing='0'>";
    foreach ($data as $i => $row) {
        echo "<tr>";
        foreach ($row as $j => $value) {
            echo "<td><b>$i:$j</b> = " . htmlspecialchars($value) . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}
?>

</body>
</html>

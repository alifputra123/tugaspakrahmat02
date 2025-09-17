<?php

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $Tipegitar = $_POST['gitar'];

    switch($Tipegitar){
        case 'Gibson ES-335':
            echo "<h2>Harga Gitar Gibson ES-335 Adalah Rp 10.000.000</h2>";
            break;
        case 'Yamaha C-315':
            echo "<h2>Harga Gitar Classic Yamaha C-315 Adalah Rp 2.500.000</h2>";
            break;
        case 'Gitar Schecter':
            echo "<h2>Harga Gitar Schecter Adalah Rp 25.000.000</h2>";
            break;
        case 'Stratocaster':
            echo "<h2>Harga Gitar Stratocaster Adalah Rp 15.000.000</h2>";
            break;
        default:
            echo "<h2>Silahkan Pilih Gitar!</h2>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Gitar</title>
</head>
<body>
    <h1>Toko Gitar</h1>
    <form method="post">
        <label for="gitar">Pilih Jenis Gitar :</label>
        <select name="gitar" id="gitar">
            <option value="">-- Pilih Gitar --</option>
            <option value="Gibson ES-335">Gibson ES-335</option>
            <option value="Yamaha C-315">Yamaha C-315</option>
            <option value="Gitar Schecter">Gitar Schecter</option>
            <option value="Stratocaster">Stratocaster</option>
        </select>
        <br><br>
        <input type="submit" value="Beli">
        <input type="reset" value="Reset">
    </form>
</body>
</html>
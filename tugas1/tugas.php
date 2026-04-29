<?php
function c_to_f($c) { return ($c * 9/5) + 32; }
function f_to_c($f) { return ($f - 32) * 5/9; }
function c_to_k($c) { return $c + 273.15; }

$result = "";
$error = "";
$history = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $suhu = $_POST['suhu'];
    $konversi = $_POST['konversi'];

    if (!is_numeric($suhu)) {
        $error = "❌ Input harus angka!";
    } else {
        switch ($konversi) {
            case "c_f": 
                $result = c_to_f($suhu) . " °F"; 
                break;
            case "f_c": 
                $result = f_to_c($suhu) . " °C"; 
                break;
            case "c_k": 
                $result = c_to_k($suhu) . " K"; 
                break;
        }

        session_start();
        $_SESSION['history'][] = "$suhu → $result";
    }
}

session_start();
$history = $_SESSION['history'] ?? [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>🔥 Smart Temperature Converter</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h1>🌡️ Smart Converter</h1>

<form method="POST">
    <input type="text" name="suhu" placeholder="Masukkan suhu..." value="<?= $suhu ?? '' ?>">

    <select name="konversi">
        <option value="c_f">🌡️ Celsius → Fahrenheit</option>
        <option value="f_c">🔥 Fahrenheit → Celsius</option>
        <option value="c_k">❄️ Celsius → Kelvin</option>
    </select>

    <button type="submit">Convert 🚀</button>
</form>

<?php if ($error): ?>
<div class="error"><?= $error ?></div>
<?php endif; ?>

<?php if ($result): ?>
<div class="result">
    <span>Hasil</span>
    <h2><?= $result ?></h2>
</div>
<?php endif; ?>

<?php if (!empty($history)): ?>
<div class="history">
    <h3>📜 Riwayat</h3>
    <ul>
        <?php foreach (array_reverse($history) as $h): ?>
            <li><?= $h ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

</div>

</body>
</html>
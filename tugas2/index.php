<?php
include 'Mahasiswa.php';

$data = [
    new Mahasiswa("Andi Saputra", "22001", 80, 90),
    new Mahasiswa("Budi Santoso", "22002", 60, 70),
    new Mahasiswa("Citra Lestari", "22003", 55, 50),
    new Mahasiswa("Dewi Anggraini", "22004", 40, 45),
    new Mahasiswa("Eka Pratama", "22005", 90, 95)
];

$totalNA = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Nilai Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>📊 Dashboard Nilai Mahasiswa</h1>

<table id="tabel">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>NIM</th>
    <th>UTS</th>
    <th>UAS</th>
    <th>Nilai Akhir</th>
    <th>Visual</th>
    <th>Grade</th>
</tr>

<?php
$no = 1;

foreach ($data as $mhs) {
    $na = $mhs->nilaiAkhir();
    $grade = $mhs->grade();
    $totalNA += $na;

    // warna sesuai syarat
    if ($na < 60) {
        $class = "merah";
    } elseif ($na < 70) {
        $class = "kuning";
    } else {
        $class = "hijau";
    }

    echo "<tr class='$class'>
        <td>$no</td>
        <td>{$mhs->nama}</td>
        <td>{$mhs->nim}</td>
        <td>{$mhs->uts}</td>
        <td>{$mhs->uas}</td>
        <td>".number_format($na,2)."</td>
        <td>
            <div class='progress'>
                <div class='bar' style='width:{$na}%'></div>
            </div>
        </td>
        <td><span class='badge $grade'>$grade</span></td>
    </tr>";

    $no++;
}

$rata = $totalNA / count($data);
?>

</table>

<div class="rata-box">
    🎯 Rata-rata Kelas: <span><?= number_format($rata,2) ?></span>
</div>

<button onclick="sortTable()">🔽 Urutkan Berdasarkan Nilai</button>

<script>
function sortTable() {
    let table = document.getElementById("tabel");
    let rows = Array.from(table.rows).slice(1);

    rows.sort((a, b) => {
        let x = parseFloat(a.cells[5].innerText);
        let y = parseFloat(b.cells[5].innerText);
        return y - x;
    });

    rows.forEach(row => table.appendChild(row));
}
</script>

</body>
</html>
<?php
$nama = $_POST['nama'];
$nisn = $_POST['nisn'];

$bindo = $_POST['bindo'];
$binggris = $_POST['binggris'];
$mtk = $_POST['mtk'];
$ipas = $_POST['ipas'];
$daskom = $_POST['daskom'];

$kkm = 75;

if (
    $bindo < $kkm ||
    $binggris < $kkm ||
    $mtk < $kkm ||
    $ipas < $kkm ||
    $daskom < $kkm
) {
    $status = "TIDAK LULUS";
    $warna = "red";
} else {
    $status = "LULUS";
    $warna = "green";
}

$total = $bindo + $binggris + $mtk + $ipas + $daskom;
$rata_rata = $total / 5;
?>

<div style="
    width:420px;
    margin:40px auto;
    border:2px solid black;
    padding:20px;
    font-family:Arial;
">

<h3 align="center">HASIL LAPORAN NILAI</h3>

<p>
Nama : <?= $nama ?><br>
NISN : <?= $nisn ?>
</p>

<p>
B. Indonesia : <?= $bindo ?><br>
B. Inggris : <?= $binggris ?><br>
Matematika : <?= $mtk ?><br>
IPAS : <?= $ipas ?><br>
Daskom : <?= $daskom ?>
</p>

<p>
Rata-rata : <?= number_format($rata_rata, 2) ?>
</p>

<p 
<b>Status :</b>
<span style="color:<?php echo $warna; ?>"><?php echo $status; ?>
</span>
</p>

</div>
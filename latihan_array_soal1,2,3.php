<!-- soal 1 implementasi array 1 dimensi -->

<?php
    $daftarbuah = ['Apel', 'Jeruk', 'Mangga', 'Pisang', 'Anggur'
    ];
?>


<?php
    echo "Daftar Buah : <br>";
    for($i=0; $i<count($daftarbuah); $i++){
        echo ($i+1) . "." ."$daftarbuah[$i] <br>";
    }

?>

<br>
<hr>
<br>
<br>

<!--soal 2  implementasi array 2 dimensi -->

<?php
   
    $mahasiswa = [
        ["Jaka", 2201, "Informatika"],
        ["Sinta", 2202, "Sistem Informasi"],
        ["Budi", 2203, "Teknik Informatika"]
    ];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h1>Data Mahasiswa</h1>
    <table border='1', cellpadding='5', cellspacing='0'>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
        </tr>

    <?php $nomor=1?>
    <?php foreach($mahasiswa as $data) : ?>
    <tr>
        <td><?= $nomor; ?></td>
        <td><?= $data["0"] ?></td>
        <td><?= $data["1"] ?></td>
        <td><?= $data["2"] ?></td>
    </tr>
    <?php $nomor++ ?>
    <?php endforeach; ?>
</table>
</body>
</html>

<br>
<br>
<hr>
<br>
<br>
<!--soal 3  implementasi array 2 dimensi ditambah associative array-->

<?php


    $nilai = [
        ["nama" => "Jaka", "tugas" => 80, "uts" => 75, "uas" => 85],
        ["nama" => "Sinta", "tugas" => 90, "uts" => 88, "uas" => 92],
        ["nama" => "Budi", "tugas" => 70, "uts" => 65, "uas" => 78]
    ];


    foreach($nilai as $data) :
        echo "Nama : " . $data["nama"] . "<br>";
        echo "Nilai Tugas : " . $data["tugas"] . "<br>";
        echo "Nilai UTS : " . $data["uts"] . "<br>";
        echo "Nilai UAS : " . $data["uas"] . "<br>";
        echo "------------------ <br>";
    endforeach;


?>

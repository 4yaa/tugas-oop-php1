<?php
include "Mahasiswa.php"; 

echo "Data Mahasiswa:<br><br>"; 

$mahasiswaTI = new Mahasiswa(); 
$mahasiswaTI->setData('A11.2024.15765', 'Ayaa', 'Teknik Informatika');
$mahasiswaTI->tampilData();

$mahasiswaSI = new Mahasiswa();
$mahasiswaSI->setData('A11.2024.15760', 'Devia', 'Teknik Informatika');
$mahasiswaSI->tampilData();

$mahasiswaDKV = new Mahasiswa();
$mahasiswaDKV->setData('A11.2024.15761', 'Celline', 'Teknik Informatika');
$mahasiswaDKV->tampilData();
?>
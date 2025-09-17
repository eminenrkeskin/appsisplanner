<?php
include("baglanti.php");

$plan_id = $_POST['plan_id'];
$tamamla_durumu = $_POST['tamamla_durum'];

$sql = "UPDATE planlar SET tamamlanma_durum = $tamamla_durumu WHERE plan_id = $plan_id";

if (mysqli_query($baglanti, $sql)) {
    echo "Plan tamamlama durumu güncellendi.";
} else {
    echo "Hata: " . mysqli_error($baglanti);
}

mysqli_close($baglanti);
?>

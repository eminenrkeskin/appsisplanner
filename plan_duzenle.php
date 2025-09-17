<?php
// Session'ı başlat
session_start();

// Oturum kontrolü
if(isset($_SESSION["username"]) && !empty($_SESSION["username"])) {
    // Oturum açmış kullanıcı
    include("baglanti.php");

    if($_SERVER["REQUEST_METHOD"] == "POST") {
        // Gelen veriyi al ve temizle
        $plan_id = $_POST["plan_id"];
        $baslik = $_POST["baslik"];
        $aciklama = $_POST["aciklama"];

        // Veritabanına planı güncelleme sorgusu
        $query = "UPDATE planlar SET baslik = ?, aciklama = ? WHERE plan_id = ?";
        $statement = mysqli_prepare($baglanti, $query);

        // Sorgu parametrelerini bağla
        mysqli_stmt_bind_param($statement, "ssi", $baslik, $aciklama, $plan_id);

        // Sorguyu çalıştır
        if(mysqli_stmt_execute($statement)) {
            echo "<script>alert('Plan başarıyla güncellendi.');</script>";
            header("location: ana_ekran.php");
        } else {
            echo "<script>alert('Plan güncellenirken bir hata oluştu: " . mysqli_stmt_error($statement) . "');</script>";
            header("location: ana_ekran.php");
        }

        // Sorguyu ve bağlantıyı kapat
        mysqli_stmt_close($statement);
        mysqli_close($baglanti);
    } else {
        echo "<script>alert('Geçersiz istek.');</script>";
        header("location: ana_ekran.php");
    }
} else {
    echo "<script>alert('Oturum açmadınız veya oturum kimliği tanımlanmadı.');</script>";
    header("location: ana_ekran.php");
}
?>

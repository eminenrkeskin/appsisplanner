<?php
// Start the session
session_start();

// Oturum kontrolü
if(isset($_SESSION["username"]) && !empty($_SESSION["username"])) {
    // Oturum açmış kullanıcı
    include("baglanti.php");

    // Form gönderildiğinde
    if($_SERVER["REQUEST_METHOD"] == "POST") {
        // Form verilerini al
        $baslik = $_POST['baslik'];
        $aciklama = $_POST['aciklama'];

        // Veritabanına yeni plan ekleme sorgusu
        $query = "INSERT INTO planlar (user_id, baslik, aciklama, kayit_tarihi, tamamlanma_durum) VALUES (?, ?, ?, NOW(), 0)";
        $statement = mysqli_prepare($baglanti, $query);

        // Sorgu parametrelerini bağla
        mysqli_stmt_bind_param($statement, "iss", $_SESSION["user_id"], $baslik, $aciklama);

        // Sorguyu çalıştır
        if(mysqli_stmt_execute($statement)) {
            // Plan başarıyla eklendiğinde JavaScript alert göster
            echo "<script>alert('Yeni plan başarıyla eklendi.');</script>";
            header("location: ana_ekran.php");
        } else {
            // Hata durumunda detaylı hata mesajını göster
            echo "<script>alert('Plan eklenirken bir hata oluştu: " . mysqli_error($baglanti) . "');</script>";
            header("location: ana_ekran.php");
        }

        // Sorguyu kapat
        mysqli_stmt_close($statement);

        // Veritabanı bağlantısını kapat
        mysqli_close($baglanti);
    }
} else {
    // Oturum açmamış kullanıcıya mesaj göster
    echo "<script>alert('Oturum açmadınız veya oturum kimliği tanımlanmadı.');</script>";
    header("location: ana_ekran.php");
}
?>
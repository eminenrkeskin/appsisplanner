<?php
// Session'ı başlat
session_start();

// Oturum kontrolü
if(isset($_SESSION["username"]) && !empty($_SESSION["username"])) {
    // Oturum açmış kullanıcı
    include("baglanti.php");

    if($_SERVER["REQUEST_METHOD"] == "POST") {
        // Gelen veriyi al ve temizle
        $plan_id = filter_input(INPUT_POST, 'plan_id', FILTER_SANITIZE_NUMBER_INT);

        // Veritabanından planı silme sorgusu
        $query = "DELETE FROM planlar WHERE plan_id = ?"; // Sütun adını "plan_id" olarak güncelle
        $statement = mysqli_prepare($baglanti, $query);

        // Sorgu parametresini bağla
        mysqli_stmt_bind_param($statement, "i", $plan_id);

        // Sorguyu çalıştır
        if(mysqli_stmt_execute($statement)) {
            echo "Plan başarıyla silindi.";
        } else {
            echo "Plan silinirken bir hata oluştu: " . mysqli_stmt_error($statement);
        }

        // Sorguyu ve bağlantıyı kapat
        mysqli_stmt_close($statement);
        mysqli_close($baglanti);
    } else {
        echo "Geçersiz istek.";
    }
} else {
    echo "Oturum açmadınız veya oturum kimliği tanımlanmadı.";
}
?>

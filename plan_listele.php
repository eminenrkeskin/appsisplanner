<?php
            // Veritabanı bağlantısını içe aktar
            include("baglanti.php");

            // Filtreleme seçeneğini al ve doğrula
            $allowed_periods = array("daily", "weekly", "monthly");
            $period = isset($_GET['period']) ? $_GET['period'] : '';
            if (!in_array($period, $allowed_periods)) {
                // Geçersiz filtreleme seçeneği, varsayılan olarak tüm planları al
                $period = '';
            }

            // SQL sorgusunu oluştur
            switch ($period) {
                case 'daily':
                    $sql = "SELECT plan_id, baslik, aciklama FROM planlar WHERE DATE(kayit_tarihi) = CURDATE()";
                    break;
                case 'weekly':
                    $sql = "SELECT plan_id, baslik, aciklama FROM planlar WHERE WEEK(kayit_tarihi) = WEEK(NOW())";
                    break;
                case 'monthly':
                    $sql = "SELECT plan_id, baslik, aciklama FROM planlar WHERE MONTH(kayit_tarihi) = MONTH(NOW())";
                    break;
                default:
                    $sql = "SELECT plan_id, baslik, aciklama FROM planlar";
                    break;
            }

            // Sorguyu çalıştır ve sonuçları al
            $result = mysqli_query($baglanti, $sql);

            // Sorgu hatası kontrolü
            if (!$result) {
                echo "Sorgu hatası: " . mysqli_error($baglanti);
            } else {
                // Veritabanından gelen planları döngüyle listeleme
                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<li><strong>Başlık:</strong> " . $row["baslik"]. " - <strong>Açıklama:</strong> " . $row["aciklama"]. " <button class='silButon' onclick='silPlan(" . $row["plan_id"] . ")'>Sil</button> <button class='duzenleButon' onclick='duzenlePlan(" . $row["plan_id"] . ", \"" . $row["baslik"] . "\", \"" . $row["aciklama"] . "\")'>Düzenle</button></li>";
                    }
                    echo "<li id='tamamlandi' style='display:none;'><strong>✓ Planlar Tamamlandı.</strong></li>"; // Planlar tamamlandı işareti (gizli olarak başlatılır)
                } else {
                    echo "<li>Hiç plan bulunamadı.</li>";
                }
            }
            // Veritabanı bağlantısını kapat
            mysqli_close($baglanti);
            ?>
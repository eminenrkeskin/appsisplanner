<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">
    <title>Appsis</title>
    <!-- İsteğe bağlı olarak stilleri dahil edin -->
    <style>
        body {
            margin: 0;
            background-color: #1d2425;
            color: #b8c2ce;
        }

        .header {
            background-color: #3f51b5;
            padding-top: 30px;
            padding-bottom: 30px;
            width: 100%;
            height: 40px;
            position: sticky;
            display: flex;
            flex-direction: row;
        }

        .header .logo {
            margin-left: 10%;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 10px;
            display: inline-block;
            align-self: center;
        }

        .header .logo-text {
            display: inline-block;
            margin: 0;
            align-content: center;
            align-self: center;
            text-align: center;
        }

        .header .logo-text a {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
            color: #ffffff;
            font-weight: bold;
            font-size: 20px;
            margin: 0;
            text-decoration: none;
            align-self: center;
        }


        .main-content {
            float: left;
            /* Alanın etrafına bir iç boşluk ekleyelim */
            width: 100%;
            background-color: #1d2425;
            color: #bdbaba;
            display: flex;
            flex-direction: column;
        }

        .main-content h2 {
            margin-bottom: 20px;
            /* Başlık ile içerik arasında boşluk bırakalım */
        }

        .main-content input[type="text"] {
            width: 100%;
            padding: 0;
            /* Giriş alanları arasında boşluk bırakalım */
            border: 0px solid;
            border-right: 1px solid;
            border-color: #282d33;
            background-color: initial;
            box-sizing: border-box;
            margin: 0;
            display: flex;
            justify-content: center;
            color: #8b9bac;
            height: 40px !important;
            transition: background-color 2s ease-out;
        }

        .main-content input[type="text"]:focus {
            background-color: initial;
            outline: none;
            transition: background-color 2s ease-out;
        }

        .main-content button[type="submit"] {
            background-color: #3f51b5;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            padding: 12px 0px 12px 0px;
            transition: background-color 0.5s ease-in;
        }

        .main-content button[type="submit"]:hover {
            background-color: #8b9bac;
        }

        table {
            background-color: #1d2425;
            color: #bdbaba;
            border-spacing: 0px;
            display: flex;
            flex-direction: column;
            width: 100%;
        }

        .tbl-brd-left {
            border-left: 0px solid;
            border-top: 0px solid;
        }

        .tbl-brd-right {
            border-right: 0px solid;
            border-top: 0px solid;
        }

        .titels-v {
            color: #8b9bac;
        }

        .date {
            border-radius: 4px;
            color: #9fadbc;
            background: #a1bdd914;
            padding: 0.125rem 0.25rem;
        }

        .tamamlanma-0 {
            box-sizing: border-box;
            margin: 0rem;
            padding: 0rem;
            font-size: 11px;
            font-weight: 700;
            line-height: 16px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            text-transform: uppercase;
            color: #9fadbc;
        }

        .tamamlanma-1 {
            box-sizing: border-box;
            margin: 0rem;
            padding: 0rem;
            font-size: 11px;
            font-weight: 700;
            line-height: 16px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            text-transform: uppercase;
            color: #7ee2b8 !important;
        }

        .tamamlanma-box-1 {
            cursor: pointer;
            box-sizing: border-box;
            appearance: none;
            border: medium;
            background-color: #1c3329;
            padding-inline: 0.25rem;
            display: inline-flex;
            border-radius: 3px;
            block-size: min-content;
            position: static;
            overflow: hidden;
            max-width: 100%;
        }

        .tamamlanma-box-0 {
            cursor: pointer;
            box-sizing: border-box;
            appearance: none;
            border: medium;
            background-color: #1c3329;
            padding-inline: 0.25rem;
            display: inline-flex;
            border-radius: 3px;
            block-size: min-content;
            position: static;
            overflow: hidden;
            max-width: 100%;
            background-color: #a1bdd914;
        }

        th {
            display: flex;
            width: 100%;
            align-items: center;
            border-style: solid;
            border-width: 1px;
            border-color: #282d33;
            justify-content: center;
            padding: 0;
        }

        tr {
            height: 40px !important;
            display: flex;
            transition: background-color 2s ease-out;
            background-color: initial;
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 0;
        }

        .tbl-value {
            margin: auto;
            position: relative;
        }

        .titel {
            margin: auto;
            position: sticky !important;
        }

        .create-new form {
            flex: 0 0 auto;
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: center;
            flex-direction: row;
        }

        .create-new {
            width: 100%;
        }

        .planlar {
            border-style: solid;
            border-width: 1px;
            border-color: #282d33;
            border-radius: 8px;
            margin-left: 5%;
            margin-right: 5%;
            margin-top: 5%;
        }

        .dropbtn {
            background-color: initial;
            color: #8b9bac;
            height: 100%;
            width: 100%;
            border: none;
        }

        /* The container <div> - needed to position the dropdown content */
        .dropdown {
            position: relative;
            display: inline-block;
            width: 100%;
            height: 100%;
        }

        /* Dropdown Content (Hidden by Default) */
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #1d2425;
            min-width: 5%;
            z-index: 1;
            border-style: solid;
            border-radius: 3px;
            border-width: 1px;
            border-color: #282d33;
            float: bottom;
        }

        /* Links inside the dropdown */
        .dropdown-content div {
            color: #b8c2ce;
            text-decoration: none;
            display: flex;
            border-style: solid;
            border-width: 1px;
            border-color: #282d33;
            align-content: center;
        }

        .dropdown-content div a {
            color: #b8c2ce;
            text-decoration: none;
            text-align: center;
            padding: 12px;
        }

        /* Change color of dropdown links on hover */
        .dropdown-content div:hover {
            background-color: #282d33;
        }

        /* Show the dropdown menu on hover */
        .dropdown:hover .dropdown-content {
            display: flex;
            flex-direction: column;
        }

        .dropdown-column {
            width: 135px !important;
        }

        .profile {
            align-self: center;
            margin-left: 70%;
            font-size: 20px;
            color: #ccc;
            transition: color 0.5s ease-in;
        }

        .profile:hover {
            color: #b8c2ce !important;
        }

        .table thead th {
            vertical-align: bottom;
            border-bottom: 1px solid #282d33 !important;
        }

        .table {
            margin-bottom: 0 !important;
            color: #b8c2ce !important;
        }

        .table td,
        .table th {
            padding: 0 !important;
            vertical-align: none !important;
            border-top: 0 !important;
        }

        .drpbtncreated {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
            font-size: 1rem;
            font-weight: bold;
            line-height: 1.5;
            display: flex;
        }

        #msoaddc {
            margin-bottom: auto;
            margin-top: auto;
            float: left;
            margin-left: auto;
            margin-right: auto;
            left: 0;
            right: 100%;
            text-align: center;
            position: absolute;
            top: 7px;
            bottom: auto;
        }

        .msotc {
            align-self: center;
            margin: auto;
            display: inline-block;
        }

        a:hover {
            color: ini;
            text-decoration: underline;
        }
    </style>

</head>

<body>

    <div class="header">
        <div class="logo">
            <img src="img/planner-icon.png" alt="">
        </div>
        <div class="logo-text">
            <a href="ana_ekran.php">APPSIS</a>
        </div>
        <a class="profile" onclick="profilePage()" style="cursor: pointer;">Profile</a>
    </div>
    <div class="main-content">
        <div class="planlar">
            <table class="table">
                <?php
                if (isset($_SESSION["username"]) && !empty($_SESSION["username"])) {
                    // Veritabanı bağlantısını içe aktar
                    include("baglanti.php");

                    // URL parametresinden dönem bilgisi al
                    $period = isset($_GET['period']) ? $_GET['period'] : '';
                    $userid = $_SESSION["user_id"];

                    // Seçilen döneme göre SQL sorgusunu ayarla
                    switch ($period) {
                        case 'today':
                            $sql = "SELECT plan_id, baslik, aciklama, tamamlanma_durum, kayit_tarihi FROM planlar WHERE DATE(kayit_tarihi) = CURDATE() and user_id = '$userid'";
                            break;
                        case 'this-week':
                            $sql = "SELECT plan_id, baslik, aciklama, tamamlanma_durum, kayit_tarihi FROM planlar WHERE WEEK(kayit_tarihi) = WEEK(NOW()) and user_id = '$userid'";
                            break;
                        case 'this-month':
                            $sql = "SELECT plan_id, baslik, aciklama, tamamlanma_durum, kayit_tarihi FROM planlar WHERE MONTH(kayit_tarihi) = MONTH(NOW()) and user_id = '$userid'";
                            break;
                        case 'all':
                            $sql = "SELECT plan_id, baslik, aciklama, tamamlanma_durum, kayit_tarihi FROM planlar WHERE user_id = '$userid'";
                            break;
                        default:
                            $sql = "SELECT plan_id, baslik, aciklama, tamamlanma_durum, kayit_tarihi FROM planlar WHERE user_id = '$userid'";
                            break;
                    }

                    // Tablo başlıklarını oluştur
                    echo "<thead>
                                      <tr class='titels-v'>
                                          <th class='tbl-brd-left'>
                                              <div class='titel'>
                                                  İsim
                                              </div>
                                          </th>
                                          <th>
                                              <div class='titel'>
                                                  Açıklama
                                              </div>
                                          </th>
                                          <th>
                                              <div class='titel'>
                                                  Durum
                                              </div>
                                          </th>
                                          <th>
                                          <div class='dropdown titel'>
                                              <button class='dropbtn drpbtncreated'>
                                              <span class='material-symbols-outlined' id='msoaddc'>
                                              arrow_drop_down
                                              </span>
                                              <span class='msotc'>
                                              Tarih
                                              </span>
                                              </button>
                                              <div class='dropdown-content'>
                                                <div><a href='http://localhost:8080/webplanner/ana_ekran.php?period=today'>Bugün</a></div>
                                                <div><a href='http://localhost:8080/webplanner/ana_ekran.php?period=this-week'>Bu hafta</a></div>
                                                <div><a href='http://localhost:8080/webplanner/ana_ekran.php?period=this-month'>Bu ay</a></div>
                                                <div><a href='http://localhost:8080/webplanner/ana_ekran.php?period=all'>Hepsi</a></div>
                                              </div>
                                          </div>
                                          </th>
                                          <th class='tbl-brd-right dropdown-column'>
                                          </th>
                                      </tr>
                                  </thead>";


                    // Sorguyu çalıştır ve sonuçları al
                    $result = mysqli_query($baglanti, $sql);

                    if (!$result) {
                        echo "Sorgu hatası: " . mysqli_error($baglanti);
                    } else {
                        // Veritabanından gelen planları döngüyle listeleme
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                if ($row["tamamlanma_durum"] == 1) {
                                    $tamamlanma_durumu = "BİTTİ";
                                } else {
                                    $tamamlanma_durumu = "TO DO";
                                }
                                echo "<tr id='row-" . $row["plan_id"] . "'>";
                                echo "<th><span class='tbl-value'>" . $row["baslik"] . "</span></th>";
                                echo "<th><span class='tbl-value'>" . $row["aciklama"] . "</span></th>";
                                echo "<th><span class='tbl-value tamamlanma-box-" . $row["tamamlanma_durum"] . "'><a name='tamamlanma' class='tamamlanma-" .
                                    $row["tamamlanma_durum"] . "' style='max-width: calc(200px - 0.5rem);' onClick='tamamlaPlan(" . $row["plan_id"] . "," . $row["tamamlanma_durum"] . ")'>" . $tamamlanma_durumu . "</a></span></th>";
                                echo "<th><span class='tbl-value date'>" . $row["kayit_tarihi"] . "</span></th>";
                                echo "<th class='dropdown-column'><div class='dropdown'>
                                        <button class='dropbtn'><span class='material-symbols-outlined'>menu</span></button>
                                            <div class='dropdown-content'>
                                                <div><a href='#' onclick='silPlan(" . $row["plan_id"] . ")'>Delete</a></div>
                                                <div><a href='#' onclick='duzenlePlan(" . $row["plan_id"] . ")'>Update</a></div>
                                            </div>
                                    </div></th>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><th>Hiç plan bulunamadı.</th></tr>";
                        }
                    }
                    mysqli_close($baglanti);

                    // Oturum açık değilse giriş sayfasına yönlendir
                } else {

                    echo '<script type="text/javascript">window.location = "http://localhost:8080/webplanner/login.php"</script>';
                }
                ?>
        </div>
        </table>
        <!-- Yeni plan ekleme formu -->
        <div class="create-new">
            <form action="plan_ekle.php" method="POST">
                <div style="width: 100%; height: 100%; margin-left: 1rem;">
                    <input type="text" id="baslik" name="baslik" placeholder="Başlık" required>
                </div>
                <div style="width: 100%; height: 100%; margin-left: 1rem;">
                    <input type="text" id="aciklama" name="aciklama" placeholder="Açıklama" required>
                </div>
                <button type="submit" name="ekle">Plan Ekle</button>
            </form>
        </div>
    </div>



    </div>
    <!-- JavaScript fonksiyonları -->
    <script>
        // Plan silme işlemini gerçekleştiren JavaScript fonksiyonu
        function silPlan(plan_id) {
            if (confirm('Bu planı silmek istediğinizden emin misiniz?')) {
                fetch('plan_sil.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: 'plan_id=' + plan_id
                    })
                    .then(response => response.text()) // Yanıtı metin olarak işle
                    .then(data => {
                        alert(data.trim());
                        updatePlanList();
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert(error.message); // Hata mesajı göster
                    });
            }
        }

        // Plan düzenleme işlemini gerçekleştiren JavaScript fonksiyonu
        function duzenlePlan(plan_id) {
            // Düzenleme formunu oluştur
            document.getElementById("row-" + plan_id).outerHTML = "<div class='create-new' id='update-v-" + plan_id + "'></div>";
            document.getElementById("update-v-" + plan_id).innerHTML = "<form action='plan_duzenle.php' method='POST'><input type='hidden' style='visibility: hidden;' id='plan_id' name='plan_id' value='" + plan_id + "'><div style='width: 100%; height: 100%; margin-left: 1rem;'><input type='text' id='baslik' name='baslik' placeholder='Başlık' required></div><div style='width: 100%; height: 100%; margin-left: 1rem;'><input type='text' id='aciklama' name='aciklama' placeholder='Açıklama' required></div><button type='submit' name='duzenle'>Planı Düzenle</button></form>";
        }

        // Planları filtreleme fonksiyonu
        function filtrelePlanlar(secilenFiltre) {
            window.location = "http://localhost:8080/webplanner/ana_ekran.php?period=" + secilenFiltre;
        }

        // Plan tamamlanma durumunu değiştirme fonksiyonu
        function tamamlaPlan(plan_id, status) {
            if (status == 0) {
                var tamamlaDurumu = 1;
            } else {
                var tamamlaDurumu = 0;
            }

            fetch('plan_tamamla.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: 'plan_id=' + plan_id + ' & tamamla_durum=' + tamamlaDurumu
                })
                .then(response => response.text())
                .then(data => {
                    alert(data.trim());
                    updatePlanList();
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert(error.message);
                });
        }




        // Planlar listesini güncelleyen fonksiyon
        function updatePlanList() {
            window.location = "http://localhost:8080/webplanner/ana_ekran.php"
        }

        // Profil sayfasına yönlendirme fonksiyonu
        function profilePage() {
            window.location = "http://localhost:8080/webplanner/profile.php"
        }
    </script>
</body>

</html>
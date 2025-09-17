<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anasayfa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .navbar {
            background-color: #303f9f;
        }

        .navbar-brand,
        .navbar-nav .nav-link {
            color: white;
        }

        .logo-container {
            display: flex;
            align-items: center;
        }

        .logo img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 10px;
        }

        .logo-text a {
            margin: 0;
            color: #ffffff;
            font-size: 20px;
            text-decoration: none;
            font-weight: bold;
        }

        .navbar-nav .nav-link {
            color: white;
            transition: color 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: #dee2e6;
        }

        .slogan-container {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: #ffffff;
            z-index: 1;
        }

        .slogan h1 {
            font-size: 40px;
            margin-bottom: 20px;
            font-weight: bold;
            /* Kalın font */
            font-family: Arial, Helvetica, sans-serif;
            /* Font ailesi */
        }

        .slogan p {
            font-size: 20px;
            margin-bottom: 20px;
            /* Slogan metin ile buton arasındaki boşluk */
            font-family: Arial, Helvetica, sans-serif;
            /* Font ailesi */
        }

        /* Ana içerik alanının üst kısmını sloganın altına yerleştir */
        .main-content {
            margin-top: 100px;
            padding: 30px;
        }

        /* Kırık beyaz arka plan rengi ve boşluklar */
        .section-filter,
        .section-tasks {
            background-color: #f1e1e3;
            padding: 30px;
            margin: 20px auto;
            /* Yan ve alt boşluklar 20px, otomatik sol ve sağ boşluklar */
            width: calc(50% - 20px);
            /* İki bölümü yan yana yerleştirmek için %50 genişlik ve 20px kenar boşluğu */
            box-sizing: border-box;
            /* Kenar boşluğu dahil hesaplama */
            border-radius: 5px;
        }

        /* Farklı marjinler için farklı sınıflar */
        .section-filter {
            margin-top: 670px;
            /* Düzenleyin */
        }

        .section-tasks {
            margin-top: 50px;
        }

        /* Merkezlenen içerik ve metin rengi */
        .section-content {
            max-width: 700px;
            /* Örnek değer */
            margin: 0 auto;
            text-align: justify;
            color: black;
            /* Yazı rengi beyaz yapıldı */
        }

        .section-content h2 {
            color: black;
            /* Başlık rengi beyaz yapıldı */
            font-family: Arial, Helvetica, sans-serif;
            font-weight: bold;
            /* Kalınlaştırıldı */
        }

        .section-content p {
            font-family: Arial, Helvetica, sans-serif;
        }

        /* Buton stilleri */
        .section-content .button {
            display: inline-block;
            background-color: #8298e4;
            color: #111;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .section-content .button:hover {
            background-color: #0056b3;
        }

        footer {
            background-color: #303f9f;
            color: white;
            text-align: center;
            padding: 20px 0;
        }

        footer p {
            margin: 0;
        }


        /* Koyu mavi arka plan rengi */
        body {
            background-color: #303f9f;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-indigo">
        <div class="container-fluid">
            <div class="logo-container">
                <div class="logo">
                    <img src="img/planner-icon.png" alt="">
                </div>
                <div class="logo-text">
                    <a href="homepage.php">APPSIS</a>
                </div>
            </div>
            <div class="navbar-nav ml-auto">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Giriş Yap</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="kayit.php">Ücretsiz Başla</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    <div class="slogan-container">
        <div class="slogan">
            <h1>İş ve özel hayatını düzene sok.</h1>
            <p>APPSIS ile daha düzenli ol, stresten uzaklaş.</p>
        </div>
    </div>

    <main>
        <section class="section-filter">
            <div class="section-content">
                <h2>Filtre Görünümü</h2>
                <p>Proje sürecinizdeki adımları takip etmek için filtre görünümünü kullanın. Haftalık planlamadan aylık planlamaya kadar, tüm görevlerinizi organize edin.</p>
                <a href="kayit.php" class="button">Filtre Görünümü Kullanımı İçin Hemen Kaydolun</a>
            </div>
        </section>

        <section class="section-tasks">
            <div class="section-content">
                <h2>Görev Takibi</h2>
                <p>Günlük iş akışınızı yönetmek için görev takibi bölümünü kullanın. Bu yapılacaklar listesindekileri tamamlamanıza yardımcı olur.</p>
                <a href="kayit.php" class="button">Görev Takibi Kullanımı İçin Hemen Kaydolun</a>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 Emine Nur Keskin. Tüm hakları saklıdır.</p>
        </div>
    </footer>

</body>

</html>
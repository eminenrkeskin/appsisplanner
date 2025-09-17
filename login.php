<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include("baglanti.php");

// Oturum açılmışsa ve kullanıcı yönlendirme yapılmışsa
if(isset($_SESSION["username"])) {
    // Kullanıcıyı profil sayfasına yönlendir
    header("location: ana_ekran.php");
    exit(); // Yönlendirme yapıldıktan sonra diğer kodların çalışmasını engellemek için exit() kullanılmalı.
}

$username_err="";
$password_err="";

if(isset($_POST["giris"])) {

    // Kullanıcı adı veya e-posta adresi doğrulama
    $username = filter_input(INPUT_POST, 'kullaniciadi', FILTER_SANITIZE_STRING);
    if(empty($username)) {
        $username_err="Kullanıcı adı veya e-posta adresi boş geçilemez.";
    }

    // Parola doğrulama
    $password = filter_input(INPUT_POST, 'parola', FILTER_SANITIZE_STRING);
    if(empty($password)) {
        $password_err="Parola boş geçilemez.";
    }

    if(empty($username_err) && empty($password_err)) {

        $secim="SELECT * FROM kullanicilar WHERE kullanici_adi = '$username' OR email = '$username'";
        $calistir=mysqli_query($baglanti, $secim);
        $kayitsayisi = mysqli_num_rows($calistir); //ya 0 ya 1

        if($kayitsayisi > 0) {
            $ilgilikayit = mysqli_fetch_assoc($calistir);
            $hashlisifre = $ilgilikayit["parola"];

            if(password_verify($password, $hashlisifre)) {
                
                // Oturumu başlat
                session_start();
                // Oturum değişkenlerini atama
                $_SESSION["username"] = $ilgilikayit["kullanici_adi"];
                $_SESSION["email"] = $ilgilikayit["email"];
                $_SESSION["user_id"] = $ilgilikayit["user_id"];
                header("location: /webplanner/ana_ekran.php");
                exit(); // Yönlendirme yapıldıktan sonra diğer kodların çalışmasını engellemek için exit() kullanılmalı.
            } else {
                $password_err = "Parola Yanlış";
            }
        } else {
            $username_err = "Kullanıcı Adı veya E-posta Adresi Yanlış";
        }

        echo "Kullanıcı adı: " . $username;
        echo "<br>";
        echo "Parola: " . $password;
        echo "<br>";
        echo "ID: " . $_SESSION["user_id"];

        mysqli_close($baglanti);
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Üye Giriş İşlemi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            background-color: #3f51b5; /* Arka plan rengi - indigo */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .logo-container {
            position: absolute;
            top: 10px; /* İstenilen üst boşluğa ayarlayabilirsiniz */
            left: 10px; /* İstenilen sol boşluğa ayarlayabilirsiniz */
            display: flex;
            align-items: center;
        }

        .logo img {
            width: 50px; /* İstenilen boyuta ayarlayabilirsiniz */
            height: 50px; /* İstenilen boyuta ayarlayabilirsiniz */
            border-radius: 50%;
            margin-right: 10px; /* İstenilen boşluğa ayarlayabilirsiniz */
        }

        .logo-text a {
            margin: 0;
            color: #ffffff;
            font-size: 20px;
            text-decoration: none;
            font-weight: bold;
        }
        .form-container {
            margin-top: 60px; /* Logodan aşağı inmesini sağlamak için uygun bir değer verin */
        }

        .card {
            background-color: #ffffff; /* Kart arka plan rengi - beyaz */
            width: 400px;
            border-radius: 10px;
        }

        .form-control {
            background-color: #f5f5f5; /* Form alanları arka plan rengi - açık gri */
        }
        .btn-primary {
            background-color: #3f51b5; /* Giriş Yap butonu rengi - indigo */
            border-color: #3f51b5; /* Kenarlık rengi */
        }
        .btn-primary:hover {
            background-color: #303f9f; /* Giriş Yap butonu hover rengi - koyu indigo */
            border-color: #303f9f; /* Kenarlık hover rengi */
        }
        .slogan {
            color: #ffffff; /* Yazı rengi - beyaz */
            text-align: center; /* Metni ortala */
            margin-top: -70px; /* Yukarı boşluk */
            float: right;
            font-size: 24px;
            /* Yeni özellikler */
            position: absolute;
            top: 57%;
            right: 50%;
            transform: translate(90%, -50%);
        }
        .slogan img {
            width: 100%;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="logo-container">
        <div class="logo">
            <img src="img/planner-icon.png" alt="">
        </div>
        <div class="logo-text">
            <a href="homepage.php">APPSIS</a>
        </div>
    </div>

    <div class="form-container">
        <div class="card p-4">
            <form method="POST">
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Kullanıcı Adı veya E-posta</label>
                <input type="text" class="form-control <?php if(!empty($username_err)) echo 'is-invalid'; ?>" id="exampleInputEmail1" name="kullaniciadi">
                <div class="invalid-feedback">
                    <?php echo $username_err; ?>
                </div>
            </div>


                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Parola</label>
                    <input type="password" class="form-control <?php if(!empty($password_err)) echo 'is-invalid'; ?>" id="exampleInputPassword1" name="parola">
                    <div class="invalid-feedback">
                        <?php echo $password_err; ?>
                    </div>
                </div>

                <div class="text-center"> <!-- Butonu ortalamak için bir div ekledik -->
                    <button type="submit" name="giris" class="btn btn-primary">Giriş Yap</button>
                </div>

                <div class="text-center mt-3">
                    <p>Şifrenizi mi unuttunuz? <a href="reset_password.php">Şifremi Unuttum</a>.</p>
                </div>

                <div class="text-center mt-3">
                    <p>Üye değilseniz <a href="kayit.php">kayıt olun</a>.</p>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="slogan">
    <h2>Zamanınızı Daha Verimli Kullanın</h2>
    <p>Planlayıcımızı kullanarak zamanınızı daha iyi yönetin.</p>
    <img src="img/planner-photo.png" alt="">
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>

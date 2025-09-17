<?php
include("baglanti.php");

$username_err = "";
$password_err = "";
$confirm_password_err = "";
$reset_err = "";

if(isset($_POST["reset"])) {
    // Kullanıcı adı veya e-posta doğrulama
    if(empty($_POST["kullaniciadi"])) {
        $username_err = "Kullanıcı adı veya e-posta boş geçilemez.";
    }
    else{
        $username = $_POST["kullaniciadi"];
    }

    // Yeni şifre doğrulaması
    if(empty($_POST["password"])) {
        $password_err = "Lütfen yeni şifrenizi girin.";
    } else {
        $password = $_POST["password"];
    }

    // Şifre tekrar doğrulaması
    if(empty($_POST["confirm_password"])) {
        $confirm_password_err = "Lütfen şifrenizi tekrar girin.";
    } else {
        $confirm_password = $_POST["confirm_password"];
        if($password != $confirm_password) {
            $confirm_password_err = "Girilen şifreler eşleşmiyor.";
        }
    }

    // Eğer herhangi bir hata yoksa
    if(empty($username_err) && empty($password_err) && empty($confirm_password_err)) {
        // Veritabanında kullanıcıyı kontrol et
        $secim = "SELECT * FROM kullanicilar WHERE kullanici_adi = '$username' OR email = '$username'";
        $calistir = mysqli_query($baglanti, $secim);
        $kayitsayisi = mysqli_num_rows($calistir); // ya 0 ya 1

        if($kayitsayisi > 0) {
            // Kullanıcının şifresini güncelle
            $ilgilikayit = mysqli_fetch_assoc($calistir);
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $guncelle = "UPDATE kullanicilar SET parola = '$hashed_password' WHERE id = '{$ilgilikayit['id']}'";
            if(mysqli_query($baglanti, $guncelle)) {
                $reset_err = "Şifreniz başarıyla güncellendi.";
                // Başarılı olduğunda login.php sayfasına yönlendir
                header("location: login.php");
                exit();
            } else {
                $reset_err = "Şifre güncellenirken bir hata oluştu. Lütfen daha sonra tekrar deneyin.";
            }
        } else {
            $reset_err = "Girdiğiniz kullanıcı adı veya e-posta bulunamadı.";
        }
    }

    mysqli_close($baglanti);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Şifremi Unuttum</title>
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

        .logo-text h2 {
            margin: 0;
            color: #ffffff; /* İstenilen metin rengi */
            font-size: 20px; /* İstenilen metin boyutu */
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
    </style>
</head>
<body>
<div class="container">
    <div class="logo-container">
        <div class="logo">
            <img src="img/planner-icon.png" alt="">
        </div>
        <div class="logo-text">
            <h2>APPSIS</h2>
        </div>
    </div>
    <div class="card p-4">
        <h3 class="text-center mb-4">Şifremi Unuttum</h3>
        <form action="reset_password.php" method="POST">

            <div class="mb-3">
                <label for="username_email" class="form-label">Kullanıcı Adı veya E-posta</label>
                <input type="text" class="form-control" id="username_email" name="kullaniciadi">
                <span class="text-danger"><?php echo $username_err; ?></span>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Yeni Şifre</label>
                <input type="password" class="form-control" id="password" name="password">
                <span class="text-danger"><?php echo $password_err; ?></span>
            </div>

            <div class="mb-3">
                <label for="confirm_password" class="form-label">Yeni Şifre Tekrar</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                <span class="text-danger"><?php echo $confirm_password_err; ?></span>
            </div>

            <div class="text-center">
                <button type="submit" name="reset" class="btn btn-primary">Şifremi Sıfırla</button>
            </div>

            <?php if(!empty($reset_err)): ?>
                <div class="alert alert-info mt-3" role="alert">
                    <?php echo $reset_err; ?>
                </div>
            <?php endif; ?>

        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>

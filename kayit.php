<?php

include("baglanti.php");

$username_err="";
$email_err="";
$password_err="";
$passwordtkr_err="";

if(isset($_POST["kaydet"])) {

    // Kullanıcı adı doğrulama
    if(empty($_POST["kullaniciadi"])) {
        $username_err="Kullanıcı adı boş geçilemez.";
    }
    else if (strlen($_POST["kullaniciadi"]) < 6) {
        $username_err="Kullanıcı adı en az 6 karakterden oluşmalıdır";
    }
    else if (!preg_match('/^[a-z\d_]{5,20}$/i', $_POST["kullaniciadi"])) {
        $username_err="Kullanıcı adı büyük küçük harf ve rakamdan oluşmalıdır.";
        }
    else{
        $username=$_POST["kullaniciadi"];
    }

    // Email doğrulama
    if(empty($_POST["email"])) {
        $email_err="Email boş geçilemez.";
    }
    else if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $email_err="Geçersiz email formatı";
    }
    else {
        $email=$_POST["email"];
    }

    // Parola doğrulama
    if(empty($_POST["parola"])) {
        $password_err="Parola boş geçilemez.";
    }
    else if (strlen($_POST["parola"]) < 8)  {
        $password_err="Parola en az 8 karakterden oluşmalıdır.";
    }
    else {
        $password=$_POST["parola"];
    }

    // Parola tekrarı doğrulama
    if(empty($_POST["parolatkr"])) {
        $passwordtkr_err="Parola tekrarı boş geçilemez.";
    }
    else if ($_POST["parola"]!=$_POST["parolatkr"]) {
        $passwordtkr_err="Parolalar eşleşmiyor.";
    }
    else {
        $passwordtkr=$_POST["parolatkr"];
    }

    // Tüm alanlar doğruysa
    if(empty($username_err) && empty($email_err) && empty($password_err) && empty($passwordtkr_err)) {

        $password=password_hash($_POST["parola"], PASSWORD_DEFAULT);

        if (isset($username) && isset($email) && isset($password)) { 

            $ekle="INSERT INTO kullanicilar (kullanici_adi, email, parola) VALUES ('$username', '$email', '$password')";
            $calistirekle = mysqli_query($baglanti, $ekle);

            if($calistirekle) {
                echo '<div class="alert alert-success" role="alert" style="position: fixed; top: 8%; left: 50%; transform: translate(-50%, -50%); z-index: 1000;">
                        Kayıt başarılı bir şekilde gerçekleşti.
                    </div>';
            }
            else {
                echo '<div class="alert alert-danger" role="alert" style="position: fixed; top: 8%; left: 50%; transform: translate(-50%, -50%); z-index: 1000;">
                    Kayıt işlemi içerisinde bir problem oluştu
                </div>';
            }

            mysqli_close($baglanti);
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Üye Kayıt İşlemi</title>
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
            top: 10px;
            left: 10px;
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
        .form-container {
            margin-top: 60px;
        }
        .card {
            background-color: #ffffff;
            width: 400px;
            border-radius: 10px;
        }
        .form-control {
            background-color: #f5f5f5;
        }
        .btn-primary {
            background-color: #3f51b5;
            border-color: #3f51b5;
        }
        .btn-primary:hover {
            background-color: #303f9f;
            border-color: #303f9f;
        }
        .slogan {
            color: #ffffff;
            text-align: center;
            margin-top: -70px;
            float: right;
            font-size: 24px;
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
<div class="alert alert-danger text-center mt-3 <?php if(!empty($username_err) || !empty($email_err) || !empty($password_err) || !empty($passwordtkr_err)) echo 'd-block'; else echo 'd-none'; ?>" role="alert">
        Lütfen formu doğru bir şekilde doldurun.
    </div>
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
            <form action="kayit.php" method="POST">
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Kullanıcı Adı</label>
                    <input type="text" class="form-control <?php if(!empty($username_err)) echo 'is-invalid'; ?>" id="exampleInputEmail1" name="kullaniciadi">
                    <div class="invalid-feedback">
                        <?php echo $username_err; ?>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Email</label>
                    <input type="text" class="form-control <?php if(!empty($email_err)) echo 'is-invalid'; ?>" id="exampleInputEmail1" name="email">
                    <div class="invalid-feedback">
                        <?php echo $email_err; ?>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Parola</label>
                    <input type="password" class="form-control <?php if(!empty($password_err)) echo 'is-invalid'; ?>" id="exampleInputPassword1" name="parola">
                    <div class="invalid-feedback">
                        <?php echo $password_err; ?>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Parola Tekrarı</label>
                    <input type="password" class="form-control <?php if(!empty($passwordtkr_err)) echo 'is-invalid'; ?>" id="exampleInputPassword1" name="parolatkr">
                    <div class="invalid-feedback">
                        <?php echo $passwordtkr_err; ?>
                    </div>
                </div>
                <div class="text-center">
                    <button type="submit" name="kaydet" class="btn btn-primary btn-block">Kayıt Ol</button>
                </div>
                <div class="text-center mt-3">
                    <p>Zaten Üye Misiniz? <a href="login.php">Giriş yapın</a>.</p>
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

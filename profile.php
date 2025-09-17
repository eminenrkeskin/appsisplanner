

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcı Bilgileri</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">
    <style>
        body {
            background-color: #303f9f;
            padding: 10px;
            text-align: center;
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
        .container {
            margin-top: 200px;
        }
        .container h3 {
            margin-bottom: 20px;
            color: #ffffff;
        }
        .container .btn {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="logo-container">
            <div class="logo">
                <img src="img/planner-icon.png" alt="">
            </div>
            <div class="logo-text">
            <a href="ana_ekran.php">APPSIS</a>
            </div>
        </div>
    <div class="container">
    <?php

    session_start();
    if(isset($_SESSION["username"]))
    {
        echo "<h3> Kullanıcı Adınız: ".$_SESSION["username"]."</h3> <br>";
        echo "<h3> Email Adresiniz: ".$_SESSION["email"]."</h3>";
        echo "<a href='cikis.php' class='btn btn-danger'>ÇIKIŞ YAP</a>"; // CSS kullanarak daha belirgin hale getirildi
    } else {
        echo "Bu sayfayı görüntüleme hakkınız yoktur.";
    }

    ?>
    </div>
</body>
</html>
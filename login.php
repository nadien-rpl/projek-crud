<?php
session_start();

include 'config/app.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($db, "SELECT * FROM akunn WHERE username = '$username'");

    if ($result && mysqli_num_rows($result) === 1) {
        $hasil = mysqli_fetch_assoc($result);

        if ($password == $hasil['password']) {
            session_regenerate_id(true);

            $_SESSION['login'] = true;
            $_SESSION['id_akun'] = $hasil['id_akun'];
            $_SESSION['nama'] = $hasil['nama'];
            $_SESSION['username'] = $hasil['username'];
            $_SESSION['email'] = $hasil['Email'];
            $_SESSION['level'] = $hasil['level'];

            header("Location: index.php");
            exit;
        }
    }

    $eror = true;
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.84.0">
    <title>Signin Template · Bootstrap v5.0</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.0/examples/sign-in/">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- Favicons -->
    <link rel="icon" href="/docs/5.0/assets/img/favicons/favicon.ico">
    <meta name="theme-color" content="#7952b3">

    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>

    <!-- Custom styles for this template -->
    <link href="assets/css/signin.css" rel="stylesheet">
    
<style>
* {
    box-sizing: border-box;
}

html, body {
    min-height: 100%;
    margin: 0;
}

body.text-center {
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    min-height: 100vh !important;
    padding: 20px !important;
    background: #f5f5f5 !important;
}

main.form-signin {
    width: 100% !important;
    max-width: 360px !important;
    padding: 15px !important;
    margin: auto !important;
}

.form-signin img {
    display: block;
    margin: 0 auto 25px;
}

.form-signin h1 {
    margin-bottom: 25px;
}

.form-signin .form-floating {
    margin-bottom: 12px;
}

.form-signin .form-floating > .form-control {
    height: 58px;
    min-height: 58px;
    border-radius: 5px;
}

.form-signin button {
    width: 100%;
    margin-top: 12px;
    padding: 10px;
    border-radius: 5px;
}

.form-signin p {
    margin-top: 40px !important;
}
</style>

  </head>
  <body class="text-center">

<main class="form-signin">
  <form action="" method="POST">
    <img class="mb-4" src="assets/img/bootstrap-logo.svg" alt="" width="72" height="57">
    <h1 class="h3 mb-3 fw-normal">Admin Login</h1>

    <?php if (isset($eror)) : ?>
    <div class="alert alert-danger text-center">
        <b>Username/Password SALAH</b>
    </div>
    <?php endif; ?>

    <div class="form-floating">
      <input type="text" name="username" class="form-control" id="floatingInput" placeholder="Username">
      <label for="floatingInput">Username</label>
    </div>
    <div class="form-floating">
      <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password">
      <label for="floatingPassword">Password</label>
    </div>

    <button class="w-100 btn btn-lg btn-primary" type="submit" name="login">Login</button>
    <p class="mt-5 mb-3 text-muted">&copy; 2017–2021</p>
  </form>
</main>

  </body>
</html>
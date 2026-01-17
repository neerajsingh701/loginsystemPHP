<?php


// the below code is for starting the session means resuming the existing session.. from login.php file..
session_start();

// The below code is for checking whether the user is logged in or not..
// If not logged in then it will redirect to login page..
if (!isset($_SESSION['loggedin'])  || $_SESSION['loggedin'] != true) {
    header("location: login.php");
}

?>






<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The below code is for the css which we are using from the bookstrap website. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <style>
        .thumb-img {
            cursor: pointer;
            border: 2px solid transparent;
        }

        .thumb-img:hover {
            border: 2px solid #007bff;
        }
    </style>

    <title>Welcome - PHP
        <?php
        $_SESSION['username'];
        ?>
    </title>
</head>

<body class="bg-light">
    <?php require 'partials/_nav.php'; ?>


    <!-- -->
    <div class="container">
        <div class="alert alert-success" role="alert">
            <h4 class="alert-heading">Welcome - <?php $_SESSION['username']; ?></h4>
            <p>Hay..! how are you doing? Welcome To SessionX. You are logged in as <?php $_SESSION['username']; ?>.
            </p>
            <hr>
            <p class="mb-0">Whenever you need to, be sure to logout <a href="/loginSystem/logout.php"> Using this link</a></p>
        </div>
    </div>

    <h1 class="d-block text-center">Welcome To Home Page..</h1>

    <!-- strstss ⬇️⬇️⬇️⬇️ -->
    <div class="container my-5">

        <!-- Big Image -->
        <div class="row mb-4">
            <div class="col text-center">
                <img id="mainImage" src="bmwm4.jpg" class="img-fluid rounded shadow" alt="Main">
                <h1 class="d-block text-center">BMW M4</h1>
            </div>
        </div>
        <!-- Small Thumbnails -->
        <div class="row g-3 justify-content-center mb-4">
            <div class="col-3 col-md-2">
                <img src="porsche_black.jpg" class="img-fluid rounded thumb-img"
                    onclick="changeImage(this.src)">
            </div>
            <div class="col-3 col-md-2">
                <img src="bugatti_divo.jpg" class="img-fluid rounded thumb-img"
                    onclick="changeImage(this.src)">
            </div>
            <div class="col-3 col-md-2">
                <img src="porsche_orange.jpg" class="img-fluid rounded thumb-img"
                    onclick="changeImage(this.src)">
            </div>
            <div class="col-3 col-md-2">
                <img src="bugatti_red.jpg" class="img-fluid rounded thumb-img"
                    onclick="changeImage(this.src)">
            </div>
        </div>

        <!-- Paragraph Section -->
        <div class="row mb-5">
            <div class="col">
                <h3 class="fw-bold">About This Gallery</h3>
                <p>
                    This gallery showcases images in high resolution with an interactive feature that allows you to switch
                    the main displayed image by clicking on the thumbnails below. It is fully responsive using Bootstrap.
                </p>
                <p>
                    You can use this layout for products, portfolios, car images, real estate, travel blogs or any photo
                    album display. It provides a clean and modern UI design that works smoothly on mobiles and desktops.
                </p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">
        <p class="mb-0">© 2025 YourWebsiteName. All Rights Reserved.</p>
        <small>Designed with ❤️ using Bootstrap</small>
    </footer>



    <!-- The below code is for bootsrap scripting purpose -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>
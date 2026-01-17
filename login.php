<?php
$login = false;
$showError = false;

// The below code is for checking the method type is post or not..
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // the below code is for connecting to database
    // from partials folder dbconnect.php file...
    include 'partials/dbconnect.php';

    // the below code is for getting the values from the form using post method..
    $username = $_POST["username"];
    $password = $_POST["password"];

    // $sql = "SELECT * FROM `users` WHERE username='$username' AND password='$password'";
    $sql = "SELECT * FROM `users` WHERE username='$username' ";
    $result = mysqli_query($conn, $sql);

    // The below code is for counting the number of rows in the result set.
    $num = mysqli_num_rows($result);
    // below code is for checking whether the num is equal to 1 or not.. if
    if ($num == 1) {
        while ($row = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $row['password'])) {




                $login = true;
                // the below code is for starting the session and storing the values in session variables..
                session_start();
                $_SESSION['loggedin'] = true;
                $_SESSION['username'] = $username;

                // The below code is for redirecting to welcome page after login..
                header("location: welcome.php");
            } else {
                $showError = "Password incorrect.!";
            }
        }
    } else {
        $showError = "Password incorrect.!";
    }
}


?>




<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login System - PHP</title>
    <!-- The below code is for the css which we are using from the bookstrap website. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <?php require 'partials/_nav.php'; ?>

    <?php
    // <!-- alerst  -->
    if ($login) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success </strong>You are logged in successfully.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
    }
    ?>
    <?php
    // <!-- alerst  -->
    if ($showError) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Password Not Matched! </strong>' . $showError . ';
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
    }
    ?>

    <div class="container">
        <h1 class="text-center my-4">Login here....!</h1>


        <!-- The below code is for forms which user helps to signup..⬇️⬇️⬇️ -->
        <form action="/loginSystem/login.php" method="post">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="username" class="form-control" id="username" name="username" aria-describedby="emailHelp">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password">
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>


    <!-- The below code is for bootsrap scripting purpose -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>
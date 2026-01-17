<?php
$showAlert = false;
$showError = false;

// The below code is for checking the method type is post or not..
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // the below code is for connecting to database
    // from partials folder dbconnect.php file...
    include 'partials/dbconnect.php';

    // the below code is for getting the values from the form using post method..
    $username = $_POST["username"];
    $password = $_POST["password"];
    $cpassword = $_POST["cpassword"];
    // the below code is for checking the user name already exists or not..
    // $exists = false;

    // The below code is for checking whether the username already exists in the database or not..
    $existSql = "SELECT * FROM `users` WHERE username = '$username'";
    $result = mysqli_query($conn, $existSql);

    // The below code is for counting the number of rows in the result set.
    $numExistsRows = mysqli_num_rows($result);

    // The below code is for counting the number of rows in the result set.
    if ($numExistsRows > 0) {
        // $exists = true;
        $showError = " Username already exists";
    } else {
        // $exists = false;

        if (($cpassword == $password)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO `users` ( `username`, `password`, `date`) VALUES ( '$username', '$hash', current_timestamp())";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                $showAlert = true;
            }
        } else {
            $showError = "Make sure to type same password ";
        }
    }
}


?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The below code is for the css which we are using from the bookstrap website. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">



    <title>Signup - php</title>
</head>

<body>
    <!-- the below code is for navbar which we have created in partials folder.   -->
    <?php require 'partials/_nav.php'; ?>
    <?php
    // <!-- alerst  -->
    if ($showAlert) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success </strong>Your accout is now created and you can login
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
    }
    ?>
    <?php
    // <!-- alerst  -->
    if ($showError) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Error.!!!</strong>' . $showError . ';
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
    }
    ?>

    <div class="container">
        <h1 class="text-center my-4">Signup to out website</h1>


        <!-- The below code is for forms which user helps to signup..⬇️⬇️⬇️ -->
        <form action="/loginSystem/signup.php" method="post">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="username" maxlength="11" class="form-control" id="username" name="username" aria-describedby="emailHelp">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" maxlength="23" class="form-control" id="password" name="password">
            </div>
            <div class="mb-3">
                <label for="cpassword" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="cpassword" name="cpassword">
                <div id="emailHelp" class="form-text">Make sure to type the same password</div>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>


    <!-- The below code is for bootsrap scripting purpose -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>
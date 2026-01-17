


<?php
// the below code is for starting the session means resuming the existing session..
// like in welcome.php file we have started the session using the below code..
$loggedin = false;
session_start();
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {

    $loggedin = true;
} else {
    $loggedin = false;
}


echo '<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="/loginSystem">Navbar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="/loginSystem/welcome.php">Home</a>
        </li>';

// The below code is for showing login and signup option only when the user is not logged in..
if (!$loggedin) {
    echo '<li class="nav-item">
          <a class="nav-link" href="/loginSystem/login.php">Login</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/loginSystem/signup.php">Signup</a>
        </li>';
}

// The below code is for showing logout option only when the user is logged in..
if ($loggedin) {
    echo '   <li class="nav-item">
          <a class="nav-link" href="/loginSystem/logout.php">Logout</a>
        </li>';
}

echo '  </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>';


?>





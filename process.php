<?php
session_start();

// initializing variables
$username = "";
$errors = array();

// connect to the database (Update 'root' and '' with your actual DB credentials)
$db = mysqli_connect('localhost', 'root', '', 'cafe');

// Check connection
if (!$db) {
    die("Connection failed: " . mysqli_connect_error());
}

// --- REGISTER USER ---
if (isset($_POST['reg_user'])) {
    // receive all input values from the form
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $password_1 = mysqli_real_escape_string($db, $_POST['password_1']);
    $password_2 = mysqli_real_escape_string($db, $_POST['password_2']);

    // form validation: ensure that the form is correctly filled
    if (empty($username)) { array_push($errors, "Username is required"); }
    if (empty($password_1)) { array_push($errors, "Password is required"); }
    if ($password_1 != $password_2) {
        array_push($errors, "The two passwords do not match");
    }

    // check if user already exists
    $user_check_query = "SELECT * FROM users WHERE username='$username' LIMIT 1";
    $result = mysqli_query($db, $user_check_query);
    $user = mysqli_fetch_assoc($result);

    if ($user) { // if user exists
        if ($user['username'] === $username) {
            array_push($errors, "Username already exists");
        }
    }

    // register user if there are no errors
    if (count($errors) == 0) {
        // WARNING: MD5 is not secure. This should be replaced with password_hash().
        $password = md5($password_1); 
        $query = "INSERT INTO users (username, password) VALUES('$username', '$password')";
        mysqli_query($db, $query);
        
        $_SESSION['username'] = $username;
        $_SESSION['success'] = "You are now logged in";
        header('location: index.php');
    }
}


// --- LOGIN USER (Appended Logic) ---
if (isset($_POST['login_user'])) {
    // Escape strings from the login form
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $password = mysqli_real_escape_string($db, $_POST['password']);

    // Check for empty fields
    if (empty($username)) {
        array_push($errors, "Username is required");
    }
    if (empty($password)) {
        array_push($errors, "Password is required");
    }

    // Attempt login if no basic errors
    if (count($errors) == 0) {
        // WARNING: MD5 is not secure. This should be replaced with password_hash().
        $password = md5($password);
        
        // Query database for user with matching credentials
        $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
        $results = mysqli_query($db, $query);

        if (mysqli_num_rows($results) == 1) {
            $_SESSION['username'] = $username;
            $_SESSION['success'] = "You are now logged in.";
            header('location: index.php');
        } else {
            array_push($errors, "Wrong username/password");
        }
    }
}


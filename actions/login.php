<?php
session_start();
include('connect.php');

$username = $_POST['username'];
$mobile = $_POST['mobile'];
$password = $_POST['password'];
$std = $_POST['std'];

// Login check
$sql = "SELECT * FROM `userdata` WHERE username='$username' AND mobile='$mobile' AND password='$password' AND standerd='$std'";
$result = mysqli_query($con, $sql);

if(!$result){
    die("User query failed: " . mysqli_error($con));
}

if(mysqli_num_rows($result) > 0){
    // Fetch all 'group' users
    $sql_group = "SELECT username, photo, votes, id FROM `userdata` WHERE standerd='group'";
    $resultgroup = mysqli_query($con, $sql_group);

    if(!$resultgroup){
        die("Group query failed: " . mysqli_error($con));
    }

    if(mysqli_num_rows($resultgroup) > 0){
        $_SESSION['groups'] = mysqli_fetch_all($resultgroup, MYSQLI_ASSOC);
    }

    // Fetch logged in user data
    $data = mysqli_fetch_assoc($result);
    $_SESSION['id'] = $data['id'];
    $_SESSION['status'] = $data['status'];
    $_SESSION['data'] = $data;

    echo '<script>window.location="../partials/dashboard.php";</script>';
} else {
    echo '<script>alert("Invalid credentials");window.location="../";</script>';
}
?>
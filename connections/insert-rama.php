<?php

 session_start();
    require('db.php');
    $loggedinuser = isset($_SESSION['email']) ? $_SESSION['email'] : 'Guest';
    // $phone = isset($_SESSION['phone']) ? $_SESSION['phone'] : '1234';

    // if (isset($_SESSION['email'])) {
    //     $phone = "SELECT phone FROM users WHERE email = '$loggedinuser'";
    // }else{
    //     $phone = "1234";
    // }

    // echo "$loggedinuser";
    // $sql = "SELECT * FROM ramakoti WHERE loggedinuser = '$loggedinuser'";
    $sql = "INSERT INTO ramakoti (loggedinuser, rama) VALUES ('$loggedinuser', 'rama')";
    $result = mysqli_query($con, $sql);
    // if (mysqli_query($con, $sql)) {
    //     echo "Success";
    // }else{
    //     echo "Error $sql" . mysqli_error($con);
    // }
    // echo "$contactname";

?>
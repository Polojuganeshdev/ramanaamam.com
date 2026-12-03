<?php

 session_start();
    require('db.php');
    $loggedinuser = isset($_SESSION['email']) ? $_SESSION['email'] : 'Guest';

    // echo "$loggedinuser";
    $sql = "SELECT * FROM ramakoti WHERE loggedinuser = '$loggedinuser'";
    // $sql = "SELECT * FROM ramakoti";
    $result = mysqli_query($con, $sql);

    if ($result) {
        // output data of each row
        $rowcount = mysqli_num_rows($result);
        mysqli_free_result($result);
        echo "$rowcount";
      } else {
        echo "0 results";
      }
    // echo "$contactname";

?>
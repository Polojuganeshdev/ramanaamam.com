<?php

    $server = 'localhost:3306';
    $db = 'chittkjl_ramanaamam';
    $password = 'Guru@12345';
    $user = 'chittkjl_rama';

    $con = mysqli_connect($server, $user, $password, $db);

    if (!$con) {
        die('Please connect to database');
    }

?>
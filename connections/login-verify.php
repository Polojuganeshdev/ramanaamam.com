<?php
    if (!isset($_SESSION)) {
        session_start();
    }
    include('db.php');

    $errors = array();

    if (isset($_POST["login-btn"])) {
        $email = mysqli_real_escape_string($con, $_POST['useremail']);
        $userpassword = mysqli_real_escape_string($con, $_POST['userpassword']);

        if (empty($email)) {
            array_push($errors, "Please enter email");
        }
        if (empty($userpassword)) {
            array_push($errors, "Please enter password");
        }
        else{
            $userpassword = md5($userpassword);
            $query = "SELECT * FROM users WHERE email = '$email' AND userpassword = '$userpassword'";
            $result = mysqli_query($con, $query);
            if (mysqli_num_rows($result) == 1) {
                $_SESSION['email'] = $email;
                $_SESSION['success'] = "You are successfully logged in.";
                header("Location: dashboard.php");
                // header(string, replace, http_response_code)
                echo "<meta http-equiv='refresh' content='0'>";
            }else{
                array_push($errors, "Wrong email or password");
            }
        }
    }

?>
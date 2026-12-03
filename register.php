<?php
    require('connections/db.php');
    
    // $loggedinuser = isset($_SESSION['email']) ? $_SESSION['email'] : 'Guest';
    if (!isset($_SESSION['email'])) {
        session_start();
    }
    if (isset($_SESSION['email'])) {
        header('Location: dashboard.php');
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Rama Naamam | Online Rama Koti (1 Crore Sri Rama Mantra) | Jai Sri Ram</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/register.css">
    <link rel="icon" href="images/rama-favicon_32x32.png" sizes="32x32" />
    <link rel="icon" href="images/rama-favicon_192x192.png" sizes="192x192" />
    
    <script defer src="js/main.js"></script>
</head>
<body>

<?php include('components/header.php'); ?>

    <div class="container top_50 bottom_20">
        <div class="row">
            <h1>Register Now</h1>
        </div>
    </div>

<div class="container bottom_50">
        <div class="row">
            <div class="col-4">

                <!-- Modal -->
                <div>
                <div class="modal-dialog">
                    <div class="modal-content">
                    <div class="modal-body" id="form">

                    <!-- <div class="alert alert-danger" role="alert"  id="failed-message">
                        Please enter valid details
                    </div>-->
                    <div class="alert" role="alert" id="message"></div> 
                    <!-- <div class="alert" role="alert" id="getData"></div>  -->
                        <form action="register.php" method="POST">
                            <div class="mb-3" id="errors">
                                <?php 
                                    include('connections/register-verify.php');
                                    include('connections/errors.php');
                                ?>
                            </div>
                            <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label">Full Name</label>
                                <input type="text" name="fullname" id="fullname" class="form-control" id="exampleFormControlInput1" placeholder="Full Name">
                            </div>
                            <!-- <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label">Second Name</label>
                                <input type="text" name="secondname" id="secondname" class="form-control" id="exampleFormControlInput1" placeholder="Second Name">
                            </div> -->
                            <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label">Phone</label>
                                <input type="number" name="userphone" id="userphone" class="form-control" id="exampleFormControlInput1" placeholder="Mobile Number">
                            </div>
                            <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label">Email address</label>
                                <input type="email" name="useremail" id="useremail" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
                            </div>
                            <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label">Password</label>
                                <input type="password" name="userpassword_1" id="userpassword_1" class="form-control" id="exampleFormControlInput1" placeholder="">
                            </div>
                            <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label">Confirm Password</label>
                                <input type="password" name="userpassword_2" id="userpassword_2" class="form-control" id="exampleFormControlInput1" placeholder="">
                            </div>
                            <div class="modal-footer">
                                <button name="register-btn" type="submit" class="btn btn-primary" id="register-btn">Register</button>
                            </div>
                        </form>
                    </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>

    <!-- <div id="audio-div">
        <div id="audioPlayBtn" class="paused">
        <div id="innerBtn"></div>
        </div>
        <audio id="audio" src="rama-sthothram.mp3"></audio>
    </div> -->
  <?php include('components/footer.php') ?>
<script src="js/ajax.js"></script>
<!-- <script src="js/new-register.js"></script> -->
<script src="js/audio.js"></script>
</body>
</html>
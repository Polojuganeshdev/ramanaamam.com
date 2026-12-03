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
    <title>Login - Rama Naamam | Online Rama Koti (1 Crore Sri Rama Mantra) | Jai Sri Ram</title>

    <!--<link rel="stylesheet" type="text/css" href="https://bootswatch.com/4/lux/bootstrap.min.css">-->
    <!-- <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css"> -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/login.css">
    <link rel="icon" href="images/rama-favicon_32x32.png" sizes="32x32" />
    <link rel="icon" href="images/rama-favicon_192x192.png" sizes="192x192" />
    
    <!--<script defer src="js/main.js"></script>-->
</head>
<body>

    <?php 
        $page = 'login';
        include('components/header.php');
    ?>

    <div class="container top_50 bottom_20">
        <div class="row">
            <h1>Login Now</h1>
        </div>
    </div>
    
    <div class="container bottom_50">
        <div class="row">
            <div></div>
            <div class="col-4">
                <!-- Modal -->
                <div class="modal-dialog">
                    <div class="mb-3" id="errors">
                        <?php 
                            include('connections/login-verify.php');
                            include('connections/errors.php');
                        ?>
                    </div>
                    <div class="alert" role="alert" id="message"></div> 
                            <!-- <div class="alert" role="alert" id="getData"></div>  -->
                    <form action="login.php" method="POST" id="login-form">
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Email address</label>
                            <input type="email" name="useremail" id="useremail" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Password</label>
                            <input type="password" name="userpassword" id="userpassword" class="form-control" id="exampleFormControlInput1" placeholder="">
                            </div>
                        <div class="modal-footer">
                            <button name="login-btn" type="submit" class="btn btn-primary" id="login-btn">Login</button>
                        </div>
                    </form>
                </div>
            </div>
            <div></div>
        </div>
    </div>


    <!-- <div class="container">
        <div class="row">
            <div class="column">
                <div id="dataDiv">
                </div>
            </div>
        </div>
    </div> -->
    <?php include('components/footer.php') ?>
    <!--<script src="js/ajax.js"></script>-->
    <!-- <script src="js/login.js"></script> -->
    <script src="js/audio.js"></script>

</body>
</html>
<?php
    session_start();
    if (!isset($_SESSION['email'])) {
        header('Location: login.php');
    }
    $email = isset($_SESSION['email']) ? $_SESSION['email'] : 'Guest';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Rama Naamam | Online Rama Koti (1 Crore Sri Rama Mantra) | Jai Sri Ram</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="icon" href="images/rama-favicon_32x32.png" sizes="32x32" />
    <link rel="icon" href="images/rama-favicon_192x192.png" sizes="192x192" />
</head>
<body>
    <?php 
        require('components/header.php');
    ?>
    
    <div class="container top_20 bottom_30">
        <div class="row">
            <div class="col-4 total-mantra-col">
                <div id="total-mantra-board">
                    <h3>Total Mantra</h3>
                    <h4 id="allCount"></h4>
                    <p id="error"></p>
                </div>
            </div>
            <div class="col-4" id="board-column">
                <div class="board">
                    <h3>Your Mantra</h3>
                    <h4 id="totalRama"></h4>
                    <p id="error"></p>
                </div>
                <div>
                    <span id="rama-btn" type="submit">Sri Rama</span>
                </div>
            </div>
            <div class="col-4 logout-col">
                <div id="login-details-div">
                    <h3>You are logged in with</h3>
                    <div id="user-email-div">
                        <span id="user-email">
                            <?php 
                                echo "$email";
                                // echo "Hello $fullname";
                            ?>
                        </span>
                    </div>
                        <br>
                    <?php
                            if (isset($_SESSION['email'])) {
                                echo "<a href='logout.php' id='logout-btn'>Logout</a>";
                            }else{
                                echo "<a href='new.php'>Login</a>";
                            }
                    ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- <div class="container bottom_50">
        <div class="row">
            <div class="col-4">
            <div class="board">
                <h3>Total Manthra</h3>
                <h4 id="totalRama"></h4>
                <p id="error"></p>
            </div>
            <div class="top_20">
                <span id="rama-btn" type="submit">Sri Rama</span>
            </div>
            </div>
        </div>
    </div> -->

    <?php include('components/footer.php') ?>
    <script src="js/ajax.js"></script>
    <script src="js/view.js"></script>
    <script src="js/allcount.js"></script>
    <script src="js/audio.js"></script>
</body>
</html>
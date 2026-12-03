<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1" />  
    <title>Rama Naamam | Online Rama Koti (1 Crore Sri Rama Mantra) | Jai Sri Ram</title>

    <!--<link rel="stylesheet" type="text/css" href="https://bootswatch.com/4/lux/bootstrap.min.css">-->
    <!-- <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css"> -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/home-page.css">
    <link rel="icon" href="images/rama-favicon_32x32.png" sizes="32x32" />
    <link rel="icon" href="images/rama-favicon_192x192.png" sizes="192x192" />


    <script defer src="js/main.js"></script>
</head>
<body>

    <?php 
        $page = 'home';
        include('components/header.php'); 
    ?>

    <section class="container">
        <div class="row" id="first-row">
            <div class="col-4" id="rama-navami-wishes">
                <!-- <img src="images/sri-rama-navami.jpg" alt="" id="rammandir-img"> -->
                <small>Happy</small>
                <h2>Sri Rama Navami</h2>
                <img src="images/border_1.png" alt="" width="150">
            </div>
            <div class="board-column col-4">
                <div class="board">
                    <h3>Total Mantra</h3>
                    <h4 id="totalRama"></h4>
                    <p id="error"></p>
                </div>
                <span id="rama-btn" type="submit">Sri Rama</span>
            </div>
            <div class="col-4">
                <q id="rama-quote"> శ్రీ రామ జయ రామ జయజయ రామ </q>
                <q id="rama-quote"> श्री राम जय राम जय जय राम॥ </q>
                <q id="rama-quote">Shri Rama Jaya Rama Jaya Jaya Rama॥ </q>
            </div>
        </div>
    </section>

    

<?php include('components/footer.php') ?>
<script src="js/ajax.js"></script>
<script src="js/index.js"></script>
<script src="js/audio.js"></script>
<!-- <script src="js/nav.js"></script> -->
</body>
</html>
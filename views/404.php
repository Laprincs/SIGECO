<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="format-detection" content="telephone=no,email=no,address=no" />
    <title>404 no found</title>
    <link href="assets/css/404.css" rel="stylesheet">
</head>

<body>
    <div class="not-fount-container">
        <div class="not-fount-image">
            <img width="100%" src="<?php echo str_replace("index.php","",$_SERVER["SCRIPT_NAME"]) . "/assets/img/404-error.png" ?>" alt="" />
        </div>
        <div class="not-fount-tips">
            <span class="not-fount-tips-bold">Sorry! The page you’re looking for cannot be found.</span>
            <span style="margin-left: 16px"><a href="<?php echo $_SERVER['SCRIPT_NAME'] . "/home" ?>" class="link">Go to Homepage</a></span>
        </div>
    </div>
</body>

</html>
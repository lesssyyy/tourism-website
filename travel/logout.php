<?php
session_start();

// Clear all session variables
$_SESSION = array();

// Destroy the session completely
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Logged Out | tourism_management</title>
    <link href="css/main.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-select.css" rel="stylesheet">
    <link href="css/bootstrap-datetimepicker.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Oswald:200,300,400|Raleway:100,300,400,500|Roboto:100,400,500,700" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/bootstrap-select.js"></script>
    <script src="js/bootstrap-dropdown.js"></script>
    <script src="js/jquery-2.1.1.min.js"></script>
    <script src="js/moment-with-locales.js"></script>
    <script src="js/bootstrap-datetimepicker.js"></script>
</head>

<body>

    <div class="container-fluid">
        <div class="col-sm-12 messages">

            <div class="col-sm-12 text-center">
                <div class="col-sm-12 heading">
                    Log Out Successful
                </div>
            </div>

            <div class="col-sm-3"></div>

            <div class="col-sm-6 containerBox">
                <div class="col-sm-12 text">
                    You've logged out successfully.
                </div>
                <div class="col-sm-12 text-center">
                    <a href="index.php">
                        <input type="button" class="button" name="home" value="Home Page">
                    </a>
                </div>
            </div>

            <div class="col-sm-3"></div>

        </div>
    </div>

</body>
</html>
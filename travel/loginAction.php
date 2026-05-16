<?php
ob_start();
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Login | tourism_management</title>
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

<?php
    require_once 'api_client.php';

    // Get form data — email instead of username
    $email    = $_POST["email"]    ?? '';
    $password = $_POST["password"] ?? '';

    $success      = false;
    $errorMessage = '';

    try {
        // Call POST /api/auth/customer/login
        $result = ApiClient::post('/auth/customer/login', [
            'email'    => $email,
            'password' => $password
        ]);

        // Store session data
        $_SESSION['auth_token'] = $result['token'];
        $_SESSION['customer']   = $result['customer'];
        $_SESSION['fullName']   = $result['customer']['name'];
        $_SESSION['email']      = $email;
        $_SESSION['valid']      = true;
        $_SESSION['timeout']    = time();

        $success = true;

    } catch (Exception $e) {
        $errorMessage = $e->getMessage();
    }
?>

<?php if ($success): ?>

    <title>Logged In | tourism_management</title>
    <div class="container-fluid">
        <div class="col-sm-12 messages">

            <div class="col-sm-12 text-center">
                <div class="col-sm-12 heading">
                    Log In Successful
                </div>
            </div>

            <div class="col-sm-3"></div>
            <div class="col-sm-6 containerBox">
                <div class="col-sm-12 text">
                    You've logged in successfully.
                    <br />
                    You can now access your dashboard.
                </div>
                <div class="col-sm-12 text-center">
                    <a href="userDashboardProfile.php">
                        <input type="button" class="button" value="Take me to my Dashboard">
                    </a>
                </div>
            </div>
            <div class="col-sm-3"></div>

        </div>
    </div>

<?php else: ?>

    <title>Couldn't log in | tourism_management</title>
    <div class="container-fluid">
        <div class="messages">

            <div class="col-sm-12">
                <div class="heading text-center">
                    Log In Unsuccessful
                </div>
            </div>

            <div class="col-sm-6 col-sm-offset-3">
                <div class="col-sm-12 containerBox">
                    <div class="col-sm-12 text">
                        Error logging in.
                        <br />
                        Please try again with correct email and password.
                        <br /><br />
                        <small>Error: <?= htmlspecialchars($errorMessage) ?></small>
                    </div>
                    <div class="col-sm-12 text-center">
                        <a href="login.php">
                            <input type="button" class="button" value="Try Again">
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

<?php endif; ?>

</body>
</html>
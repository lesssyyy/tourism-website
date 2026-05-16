<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Sign up | tourism_management</title>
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
    ob_start();
    session_start();
    require_once 'api_client.php';

    // Get form data
    $fullName     = $_POST["name"]         ?? '';
    $email        = $_POST["email"]        ?? '';
    $phone        = $_POST["phone"]        ?? '';
    $age          = (int)($_POST["age"]    ?? 0);
    $cnic         = $_POST["cnic"]         ?? '';
    $password     = $_POST["password"]     ?? '';
    $addressLine1 = $_POST["addressLine1"] ?? '';
    $addressLine2 = $_POST["addressLine2"] ?? '';
    $city         = $_POST["city"]         ?? '';
    $state        = $_POST["state"]        ?? '';

    // Combine address fields
    $address = trim("$addressLine1, $addressLine2, $city, $state");

    $success      = false;
    $errorMessage = '';

    // Validate age
    if ($age < 1 || $age > 120) {
        $errorMessage = 'Please enter a valid age.';
    } else {

        try {
            // Register via API — now includes age and cnic
            ApiClient::post('/auth/customer/register', [
                'name'     => $fullName,
                'email'    => $email,
                'password' => $password,
                'phone'    => $phone,
                'address'  => $address,
                'age'      => $age,
                'cnic'     => $cnic
            ]);

            // Auto-login after registration
            $login = ApiClient::post('/auth/customer/login', [
                'email'    => $email,
                'password' => $password
            ]);

            // Store session data
            $_SESSION['auth_token'] = $login['token'];
            $_SESSION['customer']   = $login['customer'];
            $_SESSION['fullName']   = $fullName;
            $_SESSION['email']      = $email;
            $_SESSION['valid']      = true;
            $_SESSION['timeout']    = time();

            $success = true;

        } catch (Exception $e) {
            $errorMessage = $e->getMessage();
            if (strpos($errorMessage, 'already') !== false ||
                strpos($errorMessage, '409')     !== false) {
                $errorMessage = 'duplicate';
            }
        }

    }
?>

<?php if ($success): ?>

    <title>Signed Up | tourism_management</title>
    <div class="container-fluid">
        <div class="col-sm-12 messages">

            <div class="col-sm-12 text-center">
                <div class="col-sm-12 heading">
                    Sign Up Successful
                </div>
            </div>

            <div class="col-sm-3"></div>
            <div class="col-sm-6 containerBox">
                <div class="col-sm-12 text">
                    You've signed up successfully.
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

<?php elseif ($errorMessage === 'duplicate'): ?>

    <title>Couldn't sign up | tourism_management</title>
    <div class="container-fluid">
        <div class="messages">

            <div class="col-sm-12">
                <div class="heading text-center">
                    Sign Up Unsuccessful
                </div>
            </div>

            <div class="col-sm-6 col-sm-offset-3">
                <div class="col-sm-12 containerBox">
                    <div class="col-sm-12 text">
                        An account with this email already exists.
                        <br />
                        You might want to log in instead.
                    </div>
                    <div class="col-sm-12 text-center">
                        <a href="login.php">
                            <input type="button" class="button" value="Login">
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

<?php else: ?>

    <title>Couldn't sign up | tourism_management</title>
    <div class="container-fluid">
        <div class="messages">

            <div class="col-sm-12">
                <div class="heading text-center">
                    Signup Unsuccessful
                </div>
            </div>

            <div class="col-sm-6 col-sm-offset-3">
                <div class="col-sm-12 containerBox">
                    <div class="col-sm-12 text">
                        Sorry we couldn't sign you up.
                        <br />
                        Please try again in a while.
                        <br /><br />
                        <small>Error: <?= htmlspecialchars($errorMessage) ?></small>
                    </div>
                    <div class="col-sm-12 text-center">
                        <a href="signup.php">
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
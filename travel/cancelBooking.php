<?php
session_start();

if (!isset($_SESSION["valid"]) || !isset($_SESSION["auth_token"])) {
    $_SESSION['url'] = $_SERVER['REQUEST_URI'];
    header("Location: blocked.php");
    exit;
}

require_once 'api_client.php';

$errorMessage   = '';
$successMessage = '';

// Get booking ID from either GET (link) or POST (form)
$bookingId = isset($_GET['id'])          ? (int)$_GET['id']
           : (isset($_POST['bookingID']) ? (int)$_POST['bookingID']
           : 0);

if ($bookingId === 0) {
    header("Location: userDashboardBookings.php");
    exit;
}

try {
    // DELETE /api/bookings/{id} — API checks ownership automatically
    // Customer can only cancel their own pending bookings
    ApiClient::delete("/bookings/{$bookingId}");
    $successMessage = "Booking #{$bookingId} has been cancelled successfully.";
} catch (Exception $e) {
    $errorMessage = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Cancel Booking | tourism_management</title>
    <link href="css/main.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Oswald:200,300,400|Raleway:100,300,400,500|Roboto:100,400,500,700" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</head>

<body>

    <div class="container-fluid">
        <div class="col-sm-12 messages">

            <div class="col-sm-12 text-center">
                <div class="col-sm-12 heading">
                    <?php if (!empty($successMessage)): ?>
                        Booking Cancelled
                    <?php else: ?>
                        Could Not Cancel Booking
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-sm-3"></div>

            <div class="col-sm-6 containerBox">
                <div class="col-sm-12 text">
                    <?php if (!empty($successMessage)): ?>
                        <?= htmlspecialchars($successMessage) ?>
                        <br />
                        Your booking has been cancelled successfully.
                    <?php else: ?>
                        Could not cancel booking.
                        <br />
                        <small><?= htmlspecialchars($errorMessage) ?></small>
                        <br /><br />
                        Note: Only pending bookings can be cancelled.
                        Confirmed bookings must be cancelled by staff.
                    <?php endif; ?>
                </div>

                <div class="col-sm-12 text-center" style="margin-top: 15px;">
                    <a href="userDashboardBookings.php">
                        <input type="button" class="button" value="My Bookings">
                    </a>
                    &nbsp;
                    <a href="index.php">
                        <input type="button" class="button" value="Home">
                    </a>
                </div>
            </div>

            <div class="col-sm-3"></div>

        </div>
    </div>

</body>
</html>
<?php
ob_start();
session_start();

if (!isset($_SESSION["valid"]) || !isset($_SESSION["auth_token"])) {
    $_SESSION['url'] = $_SERVER['REQUEST_URI'];
    header("Location: blocked.php");
    exit;
}

require_once 'api_client.php';

$bookings      = [];
$errorMessage  = '';
$customerId    = $_SESSION['customer']['id'];

// Handle delete account
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_account'])) {
    try {
        ApiClient::delete("/customers/{$customerId}");
        // Clear session and redirect to home
        session_destroy();
        header("Location: index.php");
        exit;
    } catch (Exception $e) {
        $errorMessage = $e->getMessage();
    }
}

try {
    // GET /api/bookings — returns only this customer's bookings
    $bookings = ApiClient::get('/bookings');
} catch (Exception $e) {
    $errorMessage = $e->getMessage();
}

// Count by status
$totalBookings     = count($bookings);
$pendingBookings   = count(array_filter($bookings, fn($b) => $b['status'] === 'pending'));
$confirmedBookings = count(array_filter($bookings, fn($b) => $b['status'] === 'confirmed'));
$completedBookings = count(array_filter($bookings, fn($b) => $b['status'] === 'completed'));
$cancelledBookings = count(array_filter($bookings, fn($b) => $b['status'] === 'cancelled'));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Dashboard | tourism_management</title>
    <link href="css/main.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-select.css" rel="stylesheet">
    <link href="css/bootstrap-datetimepicker.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Oswald:200,300,400|Raleway:100,300,400,500|Roboto:100,400,500,700" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/userDashboard.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/bootstrap-select.js"></script>
    <script src="js/bootstrap-dropdown.js"></script>
    <script src="js/jquery-2.1.1.min.js"></script>
    <script src="js/moment-with-locales.js"></script>
    <script src="js/bootstrap-datetimepicker.js"></script>
</head>

<body>

    <div class="container-fluid">
        <div class="col-sm-12 userDashboard text-center">

            <?php include("common/headerDashboardTransparentLoggedIn.php"); ?>

            <div class="col-sm-12">
                <div class="heading">
                    My Dashboard
                </div>
            </div>

            <div class="col-sm-1"></div>

            <!-- Left menu -->
            <div class="col-sm-3 containerBoxLeft">

                <a href="userDashboardProfile.php">
                    <div class="col-sm-12 menuContainer bottomBorder">
                        <span class="fa fa-user-o"></span> My Profile
                    </div>
                </a>

                <a href="userDashboardBookings.php">
                    <div class="col-sm-12 menuContainer bottomBorder">
                        <span class="fa fa-copy"></span> My Bookings
                    </div>
                </a>

                <a href="userDashboardETickets.php">
                    <div class="col-sm-12 menuContainer bottomBorder">
                        <span class="fa fa-clone"></span> My E-Tickets
                    </div>
                </a>

                <a href="userDashboardCancelTicket.php">
                    <div class="col-sm-12 menuContainer bottomBorder">
                        <span class="fa fa-close"></span> Cancel Ticket
                    </div>
                </a>

                <div class="col-sm-12 menuContainer active">
                    <span class="fa fa-bar-chart"></span> Account Stats
                </div>

            </div>

            <!-- Right account stats content -->
            <div class="col-sm-7 containerBoxRight text-left">

                <?php if (!empty($errorMessage)): ?>
                    <div class="col-sm-12" style="margin: 15px 0;">
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($errorMessage) ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="col-sm-12 settings">

                    <!-- Booking stats — replaces the old flight/hotel/train counts -->
                    <div class="col-sm-6 settingsWrapper topMargin">
                        <span class="tag">Total bookings: </span>
                        <span class="content"><?= $totalBookings ?></span>
                    </div>

                    <div class="col-sm-6 settingsWrapper topMargin">
                        <span class="tag">Pending: </span>
                        <span class="content" style="color: orange; font-weight: bold;">
                            <?= $pendingBookings ?>
                        </span>
                    </div>

                    <div class="col-sm-6 settingsWrapper">
                        <span class="tag">Confirmed: </span>
                        <span class="content" style="color: green; font-weight: bold;">
                            <?= $confirmedBookings ?>
                        </span>
                    </div>

                    <div class="col-sm-6 settingsWrapper">
                        <span class="tag">Completed: </span>
                        <span class="content" style="color: blue; font-weight: bold;">
                            <?= $completedBookings ?>
                        </span>
                    </div>

                    <div class="col-sm-6 settingsWrapper">
                        <span class="tag">Cancelled: </span>
                        <span class="content" style="color: gray; font-weight: bold;">
                            <?= $cancelledBookings ?>
                        </span>
                    </div>

                    <div class="col-sm-6 settingsWrapper">
                        <span class="tag">Logged in as: </span>
                        <span class="content">
                            <?= htmlspecialchars($_SESSION['fullName'] ?? $_SESSION['email'] ?? 'N/A') ?>
                        </span>
                    </div>

                    <!-- Delete account section -->
                    <div class="col-sm-6 settingsWrapper" style="margin-top: 20px;">
                        <span class="tag">Delete account: </span>
                        <form method="POST"
                              onsubmit="return confirm('Are you sure? This will permanently delete your account and all booking data.')">
                            <input type="hidden" name="delete_account" value="1">
                            <input type="submit"
                                   class="button"
                                   id="deleteAccount"
                                   name="deleteAccount"
                                   value="Delete Account">
                        </form>
                    </div>

                    <div class="col-sm-6 settingsWrapper warning" style="margin-top: 20px;">
                        Please note that if you delete your account, you will lose access
                        to all the data and bookings associated with that account.
                        Proceed with caution.
                    </div>

                </div>

            </div>

            <div class="col-sm-1"></div>

            <div class="col-sm-12 spacer">a</div>
            <div class="col-sm-12 spacer">a</div>

        </div>
    </div> <!-- container-fluid -->

    <?php include("common/footer.php"); ?>

</body>
</html>
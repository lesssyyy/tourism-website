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
$successMessage = '';

// Handle cancel action when cancel button is clicked
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_id'])) {
    try {
        ApiClient::delete('/bookings/' . (int)$_POST['cancel_id']);
        $successMessage = 'Booking #' . (int)$_POST['cancel_id'] . ' has been cancelled successfully.';
    } catch (Exception $e) {
        $errorMessage = $e->getMessage();
    }
}

try {
    // GET /api/bookings — returns only this customer's bookings
    $allBookings = ApiClient::get('/bookings');

    // Only show pending bookings — those are the ones that can be cancelled
    $bookings = array_filter($allBookings, function($b) {
        return $b['status'] === 'pending';
    });

} catch (Exception $e) {
    $errorMessage = $e->getMessage();
}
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
                <div class="heading text-center">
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

                <div class="col-sm-12 menuContainer bottomBorder active">
                    <span class="fa fa-close"></span> Cancel Ticket
                </div>

                <a href="userDashboardAccountSettings.php">
                    <div class="col-sm-12 menuContainer noBottomBorder">
                        <span class="fa fa-bar-chart"></span> Account Stats
                    </div>
                </a>

            </div>

            <!-- Right cancel ticket content -->
            <div class="col-sm-7 containerBoxRight text-left">
                <div class="col-sm-12 tickets">

                    <!-- Success message -->
                    <?php if (!empty($successMessage)): ?>
                        <div class="col-sm-12" style="margin: 15px 0;">
                            <div class="alert alert-success">
                                <?= htmlspecialchars($successMessage) ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Error message -->
                    <?php if (!empty($errorMessage)): ?>
                        <div class="col-sm-12" style="margin: 15px 0;">
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($errorMessage) ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($bookings)): ?>

                        <div class="col-sm-12 ticketTableContainer pullABitLeft" id="cancelTicketsWrapper">
                            <table class="table table-responsive">
                                <thead>
                                    <tr>
                                        <th class="tableHeaderTags text-center" style="vertical-align: middle;">Package</th>
                                        <th class="tableHeaderTags text-center" style="vertical-align: middle;">Travel Date</th>
                                        <th class="tableHeaderTags text-center" style="vertical-align: middle;">Persons</th>
                                        <th class="tableHeaderTags text-center" style="vertical-align: middle;">Total Price</th>
                                        <th class="tableHeaderTags text-center" style="vertical-align: middle;">Cancel</th>
                                    </tr>
                                </thead>
                                <tbody>

                                <?php foreach ($bookings as $booking): ?>
                                    <tr>
                                        <td class="tableElementTagsNoHover text-center">
                                            <?= htmlspecialchars($booking['package_name']) ?>
                                        </td>
                                        <td class="tableElementTagsNoHover text-center">
                                            <?= htmlspecialchars($booking['travel_date']) ?>
                                        </td>
                                        <td class="tableElementTagsNoHover text-center">
                                            <?= htmlspecialchars($booking['num_persons']) ?>
                                        </td>
                                        <td class="tableElementTagsNoHover text-center">
                                            $<?= number_format($booking['total_price'], 2) ?>
                                        </td>
                                        <td class="text-center">
                                            <form method="POST"
                                                onsubmit="return confirm('Are you sure you want to cancel Booking #<?= $booking['id'] ?>?')">
                                                <input type="hidden"
                                                       name="cancel_id"
                                                       value="<?= $booking['id'] ?>">
                                                <button type="submit"
                                                        class="btn btn-link"
                                                        style="padding: 0; color: red;">
                                                    <span class="fa fa-remove tableElementTags pullTop"></span>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                                </tbody>
                            </table>
                        </div>

                    <?php else: ?>

                        <div class="col-sm-12 ticketTableContainer" id="noTicketsWrapper">
                            <div class="noBooking">
                                <?php if (!empty($errorMessage)): ?>
                                    Could not load bookings.
                                    <br />
                                    <small><?= htmlspecialchars($errorMessage) ?></small>
                                <?php else: ?>
                                    You have no pending bookings to cancel.
                                    <br />
                                    Only pending bookings can be cancelled.
                                    Confirmed bookings must be cancelled by staff.
                                <?php endif; ?>
                            </div>
                        </div>

                    <?php endif; ?>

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
<?php
ob_start();
session_start();

if (!isset($_SESSION["valid"]) || !isset($_SESSION["auth_token"])) {
    $_SESSION['url'] = $_SERVER['REQUEST_URI'];
    header("Location: blocked.php");
    exit;
}

require_once 'api_client.php';

$bookings     = [];
$errorMessage = '';

try {
    // GET /api/bookings — returns only this customer's bookings (customer token)
    $bookings = ApiClient::get('/bookings');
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

                <div class="col-sm-12 menuContainer bottomBorder active">
                    <span class="fa fa-copy"></span> My Bookings
                </div>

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

                <a href="userDashboardAccountSettings.php">
                    <div class="col-sm-12 menuContainer noBottomBorder">
                        <span class="fa fa-bar-chart"></span> Account Stats
                    </div>
                </a>

            </div>

            <!-- Right bookings content -->
            <div class="col-sm-7 containerBoxRightHotel text-left">
                <div class="col-sm-12 tickets">

                <?php
                // Filter out cancelled bookings — same as original AND cancelled='no'
                $activeBookings = array_filter($bookings, function($b) {
                    return $b['status'] !== 'cancelled';
                });
                ?>

                <?php if (!empty($activeBookings)): ?>

                    <div class="col-sm-12 ticketTableContainer pullABitLeft" id="bookingsWrapper">
                        <table class="table table-responsive">
                            <thead>
                                <tr>
                                    <th class="tableHeaderTags text-center" style="vertical-align: middle;">Package</th>
                                    <th class="tableHeaderTags text-center" style="vertical-align: middle;">Travel Date</th>
                                    <th class="tableHeaderTags text-center" style="vertical-align: middle;">Persons</th>
                                    <th class="tableHeaderTags text-center" style="vertical-align: middle;">Total Price</th>
                                    <th class="tableHeaderTags text-center" style="vertical-align: middle;">Status</th>
                                    <th class="tableHeaderTags text-center" style="vertical-align: middle;">Cancel</th>
                                </tr>
                            </thead>
                            <tbody>

                            <?php foreach ($activeBookings as $booking): ?>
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
                                    <td class="tableElementTagsNoHover text-center">
                                        <?php
                                        // Color code the status
                                        $status = $booking['status'];
                                        $color  = match($status) {
                                            'confirmed'  => 'green',
                                            'pending'    => 'orange',
                                            'completed'  => 'blue',
                                            default      => 'gray'
                                        };
                                        ?>
                                        <span style="color: <?= $color ?>; font-weight: bold;">
                                            <?= ucfirst(htmlspecialchars($status)) ?>
                                        </span>
                                    </td>
                                    <td class="tableElementTags text-center">
                                        <?php if ($booking['status'] === 'pending'): ?>
                                            <a href="cancelBooking.php?id=<?= $booking['id'] ?>"
                                               onclick="return confirm('Are you sure you want to cancel this booking?')">
                                                <span class="fa fa-remove tableElementTags pullTop"></span>
                                            </a>
                                        <?php else: ?>
                                            <span class="fa fa-remove" style="color: #ccc;" title="Cannot cancel"></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            </tbody>
                        </table>
                    </div>

                <?php elseif (!empty($errorMessage)): ?>

                    <div class="col-sm-12 ticketTableContainer">
                        <div class="noBooking">
                            Could not load bookings.
                            <br />
                            <small><?= htmlspecialchars($errorMessage) ?></small>
                        </div>
                    </div>

                <?php else: ?>

                    <div class="col-sm-12 ticketTableContainer" id="noBookingsWrapper">
                        <div class="noBooking">
                            Looks like you haven't made any bookings yet.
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
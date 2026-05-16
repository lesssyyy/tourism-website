<?php
ob_start();
session_start();

if (!isset($_SESSION["valid"]) || !isset($_SESSION["auth_token"])) {
    $_SESSION['url'] = $_SERVER['REQUEST_URI'];
    header("Location: blocked.php");
    exit;
}

require_once 'api_client.php';

// Get package ID from URL — came from index.php Book Now button
$packageId    = isset($_GET['package_id']) ? (int)$_GET['package_id'] : 0;
$package      = null;
$errorMessage = '';
$successMessage = '';

if ($packageId === 0) {
    header("Location: index.php");
    exit;
}

// Load package details
try {
    $package = ApiClient::get("/packages/{$packageId}");
} catch (Exception $e) {
    $errorMessage = $e->getMessage();
}

// Handle form submission — confirm booking
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $package) {
    try {
        $travelDate  = $_POST['travel_date']  ?? '';
        $numPersons  = (int)($_POST['num_persons'] ?? 1);
        $notes       = $_POST['notes']        ?? '';

        if (empty($travelDate)) {
            $errorMessage = 'Travel date is required.';
        } elseif ($numPersons < 1) {
            $errorMessage = 'Number of persons must be at least 1.';
        } else {
            // Calculate total price
            $totalPrice = $package['price'] * $numPersons;

            // POST /api/bookings
            $result = ApiClient::post('/bookings', [
                'package_id'  => $packageId,
                'travel_date' => $travelDate,
                'num_persons' => $numPersons,
                'notes'       => $notes
            ]);

            $successMessage = "Booking confirmed! Your booking ID is #" . $result['id'] .
                              ". Total: $" . number_format($result['total_price'], 2) .
                              ". Status: Pending — waiting for staff confirmation.";
        }
    } catch (Exception $e) {
        $errorMessage = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Booking | tourism_management</title>
    <link href="css/main.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Oswald:200,300,400|Raleway:100,300,400,500|Roboto:100,400,500,700" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <style>
        .bookingWrapper {
            padding: 30px 15px;
        }
        .headingOne {
            font-size: 22px;
            font-weight: 500;
            margin-bottom: 25px;
            text-align: center;
        }
        .boxLeftPackage {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .boxRightPackage {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
        }
        .packageLabel {
            font-size: 13px;
            color: #888;
            margin-bottom: 2px;
        }
        .packageValue {
            font-size: 16px;
            font-weight: 500;
            margin-bottom: 15px;
        }
        .fareSummary {
            font-size: 16px;
            font-weight: 600;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .fareRow {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .fareTotal {
            display: flex;
            justify-content: space-between;
            font-size: 18px;
            font-weight: bold;
            border-top: 1px solid #eee;
            padding-top: 10px;
            margin-top: 10px;
        }
        .confirmButton {
            background-color: #2c7be5;
            color: #fff;
            border: none;
            padding: 10px 25px;
            border-radius: 4px;
            font-size: 15px;
            cursor: pointer;
            width: 100%;
            margin-top: 15px;
        }
        .confirmButton:hover {
            background-color: #1a5dc2;
        }
        .formGroup {
            margin-bottom: 15px;
        }
        .formGroup label {
            font-size: 13px;
            color: #555;
            margin-bottom: 4px;
            display: block;
        }
        .formGroup input,
        .formGroup textarea,
        .formGroup select {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .successBox {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 6px;
            padding: 20px;
            text-align: center;
            margin: 20px 0;
        }
        .successBox .successIcon {
            font-size: 40px;
            color: #28a745;
            margin-bottom: 10px;
        }
        .successBox .successText {
            font-size: 16px;
            color: #155724;
        }
    </style>
</head>

<body>

    <?php include("common/headerLoggedIn.php"); ?>

    <div class="spacer">a</div>

    <div class="bookingWrapper">

        <!-- SUCCESS STATE -->
        <?php if (!empty($successMessage)): ?>

            <div class="col-sm-8 col-sm-offset-2">
                <div class="successBox">
                    <div class="successIcon">
                        <span class="fa fa-check-circle"></span>
                    </div>
                    <div class="headingOne">Booking Successful!</div>
                    <div class="successText">
                        <?= htmlspecialchars($successMessage) ?>
                    </div>
                    <div style="margin-top: 20px;">
                        <a href="userDashboardBookings.php">
                            <input type="button" class="confirmButton"
                                   style="width: auto; padding: 10px 20px; margin-right: 10px;"
                                   value="View My Bookings">
                        </a>
                        <a href="index.php">
                            <input type="button" class="confirmButton"
                                   style="width: auto; padding: 10px 20px; background: #888;"
                                   value="Back to Home">
                        </a>
                    </div>
                </div>
            </div>

        <!-- ERROR STATE — package not found -->
        <?php elseif (!$package): ?>

            <div class="col-sm-8 col-sm-offset-2 text-center">
                <div class="headingOne">Package Not Found</div>
                <p><?= htmlspecialchars($errorMessage) ?></p>
                <a href="index.php">
                    <input type="button" class="confirmButton"
                           style="width: auto; padding: 10px 20px;"
                           value="Back to Home">
                </a>
            </div>

        <!-- BOOKING FORM -->
        <?php else: ?>

            <div class="headingOne">
                Please review and confirm your booking
            </div>

            <!-- Error message -->
            <?php if (!empty($errorMessage)): ?>
                <div class="col-sm-10 col-sm-offset-1">
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($errorMessage) ?>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST"
                  action="booking.php?package_id=<?= $packageId ?>">

                <!-- Left: Package summary -->
                <div class="col-sm-7">
                    <div class="boxLeftPackage">

                        <div class="col-sm-12" style="font-size: 16px; font-weight: 600;
                             border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 15px;">
                            Package Summary
                        </div>

                        <div class="col-sm-12">
                            <div class="packageLabel">Package Name</div>
                            <div class="packageValue">
                                <?= htmlspecialchars($package['name']) ?>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="packageLabel">Destination</div>
                            <div class="packageValue">
                                <span class="fa fa-map-marker"></span>
                                <?= htmlspecialchars($package['destination'] ?? 'N/A') ?>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="packageLabel">Duration</div>
                            <div class="packageValue">
                                <span class="fa fa-clock-o"></span>
                                <?= htmlspecialchars($package['duration']) ?> days
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="packageLabel">Price per person</div>
                            <div class="packageValue" style="color: #2c7be5;">
                                Php<?= number_format($package['price'], 2) ?>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="packageLabel">Max capacity</div>
                            <div class="packageValue">
                                <?= htmlspecialchars($package['max_capacity']) ?> persons
                            </div>
                        </div>

                        <?php if (!empty($package['description'])): ?>
                        <div class="col-sm-12">
                            <div class="packageLabel">Description</div>
                            <div class="packageValue" style="font-size: 14px; font-weight: normal;">
                                <?= htmlspecialchars($package['description']) ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Booking input fields -->
                        <div class="col-sm-12" style="margin-top: 15px;">

                            <div class="formGroup">
                                <label>Travel Date <span style="color:red">*</span></label>
                                <input type="date"
                                       name="travel_date"
                                       min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                                       value="<?= htmlspecialchars($_POST['travel_date'] ?? '') ?>"
                                       required>
                            </div>

                            <div class="formGroup">
                                <label>Number of Persons <span style="color:red">*</span></label>
                                <select name="num_persons" id="numPersons"
                                        onchange="updateTotal()">
                                    <?php for ($i = 1; $i <= $package['max_capacity']; $i++): ?>
                                        <option value="<?= $i ?>"
                                            <?= (($_POST['num_persons'] ?? 1) == $i) ? 'selected' : '' ?>>
                                            <?= $i ?> Person<?= $i > 1 ? 's' : '' ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>

                            <div class="formGroup">
                                <label>Special Notes (optional)</label>
                                <textarea name="notes" rows="3"
                                          placeholder="Any special requests or notes..."
                                ><?= htmlspecialchars($_POST['notes'] ?? '') ?></textarea>
                            </div>

                        </div>

                    </div>
                </div>

                <!-- Right: Fare summary -->
                <div class="col-sm-5">
                    <div class="boxRightPackage">

                        <div class="fareSummary">Fare Summary</div>

                        <div class="fareRow">
                            <span>Price per person</span>
                            <span>$<?= number_format($package['price'], 2) ?></span>
                        </div>

                        <div class="fareRow">
                            <span>No. of persons</span>
                            <span id="numPersonsDisplay">
                                <?= (int)($_POST['num_persons'] ?? 1) ?>
                            </span>
                        </div>

                        <div class="fareRow">
                            <span>Subtotal</span>
                            <span id="subtotalDisplay">
                                Php<?= number_format($package['price'] * ($_POST['num_persons'] ?? 1), 2) ?>
                            </span>
                        </div>

                        <div class="fareRow">
                            <span>Service fee</span>
                            <span>$10.00</span>
                        </div>

                        <div class="fareTotal">
                            <span>Total</span>
                            <span id="totalDisplay" style="color: #2c7be5;">
                                Php<?= number_format(($package['price'] * ($_POST['num_persons'] ?? 1)) + 10, 2) ?>
                            </span>
                        </div>

                        <div class="bookingButton text-center">
                            <input type="submit" class="confirmButton" value="Confirm Booking">
                        </div>

                        <div style="font-size: 12px; color: #888; text-align: center; margin-top: 10px;">
                            <span class="fa fa-info-circle"></span>
                            Your booking will be confirmed by staff shortly.
                        </div>

                    </div>
                </div>

            </form>

        <?php endif; ?>

    </div> <!-- bookingWrapper -->

    <div class="spacerLarge">.</div>

    <?php include("common/footer.php"); ?>

    <script>
        const pricePerPerson = <?= $package ? $package['price'] : 0 ?>;
        const serviceFee     = 10;

        function updateTotal() {
            const numPersons = parseInt(document.getElementById('numPersons').value);
            const subtotal   = pricePerPerson * numPersons;
            const total      = subtotal + serviceFee;

            document.getElementById('numPersonsDisplay').textContent = numPersons;
            document.getElementById('subtotalDisplay').textContent   = '$' + subtotal.toFixed(2);
            document.getElementById('totalDisplay').textContent      = '$' + total.toFixed(2);
        }
    </script>

</body>
</html>
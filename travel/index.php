<?php
session_start();
require_once 'api_client.php';

$packages     = [];
$errorMessage = '';

try {
    // GET /api/packages — public, no token needed
    $packages = ApiClient::get('/packages');
} catch (Exception $e) {
    $errorMessage = $e->getMessage();
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Home | tourism_management</title>
    <link href="css/bootstrap.min.css" rel="stylesheet"/>
    <link href="css/hover-min.css" rel="stylesheet"/>
    <link href="css/main.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css?family=Oswald:200,300,400|Raleway:100,300,400,500|Roboto:100,400,500,700" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <script src="js/jquery-3.2.1.min.js" type="text/javascript"></script>
    <script src="js/bootstrap.min.js" type="text/javascript"></script>
    <script src="js/main.js" type="text/javascript"></script>
    <style>
        .packageCard {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            background: #fff;
            transition: box-shadow 0.2s;
        }
        .packageCard:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .packageCard .packageName {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .packageCard .packageDestination {
            color: #888;
            font-size: 14px;
            margin-bottom: 6px;
        }
        .packageCard .packagePrice {
            font-size: 22px;
            font-weight: bold;
            color: #2c7be5;
            margin-bottom: 6px;
        }
        .packageCard .packageDuration {
            font-size: 13px;
            color: #666;
            margin-bottom: 12px;
        }
        .packageCard .packageDescription {
            font-size: 13px;
            color: #555;
            margin-bottom: 12px;
        }
        .bookBtn {
            background-color: #2c7be5;
            color: #fff;
            border: none;
            padding: 8px 20px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }
        .bookBtn:hover {
            background-color: #1a5dc2;
            color: #fff;
            text-decoration: none;
        }
        .packagesSection {
            padding: 30px 15px;
            background: #f9f9f9;
        }
        .sectionTitle {
            font-size: 26px;
            font-weight: 500;
            margin-bottom: 25px;
            text-align: center;
        }
        .loginNotice {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 6px;
            padding: 10px 15px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: center;
        }
        .loginNotice a {
            color: #2c7be5;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="col-xs-12 home">

        <!-- HEADER SECTION STARTS -->
        <div class="col-sm-12">
            <div class="header">
                <?php
                if (!isset($_SESSION["valid"])) {
                    include("common/headerTransparentLoggedOut.php");
                } else {
                    include("common/headerTransparentLoggedIn.php");
                }
                ?>
            </div>
        </div>
        <!-- HEADER SECTION ENDS -->

        <!-- CAROUSEL STARTS -->
        <div class="col-xs-12 banner">
            <div id="myCarousel" class="carousel slide" data-ride="carousel" data-interval="3000">

                <ol class="carousel-indicators">
                    <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
                    <li data-target="#myCarousel" data-slide-to="1"></li>
                    <li data-target="#myCarousel" data-slide-to="2"></li>
                </ol>

                <div class="carousel-inner">
                    <div class="item active">
                        <img src="images/carousel/image1.jpg" alt="Image1">
                    </div>
                    <div class="item">
                        <img src="images/carousel/image2.jpg" alt="Image2">
                    </div>
                    <div class="item">
                        <img src="images/carousel/image3.jpg" alt="Image3">
                    </div>
                </div>

                <a href="#myCarousel" class="left carousel-control" data-slide="prev">
                    <span class="glyphicon glyphicon-chevron-left"></span>
                </a>
                <a href="#myCarousel" class="right carousel-control" data-slide="next">
                    <span class="glyphicon glyphicon-chevron-right"></span>
                </a>

            </div>
        </div>
        <!-- CAROUSEL ENDS -->
<!-- WHAT TO BOOK SECTION STARTS -->
<div class="col-xs-12 popularDestinationsContainer">
    <div class="col-xs-12 destinationHolder" style="text-align: center;">

        <div class="col-xs-12 destinationQuote">
            What would you like to do today?
        </div>

        <div class="col-xs-12" style="display: flex; justify-content: center; flex-wrap: wrap;">

            <!-- Tour Packages -->
            <div class="containerGrids hvr-buzz-out" style="width: 150px; margin: 0 20px;">
                <a href="#packagesSection" style="color: black;">
                    <div class="icons text-center">
                        <img src="images/icons/flight.png"
                             alt="packages"
                             style="width: 60px; height: 60px; object-fit: contain;">
                    </div>
                    <div class="heading text-center">
                        Tour Packages
                    </div>
                </a>
            </div>

            <!-- My Bookings — redirect to login if not logged in -->
            <div class="containerGrids hvr-buzz-out" style="width: 150px; margin: 0 20px;">
                <?php if (isset($_SESSION["valid"])): ?>
                    <a href="userDashboardBookings.php" style="color: black;">
                <?php else: ?>
                    <a href="login.php" style="color: black;">
                <?php endif; ?>
                    <div class="icons text-center">
                        <img src="images/icons/hotel.png"
                             alt="mybookings"
                             style="width: 60px; height: 60px; object-fit: contain;">
                    </div>
                    <div class="heading text-center">
                        My Bookings
                    </div>
                </a>
            </div>

        </div>

    </div>
</div>
<!-- WHAT TO BOOK SECTION ENDS -->

        <!-- TOUR PACKAGES SECTION STARTS -->
        <div class="col-xs-12 packagesSection" id="packagesSection">
            <div class="col-xs-12">

                <div class="col-xs-12 sectionTitle">
                    Available Tour Packages
                </div>

                <!-- Login notice for guests -->
                <?php if (!isset($_SESSION["valid"])): ?>
                    <div class="col-xs-12">
                        <div class="loginNotice">
                            <span class="fa fa-info-circle"></span>
                            Please <a href="login.php">log in</a> or
                            <a href="signup.php">sign up</a>
                            to book a tour package.
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Error message -->
                <?php if (!empty($errorMessage)): ?>
                    <div class="col-xs-12">
                        <div class="alert alert-danger">
                            Could not load packages: <?= htmlspecialchars($errorMessage) ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Package cards -->
                <?php if (!empty($packages)): ?>

                    <div class="col-xs-12">
                        <?php foreach ($packages as $package): ?>

                            <div class="col-xs-12 col-sm-6 col-md-4">
                                <div class="packageCard">

                                    <!-- Package image if available -->
                                    <?php if (!empty($package['image_url'])): ?>
                                        <div class="col-xs-12" style="margin-bottom: 10px;">
                                            <img src="<?= htmlspecialchars($package['image_url']) ?>"
                                                 alt="<?= htmlspecialchars($package['name']) ?>"
                                                 style="width: 100%; height: 180px; object-fit: cover; border-radius: 6px;">
                                        </div>
                                    <?php endif; ?>

                                    <div class="packageName">
                                        <?= htmlspecialchars($package['name']) ?>
                                    </div>

                                    <div class="packageDestination">
                                        <span class="fa fa-map-marker"></span>
                                        <?= htmlspecialchars($package['destination'] ?? 'N/A') ?>
                                    </div>

                                    <div class="packagePrice">
                                        Php<?= number_format($package['price'], 2) ?>
                                        <small style="font-size: 13px; color: #888;">/ person</small>
                                    </div>

                                    <div class="packageDuration">
                                        <span class="fa fa-clock-o"></span>
                                        <?= htmlspecialchars($package['duration']) ?> days
                                    </div>

                                    <?php if (!empty($package['description'])): ?>
                                        <div class="packageDescription">
                                            <?= htmlspecialchars($package['description']) ?>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Book button — only if logged in -->
                                    <?php if (isset($_SESSION["valid"])): ?>
                                        <a href="booking.php?package_id=<?= $package['id'] ?>"
                                           class="bookBtn">
                                            Book Now
                                        </a>
                                    <?php else: ?>
                                        <a href="login.php" class="bookBtn"
                                           style="background-color: #888;">
                                            Login to Book
                                        </a>
                                    <?php endif; ?>

                                </div>
                            </div>

                        <?php endforeach; ?>
                    </div>

                <?php else: ?>

                    <div class="col-xs-12 text-center" style="padding: 40px 0;">
                        <div style="font-size: 16px; color: #888;">
                            No tour packages available at the moment.
                            <br />
                            Please check back later.
                        </div>
                    </div>

                <?php endif; ?>

            </div>
        </div>
        <!-- TOUR PACKAGES SECTION ENDS -->

        <!-- POPULAR DESTINATIONS SECTION STARTS -->
        <div class="col-xs-12 popularDestinationsContainer">
            <div class="col-xs-12 destinationHolder">

                <div class="col-xs-12 destinationQuote">
                    Popular Destinations
                </div>

                <div class="col-xs-12 containerGrids hvr-buzz-out">
                    <div class="col-xs-12 pics text-center">
                        <img src="images/popularDestinations/laurentiu-morariu-NR-2_RIb62k-unsplash.jpg"
                             alt="Andaman" class="picDim text-center"/>
                    </div>
                    <div class="col-xs-12 heading">Boracay</div>
                </div>

                <div class="col-xs-12 containerGrids hvr-buzz-out">
                    <div class="col-xs-12 pics text-center">
                        <img src="images/popularDestinations/john-hernandez-IL-fBBnF-GU-unsplash.jpg"
                             alt="Rajasthan" class="picDim text-center"/>
                    </div>
                    <div class="col-xs-12 heading">Palawan</div>
                </div>

                <div class="col-xs-12 containerGrids hvr-buzz-out">
                    <div class="col-xs-12 pics text-center">
                        <img src="images/popularDestinations/big-dodzy-2q6x2vj5XRI-unsplash.jpg"
                             alt="Kashmir" class="picDim text-center"/>
                    </div>
                    <div class="col-xs-12 heading">Cebu</div>
                </div>

            </div>
        </div>
        <!-- POPULAR DESTINATIONS SECTION ENDS -->

    </div> <!-- home -->

    <!-- FOOTER SECTION STARTS -->
    <div class="footerMod col-sm-12">

        <div class="col-sm-4">
            <div class="footerHeading">Contact Us</div>
            <div class="footerText">Hinunangan <br> So. Leyte, Philippines</div>
            <div class="footerText">E-mail: queries@tourism_management.com</div>
        </div>

        <div class="col-sm-4"></div>

        <div class="col-sm-4">
            <div class="footerHeading">Social Links</div>
            <div class="socialLinks">
                <div class="fb">facebook.com/tourism_management</div>
                <div class="gp">plus.google.com/tourism_management</div>
                <div class="tw">twitter.com/tourism_management</div>
                <div class="in">linkedin.com/tourism_management</div>
            </div>
        </div>

        <div class="col-sm-12">
            <div class="copyrightContainer">
                <div class="copyright">
                    Copyright &copy; 2026 Lester Emuslan
                </div>
            </div>
        </div>

    </div>
    <!-- FOOTER SECTION ENDS -->

</body>
</html>
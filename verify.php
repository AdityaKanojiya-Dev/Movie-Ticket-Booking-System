<?php
include "connection.php";
session_start();

// Redirect if accessed directly without form submission
if (!isset($_POST['submit'])) {
    echo "<script>alert('You are not supposed to come here directly'); window.location.href='index.php';</script>";
    exit;
}

// Sanitize inputs
$fname   = $_POST['fName'];
$lname   = $_POST['lName'];
$email   = $_POST['email'];
$mobile  = $_POST['pNumber'];
$theatre = $_POST['theatre'];
$type    = $_POST['type'];
$date    = $_POST['date'];
$time    = $_POST['hour'];
$movieid = $_POST['movie_id'];
$order   = "ARVR" . rand(10000, 99999999);

// Insert booking using prepared statement
$stmt = $con->prepare("INSERT INTO bookingtable (movieID, bookingTheatre, bookingType, bookingDate, bookingTime, bookingFName, bookingLName, bookingPNumber, bookingEmail, amount, ORDERID) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Not Paid', ?)");
$stmt->bind_param("ssssssssss", $movieid, $theatre, $type, $date, $time, $fname, $lname, $mobile, $email, $order);
$stmt->execute();
$stmt->close();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <title>Verify Booking</title>
</head>
<body>
    <div class="container mt-5">
        <h2>Booking Summary</h2>
        <table class="table table-bordered">
            <tr><td>Name</td><td><?php echo htmlspecialchars($fname . " " . $lname); ?></td></tr>
            <tr><td>Email</td><td><?php echo htmlspecialchars($email); ?></td></tr>
            <tr><td>Theatre</td><td><?php echo htmlspecialchars($theatre); ?></td></tr>
            <tr><td>Type</td><td><?php echo htmlspecialchars($type); ?></td></tr>
            <tr><td>Date</td><td><?php echo htmlspecialchars($date); ?></td></tr>
            <tr><td>Time</td><td><?php echo htmlspecialchars($time); ?></td></tr>
            <tr><td>Order ID</td><td><?php echo htmlspecialchars($order); ?></td></tr>
        </table>
        <a href="pgRedirect.php?order=<?php echo urlencode($order); ?>" class="btn btn-primary">Proceed to Payment</a>
    </div>
</body>
</html>

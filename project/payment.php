<?php
// payment.php (UPDATED)
include_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['booking_id'])) {
    header("Location: index.php");
    exit();
}

$booking_id = $_GET['booking_id'];

// Jab "Pay Now" button par click ho
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Yahan hum payment ko successful maan rahe hain
    $sql = "UPDATE bookings SET status = 'approved' WHERE id = '$booking_id'";
    if (mysqli_query($conn, $sql)) {
        // Success page par redirect karna
        header("Location: booking_success.php?booking_id=" . $booking_id);
        exit();
    }
}

$sql_price = "SELECT total_price FROM bookings WHERE id = '$booking_id'";
$result_price = mysqli_query($conn, $sql_price);
$total_price = mysqli_fetch_assoc($result_price)['total_price'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment Page</title>
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="stylesheet" href="assets/css/login_style.css" />
</head>
<body>
    <?php include_once 'includes/main_header.php'; ?>
    <main class="page-main-content">
      <div class="container">
        <div class="page-title">
          <h1>Complete Your Payment</h1>
        </div>
        <div class="form-section" style="max-width: 500px; margin: 0 auto;">
            <div class="form-box">
                <h3 style="text-align: center;">Total Amount: ₹<?php echo number_format($total_price); ?></h3>
                <p style="text-align: center;">(This is a dummy payment page)</p>
                <form action="payment.php?booking_id=<?php echo $booking_id; ?>" method="POST">
                    <div class="input-box">
                        <label>Card Number</label>
                        <input type="text" placeholder="1234 5678 9101 1121" />
                    </div>
                    <button type="submit" class="form-button">Pay Now</button>
                </form>
            </div>
        </div>
      </div>
    </main>
    <?php include_once 'includes/main_footer.php'; ?>
</body>
</html>
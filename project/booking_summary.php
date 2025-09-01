<?php
// booking_summary.php

include_once 'includes/header.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['booking_id'])) {
    header("Location: index.php");
    exit();
}

$booking_id = $_GET['booking_id'];

// Booking aur property ki details fetch karna
$sql = "SELECT b.*, p.title, p.location, p.price 
        FROM bookings b 
        JOIN properties p ON b.property_id = p.id 
        WHERE b.id = '$booking_id'";
$result = mysqli_query($conn, $sql);
$booking = mysqli_fetch_assoc($result);

$num_nights = (new DateTime($booking['check_in_date']))->diff(new DateTime($booking['check_out_date']))->days;
?>

<main class="page-main-content">
  <div class="container">
    <div class="page-title">
      <h1>Booking Summary</h1>
      <p>Please review your booking details before payment.</p>
    </div>

    <div class="summary-box glass-form-card" style="max-width: 600px; margin: 0 auto;">
        <h3><?php echo htmlspecialchars($booking['title']); ?></h3>
        <p><?php echo htmlspecialchars($booking['location']); ?></p>
        <hr>
        <p><strong>Check-in:</strong> <?php echo date('d M, Y', strtotime($booking['check_in_date'])); ?></p>
        <p><strong>Check-out:</strong> <?php echo date('d M, Y', strtotime($booking['check_out_date'])); ?></p>
        <p><strong>Total Nights:</strong> <?php echo $num_nights; ?></p>
        <hr>
        <h4>Price Details</h4>
        <p>₹<?php echo number_format($booking['price']); ?> x <?php echo $num_nights; ?> nights</p>
        <h3><strong>Total Amount: ₹<?php echo number_format($booking['total_price']); ?></strong></h3>
        <hr>
        <div class="form-actions" style="text-align: center;">
            <a href="payment.php?booking_id=<?php echo $booking_id; ?>" class="btn btn-accent" style="width: 100%;">Proceed to Payment</a>
        </div>
    </div>
  </div>
</main>

<?php
include_once 'includes/footer.php';
?>
<?php
// booking_success.php
include_once 'includes/main_header.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['booking_id'])) {
    header("Location: index.php");
    exit();
}

$booking_id = $_GET['booking_id'];

// Booking ki details nikalna
$sql = "SELECT b.*, p.title, p.location 
        FROM bookings b JOIN properties p ON b.property_id = p.id 
        WHERE b.id = '$booking_id'";
$result = mysqli_query($conn, $sql);
$booking = mysqli_fetch_assoc($result);
?>

<main class="page-main-content">
  <div class="container" style="text-align: center;">
    <div class="success-box" style="padding: 3rem; background: #f7f9f9; border-radius: 15px;">
        <i class="fas fa-check-circle" style="font-size: 4rem; color: green; margin-bottom: 1rem;"></i>
        <h1 style="font-family: var(--font-heading);">Booking Successful!</h1>
        <p>Thank you for booking with StayKart. Your booking for <strong><?php echo htmlspecialchars($booking['title']); ?></strong> has been confirmed.</p>
        <hr>
        <p><strong>Check-in:</strong> <?php echo date('d M, Y', strtotime($booking['check_in_date'])); ?></p>
        <p><strong>Check-out:</strong> <?php echo date('d M, Y', strtotime($booking['check_out_date'])); ?></p>
        <p><strong>Total Price:</strong> ₹<?php echo number_format($booking['total_price']); ?></p>
        <br>
        <a href="my_bookings.php" class="btn-main">View All Bookings</a>
    </div>
  </div>
</main>

<?php
include_once 'includes/main_footer.php';
?>
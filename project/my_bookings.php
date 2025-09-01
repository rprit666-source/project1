<?php
// my_bookings.php (Cancel button styled)

include_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

// Logic to handle booking cancellation
if (isset($_GET['action']) && $_GET['action'] == 'cancel' && isset($_GET['booking_id'])) {
    $booking_id_to_cancel = $_GET['booking_id'];

    // Security check: User can only cancel their own booking
    $sql_cancel = "UPDATE bookings SET status = 'cancelled' WHERE id = '$booking_id_to_cancel' AND user_id = '$user_id'";
    
    if (mysqli_query($conn, $sql_cancel)) {
        echo "<script>alert('Your booking has been cancelled.'); window.location.href='my_bookings.php';</script>";
    } else {
        echo "<script>alert('Could not cancel booking. Please try again.'); window.location.href='my_bookings.php';</script>";
    }
    exit();
}
?>

<main class="page-main-content">
<div class="container">
    <div class="page-title">
      <h1>My Bookings</h1>
      <p>Here is a list of all your past and upcoming stays.</p>
    </div>
    
    <div class="bookings-list">
        <?php
        // Fetch all bookings for the current user
        $sql = "SELECT b.*, p.title, p.location, 
                (SELECT image_path FROM property_images WHERE property_id = p.id LIMIT 1) as image,
                (SELECT COUNT(*) FROM booking_guests WHERE booking_id = b.id) as guest_count
                FROM bookings b 
                JOIN properties p ON b.property_id = p.id 
                WHERE b.user_id = '$user_id' 
                ORDER BY b.created_at DESC";
        
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            while ($booking = mysqli_fetch_assoc($result)) {
                $status_color = '#28a745'; // Green for Approved
                if ($booking['status'] == 'pending') $status_color = '#ffc107'; // Yellow
                if ($booking['status'] == 'rejected' || $booking['status'] == 'cancelled') $status_color = '#dc3545'; // Red
        ?>
            <div class="booking-card" style="display: flex; background: #fff; margin-bottom: 1.5rem; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                <img src="assets/images/<?php echo htmlspecialchars($booking['image'] ?? 'default.jpg'); ?>" style="width: 200px; height: auto; object-fit: cover; border-radius: 10px 0 0 10px;">
                <div class="booking-details" style="padding: 1.5rem; width: 100%;">
                    <h4 style="font-family: var(--font-heading);"><?php echo htmlspecialchars($booking['title']); ?></h4>
                    <p><strong>Check-in:</strong> <?php echo date('d M, Y', strtotime($booking['check_in_date'])); ?></p>
                    <p><strong>Check-out:</strong> <?php echo date('d M, Y', strtotime($booking['check_out_date'])); ?></p>
                    <p><strong>Guests:</strong> <?php echo $booking['guest_count']; ?></p>
                    <p><strong>Status:</strong> <span style="font-weight: bold; color: <?php echo $status_color; ?>;"><?php echo ucfirst($booking['status']); ?></span></p>
                    
                    <?php if ($booking['status'] == 'pending' || $booking['status'] == 'approved'): ?>
                        <a href="my_bookings.php?action=cancel&booking_id=<?php echo $booking['id']; ?>" 
                           class="btn btn-accent" 
                           style="text-decoration: none; padding: 5px 10px; font-size: 0.9rem;"
                           onclick="return confirm('Are you sure you want to cancel this booking?')">
                           Cancel Booking
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php
            }
        } else {
            echo "<p>You have no bookings yet.</p>";
        }
        ?>
    </div>
</div>
</main>

<?php
include_once 'includes/footer.php';
?>
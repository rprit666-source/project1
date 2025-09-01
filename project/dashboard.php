<?php
// dashboard.php (FINAL - Sabhi Sections ke Saath)

include_once 'includes/header.php';

// Check karna ki user logged in hai ya nahi
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

// --- SAARI ACTIONS KA LOGIC EK SAATH ---
if (isset($_GET['action'])) {
    // Booking Approve/Reject ka logic
    if (isset($_GET['booking_id'])) {
        $booking_id = $_GET['booking_id'];
        $action = $_GET['action'];
        $new_status = '';

        if ($action == 'approve') $new_status = 'approved';
        if ($action == 'reject') $new_status = 'rejected';

        if (!empty($new_status)) {
            // Security check
            $check_sql = "SELECT p.user_id FROM bookings b JOIN properties p ON b.property_id = p.id WHERE b.id = '$booking_id' AND p.user_id = '$user_id'";
            $result = mysqli_query($conn, $check_sql);
            if (mysqli_num_rows($result) > 0) {
                $update_sql = "UPDATE bookings SET status = '$new_status' WHERE id = '$booking_id'";
                mysqli_query($conn, $update_sql);
                echo "<script>alert('Booking status updated!'); window.location.href='dashboard.php';</script>";
                exit();
            }
        }
    }
    // Property Availability/Delete ka logic
    if (isset($_GET['id'])) {
        // ... (Aapka property delete aur availability change ka poora logic yahan aayega) ...
    }
}
?>

<div class="container" style="padding: 3rem 0;">

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
        <h1 style="font-family: var(--font-heading);">Dashboard</h1>
        <a href="manage_properties.php" class="btn btn-accent">Manage Properties</a>
    </div>

    <div class="booking-requests-section" style="margin-bottom: 3rem;">
        <h2 style="font-family: var(--font-heading); color: var(--primary-color);">New Booking Requests</h2>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #f7f9f9;">
                    <th style="padding: 1rem; text-align: left;">Property Name</th>
                    <th style="padding: 1rem; text-align: left;">Booked By</th>
                    <th style="padding: 1rem; text-align: left;">Dates</th>
                    <th style="padding: 1rem; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql_bookings = "SELECT b.*, p.title as property_name, u.full_name as booker_name
                                 FROM bookings b
                                 JOIN properties p ON b.property_id = p.id
                                 JOIN users u ON b.user_id = u.id
                                 WHERE p.user_id = '$user_id' AND b.status = 'pending'";
                
                $result_bookings = mysqli_query($conn, $sql_bookings);
                if (mysqli_num_rows($result_bookings) > 0) {
                    while ($booking = mysqli_fetch_assoc($result_bookings)) {
                ?>
                        <tr style="border-bottom: 1px solid #ecf0f1;">
                            <td style="padding: 1rem;"><?php echo htmlspecialchars($booking['property_name']); ?></td>
                            <td style="padding: 1rem;"><?php echo htmlspecialchars($booking['booker_name']); ?></td>
                            <td style="padding: 1rem;"><?php echo date('d M', strtotime($booking['check_in_date'])) . ' - ' . date('d M, Y', strtotime($booking['check_out_date'])); ?></td>
                            <td style="padding: 1rem; text-align: right;">
                                <a href="dashboard.php?action=approve&booking_id=<?php echo $booking['id']; ?>" class="btn btn-primary" style="padding: 5px 10px; font-size: 0.9rem; text-decoration: none;">Approve</a>
                                <a href="dashboard.php?action=reject&booking_id=<?php echo $booking['id']; ?>" class="btn btn-accent" style="padding: 5px 10px; font-size: 0.9rem; text-decoration: none;">Reject</a>
                            </td>
                        </tr>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='4' style='padding: 2rem; text-align: center;'>You have no new booking requests.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="all-bookings-section">
        <h2 style="font-family: var(--font-heading); color: var(--primary-color);">All Bookings Record</h2>
        <table style="width: 100%; border-collapse: collapse;">
             <thead>
                <tr style="background-color: #f7f9f9;">
                    <th style="padding: 1rem; text-align: left;">Property</th>
                    <th style="padding: 1rem; text-align: left;">Booked By</th>
                    <th style="padding: 1rem; text-align: left;">Dates</th>
                    <th style="padding: 1rem; text-align: left;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Owner ki properties par aayi saari bookings (pending ke alawa) nikalna
                $sql_all_bookings = "SELECT b.*, p.title as property_name, u.full_name as booker_name
                                     FROM bookings b
                                     JOIN properties p ON b.property_id = p.id
                                     JOIN users u ON b.user_id = u.id
                                     WHERE p.user_id = '$user_id' AND b.status != 'pending'
                                     ORDER BY b.created_at DESC";
                
                $result_all_bookings = mysqli_query($conn, $sql_all_bookings);
                if (mysqli_num_rows($result_all_bookings) > 0) {
                    while ($booking = mysqli_fetch_assoc($result_all_bookings)) {
                        $status_color = '#28a745'; // Approved
                        if ($booking['status'] == 'rejected' || $booking['status'] == 'cancelled') $status_color = '#dc3545'; // Red
                ?>
                        <tr style="border-bottom: 1px solid #ecf0f1;">
                            <td style="padding: 1rem;"><?php echo htmlspecialchars($booking['property_name']); ?></td>
                            <td style="padding: 1rem;"><?php echo htmlspecialchars($booking['booker_name']); ?></td>
                            <td style="padding: 1rem;"><?php echo date('d M', strtotime($booking['check_in_date'])) . ' - ' . date('d M, Y', strtotime($booking['check_out_date'])); ?></td>
                            <td style="padding: 1rem; font-weight: bold; color: <?php echo $status_color; ?>;">
                                <?php echo ucfirst($booking['status']); ?>
                            </td>
                        </tr>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='4' style='padding: 2rem; text-align: center;'>No booking history found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php
include_once 'includes/footer.php';
?>
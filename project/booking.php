<?php
// booking.php (Guest Details Form for Multiple Guests)

include_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$property_id = $_GET['property_id'];
$user_id = $_SESSION['user_id'];

// Pichle page se dates aur guest count lena
$check_in_date = $_POST['check_in'] ?? '';
$check_out_date = $_POST['check_out'] ?? '';
$guest_count = $_POST['guest_count'] ?? 1;

$error = '';

if (empty($check_in_date) || empty($check_out_date)) {
    header("Location: property_details.php?id=" . $property_id);
    exit();
}

// Jab guest details ka form submit hoga
if (isset($_POST['submit_guests'])) {
    
    // Property ka price nikalna
    $price_sql = "SELECT price FROM properties WHERE id = '$property_id'";
    $price_result = mysqli_query($conn, $price_sql);
    $property_price = mysqli_fetch_assoc($price_result)['price'];

    // Din aur kul price calculate karna
    $date1 = new DateTime($check_in_date);
    $date2 = new DateTime($check_out_date);
    $num_nights = $date1->diff($date2)->days;
    $total_price = $num_nights * $property_price;

    // 1. Pehle `bookings` table mein ek main entry banana
    $sql_booking = "INSERT INTO bookings (user_id, property_id, check_in_date, check_out_date, total_price, status) 
                    VALUES ('$user_id', '$property_id', '$check_in_date', '$check_out_date', '$total_price', 'pending')";

    if (mysqli_query($conn, $sql_booking)) {
        $booking_id = mysqli_insert_id($conn);

        // 2. Ab har ek guest ki details `booking_guests` table mein daalna
        for ($i = 0; $i < $guest_count; $i++) {
            $guest_name = mysqli_real_escape_string($conn, $_POST['guest_name'][$i]);
            $guest_age = mysqli_real_escape_string($conn, $_POST['guest_age'][$i]);
            $guest_aadhar = mysqli_real_escape_string($conn, $_POST['guest_aadhar'][$i]);

            $sql_guest = "INSERT INTO booking_guests (booking_id, guest_name, guest_age, guest_aadhar)
                          VALUES ('$booking_id', '$guest_name', '$guest_age', '$guest_aadhar')";
            mysqli_query($conn, $sql_guest);
        }

        // Seedhe payment page par redirect karna
        header("Location: payment.php?booking_id=" . $booking_id);
        exit();
    } else {
        $error = "Booking could not be processed. Please try again.";
    }
}

$sql_property = "SELECT title FROM properties WHERE id = '$property_id'";
$result_property = mysqli_query($conn, $sql_property);
$property = mysqli_fetch_assoc($result_property);
?>

<main class="page-main-content">
  <div class="container">
    <div class="page-title">
      <h1>Guest Details</h1>
      <p>Please provide details for all <?php echo $guest_count; ?> guests for your booking at <strong><?php echo htmlspecialchars($property['title']); ?></strong>.</p>
    </div>

    <?php if ($error): ?><div class="error-msg"><?php echo $error; ?></div><?php endif; ?>

    <div class="booking-form-wrapper" style="max-width: 600px; margin: 0 auto;">
        <form class="booking-form glass-form-card" action="booking.php?property_id=<?php echo $property_id; ?>" method="POST">
            
            <input type="hidden" name="check_in" value="<?php echo $check_in_date; ?>">
            <input type="hidden" name="check_out" value="<?php echo $check_out_date; ?>">
            <input type="hidden" name="guest_count" value="<?php echo $guest_count; ?>">

            <?php for ($i = 0; $i < $guest_count; $i++): ?>
                <div class="form-section">
                    <h3>Guest <?php echo $i + 1; ?> Information</h3>
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="guest_name[]" class="form-control" required />
                    </div>
                    <div class="form-group">
                        <label>Age</label>
                        <input type="number" name="guest_age[]" class="form-control" required />
                    </div>
                    <div class="form-group">
                        <label>Aadhar Card Number</label>
                        <input type="text" name="guest_aadhar[]" class="form-control" required />
                    </div>
                </div>
            <?php endfor; ?>

            <div class="form-actions" style="text-align: center;">
                <button type="submit" name="submit_guests" class="btn btn-accent" style="width: 100%;">Proceed to Payment</button>
            </div>
        </form>
    </div>
  </div>
</main>

<?php
include_once 'includes/footer.php';
?>
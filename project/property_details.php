<?php
include_once 'includes/header.php';

// id hai ya nahi ee check karna
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$property_id = $_GET['id'];

// fetch data
$sql = "SELECT p.*, u.full_name as owner_name 
        FROM properties p 
        JOIN users u ON p.user_id = u.id 
        WHERE p.id = '$property_id' AND p.status = 'approved'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $property = mysqli_fetch_assoc($result);
} else {
    // error code
    echo "<div class='container' style='padding: 3rem 0;'><p>Sorry, this property is not available or could not be found.</p></div>";
    include_once 'includes/footer.php';
    exit();
}

// image ka code
$img_sql = "SELECT image_path FROM property_images WHERE property_id = '$property_id'";
$img_result = mysqli_query($conn, $img_sql);
$images = [];
while ($row = mysqli_fetch_assoc($img_result)) {
    $images[] = $row['image_path'];
}
?>


<!-- html code -------------------------------------------------------------------------------------------------->
<main class="page-main-content">
    <div class="container">
        <div class="property-header">
            <h1><?php echo htmlspecialchars($property['title']); ?></h1>
            <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property['location']); ?></p>
        </div>

        <div class="gallery-grid">
            <div class="main-image">
                <img src="assets/images/<?php echo htmlspecialchars($images[0] ?? 'default.jpg'); ?>" alt="Main property view" />
            </div>
            <div class="thumbnail-images">
                <img src="assets/images/<?php echo htmlspecialchars($images[1] ?? 'default.jpg'); ?>" alt="Thumbnail 1" />
                <img src="assets/images/<?php echo htmlspecialchars($images[2] ?? 'default.jpg'); ?>" alt="Thumbnail 2" />
                <img src="assets/images/<?php echo htmlspecialchars($images[3] ?? 'default.jpg'); ?>" alt="Thumbnail 3" />
                <div class="show-all-photos">
                    <i class="fas fa-th"></i>
                    <span><?php echo count($images); ?> Photos</span>
                </div>
            </div>
        </div>

        <div class="property-body-grid">
            <div class="property-description">
                <h2>Entire <?php echo strtolower($property['property_type']); ?> hosted by <?php echo htmlspecialchars($property['owner_name']); ?></h2>
                <p><?php echo nl2br(htmlspecialchars($property['description'])); ?></p>
            </div>
            <div class="booking-card glass-form-card">
    <h3><strong>₹<?php echo number_format($property['price']); ?></strong> / night</h3>

    <?php 
    // --- AVAILABILITY CHECK ---
    if ($property['availability'] == 'available'): 
    ?>
        <form action="booking.php?property_id=<?php echo $property_id; ?>" method="POST">
            <div class="form-group">
                <label>CHECK-IN</label>
                <input type="date" name="check_in" required />
            </div>
            <div class="form-group">
                <label>CHECK-OUT</label>
                <input type="date" name="check_out" required />
            </div>
            <div class="form-group">
                <label>GUESTS</label>
                <select name="guest_count" required>
                    <option value="1">1 Guest</option>
                    <option value="2">2 Guests</option>
                    <option value="3">3 Guests</option>
                    <option value="4">4 Guests</option>
                    <option value="5">5 Guests</option>
                </select>
            </div>
            <button type="submit" class="btn btn-accent book-btn">Book Now</button>
        </form>

    <?php else: ?>
        <div class="unavailable-message" style="text-align: center; padding: 2rem; background: #f8d7da; border-radius: 8px;">
            <p style="color: #721c24; font-weight: bold;">Sorry, this property is currently unavailable for booking.</p>
        </div>
    <?php endif; ?>

</div>

        <div class="display-section">
            <h2>What this place offers</h2>
            <div class="display-list">
                <?php 
                $amenities_array = explode(', ', $property['amenities']);
                foreach ($amenities_array as $amenity): 
                ?>
                    <div class="display-item">
                        <i class="fas fa-check-circle" style="color: var(--primary-color);"></i> <?php echo htmlspecialchars($amenity); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</main>

<?php
include_once 'includes/footer.php';
?>
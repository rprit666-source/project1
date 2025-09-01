<?php
// search_results.php

include_once 'includes/header.php';

// URL se search term (location) lena
$search_location = $_GET['location'] ?? ''; // Agar kuch search nahi kiya to empty string
?>

<main class="page-main-content">
    <div class="container">
        <div class="page-title">
            <h1>Search Results for "<?php echo htmlspecialchars($search_location); ?>"</h1>
            <p>Showing properties available in your desired location.</p>
        </div>

        <div class="property-grid">
            <?php
            // Database se properties nikalne ki query
            $sql = "SELECT p.*, 
                           (SELECT image_path FROM property_images WHERE property_id = p.id ORDER BY id ASC LIMIT 1) as image 
                    FROM properties p 
                    WHERE p.status = 'approved'";
            
            // Agar user ne koi location daali hai, to query mein condition add karna
            if (!empty($search_location)) {
                // LIKE operator se hum location mein kahin bhi match dhoondh sakte hain
                $safe_location = mysqli_real_escape_string($conn, $search_location);
                $sql .= " AND p.location LIKE '%$safe_location%'";
            }

            $sql .= " ORDER BY p.created_at DESC";
            
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
            ?>
                    <div class="property-card">
                        <div class="property-image">
                            <img src="assets/images/<?php echo htmlspecialchars($row['image'] ?? 'default.jpg'); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" />
                            <div class="property-tag"><?php echo htmlspecialchars($row['property_type']); ?></div>
                        </div>
                        <div class="property-details">
                            <h4><?php echo htmlspecialchars($row['title']); ?></h4>
                            <p><?php echo htmlspecialchars(substr($row['description'], 0, 50)); ?>...</p>
                            <div class="property-price">
                                <span><strong>₹<?php echo number_format($row['price']); ?></strong>/night</span>
                                <a href="property_details.php?id=<?php echo $row['id']; ?>" class="btn-view">View -></a>
                            </div>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo "<p>Sorry, no properties found for '<strong>" . htmlspecialchars($search_location) . "</strong>'.</p>";
            }
            ?>
        </div>
    </div>
</main>

<?php
include_once 'includes/footer.php';
?>
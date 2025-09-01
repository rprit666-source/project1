<?php
// properties.php (Corrected)

// This line now correctly includes the header file
include_once 'includes/header.php';

// Get the category name from the URL
$category_name = $_GET['category'] ?? 'All';
?>

<main class="page-main-content">
    <div class="container">
        <div class="page-title">
            <h1><?php echo htmlspecialchars($category_name); ?> Properties</h1>
            <p>Browse our curated collection of <?php echo strtolower(htmlspecialchars($category_name)); ?> properties.</p>
        </div>

        <div class="property-grid">
            <?php
            // SQL query to fetch properties
            $sql = "SELECT p.*, 
                           (SELECT image_path FROM property_images WHERE property_id = p.id ORDER BY id ASC LIMIT 1) as image 
                    FROM properties p 
                    WHERE p.status = 'approved'";
            
            // Add category filter to the query if a category is selected
            if ($category_name != 'All') {
                // The variable $conn is now correctly used here
                $sql .= " AND p.property_type = '" . mysqli_real_escape_string($conn, $category_name) . "'";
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
                echo "<p>No properties found in this category.</p>";
            }
            ?>
        </div>
    </div>
</main>

<?php
include_once 'includes/footer.php';
?>
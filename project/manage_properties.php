<?php
// manage_properties.php (FINAL - Buttons ka Logic Add Kiya Gaya Hai)

include_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

// --- PROPERTY ACTIONS KA LOGIC ---
if (isset($_GET['action']) && isset($_GET['id'])) {
    $property_id = $_GET['id'];
    $action = $_GET['action'];

    // Availability Change ka logic
    if ($action == 'toggle_availability') {
        // Security check
        $sql_check = "SELECT availability FROM properties WHERE id = '$property_id' AND user_id = '$user_id'";
        $result_check = mysqli_query($conn, $sql_check);
        if($property = mysqli_fetch_assoc($result_check)){
            $new_availability = ($property['availability'] == 'available') ? 'unavailable' : 'available';
            $sql_update = "UPDATE properties SET availability = '$new_availability' WHERE id = '$property_id'";
            mysqli_query($conn, $sql_update);
            echo "<script>alert('Availability updated!'); window.location.href='manage_properties.php';</script>";
            exit();
        }
    }
    
    // Delete ka logic
    if ($action == 'delete') {
        // Security Check
        $check_sql = "SELECT * FROM properties WHERE id = '$property_id' AND user_id = '$user_id'";
        if(mysqli_num_rows(mysqli_query($conn, $check_sql)) > 0) {
            // 1. Pehle images delete karna
            $img_sql = "SELECT image_path FROM property_images WHERE property_id = '$property_id'";
            $img_result = mysqli_query($conn, $img_sql);
            while($row = mysqli_fetch_assoc($img_result)){
                if(file_exists('assets/images/' . $row['image_path'])){
                    unlink('assets/images/' . $row['image_path']);
                }
            }
            // 2. Phir property delete karna (database apne aap baaki records delete kar dega)
            mysqli_query($conn, "DELETE FROM properties WHERE id = '$property_id'");
            echo "<script>alert('Property deleted successfully!'); window.location.href='manage_properties.php';</script>";
            exit();
        }
    }
}
?>

<div class="container" style="padding: 3rem 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
        <h1 style="font-family: var(--font-heading);">Manage My Properties</h1>
        <a href="add_property.php" class="btn btn-accent">Add New Property +</a>
    </div>

    <table style="width: 100%; border-collapse: separate; border-spacing: 0 10px;">
        <thead>
            <tr style="background-color: #f7f9f9;">
                <th style="padding: 1rem; text-align: left;">Property Title</th>
                <th style="padding: 1rem; text-align: left;">Admin Status</th>
                <th style="padding: 1rem; text-align: left;">Your Status</th>
                <th style="padding: 1rem; text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql_properties = "SELECT id, title, status, availability FROM properties WHERE user_id = '$user_id' ORDER BY created_at DESC";
            $result_properties = mysqli_query($conn, $sql_properties);
            if (mysqli_num_rows($result_properties) > 0) {
                while ($row = mysqli_fetch_assoc($result_properties)) {
            ?>
                    <tr style="background: #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border-radius: 8px;">
                        <td style="padding: 1rem;"><?php echo htmlspecialchars($row['title']); ?></td>
                        <td style="padding: 1rem;"><?php echo ucfirst($row['status']); ?></td>
                        <td style="padding: 1rem; font-weight: bold;">
                            <?php if($row['availability'] == 'available'): ?>
                                <span style="color: #28a745;">Available</span>
                            <?php else: ?>
                                <span style="color: #dc3545;">Unavailable</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 1rem; text-align: right;">
                            <a href="edit_property.php?id=<?php echo $row['id']; ?>" class="btn btn-primary" style="padding: 5px 10px; font-size: 0.9rem; text-decoration: none;">Edit</a>
                            <a href="manage_properties.php?action=delete&id=<?php echo $row['id']; ?>" class="btn btn-accent" style="padding: 5px 10px; font-size: 0.9rem; text-decoration: none;" onclick="return confirm('Are you sure?')">Delete</a>
                            <a href="manage_properties.php?action=toggle_availability&id=<?php echo $row['id']; ?>" class="btn" style="padding: 5px 10px; font-size: 0.9rem; background: #ddd; color: #333; text-decoration: none;">Change</a>
                        </td>
                    </tr>
            <?php } } else { echo "<tr><td colspan='4' style='text-align: center; padding: 2rem;'>You haven't listed any properties yet.</td></tr>"; } ?>
        </tbody>
    </table>
</div>

<?php
include_once 'includes/footer.php';
?>
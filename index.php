<?php 
require_once 'config.php';
include 'includes/header.php'; 

// Fetch live marketplace metrics for the homepage
$service_count_res = $conn->query("SELECT COUNT(*) AS total FROM Services");
$total_services = ($service_count_res) ? $service_count_res->fetch_assoc()['total'] : 0;

$provider_count_res = $conn->query("SELECT COUNT(*) AS total FROM Users WHERE role = 'provider'");
$total_providers = ($provider_count_res) ? $provider_count_res->fetch_assoc()['total'] : 0;

$category_count_res = $conn->query("SELECT COUNT(*) AS total FROM Categories");
$total_categories = ($category_count_res) ? $category_count_res->fetch_assoc()['total'] : 0;
?>

<!-- Hero Section -->
<div class="hero-banner">
    <h1>CampusTrade Service Marketplace</h1>
    <p>Connecting students with trusted on-campus providers for academic tutoring, laptop repairs, graphic design, laundry, and daily errands.</p>
    <div class="hero-buttons">
        <a href="services.php" class="btn-primary">Browse All Services</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php" class="btn-secondary">Go to Dashboard</a>
        <?php else: ?>
            <a href="register.php" class="btn-secondary">Offer a Service</a>
        <?php endif; ?>
    </div>
</div>

<!-- Live Marketplace Metrics -->
<div class="stats-grid">
    <div class="stat-card">
        <h3><?php echo $total_services; ?></h3>
        <p>Active Services</p>
    </div>
    <div class="stat-card">
        <h3><?php echo $total_providers; ?></h3>
        <p>Student Providers</p>
    </div>
    <div class="stat-card">
        <h3><?php echo $total_categories; ?></h3>
        <p>Service Categories</p>
    </div>
</div>

<!-- Browse by Category Pills -->
<h3>Browse by Category</h3>
<div style="display: flex; flex-wrap: wrap; gap: 10px; margin: 15px 0 30px 0;">
    <?php
    $cat_sql = "SELECT * FROM Categories ORDER BY category_name ASC";
    $cat_res = $conn->query($cat_sql);
    if ($cat_res && $cat_res->num_rows > 0) {
        while ($cat = $cat_res->fetch_assoc()) {
            echo "<a href='services.php?category=" . $cat['id'] . "' style='padding: 8px 16px; background: #e7f1ff; color: #0056b3; text-decoration: none; border-radius: 20px; font-weight: 600; font-size: 14px;'>" . htmlspecialchars($cat['category_name']) . "</a>";
        }
    }
    ?>
</div>

<!-- Latest Featured Services -->
<h3>Recently Listed Services</h3>
<div style="display: flex; flex-wrap: wrap; gap: 20px; margin-top: 15px;">
    <?php
    $latest_sql = "SELECT Services.*, Users.name AS provider_name, Categories.category_name 
                   FROM Services 
                   JOIN Users ON Services.provider_id = Users.id 
                   JOIN Categories ON Services.category_id = Categories.id 
                   ORDER BY Services.created_at DESC LIMIT 3";
    $latest_res = $conn->query($latest_sql);

    if ($latest_res && $latest_res->num_rows > 0) {
        while ($row = $latest_res->fetch_assoc()) {
            echo "<div style='background: #fff; border: 1px solid #e2e6ea; border-radius: 8px; padding: 20px; flex: 1; min-width: 260px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);'>";
            echo "<span style='font-size: 12px; font-weight: bold; color: #0056b3; background: #e7f1ff; padding: 3px 8px; border-radius: 4px;'>" . htmlspecialchars($row['category_name']) . "</span>";
            echo "<h4 style='margin: 10px 0 6px 0; font-size: 18px;'>" . htmlspecialchars($row['title']) . "</h4>";
            echo "<p style='font-size: 14px; color: #666; margin-bottom: 8px;'>By " . htmlspecialchars($row['provider_name']) . "</p>";
            echo "<p style='font-weight: bold; color: #28a745; font-size: 16px;'>Ksh " . number_format((float)$row['price'], 2) . "</p>";
            echo "<a href='services.php' style='display: inline-block; margin-top: 10px; font-size: 14px; color: #0056b3; text-decoration: none; font-weight: 600;'>View Details &rarr;</a>";
            echo "</div>";
        }
    } else {
        echo "<p style='color: #666;'>No services listed yet. Register as a provider to post the first service!</p>";
    }
    ?>
</div>

<?php include 'includes/footer.php'; ?>
<?php
require_once 'config.php';
include 'includes/header.php';

// Capture search and category filter inputs safely
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Build dynamic SQL query using prepared statements for security
$sql = "SELECT Services.*, Users.name AS provider_name, Users.email AS provider_email, Categories.category_name 
        FROM Services 
        JOIN Users ON Services.provider_id = Users.id 
        JOIN Categories ON Services.category_id = Categories.id 
        WHERE 1=1";

$params = [];
$types = "";

if ($search !== '') {
    $sql .= " AND (Services.title LIKE ? OR Services.description LIKE ?)";
    $search_param = "%" . $search . "%";
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "ss";
}

if ($category_filter > 0) {
    $sql .= " AND Services.category_id = ?";
    $params[] = $category_filter;
    $types .= "i";
}

$sql .= " ORDER BY Services.created_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>Available Campus Services</h2>
<p style="color: #555; margin-bottom: 15px;">Search by keyword or filter by service category below.</p>

<!-- Search and Category Filter Form -->
<form method="GET" action="services.php" style="display: flex; flex-wrap: wrap; gap: 10px; background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 25px; border: 1px solid #ddd;">
    <input type="text" name="search" placeholder="Search services (e.g., laptop, laundry, math)..." value="<?php echo htmlspecialchars($search); ?>" style="flex: 2; min-width: 200px; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
    
    <select name="category" style="flex: 1; min-width: 160px; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
        <option value="0">All Categories</option>
        <?php
        $cat_sql = "SELECT * FROM Categories ORDER BY category_name ASC";
        $cat_result = $conn->query($cat_sql);
        while ($cat = $cat_result->fetch_assoc()) {
            $selected = ($cat['id'] == $category_filter) ? "selected" : "";
            echo "<option value='" . $cat['id'] . "' $selected>" . htmlspecialchars($cat['category_name']) . "</option>";
        }
        ?>
    </select>
    
    <button type="submit" style="padding: 10px 18px; background: #0056b3; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">Filter</button>
    
    <?php if ($search !== '' || $category_filter > 0): ?>
        <a href="services.php" style="padding: 10px 15px; background: #6c757d; color: white; text-decoration: none; border-radius: 5px; display: inline-flex; align-items: center;">Reset</a>
    <?php endif; ?>
</form>

<!-- Services Grid -->
<div style="display: flex; flex-wrap: wrap; gap: 20px;">
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $title_js = htmlspecialchars($row['title'], ENT_QUOTES);
            $provider_js = htmlspecialchars($row['provider_name'], ENT_QUOTES);
            $email_js = htmlspecialchars($row['provider_email'], ENT_QUOTES);
            $price_js = number_format((float)$row['price'], 2);

            echo "<div style='background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); border: 1px solid #eee; width: 100%; max-width: 350px; display: flex; flex-direction: column; justify-content: space-between;'>";
            echo "<div>";
            echo "<span style='display: inline-block; background: #e7f1ff; color: #0056b3; font-size: 12px; font-weight: bold; padding: 4px 8px; border-radius: 4px; margin-bottom: 10px;'>" . htmlspecialchars($row['category_name']) . "</span>";
            echo "<h3 style='color: #222; margin-bottom: 8px;'>" . htmlspecialchars($row['title']) . "</h3>";
            echo "<p style='font-size: 14px; color: #555; margin-bottom: 10px;'><strong>Provider:</strong> " . htmlspecialchars($row['provider_name']) . "</p>";
            echo "<p style='margin: 10px 0; color: #333; line-height: 1.5;'>" . htmlspecialchars($row['description']) . "</p>";
            echo "</div>";
            
            echo "<div>";
            echo "<p style='font-size: 18px; font-weight: bold; color: #28a745; margin-top: 10px;'>Ksh " . $price_js . "</p>";
            
            if (isset($_SESSION['user_id'])) {
                echo "<button type='button' onclick=\"openContactModal('$title_js', '$provider_js', '$email_js', '$price_js')\" style='margin-top: 12px; width: 100%; padding: 10px; background: #0056b3; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;'>Contact Provider</button>";
            } else {
                echo "<p style='margin-top: 12px; font-size: 13px; color: #666; background: #f8f9fa; padding: 8px; border-radius: 4px; text-align: center;'><em><a href='login.php' style='color: #0056b3;'>Log in</a> to contact provider.</em></p>";
            }
            echo "</div>";
            echo "</div>";
        }
    } else {
        echo "<p style='color: #666;'>No services matched your search criteria. Try resetting the filter.</p>";
    }
    $stmt->close();
    ?>
</div>

<!-- Contact Provider Modal -->
<div id="contactModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center;">
    <div style="background: white; padding: 25px; border-radius: 8px; width: 90%; max-width: 420px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); position: relative;">
        <h3 style="color: #0056b3; margin-bottom: 10px;" id="modalServiceTitle">Service Title</h3>
        <p style="margin-bottom: 8px;"><strong>Provider:</strong> <span id="modalProviderName"></span></p>
        <p style="margin-bottom: 8px;"><strong>Price:</strong> Ksh <span id="modalServicePrice"></span></p>
        <p style="margin-bottom: 15px;"><strong>Email:</strong> <span id="modalProviderEmail" style="color: #0056b3; font-weight: bold;"></span></p>
        
        <div style="display: flex; gap: 10px; justify-content: flex-end;">
            <a id="modalMailtoLink" href="#" style="padding: 9px 15px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; font-size: 14px;">Send Email</a>
            <button type="button" onclick="closeContactModal()" style="padding: 9px 15px; background: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px;">Close</button>
        </div>
    </div>
</div>

<script>
function openContactModal(title, provider, email, price) {
    document.getElementById('modalServiceTitle').innerText = title;
    document.getElementById('modalProviderName').innerText = provider;
    document.getElementById('modalProviderEmail').innerText = email;
    document.getElementById('modalServicePrice').innerText = price;
    document.getElementById('modalMailtoLink').href = "mailto:" + email + "?subject=CampusTrade Inquiry: " + encodeURIComponent(title);
    document.getElementById('contactModal').style.display = 'flex';
}

function closeContactModal() {
    document.getElementById('contactModal').style.display = 'none';
}

// Close modal if user clicks outside the box
window.onclick = function(event) {
    let modal = document.getElementById('contactModal');
    if (event.target === modal) {
        closeContactModal();
    }
}
</script>

<?php include 'includes/footer.php'; ?>
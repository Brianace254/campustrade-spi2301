<?php
require_once 'config.php';
include 'includes/header.php';

// Only allow providers to access this page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'provider') {
    echo "<script>window.location.href='index.php';</script>";
    exit();
}

$error = '';
$success = '';
$service_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$provider_id = $_SESSION['user_id'];

// Fetch existing service data securely
$sql = "SELECT * FROM Services WHERE id = $service_id AND provider_id = $provider_id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "<p style='color:red; margin-top: 20px;'>Service not found or you do not have permission to edit it.</p>";
    include 'includes/footer.php';
    exit();
}

$service = $result->fetch_assoc();

// Process the form submission to update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string($_POST['title']);
    $category_id = (int)$_POST['category_id'];
    $description = $conn->real_escape_string($_POST['description']);
    $price = (float)$_POST['price'];
    
    // Server-side validation
    if (empty($title) || empty($description) || empty($price)) {
        $error = "All fields are required.";
    } else {
        $update_sql = "UPDATE Services SET title='$title', category_id=$category_id, description='$description', price=$price WHERE id=$service_id AND provider_id=$provider_id";
        
        if ($conn->query($update_sql) === TRUE) {
            $success = "Service updated successfully! <a href='dashboard.php'>Go back to Dashboard</a>";
            // Update local variables to reflect immediately in the HTML form below
            $service['title'] = $title;
            $service['category_id'] = $category_id;
            $service['description'] = $description;
            $service['price'] = $price;
        } else {
            $error = "Error updating service: " . $conn->error;
        }
    }
}
?>

<h2>Edit Service</h2>
<?php 
if ($error) echo "<p style='color:red;'>$error</p>"; 
if ($success) echo "<p style='color:green;'>$success</p>"; 
?>

<form method="POST" action="">
    <label>Service Title:</label><br>
    <input type="text" name="title" value="<?php echo htmlspecialchars($service['title']); ?>" required><br><br>
    
    <label>Category:</label><br>
    <select name="category_id" required>
        <?php
        $cat_sql = "SELECT * FROM Categories";
        $cat_result = $conn->query($cat_sql);
        while($cat = $cat_result->fetch_assoc()) {
            $selected = ($cat['id'] == $service['category_id']) ? "selected" : "";
            echo "<option value='" . $cat['id'] . "' $selected>" . $cat['category_name'] . "</option>";
        }
        ?>
    </select><br><br>
    
    <label>Description:</label><br>
    <textarea name="description" rows="4" style="width: 100%; max-width: 400px;" required><?php echo htmlspecialchars($service['description']); ?></textarea><br><br>
    
    <label>Price (Ksh):</label><br>
    <input type="number" name="price" step="0.01" value="<?php echo htmlspecialchars($service['price']); ?>" required><br><br>
    
    <button type="submit" style="padding: 10px 15px; background: #0056b3; color: white; border: none; cursor: pointer; border-radius: 5px;">Update Service</button>
</form>

<?php include 'includes/footer.php'; ?>
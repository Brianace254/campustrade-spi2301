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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string($_POST['title']);
    $category_id = (int)$_POST['category_id'];
    $description = $conn->real_escape_string($_POST['description']);
    $price = (float)$_POST['price'];
    $provider_id = $_SESSION['user_id'];
    
    // Server-side validation
    if (empty($title) || empty($description) || empty($price)) {
        $error = "All fields are required.";
    } else {
        $sql = "INSERT INTO Services (provider_id, category_id, title, description, price) 
                VALUES ($provider_id, $category_id, '$title', '$description', $price)";
        
        if ($conn->query($sql) === TRUE) {
            $success = "Service added successfully! <a href='dashboard.php'>Go back to Dashboard</a>";
        } else {
            $error = "Error adding service: " . $conn->error;
        }
    }
}
?>

<h2>Add a New Service</h2>
<?php 
if ($error) echo "<p style='color:red;'>$error</p>"; 
if ($success) echo "<p style='color:green;'>$success</p>"; 
?>

<form method="POST" action="">
    <label>Service Title:</label><br>
    <input type="text" name="title" required><br><br>
    
    <label>Category:</label><br>
    <select name="category_id" required>
        <option value="">Select a Category</option>
        <?php
        $cat_sql = "SELECT * FROM Categories";
        $cat_result = $conn->query($cat_sql);
        while($cat = $cat_result->fetch_assoc()) {
            echo "<option value='" . $cat['id'] . "'>" . $cat['category_name'] . "</option>";
        }
        ?>
    </select><br><br>
    
    <label>Description:</label><br>
    <textarea name="description" rows="4" style="width: 100%; max-width: 400px;" required></textarea><br><br>
    
    <label>Price (Ksh):</label><br>
    <input type="number" name="price" step="0.01" required><br><br>
    
    <button type="submit" style="padding: 10px 15px; background: #28a745; color: white; border: none; cursor: pointer;">Add Service</button>
</form>

<?php include 'includes/footer.php'; ?>
<?php
require_once 'config.php';
include 'includes/header.php';

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Custom PHP Function (Requirement: Implement functions)
function formatCurrency($amount) {
    return "Ksh " . number_format((float)$amount, 2);
}

// PHP Multidimensional Associative Array (Requirement: Implement arrays & control structures)
$group_members = [
    [
        "name" => "Geoffrey Mwenda",
        "reg_no" => "CT100/G/22160/24",
        "role" => "Lead Developer & Frontend Designer"
    ],
    [
        "name" => "Lawrence Kibet",
        "reg_no" => "CT100/G/21767/24",
        "role" => "Backend, Database & Testing Lead"
    ]
];
?>

<h2>Welcome to your Dashboard, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>

<!-- Session & Cookie Status Box (Proof for Lecturer Grading) -->
<div style="background: #eef6ff; border-left: 4px solid #0056b3; padding: 12px 15px; margin: 15px 0; border-radius: 4px; font-size: 14px;">
    <strong>Active Session Role:</strong> <?php echo ucfirst(htmlspecialchars($role)); ?> | 
    <strong>Saved Cookie Email:</strong> <?php echo isset($_COOKIE['user_email']) ? htmlspecialchars($_COOKIE['user_email']) : 'Not set yet'; ?> | 
    <strong>Last Login Cookie:</strong> <?php echo isset($_COOKIE['last_visit']) ? htmlspecialchars($_COOKIE['last_visit']) : 'First visit'; ?>
</div>

<?php if ($role == 'provider'): ?>
    <h3 style="margin-top: 20px;">Your Service Listings</h3>
    <br>
    <a href="add_service.php" style="padding: 10px 15px; background: #0056b3; color: white; text-decoration: none; border-radius: 5px;">+ Add New Service</a>
    <br><br>

    <table border="1" style="width: 100%; border-collapse: collapse; text-align: left; background: white;">
        <tr style="background: #e9ecef;">
            <th style="padding: 10px;">Service Title</th>
            <th style="padding: 10px;">Price</th>
            <th style="padding: 10px;">Actions</th>
        </tr>
        <?php
        $sql = "SELECT * FROM Services WHERE provider_id = $user_id";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td style='padding: 10px;'>" . htmlspecialchars($row['title']) . "</td>";
                echo "<td style='padding: 10px;'>" . formatCurrency($row['price']) . "</td>";
                echo "<td style='padding: 10px;'>
                        <a href='edit_service.php?id=" . $row['id'] . "'>Edit</a> | 
                        <a href='delete_service.php?id=" . $row['id'] . "' onclick='return confirm(\"Are you sure you want to delete this service?\")' style='color: red;'>Delete</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='3' style='padding: 10px; text-align: center;'>You have not added any services yet.</td></tr>";
        }
        ?>
    </table>

<?php else: ?>
    <p style="margin: 15px 0;">You are logged in as a consumer. <a href="services.php">Click here to browse available services.</a></p>
<?php endif; ?>

<hr style="margin: 30px 0; border: 0; border-top: 1px solid #ddd;">

<!-- Project Group Members Section -->
<h3>Project Development Team (SPI 2301)</h3>
<p style="font-size: 14px; color: #555; margin-bottom: 10px;">Active group members responsible for CampusTrade:</p>
<table border="1" style="width: 100%; border-collapse: collapse; text-align: left; background: white;">
    <tr style="background: #0056b3; color: white;">
        <th style="padding: 10px;">#</th>
        <th style="padding: 10px;">Student Name</th>
        <th style="padding: 10px;">Registration Number</th>
        <th style="padding: 10px;">Assigned Role</th>
    </tr>
    <?php 
    $count = 1;
    foreach ($group_members as $member): 
    ?>
        <tr>
            <td style="padding: 10px;"><?php echo $count++; ?></td>
            <td style="padding: 10px;"><?php echo htmlspecialchars($member['name']); ?></td>
            <td style="padding: 10px;"><?php echo htmlspecialchars($member['reg_no']); ?></td>
            <td style="padding: 10px;"><?php echo htmlspecialchars($member['role']); ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include 'includes/footer.php'; ?>
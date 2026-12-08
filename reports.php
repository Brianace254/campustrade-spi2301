<?php
require_once 'config.php';
include 'includes/header.php';
?>

<h2>System Admin Reports</h2>
<p style="margin-bottom: 20px;">Automated system summaries and statistics.</p>

<!-- Report 1: User Registration Summary -->
<div style="background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
    <h3 style="margin-bottom: 15px; color: #333;">Report 1: User Role Distribution</h3>
    <table border="1" style="width: 100%; border-collapse: collapse; text-align: left;">
        <tr style="background: #e9ecef;">
            <th style="padding: 10px;">User Role</th>
            <th style="padding: 10px;">Total Registered</th>
        </tr>
        <?php
        $report1_sql = "SELECT role, COUNT(*) as total FROM Users GROUP BY role";
        $report1_result = $conn->query($report1_sql);
        while($row = $report1_result->fetch_assoc()) {
            echo "<tr>";
            echo "<td style='padding: 10px; text-transform: capitalize;'>" . htmlspecialchars($row['role']) . "</td>";
            echo "<td style='padding: 10px;'>" . htmlspecialchars($row['total']) . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</div>

<!-- Report 2: Services by Category -->
<div style="background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
    <h3 style="margin-bottom: 15px; color: #333;">Report 2: Services per Category</h3>
    <table border="1" style="width: 100%; border-collapse: collapse; text-align: left;">
        <tr style="background: #e9ecef;">
            <th style="padding: 10px;">Category Name</th>
            <th style="padding: 10px;">Total Active Services</th>
        </tr>
        <?php
        $report2_sql = "SELECT Categories.category_name, COUNT(Services.id) as service_count 
                        FROM Categories 
                        LEFT JOIN Services ON Categories.id = Services.category_id 
                        GROUP BY Categories.id";
        $report2_result = $conn->query($report2_sql);
        while($row = $report2_result->fetch_assoc()) {
            echo "<tr>";
            echo "<td style='padding: 10px;'>" . htmlspecialchars($row['category_name']) . "</td>";
            echo "<td style='padding: 10px;'>" . htmlspecialchars($row['service_count']) . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</div>

<!-- Report 3: Highest Priced Services -->
<div style="background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
    <h3 style="margin-bottom: 15px; color: #333;">Report 3: Highest Priced Services</h3>
    <table border="1" style="width: 100%; border-collapse: collapse; text-align: left;">
        <tr style="background: #e9ecef;">
            <th style="padding: 10px;">Service Title</th>
            <th style="padding: 10px;">Provider Name</th>
            <th style="padding: 10px;">Price (Ksh)</th>
        </tr>
        <?php
        $report3_sql = "SELECT Services.title, Services.price, Users.name 
                        FROM Services 
                        JOIN Users ON Services.provider_id = Users.id 
                        ORDER BY Services.price DESC LIMIT 5";
        $report3_result = $conn->query($report3_sql);
        if ($report3_result->num_rows > 0) {
            while($row = $report3_result->fetch_assoc()) {
                echo "<tr>";
                echo "<td style='padding: 10px;'>" . htmlspecialchars($row['title']) . "</td>";
                echo "<td style='padding: 10px;'>" . htmlspecialchars($row['name']) . "</td>";
                echo "<td style='padding: 10px; font-weight: bold;'>Ksh " . htmlspecialchars($row['price']) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='3' style='padding: 10px; text-align: center;'>No services available yet.</td></tr>";
        }
        ?>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
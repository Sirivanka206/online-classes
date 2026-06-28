<?php
// Main Dashboard - Combine Announcements & Exams
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/database_config.php';

// Fetch recent announcements
$sql_announcements = "SELECT * FROM announcements WHERE status='active' ORDER BY posted_date DESC LIMIT 5";
$result_announcements = $conn->query($sql_announcements);

// Fetch upcoming exams
$sql_exams = "SELECT * FROM exams WHERE status='active' AND exam_date >= CURDATE() ORDER BY exam_date ASC LIMIT 5";
$result_exams = $conn->query($sql_exams);

// Count totals
$count_announcements = $conn->query("SELECT COUNT(*) as count FROM announcements WHERE status='active'")->fetch_assoc()['count'];
$count_exams = $conn->query("SELECT COUNT(*) as count FROM exams WHERE status='active'")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Online Notes System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header {
            background: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        .header h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 32px;
        }
        .header p {
            color: #666;
            font-size: 14px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
            border-top: 4px solid #667eea;
        }
        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: #667eea;
            margin: 10px 0;
        }
        .stat-label {
            color: #666;
            font-size: 14px;
        }
        .content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        .module-section {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .module-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            font-size: 18px;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .module-body {
            padding: 20px;
        }
        .item-list {
            list-style: none;
        }
        .item-list li {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
            transition: background 0.2s;
        }
        .item-list li:last-child {
            border-bottom: none;
        }
        .item-list li:hover {
            background: #f9f9f9;
            padding-left: 10px;
        }
        .item-title {
            color: #333;
            font-weight: bold;
            display: block;
            margin-bottom: 4px;
        }
        .item-meta {
            color: #999;
            font-size: 12px;
            display: block;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: bold;
            margin-top: 4px;
        }
        .badge-category {
            background-color: #bbdefb;
            color: #1565c0;
        }
        .badge-type {
            background-color: #fff9c4;
            color: #f57f17;
        }
        .empty-message {
            text-align: center;
            color: #999;
            padding: 30px 20px;
        }
        .btn-group {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 20px;
        }
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(102, 126, 234, 0.4);
        }
        .btn-secondary {
            background: #667eea;
        }
        .view-all {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
        }
        .view-all:hover {
            text-decoration: underline;
        }
        @media (max-width: 768px) {
            .stats, .content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>🎓 Online Notes & Class Information System</h1>
            <p>Complete Dashboard for Announcements & Exam Management</p>
        </div>

        <!-- Statistics -->
        <div class="stats">
            <div class="stat-card">
                <div class="stat-label">📢 Total Announcements</div>
                <div class="stat-number"><?php echo $count_announcements; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">📝 Upcoming Exams</div>
                <div class="stat-number"><?php echo $count_exams; ?></div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="content">
            <!-- Announcements Section -->
            <div class="module-section">
                <div class="module-header">
                    📢 Recent Announcements
                    <span>
                        <a href="announcements.php" class="view-all">View All →</a>
                    </span>
                </div>
                <div class="module-body">
                    <?php
                    if ($result_announcements->num_rows > 0) {
                        echo "<ul class='item-list'>";
                        while($row = $result_announcements->fetch_assoc()) {
                            echo "
                            <li>
                                <span class='item-title'>" . htmlspecialchars(substr($row["title"], 0, 50)) . "...</span>
                                <span class='item-meta'>Posted by: " . htmlspecialchars($row["posted_by"]) . " | " . date('d-m-Y', strtotime($row["posted_date"])) . "</span>
                                <span class='badge badge-category'>" . htmlspecialchars($row["category"]) . "</span>
                            </li>
                            ";
                        }
                        echo "</ul>";
                    } else {
                        echo "<div class='empty-message'>No announcements yet</div>";
                    }
                    ?>
                </div>
            </div>

            <!-- Exams Section -->
            <div class="module-section">
                <div class="module-header">
                    📝 Upcoming Exams
                    <span>
                        <a href="exams.php" class="view-all">View All →</a>
                    </span>
                </div>
                <div class="module-body">
                    <?php
                    if ($result_exams->num_rows > 0) {
                        echo "<ul class='item-list'>";
                        while($row = $result_exams->fetch_assoc()) {
                            $exam_date = date('d-m-Y', strtotime($row["exam_date"]));
                            echo "
                            <li>
                                <span class='item-title'>" . htmlspecialchars(substr($row["exam_name"], 0, 45)) . "...</span>
                                <span class='item-meta'>Date: " . $exam_date . " | Subject: " . htmlspecialchars($row["subject"]) . "</span>
                                <span class='badge badge-type'>" . htmlspecialchars($row["exam_type"]) . "</span>
                            </li>
                            ";
                        }
                        echo "</ul>";
                    } else {
                        echo "<div class='empty-message'>No upcoming exams</div>";
                    }
                    ?>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div style="text-align: center; margin: 40px 0;">
            <div class="btn-group">
                <a href="announcements.php" class="btn">📢 Manage Announcements</a>
                <a href="exams.php" class="btn">📝 Manage Exams</a>
                <a href="php_dashboard.php" class="btn btn-secondary">✅ Test Dashboard</a>
            </div>
        </div>

        <!-- Footer Info -->
        <div style="text-align: center; color: white; margin-top: 50px; font-size: 13px;">
            <p>✨ Online Notes Sharing & Class Information System | Version 1.0</p>
            <p>Developed for Yeshwitha & Vaishnavi 💚</p>
        </div>
    </div>
</body>
</html>

<?php
$conn->close();
?>

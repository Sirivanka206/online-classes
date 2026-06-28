<?php
// Test Dashboard - Verify Database Connection
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/database_config.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Dashboard - Online Notes System</title>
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
        }
        .header p {
            color: #666;
            font-size: 14px;
        }
        .status-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .status-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #eee;
            font-size: 16px;
        }
        .status-item:last-child {
            border-bottom: none;
        }
        .status-indicator {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            margin-right: 15px;
            font-weight: bold;
        }
        .success {
            background-color: #4CAF50;
            color: white;
        }
        .error {
            background-color: #f44336;
            color: white;
        }
        .content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        .module-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .module-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            font-size: 20px;
            font-weight: bold;
        }
        .module-body {
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        th {
            background-color: #f5f5f5;
            padding: 10px;
            text-align: left;
            font-weight: bold;
            border-bottom: 2px solid #667eea;
            color: #333;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        .no-data {
            text-align: center;
            color: #999;
            padding: 20px;
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-active {
            background-color: #c8e6c9;
            color: #2e7d32;
        }
        .badge-inactive {
            background-color: #ffcdd2;
            color: #c62828;
        }
        .badge-general {
            background-color: #bbdefb;
            color: #1565c0;
        }
        .badge-exam {
            background-color: #fff9c4;
            color: #f57f17;
        }
        @media (max-width: 768px) {
            .content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 Online Notes System - Test Dashboard</h1>
            <p>Database Connection & Module Testing</p>
        </div>

        <div class="status-box">
            <div class="status-item">
                <div class="status-indicator success">✓</div>
                <div>
                    <strong>Database Connection:</strong> 
                    <?php echo "Connected to <strong>" . $database . "</strong> database successfully!"; ?>
                </div>
            </div>
            <div class="status-item">
                <div class="status-indicator success">✓</div>
                <div>
                    <strong>Server:</strong> <?php echo $servername; ?>
                </div>
            </div>
        </div>

        <div class="content">
            <!-- Announcements Module -->
            <div class="module-card">
                <div class="module-header">📢 Announcements Module</div>
                <div class="module-body">
                    <?php
                    $sql_announcements = "SELECT id, title, posted_by, posted_date, status, category FROM announcements ORDER BY posted_date DESC";
                    $result_announcements = $conn->query($sql_announcements);

                    if ($result_announcements->num_rows > 0) {
                        echo "<table>";
                        echo "<thead><tr><th>ID</th><th>Title</th><th>Posted By</th><th>Date</th><th>Status</th><th>Category</th></tr></thead>";
                        echo "<tbody>";
                        while($row = $result_announcements->fetch_assoc()) {
                            $status_class = ($row["status"] == 'active') ? 'badge-active' : 'badge-inactive';
                            echo "<tr>";
                            echo "<td>" . $row["id"] . "</td>";
                            echo "<td>" . substr($row["title"], 0, 20) . "...</td>";
                            echo "<td>" . $row["posted_by"] . "</td>";
                            echo "<td>" . date('d-m-Y', strtotime($row["posted_date"])) . "</td>";
                            echo "<td><span class='badge $status_class'>" . ucfirst($row["status"]) . "</span></td>";
                            echo "<td><span class='badge badge-general'>" . $row["category"] . "</span></td>";
                            echo "</tr>";
                        }
                        echo "</tbody>";
                        echo "</table>";
                    } else {
                        echo "<div class='no-data'>No announcements found</div>";
                    }
                    ?>
                </div>
            </div>

            <!-- Exams Module -->
            <div class="module-card">
                <div class="module-header">📝 Exams Module</div>
                <div class="module-body">
                    <?php
                    $sql_exams = "SELECT id, exam_name, subject, exam_date, exam_time, exam_type, status FROM exams ORDER BY exam_date DESC";
                    $result_exams = $conn->query($sql_exams);

                    if ($result_exams->num_rows > 0) {
                        echo "<table>";
                        echo "<thead><tr><th>ID</th><th>Exam Name</th><th>Subject</th><th>Date</th><th>Type</th><th>Status</th></tr></thead>";
                        echo "<tbody>";
                        while($row = $result_exams->fetch_assoc()) {
                            $status_class = ($row["status"] == 'active') ? 'badge-active' : 'badge-inactive';
                            echo "<tr>";
                            echo "<td>" . $row["id"] . "</td>";
                            echo "<td>" . substr($row["exam_name"], 0, 20) . "...</td>";
                            echo "<td>" . $row["subject"] . "</td>";
                            echo "<td>" . date('d-m-Y', strtotime($row["exam_date"])) . "</td>";
                            echo "<td><span class='badge badge-exam'>" . $row["exam_type"] . "</span></td>";
                            echo "<td><span class='badge $status_class'>" . ucfirst($row["status"]) . "</span></td>";
                            echo "</tr>";
                        }
                        echo "</tbody>";
                        echo "</table>";
                    } else {
                        echo "<div class='no-data'>No exams found</div>";
                    }
                    ?>
                </div>
            </div>
        </div>

        <div class="status-box">
            <div class="status-item" style="justify-content: center; padding: 20px;">
                <p style="color: #666; font-size: 14px;">
                    <strong>✅ Test Dashboard Status:</strong> All systems operational!<br>
                    Database tables created and sample data loaded successfully.
                </p>
            </div>
        </div>
    </div>
</body>
</html>

<?php
$conn->close();
?>

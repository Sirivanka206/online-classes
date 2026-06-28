<?php
// Announcements Module - Display All Announcements
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/database_config.php';

// Handle form submission for adding announcements
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_announcement'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $posted_by = $conn->real_escape_string($_POST['posted_by']);
    $category = $conn->real_escape_string($_POST['category']);

    $sql = "INSERT INTO announcements (title, description, posted_by, category) VALUES ('$title', '$description', '$posted_by', '$category')";
    
    if ($conn->query($sql) === TRUE) {
        $success_message = "Announcement added successfully!";
    } else {
        $error_message = "Error: " . $conn->error;
    }
}

// Fetch all announcements
$sql = "SELECT * FROM announcements ORDER BY posted_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements Module - Online Notes System</title>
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
            max-width: 1000px;
            margin: 0 auto;
        }
        .header {
            background: white;
            padding: 30px;
            border-radius: 10px 10px 0 0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
            border-bottom: 3px solid #667eea;
        }
        .header h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        .header p {
            color: #666;
            font-size: 14px;
        }
        .alert {
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
            font-weight: bold;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .form-section {
            background: white;
            padding: 30px;
            margin-bottom: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .form-section h2 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
        }
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(102, 126, 234, 0.4);
        }
        .announcements-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .announcements-section h2 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 20px;
        }
        .announcement-card {
            background: #f9f9f9;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 5px solid #667eea;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        .announcement-card:hover {
            background: #f0f0f0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .announcement-title {
            color: #333;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 8px;
        }
        .announcement-meta {
            color: #666;
            font-size: 12px;
            margin-bottom: 10px;
        }
        .announcement-description {
            color: #555;
            line-height: 1.6;
            margin-bottom: 10px;
        }
        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            margin-right: 8px;
        }
        .badge-active {
            background-color: #c8e6c9;
            color: #2e7d32;
        }
        .badge-inactive {
            background-color: #ffcdd2;
            color: #c62828;
        }
        .badge-category {
            background-color: #bbdefb;
            color: #1565c0;
        }
        .no-announcements {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        .no-announcements p {
            font-size: 16px;
        }
        .actions {
            margin-top: 10px;
        }
        .btn-small {
            background: #667eea;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            margin-right: 8px;
        }
        .btn-small:hover {
            background: #764ba2;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📢 Announcements Module</h1>
            <p>Manage and Display Class Announcements</p>
        </div>

        <?php if(isset($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if(isset($error_message)): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <!-- Add Announcement Form -->
        <div class="form-section">
            <h2>➕ Add New Announcement</h2>
            <form method="POST">
                <div class="form-group">
                    <label for="title">Announcement Title:</label>
                    <input type="text" id="title" name="title" required placeholder="Enter announcement title">
                </div>

                <div class="form-group">
                    <label for="description">Description:</label>
                    <textarea id="description" name="description" required placeholder="Enter detailed announcement description"></textarea>
                </div>

                <div class="form-group">
                    <label for="posted_by">Posted By:</label>
                    <input type="text" id="posted_by" name="posted_by" required placeholder="Your name or designation">
                </div>

                <div class="form-group">
                    <label for="category">Category:</label>
                    <select id="category" name="category" required>
                        <option value="General">General</option>
                        <option value="Academic">Academic</option>
                        <option value="Announcements">Announcements</option>
                        <option value="Events">Events</option>
                        <option value="Resources">Resources</option>
                        <option value="Important">Important</option>
                    </select>
                </div>

                <button type="submit" name="add_announcement" class="btn">📝 Add Announcement</button>
            </form>
        </div>

        <!-- Display Announcements -->
        <div class="announcements-section">
            <h2>📋 All Announcements</h2>
            
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $status_class = ($row["status"] == 'active') ? 'badge-active' : 'badge-inactive';
                    echo "
                    <div class='announcement-card'>
                        <div class='announcement-title'>" . htmlspecialchars($row["title"]) . "</div>
                        <div class='announcement-meta'>
                            <strong>Posted by:</strong> " . htmlspecialchars($row["posted_by"]) . " | 
                            <strong>Date:</strong> " . date('d-m-Y H:i', strtotime($row["posted_date"])) . "
                        </div>
                        <div class='announcement-description'>" . htmlspecialchars($row["description"]) . "</div>
                        <div>
                            <span class='badge badge-category'>" . htmlspecialchars($row["category"]) . "</span>
                            <span class='badge $status_class'>" . ucfirst($row["status"]) . "</span>
                        </div>
                        <div class='actions'>
                            <button class='btn-small' onclick=\"alert('Edit functionality - ID: " . $row["id"] . "')\">✏️ Edit</button>
                            <button class='btn-small' onclick=\"alert('Delete functionality - ID: " . $row["id"] . "')\">🗑️ Delete</button>
                        </div>
                    </div>
                    ";
                }
            } else {
                echo "<div class='no-announcements'><p>📭 No announcements found. Be the first to add one!</p></div>";
            }
            ?>
        </div>
    </div>
</body>
</html>

<?php
$conn->close();
?>

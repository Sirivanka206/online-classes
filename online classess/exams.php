<?php
// Exams Module - Display All Exams
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/database_config.php';

// Handle form submission for adding exams
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_exam'])) {
    $exam_name = $conn->real_escape_string($_POST['exam_name']);
    $exam_date = $conn->real_escape_string($_POST['exam_date']);
    $exam_time = $conn->real_escape_string($_POST['exam_time']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $duration_minutes = (int)$_POST['duration_minutes'];
    $exam_location = $conn->real_escape_string($_POST['exam_location']);
    $exam_type = $conn->real_escape_string($_POST['exam_type']);
    $instructions = $conn->real_escape_string($_POST['instructions']);
    $created_by = $conn->real_escape_string($_POST['created_by']);

    $sql = "INSERT INTO exams (exam_name, exam_date, exam_time, subject, duration_minutes, exam_location, exam_type, instructions, created_by) 
            VALUES ('$exam_name', '$exam_date', '$exam_time', '$subject', $duration_minutes, '$exam_location', '$exam_type', '$instructions', '$created_by')";
    
    if ($conn->query($sql) === TRUE) {
        $success_message = "Exam added successfully!";
    } else {
        $error_message = "Error: " . $conn->error;
    }
}

// Fetch all exams
$sql = "SELECT * FROM exams ORDER BY exam_date ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exams Module - Online Notes System</title>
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
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-row .form-group {
            margin-bottom: 0;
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
            min-height: 100px;
        }
        .form-group.full-width {
            grid-column: 1 / -1;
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
        .exams-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .exams-section h2 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 20px;
        }
        .exam-card {
            background: #f9f9f9;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 5px solid #f39c12;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        .exam-card:hover {
            background: #f0f0f0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .exam-title {
            color: #333;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 8px;
        }
        .exam-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 12px;
            font-size: 13px;
            color: #666;
        }
        .meta-item {
            display: flex;
            align-items: center;
        }
        .meta-item strong {
            margin-right: 5px;
        }
        .exam-instructions {
            background: white;
            padding: 12px;
            border-left: 3px solid #667eea;
            margin: 12px 0;
            font-size: 13px;
            color: #555;
            border-radius: 3px;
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
        .badge-exam-type {
            background-color: #fff9c4;
            color: #f57f17;
        }
        .no-exams {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        .no-exams p {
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
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            .exam-meta {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📝 Exams Module</h1>
            <p>Manage and Display Exam Schedule & Details</p>
        </div>

        <?php if(isset($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if(isset($error_message)): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <!-- Add Exam Form -->
        <div class="form-section">
            <h2>➕ Add New Exam</h2>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="exam_name">Exam Name:</label>
                        <input type="text" id="exam_name" name="exam_name" required placeholder="e.g., Mid Semester Exam - Java">
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject:</label>
                        <input type="text" id="subject" name="subject" required placeholder="e.g., Java Programming">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="exam_date">Exam Date:</label>
                        <input type="date" id="exam_date" name="exam_date" required>
                    </div>

                    <div class="form-group">
                        <label for="exam_time">Exam Time:</label>
                        <input type="time" id="exam_time" name="exam_time" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="duration_minutes">Duration (Minutes):</label>
                        <input type="number" id="duration_minutes" name="duration_minutes" required placeholder="e.g., 120" min="30">
                    </div>

                    <div class="form-group">
                        <label for="exam_type">Exam Type:</label>
                        <select id="exam_type" name="exam_type" required>
                            <option value="Midterm">Midterm</option>
                            <option value="Final">Final</option>
                            <option value="Quiz">Quiz</option>
                            <option value="Practical">Practical</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="exam_location">Exam Location:</label>
                        <input type="text" id="exam_location" name="exam_location" required placeholder="e.g., Lab-101">
                    </div>

                    <div class="form-group">
                        <label for="created_by">Created By:</label>
                        <input type="text" id="created_by" name="created_by" required placeholder="Your name or designation">
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="instructions">Instructions:</label>
                    <textarea id="instructions" name="instructions" placeholder="Add any special instructions for students..."></textarea>
                </div>

                <button type="submit" name="add_exam" class="btn">📝 Add Exam</button>
            </form>
        </div>

        <!-- Display Exams -->
        <div class="exams-section">
            <h2>📋 Exam Schedule</h2>
            
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $status_class = ($row["status"] == 'active') ? 'badge-active' : 'badge-inactive';
                    $exam_date = date('d-m-Y', strtotime($row["exam_date"]));
                    $exam_time = date('h:i A', strtotime($row["exam_time"]));
                    
                    echo "
                    <div class='exam-card'>
                        <div class='exam-title'>" . htmlspecialchars($row["exam_name"]) . "</div>
                        <div class='exam-meta'>
                            <div class='meta-item'>
                                <strong>📅 Date:</strong> " . $exam_date . "
                            </div>
                            <div class='meta-item'>
                                <strong>⏰ Time:</strong> " . $exam_time . "
                            </div>
                            <div class='meta-item'>
                                <strong>📚 Subject:</strong> " . htmlspecialchars($row["subject"]) . "
                            </div>
                            <div class='meta-item'>
                                <strong>⏱️ Duration:</strong> " . $row["duration_minutes"] . " minutes
                            </div>
                            <div class='meta-item'>
                                <strong>📍 Location:</strong> " . htmlspecialchars($row["exam_location"]) . "
                            </div>
                            <div class='meta-item'>
                                <strong>👤 Created by:</strong> " . htmlspecialchars($row["created_by"]) . "
                            </div>
                        </div>
                        " . (!empty($row["instructions"]) ? "<div class='exam-instructions'><strong>📝 Instructions:</strong> " . htmlspecialchars($row["instructions"]) . "</div>" : "") . "
                        <div>
                            <span class='badge badge-exam-type'>" . htmlspecialchars($row["exam_type"]) . "</span>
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
                echo "<div class='no-exams'><p>📭 No exams scheduled yet. Add one to get started!</p></div>";
            }
            ?>
        </div>
    </div>
</body>
</html>

<?php
$conn->close();
?>

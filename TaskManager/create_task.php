<?php 
session_start();
// Enhanced session validation
if (!isset($_SESSION['role']) || !isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php?error=Please login as admin first");
    exit();
}

include "DB_connection.php";
include "app/Model/User.php";

$users = get_all_users($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Task - Task Management System</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Additional form styling */
        .form-1 {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .input-holder {
            margin-bottom: 15px;
        }
        .input-1 {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        textarea.input-1 {
            min-height: 100px;
            resize: vertical;
        }
        select.input-1 {
            height: 40px;
        }
        .priority-option {
            padding: 5px;
        }
        .priority-option.high { color: #d9534f; }
        .priority-option.medium { color: #f0ad4e; }
        .priority-option.low { color: #5cb85c; }
    </style>
</head>
<body>
    <input type="checkbox" id="checkbox">
    <?php include "inc/header.php" ?>
    <div class="body">
        <?php include "inc/nav.php" ?>
        <section class="section-1">
            <h4 class="title">Create New Task</h4>
            
            <!-- Form with enhanced validation -->
            <form class="form-1" method="POST" action="app/add-task.php" onsubmit="return validateForm()">
                <?php if (isset($_GET['error'])) { ?>
                    <div class="danger" role="alert">
                        <i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars(stripslashes($_GET['error'])); ?>
                    </div>
                <?php } ?>

                <?php if (isset($_GET['success'])) { ?>
                    <div class="success" role="alert">
                        <i class="fa fa-check-circle"></i> <?php echo htmlspecialchars(stripslashes($_GET['success'])); ?>
                    </div>
                <?php } ?>

                <div class="input-holder">
                    <label for="title">Title *</label>
                    <input type="text" id="title" name="title" class="input-1" placeholder="Enter task title" required
                           minlength="3" maxlength="100" pattern="[A-Za-z0-9\s\-_,\.;:()]+" 
                           title="Only letters, numbers, and basic punctuation">
                </div>

                <div class="input-holder">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" class="input-1" 
                              placeholder="Describe the task in detail" required
                              minlength="10" maxlength="500"></textarea>
                </div>

                <div class="input-holder">
                    <label for="due_date">Due Date</label>
                    <input type="date" id="due_date" name="due_date" class="input-1"
                           min="<?= date('Y-m-d') ?>">
                </div>

                <div class="input-holder">
                    <label for="priority">Priority *</label>
                    <select id="priority" name="priority" class="input-1" required>
                        <option value="High" class="priority-option high">
                            <i class="fa fa-exclamation-circle"></i> High Priority
                        </option>
                        <option value="Medium" selected class="priority-option medium">
                            <i class="fa fa-flag"></i> Medium Priority
                        </option>
                        <option value="Low" class="priority-option low">
                            <i class="fa fa-check-circle"></i> Low Priority
                        </option>
                    </select>
                </div>

                <div class="input-holder">
                    <label for="assigned_to">Assign To *</label>
                    <select id="assigned_to" name="assigned_to" class="input-1" required>
                        <option value="">Select Employee</option>
                        <?php if ($users && count($users) > 0) { 
                            foreach ($users as $user) {
                        ?>
                        <option value="<?= htmlspecialchars($user['id']) ?>">
                            <?= htmlspecialchars($user['full_name']) ?>
                        </option>
                        <?php } } else { ?>
                        <option value="" disabled>No employees available</option>
                        <?php } ?>
                    </select>
                </div>

                <button type="submit" class="edit-btn">
                    <i class="fa fa-plus-circle"></i> Create Task
                </button>
            </form>
        </section>
    </div>

    <script type="text/javascript">
        // Set active navigation item
        document.querySelector("#navList li:nth-child(3)").classList.add("active");
        
        // Client-side form validation
        function validateForm() {
            const assignedTo = document.getElementById('assigned_to').value;
            if (assignedTo === "" || assignedTo === "0") {
                alert("Please select an employee to assign this task to");
                return false;
            }
            return true;
        }
        
        // Set minimum date to today
        document.getElementById('due_date').min = new Date().toISOString().split("T")[0];
    </script>
</body>
</html>

<?php
// Close database connection if opened
if (isset($conn)) {
    $conn = null;
}
?>
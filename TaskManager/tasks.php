<?php 
session_start();
if (isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role'] == "admin") {
    include "DB_connection.php";
    include "app/Model/Task.php";
    include "app/Model/User.php";
    
    $text = "All Tasks";
    $tasks = []; // Default empty array
    $num_task = 0;

    if (isset($_GET['due_date'])) {
        if ($_GET['due_date'] == "Due Today") {
            $text = "Due Today";
            $tasks = get_all_tasks_due_today($conn);
            $num_task = count_tasks_due_today($conn);
        } elseif ($_GET['due_date'] == "Overdue") {
            $text = "Overdue";
            $tasks = get_all_tasks_overdue($conn);
            $num_task = count_tasks_overdue($conn);
        } elseif ($_GET['due_date'] == "No Deadline") {
            $text = "No Deadline";
            $tasks = get_all_tasks_NoDeadline($conn);
            $num_task = count_tasks_NoDeadline($conn);
        }
    } else {
        $tasks = get_all_tasks($conn);
        $num_task = count_tasks($conn);
    }

    // Ensure tasks is an array to avoid errors
    if (!is_array($tasks)) {
        $tasks = [];
    }

    $users = get_all_users($conn);

    // Sorting tasks by priority (High → Medium → Low)
    usort($tasks, function ($a, $b) {
        $priorityOrder = ["High" => 1, "Medium" => 2, "Low" => 3];
        return $priorityOrder[$a['priority']] - $priorityOrder[$b['priority']];
    });

?>

<!DOCTYPE html>
<html>
<head>
    <title>All Tasks</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Status-based background colors */
        .pending { background-color: #fff3cd !important; } /* Light yellow for pending */
        .in-progress { background-color: #cce5ff !important; } /* Light blue for in progress */
        .completed { background-color: #d4edda !important; } /* Light green for completed */
        
        /* Override status colors for overdue and due today */
        .overdue { background-color: #f8d7da !important; } /* Light red for overdue */
        .due-today { background-color: #ffeeba !important; } /* Brighter yellow for due today */
        
        /* Priority label styling */
        .priority-tag {
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
        }
        .priority-tag.high { color: #dc3545; } /* Red for high */
        .priority-tag.medium { color: #fd7e14; } /* Orange for medium */
        .priority-tag.low { color: #28a745; } /* Green for low */
        
        /* Status tag styling */
        .status-tag {
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
        }
        .status-tag.pending { color: #856404; background-color: #fff3cd; } /* Dark yellow */
        .status-tag.in-progress { color: #004085; background-color: #cce5ff; } /* Dark blue */
        .status-tag.completed { color: #155724; background-color: #d4edda; } /* Dark green */
    </style>
</head>
<body>
    <input type="checkbox" id="checkbox">
    <?php include "inc/header.php" ?>
    <div class="body">
        <?php include "inc/nav.php" ?>
        <section class="section-1">
            <h4 class="title-2">
                <a href="create_task.php" class="btn">Create Task</a>
                <a href="tasks.php?due_date=Due Today">Due Today</a>
                <a href="tasks.php?due_date=Overdue">Overdue</a>
                <a href="tasks.php?due_date=No Deadline">No Deadline</a>
                <a href="tasks.php">All Tasks</a>
            </h4>
            <h4 class="title-2"><?= $text ?> (<?= $num_task ?>)</h4>

            <?php if (isset($_GET['success'])) { ?>
                <div class="success" role="alert">
                    <?= stripcslashes($_GET['success']); ?>
                </div>
            <?php } ?>

            <?php if (!empty($tasks)) { ?>
                <table class="main-table">
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Assigned To</th>
                        <th>Priority</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    <?php 
                    $i = 0;
                    foreach ($tasks as $task) { 
                        // Default row class based on status
                        $rowClass = strtolower(str_replace(' ', '-', $task['status']));
                        
                        // Check if task is overdue or due today (overrides status color)
                        $dueDate = strtotime($task['due_date']);
                        $today = strtotime(date("Y-m-d"));
                        
                        if ($task['due_date'] && $dueDate < $today && $task['status'] != 'Completed') {
                            $rowClass = "overdue";
                        } elseif ($task['due_date'] && $dueDate == $today && $task['status'] != 'Completed') {
                            $rowClass = "due-today";
                        }
                    ?>
                        <tr class="<?= $rowClass ?>">
                            <td><?= ++$i ?></td>
                            <td><?= htmlspecialchars($task['title']) ?></td>
                            <td><?= htmlspecialchars($task['description']) ?></td>
                            <td>
                                <?php 
                                    foreach ($users as $user) {
                                        if ($user['id'] == $task['assigned_to']) {
                                            echo htmlspecialchars($user['full_name']);
                                        }
                                    }
                                ?>
                            </td>
                            <td>
                                <span class="priority-tag <?= strtolower($task['priority']) ?>">
                                    <?= htmlspecialchars($task['priority']) ?>
                                </span>
                            </td>
                            <td><?= $task['due_date'] ?: "No Deadline" ?></td>
                            <td>
                                <span class="status-tag <?= strtolower(str_replace(' ', '-', $task['status'])) ?>">
                                    <?= htmlspecialchars($task['status']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit-task.php?id=<?= $task['id'] ?>" class="edit-btn">Edit</a>
                                <a href="delete-task.php?id=<?= $task['id'] ?>" class="delete-btn">Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } else { ?>
                <h3>No Tasks Available</h3>
            <?php } ?>
        </section>
    </div>

    <script type="text/javascript">
        var active = document.querySelector("#navList li:nth-child(4)");
        active.classList.add("active");
    </script>
</body>
</html>

<?php } else { 
    $em = "First login";
    header("Location: login.php?error=$em");
    exit();
} ?>
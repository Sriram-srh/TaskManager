<?php 
session_start();
if (isset($_SESSION['role']) && isset($_SESSION['id'])) {

    include "DB_connection.php";
    include "app/Model/Task.php";
    include "app/Model/User.php";

    if ($_SESSION['role'] == "admin") {
        $todaydue_task = count_tasks_due_today($conn);
        $overdue_task = count_tasks_overdue($conn);
        $nodeadline_task = count_tasks_NoDeadline($conn);
        $num_task = count_tasks($conn);
        $num_users = count_users($conn);
        $pending = count_pending_tasks($conn);
        $in_progress = count_in_progress_tasks($conn);
        $completed = count_completed_tasks($conn);
    } else {
        $num_my_task = count_my_tasks($conn, $_SESSION['id']);
        $overdue_task = count_my_tasks_overdue($conn, $_SESSION['id']);
        $nodeadline_task = count_my_tasks_NoDeadline($conn, $_SESSION['id']);
        $pending = count_my_pending_tasks($conn, $_SESSION['id']);
        $in_progress = count_my_in_progress_tasks($conn, $_SESSION['id']);
        $completed = count_my_completed_tasks($conn, $_SESSION['id']);
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Pie Chart Styling */
        .dashboard-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .dashboard {
            flex: 1;
        }

        .chart-container {
            width: 40%;
            max-width: 400px;
            margin-left: 20px;
        }
    </style>
</head>
<body>
    <input type="checkbox" id="checkbox">
    <?php include "inc/header.php" ?>
    <div class="body">
        <?php include "inc/nav.php" ?>
        <section class="section-1">
            <div class="dashboard-container">
                <div class="dashboard">
                    <?php if ($_SESSION['role'] == "admin") { ?>
                        <div class="dashboard-item"><i class="fa fa-users"></i> <span><?=$num_users?> Employee</span></div>
                        <div class="dashboard-item"><i class="fa fa-tasks"></i> <span><?=$num_task?> All Tasks</span></div>
                        <div class="dashboard-item"><i class="fa fa-window-close-o"></i> <span><?=$overdue_task?> Overdue</span></div>
                        <div class="dashboard-item"><i class="fa fa-clock-o"></i> <span><?=$nodeadline_task?> No Deadline</span></div>
                        <div class="dashboard-item"><i class="fa fa-exclamation-triangle"></i> <span><?=$todaydue_task?> Due Today</span></div>
                        <div class="dashboard-item"><i class="fa fa-bell"></i> <span><?=$overdue_task?> Notifications</span></div>
                        <div class="dashboard-item"><i class="fa fa-square-o"></i> <span><?=$pending?> Pending</span></div>
                        <div class="dashboard-item"><i class="fa fa-spinner"></i> <span><?=$in_progress?> In Progress</span></div>
                        <div class="dashboard-item"><i class="fa fa-check-square-o"></i> <span><?=$completed?> Completed</span></div>
                    <?php } else { ?>
                        <div class="dashboard-item"><i class="fa fa-tasks"></i> <span><?=$num_my_task?> My Tasks</span></div>
                        <div class="dashboard-item"><i class="fa fa-window-close-o"></i> <span><?=$overdue_task?> Overdue</span></div>
                        <div class="dashboard-item"><i class="fa fa-clock-o"></i> <span><?=$nodeadline_task?> No Deadline</span></div>
                        <div class="dashboard-item"><i class="fa fa-square-o"></i> <span><?=$pending?> Pending</span></div>
                        <div class="dashboard-item"><i class="fa fa-spinner"></i> <span><?=$in_progress?> In Progress</span></div>
                        <div class="dashboard-item"><i class="fa fa-check-square-o"></i> <span><?=$completed?> Completed</span></div>
                    <?php } ?>
                </div>

                <!-- Show Pie Chart only for non-admin users -->
                <?php if ($_SESSION['role'] != "admin") { ?>
                    <div class="chart-container">
                        <canvas id="pieChart"></canvas>
                    </div>
                <?php } ?>
            </div>
        </section>
    </div>

    <script type="text/javascript">
        var active = document.querySelector("#navList li:nth-child(1)");
        active.classList.add("active");
    </script>

    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <?php if ($_SESSION['role'] != "admin") { ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const ctx = document.getElementById("pieChart").getContext("2d");

            // Data from PHP
            const data = {
                labels: ["My Tasks", "Overdue", "Pending", "In Progress", "Completed"],
                datasets: [{
                    data: [
                        <?= $num_my_task ?>, 
                        <?= $overdue_task ?>, 
                        <?= $pending ?>, 
                        <?= $in_progress ?>, 
                        <?= $completed ?>
                    ],
                    backgroundColor: ["#ff9800", "#2196f3", "#9c27b0", "#00cf22", "#e91e63"],
                    hoverOffset: 8
                }]
            };

            // Create the Pie Chart
            new Chart(ctx, {
                type: "pie",
                data: data,
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: "bottom",
                        }
                    }
                }
            });
        });
    </script>
    <?php } ?>
</body>
</html>
<?php } else { 
    $em = "First login";
    header("Location: login.php?error=$em");
    exit();
}
?>

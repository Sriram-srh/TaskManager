<?php 
session_start();
if (isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role'] == "employee") {
    include "DB_connection.php";
    include "app/Model/User.php";
    $user = get_user_by_id($conn, $_SESSION['id']);

    if (!$user) {
        $em = "User not found!";
        header("Location: login.php?error=$em");
        exit();
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .profile-container {
            max-width: 500px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }
        .profile-container table {
            width: 100%;
        }
        .profile-container td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .profile-container td:first-child {
            font-weight: bold;
            color: #333;
        }
        .edit-btn {
            float: right;
            background: green;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <input type="checkbox" id="checkbox">
    <?php include "inc/header.php" ?>
    <div class="body">
        <?php include "inc/nav.php" ?>
        <section class="section-1">
            <div class="profile-container">
                <h4 class="title">Profile <a href="edit_profile.php" class="edit-btn">Edit Profile</a></h4>
                <table>
                    <tr>
                        <td>Full Name</td>
                        <td><?= htmlspecialchars($user['full_name']) ?></td>
                    </tr>
                    <tr>
                        <td>Username</td>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                    </tr>
                    <tr>
                        <td>Gender</td>
                        <td><?= htmlspecialchars($user['gender']) ?></td>
                    </tr>
                    <tr>
                        <td>Date of Birth</td>
                        <td><?= htmlspecialchars($user['dob']) ?></td>
                    </tr>
                    <tr>
                        <td>Phone Number</td>
                        <td><?= htmlspecialchars($user['phone']) ?></td>
                    </tr>
                    <tr>
                        <td>Joining Date</td>
                        <td><?= htmlspecialchars($user['joining_date']) ?></td>
                    </tr>
                    <tr>
                        <td>Department</td>
                        <td><?= htmlspecialchars($user['department']) ?></td>
                    </tr>
                    <tr>
                        <td>Address</td>
                        <td><?= htmlspecialchars($user['address']) ?></td>
                    </tr>
                </table>
            </div>
        </section>
    </div>

<script type="text/javascript">
    var active = document.querySelector("#navList li:nth-child(3)");
    active.classList.add("active");
</script>
</body>
</html>
<?php } else { 
   $em = "First login";
   header("Location: login.php?error=$em");
   exit();
}
?>

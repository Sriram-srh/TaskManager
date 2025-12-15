<?php 
session_start();
if (isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role'] == "admin") {
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .form-container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        .form-container h4 {
            text-align: center;
            margin-bottom: 20px;
        }
        .input-holder {
            margin-bottom: 15px;
        }
        .input-holder label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }
        .input-holder input, 
        .input-holder select, 
        .input-holder textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .btn-container {
            text-align: center;
        }
        .edit-btn {
            background-color: #007BFF;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .edit-btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <input type="checkbox" id="checkbox">
    <?php include "inc/header.php" ?>
    <div class="body">
        <?php include "inc/nav.php" ?>
        <section class="section-1">
            <div class="form-container">
                <h4 class="title">Add Employee</h4>
                <form method="POST" action="app/add-user.php">
                    <?php if (isset($_GET['error'])) { ?>
                        <div class="danger" role="alert">
                            <?php echo stripcslashes($_GET['error']); ?>
                        </div>
                    <?php } ?>
                    
                    <?php if (isset($_GET['success'])) { ?>
                        <div class="success" role="alert">
                            <?php echo stripcslashes($_GET['success']); ?>
                        </div>
                    <?php } ?>

                    <div class="input-holder">
                        <label>Full Name</label>
                        <input type="text" name="full_name" placeholder="Full Name" required>
                    </div>

                    <div class="input-holder">
                        <label>Username</label>
                        <input type="text" name="user_name" placeholder="Username" required>
                    </div>

                    <div class="input-holder">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="Email" required>
                    </div>

                    <div class="input-holder">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" placeholder="Phone Number" required>
                    </div>

                    <div class="input-holder">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Password" required>
                    </div>

                    <div class="input-holder">
                        <label>Gender</label>
                        <select name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="input-holder">
                        <label>Date of Birth</label>
                        <input type="date" name="dob" required>
                    </div>

                    <div class="input-holder">
                        <label>Joining Date</label>
                        <input type="date" name="joining_date" required>
                    </div>

                    <div class="input-holder">
                        <label>Role</label>
                        <select name="role" required>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <div class="input-holder">
                        <label>Department</label>
                        <input type="text" name="department" placeholder="Department" required>
                    </div>

                    <div class="input-holder">
                        <label>Address</label>
                        <textarea name="address" placeholder="Employee Address" rows="3" required></textarea>
                    </div>

                    <div class="btn-container">
                        <button class="edit-btn">Add Employee</button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <script type="text/javascript">
        var active = document.querySelector("#navList li:nth-child(2)");
        active.classList.add("active");
    </script>
</body>
</html>
<?php 
} else { 
    $em = "First login";
    header("Location: login.php?error=$em");
    exit();
} 
?>

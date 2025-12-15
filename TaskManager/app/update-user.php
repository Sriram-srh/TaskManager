<?php 
session_start();
if (isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role'] == 'admin') {
    include "../DB_connection.php";
    include "Model/User.php";

    function validate_input($data) {
        return htmlspecialchars(stripslashes(trim($data)));
    }

    if (isset($_POST['user_name'], $_POST['full_name'], $_POST['id'])) {
        $user_name = validate_input($_POST['user_name']);
        $full_name = validate_input($_POST['full_name']);
        $id = validate_input($_POST['id']);

        // Optional fields
        $phone = isset($_POST['phone']) ? validate_input($_POST['phone']) : null;
        $gender = isset($_POST['gender']) ? validate_input($_POST['gender']) : null;
        $dob = isset($_POST['dob']) ? validate_input($_POST['dob']) : null;
        $joining_date = isset($_POST['joining_date']) ? validate_input($_POST['joining_date']) : null;
        $department = isset($_POST['department']) ? validate_input($_POST['department']) : null;
        $address = isset($_POST['address']) ? validate_input($_POST['address']) : null;

        // Check if password is provided
        if (!empty($_POST['password'])) {
            $password = password_hash(validate_input($_POST['password']), PASSWORD_DEFAULT);
        } else {
            $password = null; // Password remains unchanged
        }

        // Validate required fields
        if (empty($user_name) || empty($full_name)) {
            $em = "Username and Full Name are required";
            header("Location: ../edit-user.php?error=$em&id=$id");
            exit();
        }

        // Prepare data for update
        $data = array($full_name, $user_name, $password, $phone, $gender, $dob, $joining_date, $department, $address, $id);

        // Update user
        update_user($conn, $data);

        $sm = "User updated successfully";
        header("Location: ../edit-user.php?success=$sm&id=$id");
        exit();
    } else {
        $em = "Invalid input";
        header("Location: ../edit-user.php?error=$em");
        exit();
    }
} else {
    $em = "First login";
    header("Location: ../login.php?error=$em");
    exit();
}
?>

<?php 
session_start();
if (isset($_SESSION['role']) && isset($_SESSION['id'])) {

if (isset($_POST['user_name']) && isset($_POST['password']) && isset($_POST['full_name']) 
    && isset($_POST['phone']) && isset($_POST['gender']) && isset($_POST['dob']) 
    && isset($_POST['joining_date']) && isset($_POST['department']) && isset($_POST['address']) 
    && $_SESSION['role'] == 'admin') {

    include "../DB_connection.php";

    function validate_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $user_name = validate_input($_POST['user_name']);
    $password = validate_input($_POST['password']);
    $full_name = validate_input($_POST['full_name']);
    $phone = validate_input($_POST['phone']);
    $gender = validate_input($_POST['gender']);
    $dob = validate_input($_POST['dob']);
    $joining_date = validate_input($_POST['joining_date']);
    $department = validate_input($_POST['department']);
    $address = validate_input($_POST['address']);

    if (empty($user_name)) {
        $em = "User name is required";
        header("Location: ../add-user.php?error=$em");
        exit();
    } else if (empty($password)) {
        $em = "Password is required";
        header("Location: ../add-user.php?error=$em");
        exit();
    } else if (empty($full_name)) {
        $em = "Full name is required";
        header("Location: ../add-user.php?error=$em");
        exit();
    } else {
        include "Model/User.php";
        $password = password_hash($password, PASSWORD_DEFAULT);

        $data = array($full_name, $user_name, $password, "employee", $phone, $gender, $dob, $joining_date, $department, $address);
        insert_user($conn, $data);

        $em = "User created successfully";
        header("Location: ../add-user.php?success=$em");
        exit();
    }
} else {
    $em = "Unknown error occurred";
    header("Location: ../add-user.php?error=$em");
    exit();
}

} else { 
    $em = "First login";
    header("Location: ../add-user.php?error=$em");
    exit();
}
?>

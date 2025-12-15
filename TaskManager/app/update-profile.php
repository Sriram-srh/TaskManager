<?php 
session_start();
if (isset($_SESSION['role']) && isset($_SESSION['id'])) {

if (isset($_POST['full_name']) && isset($_POST['gender']) && isset($_POST['dob']) &&
    isset($_POST['phone']) && isset($_POST['joining_date']) && isset($_POST['department']) &&
    isset($_POST['address'])) {

    include "../DB_connection.php";

    function validate_input($data) {
        return htmlspecialchars(stripslashes(trim($data)));
    }

    // Collect input fields
    $id = $_SESSION['id'];
    $full_name = validate_input($_POST['full_name']);
    $gender = validate_input($_POST['gender']);
    $dob = validate_input($_POST['dob']);
    $phone = validate_input($_POST['phone']);
    $joining_date = validate_input($_POST['joining_date']);
    $department = validate_input($_POST['department']);
    $address = validate_input($_POST['address']);
    
    // Password-related inputs (optional)
    $password = isset($_POST['password']) ? validate_input($_POST['password']) : null;
    $new_password = isset($_POST['new_password']) ? validate_input($_POST['new_password']) : null;
    $confirm_password = isset($_POST['confirm_password']) ? validate_input($_POST['confirm_password']) : null;

    // Check required fields
    if (empty($full_name) || empty($gender) || empty($dob) || empty($joining_date) || empty($department)) {
        $em = "All required fields must be filled!";
        header("Location: ../edit_profile.php?error=$em");
        exit();
    }

    // Check if updating password
    if (!empty($password) && !empty($new_password) && !empty($confirm_password)) {
        if ($new_password !== $confirm_password) {
            $em = "New password and confirm password do not match!";
            header("Location: ../edit_profile.php?error=$em");
            exit();
        }

        include "Model/User.php";
        $user = get_user_by_id($conn, $id);

        if ($user && password_verify($password, $user['password'])) {
            $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);
        } else {
            $em = "Incorrect current password!";
            header("Location: ../edit_profile.php?error=$em");
            exit();
        }
    }

    // Update query (password only if provided)
    $sql = "UPDATE users SET full_name = ?, gender = ?, dob = ?, phone = ?, joining_date = ?, department = ?, address = ?";
    $params = [$full_name, $gender, $dob, $phone, $joining_date, $department, $address];

    if (!empty($hashed_new_password)) {
        $sql .= ", password = ?";
        $params[] = $hashed_new_password;
    }

    $sql .= " WHERE id = ?";
    $params[] = $id;

    // Execute query
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(str_repeat("s", count($params) - 1) . "i", ...$params);

    if ($stmt->execute()) {
        $sm = "Profile updated successfully

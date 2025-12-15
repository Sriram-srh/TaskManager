<?php 

function get_all_users($conn){
    $sql = "SELECT * FROM users WHERE role = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute(["employee"]);
    return $stmt->rowCount() > 0 ? $stmt->fetchAll() : 0;
}

function insert_user($conn, $data){
    $sql = "INSERT INTO users (full_name, username, password, role, phone, gender, dob, joining_date, department, address, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())"; 
    $stmt = $conn->prepare($sql);

    if (count($data) !== 10) { 
        die("Error: Data array size mismatch. Expected 10, got " . count($data));
    }
    $stmt->execute($data);
}

function update_user($conn, $data){
    $sql = "UPDATE users 
            SET full_name=?, username=?, password=COALESCE(?, password), 
                phone=?, gender=?, dob=?, joining_date=?, department=?, address=? 
            WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute($data);
}

function delete_user($conn, $data){
    $sql = "DELETE FROM users WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute($data);
}

function get_user_by_id($conn, $id){
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->rowCount() > 0 ? $stmt->fetch() : 0;
}

function update_profile($conn, $data){
    $sql = "UPDATE users 
            SET full_name=?, password=COALESCE(?, password), 
                phone=?, gender=?, dob=?, joining_date=?, department=?, address=? 
            WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute($data);
}

function count_users($conn){
    $sql = "SELECT COUNT(id) FROM users WHERE role='employee'";
    $stmt = $conn->query($sql);
    return $stmt->fetchColumn();
}
?>

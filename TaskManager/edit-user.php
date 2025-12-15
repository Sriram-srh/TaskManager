<?php 
session_start();
if (isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role'] == "admin") {
    include "DB_connection.php";
    include "app/Model/User.php";
    
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        header("Location: user.php");
        exit();
    }

    $id = intval($_GET['id']);  
    $user = get_user_by_id($conn, $id);

    if ($user == 0) {
        header("Location: user.php");
        exit();
    }
?>
<!DOCTYPE html>
<html>
<head>
	<title>Edit User</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">
</head>
<body>
	<input type="checkbox" id="checkbox">
	<?php include "inc/header.php"; ?>
	<div class="body">
		<?php include "inc/nav.php"; ?>
		<section class="section-1">
			<h4 class="title">Edit User <a href="user.php">Users</a></h4>
			
			<form class="form-1" method="POST" action="app/update-user.php">
			    <!-- Display Error Messages -->
			    <?php if (isset($_GET['error'])) { ?>
      	  	    <div class="danger" role="alert">
			        <?= htmlspecialchars($_GET['error']) ?>
			    </div>
      	        <?php } ?>

      	        <?php if (isset($_GET['success'])) { ?>
      	  	    <div class="success" role="alert">
			        <?= htmlspecialchars($_GET['success']) ?>
			    </div>
      	        <?php } ?>

				<!-- Full Name -->
				<div class="input-holder">
					<label>Full Name</label>
					<input type="text" name="full_name" class="input-1" placeholder="Full Name" value="<?= htmlspecialchars($user['full_name']) ?>" required>
				</div>

				<!-- Username -->
				<div class="input-holder">
					<label>Username</label>
					<input type="text" name="user_name" class="input-1" placeholder="Username" value="<?= htmlspecialchars($user['username']) ?>" required>
				</div>

				<!-- Password -->
				<div class="input-holder">
					<label>New Password (Leave blank to keep old password)</label>
					<input type="password" name="password" class="input-1" placeholder="New Password">
				</div>

				<!-- Phone -->
				<div class="input-holder">
					<label>Phone</label>
					<input type="text" name="phone" class="input-1" placeholder="Phone Number" value="<?= htmlspecialchars($user['phone']) ?>">
				</div>

				<!-- Gender -->
				<div class="input-holder">
					<label>Gender</label>
					<select name="gender" class="input-1">
						<option value="Male" <?= ($user['gender'] == "Male") ? "selected" : "" ?>>Male</option>
						<option value="Female" <?= ($user['gender'] == "Female") ? "selected" : "" ?>>Female</option>
						<option value="Other" <?= ($user['gender'] == "Other") ? "selected" : "" ?>>Other</option>
					</select>
				</div>

				<!-- Date of Birth -->
				<div class="input-holder">
					<label>Date of Birth</label>
					<input type="date" name="dob" class="input-1" value="<?= htmlspecialchars($user['dob']) ?>">
				</div>

				<!-- Joining Date -->
				<div class="input-holder">
					<label>Joining Date</label>
					<input type="date" name="joining_date" class="input-1" value="<?= htmlspecialchars($user['joining_date']) ?>">
				</div>

				<!-- Department -->
				<div class="input-holder">
					<label>Department</label>
					<input type="text" name="department" class="input-1" placeholder="Department" value="<?= htmlspecialchars($user['department']) ?>">
				</div>

				<!-- Address -->
				<div class="input-holder">
					<label>Address</label>
					<textarea name="address" class="input-1" placeholder="Address"><?= htmlspecialchars($user['address']) ?></textarea>
				</div>

				<!-- Hidden ID Field -->
				<input type="hidden" name="id" value="<?= $user['id'] ?>">

				<!-- Submit Button -->
				<button type="submit" class="edit-btn">Update</button>
			</form>
		</section>
	</div>

<script type="text/javascript">
	var active = document.querySelector("#navList li:nth-child(2)");
	if (active) {
		active.classList.add("active");
	}
</script>
</body>
</html>
<?php 
} else { 
    $em = "First login";
    header("Location: login.php?error=" . urlencode($em));
    exit();
}
?>

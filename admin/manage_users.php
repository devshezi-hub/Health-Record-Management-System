<?php
session_start();
include "../config/db_connect.php";

if (!isset($_SESSION['user_id']) || ($_SESSION['role']) != 'admin') {
    header("Location: ../index.php");
    exit();
}

$search = isset($_GET['search']) ? "%" . $_GET['search'] . "%" : "%";
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username LIKE ?
OR email LIKE ?
OR role LIKE ?");
mysqli_stmt_bind_param($stmt, "sss", $search, $search, $search);
mysqli_stmt_execute($stmt);
$users = mysqli_stmt_get_result($stmt);
$total_users = mysqli_num_rows($users);
mysqli_data_seek($users, 0);

$admin_users = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='admin'"));
$doctor_users = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='doctor'"));


?>

<?php include "../includes/header.php"; ?>
<link rel="stylesheet" href="../assets/css/manage_users.css">
<?php include "../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="page-header-row">
        <div class="page-header">
            <h2>Manage Users</h2>
            <p>View all registered system users.</p>
        </div>
        <div class="user-count">
            <div class="count-icon">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <span>Total Users</span>
                <h3><?php echo $total_users; ?></h3>
            </div>
        </div>
    </div>
    <div class="stats-row">
        <div class="summary-box admin">
            <div class="summary-icon">
                <i class="fas fa-user-shield"></i>
            </div>
            <div>
                <span>Admin Users</span>
                <h3><?php echo $admin_users; ?></h3>
            </div>
        </div>
        <div class="summary-box doctor">
            <div class="summary-icon">
                <i class="fas fa-user-doctor"></i>
            </div>
            <div>
                <span>Doctor Users</span>
                <h3><?php echo $doctor_users; ?></h3>
            </div>
        </div>
    </div>
    <div class="user-card">
        <div class="card-header">
            <div>
                <h3>User List</h3>
                <p>All registered users are listed below.</p>
            </div>
        </div>
        <div class="search-bar">
            <form method="GET" class="search-bar">
                <input type="text" name="search" placeholder="Search by username, email or role..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <button type="submit">
                    <i class="fas fa-search"></i>
                        Search
                </button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(mysqli_num_rows($users)>0){ ?>
                <?php while($u=mysqli_fetch_assoc($users)){ ?>
                <tr>
                    <td><?php echo $u['username']; ?></td>
                    <td><?php echo $u['email']; ?></td>
                    <td>
                        <?php if($u['role']=="admin"){ ?>
                            <span class="badge admin">
                                Admin
                            </span>
                        <?php } elseif($u['role']=="doctor"){ ?>
                            <span class="badge doctor">
                                Doctor
                            </span>
                        <?php } else { ?>
                            <span class="badge patient">
                                <?php echo ucfirst($u['role']); ?>
                            </span>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
                <?php } else { ?>
                <tr>
                    <td colspan="3" class="no-data">
                        No users found.
                    </td>
                </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="pagination">
            <button disabled>Previous</button>
            <button class="active">1</button>
            <button disabled>Next</button>
        </div>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
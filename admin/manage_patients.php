<?php
    session_start();
    include "../config/db_connect.php";

    if(!isset($_SESSION['user_id']) || ($_SESSION['role']) != 'admin'){
        header("Location: ../index.php");
        exit();
    }

    $result1 = mysqli_query($conn, "SELECT COUNT(*) total FROM patients");
    $total_patients = mysqli_fetch_assoc($result1)['total'];

    $result2 = mysqli_query($conn, "SELECT COUNT(*) total FROM patients WHERE gender = 'Female'");
    $female_count = mysqli_fetch_assoc($result2)['total'];

    $result3 = mysqli_query($conn, "SELECT COUNT(*) total FROM patients WHERE gender = 'Male'");
    $male_count = mysqli_fetch_assoc($result3)['total'];

    $search = isset($_GET['search']) ? "%" . $_GET['search'] . "%" : "%";
    $stmt = mysqli_prepare($conn, "SELECT * FROM patients WHERE full_name LIKE ? OR contact LIKE ?");
    mysqli_stmt_bind_param($stmt, "ss", $search, $search);
    mysqli_stmt_execute($stmt);
    $patients = mysqli_stmt_get_result($stmt);

    $patient_count = mysqli_num_rows($patients);
mysqli_data_seek($patients, 0);
?>

<?php include "../includes/header.php"; ?>
<link rel="stylesheet" href="../assets/css/admin_dashboard.css">
<?php include "../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="page-header">
        <h2>Manage Patients</h2>
        <p>View and search all registered patients</p>
    </div>

    <div class="stats-grid" style="grid-template-columns: repeat(3, 1fr);">
        <div class="stat-card border-blue">
            <div class="stat-icon icon-blue"><i class="fas fa-user-injured"></i></div>
            <div class="stat-content"><span>Total Patients</span><h2><?php echo $total_patients; ?></h2></div>
        </div>
        <div class="stat-card border-purple">
            <div class="stat-icon icon-purple"><i class="fas fa-venus"></i></div>
            <div class="stat-content"><span>Female Patients</span><h2><?php echo $female_count; ?></h2></div>
        </div>
        <div class="stat-card border-teal">
            <div class="stat-icon icon-teal"><i class="fas fa-mars"></i></div>
            <div class="stat-content"><span>Male Patients</span><h2><?php echo $male_count; ?></h2></div>
        </div>
    </div>

    <div class="list-card">
        <div class="card-header">
            <h3>All Patients</h3>
        </div>
        <p class="result-count">
            Showing <?php echo $patient_count; ?> Patients
        </p>
        <form method="GET" style="margin-bottom:16px;">
            <input type="text" name="search" placeholder="Search by name or contact..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" style="padding:10px;border-radius:8px;border:1px solid #ddd;width:280px;">
            <button type="submit" style="padding:10px 16px;background:#073B47;color:#fff;border:none;border-radius:8px;">Search</button>
        </form>
        <table>
            <tr>
                <th>Name</th>
                <th>Gender</th>
                <th>DOB</th>
                <th>Contact</th>
                <th>Address</th>
            </tr>
            <?php if(mysqli_num_rows($patients) > 0){ ?>

<?php while($p = mysqli_fetch_assoc($patients)){ ?>

<tr>
    <td><?php echo $p['full_name']; ?></td>
    <td><?php echo $p['gender']; ?></td>
    <td><?php echo $p['dob']; ?></td>
    <td><?php echo $p['contact']; ?></td>
    <td><?php echo $p['address']; ?></td>
</tr>

<?php } ?>

<?php } else { ?>

<tr>
    <td colspan="5" class="no-data">
        No patients found.
    </td>
</tr>

<?php } ?>
        </table>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
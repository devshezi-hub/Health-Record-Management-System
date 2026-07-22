<?php
session_start();
include "../config/db_connect.php";

if(!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'receptionist')){
    header("Location: ../index.php");
    exit();
}

$search = isset($_GET['search']) ? "%" . $_GET['search'] . "%" : "%";
$stmt = mysqli_prepare($conn, "SELECT * FROM doctors WHERE full_name LIKE ?
OR specialization LIKE ?
OR contact LIKE ?
OR email LIKE ?");
mysqli_stmt_bind_param($stmt, "ssss", $search, $search, $search, $search);
mysqli_stmt_execute($stmt);
$doctors = mysqli_stmt_get_result($stmt);
$total_doctors = mysqli_num_rows($doctors);
mysqli_data_seek($doctors, 0);

?>

<?php include "../includes/header.php"; ?>
<link rel="stylesheet" href="../assets/css/manage_doctors.css">
<?php include "../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="page-header-row">
        <div class="page-header">
            <h2>Manage Doctors</h2>
            <p>View all registered doctors in the system.</p>
        </div>
        <div class="doctor-count">
            <div class="count-icon">
                <i class="fas fa-user-doctor"></i>
            </div>
            <div>
                <span>Total Doctors</span>
                <h3><?php echo $total_doctors; ?></h3>
            </div>
        </div>
    </div>
    <div class="doctor-card">
        <div class="card-header">
            <div class="card-title">
                <div class="card-icon">
                    <i class="fas fa-stethoscope"></i>
                </div>
                <div>
                    <h3>Doctor List</h3>
                    <p>All registered doctors are listed below.</p>
                </div>
            </div>
        </div>
        <div class="search-bar">
    <form method="GET" class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Search by name, specialization, contact or email..."
            value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">

        <button type="submit">
            <i class="fas fa-search"></i>
            Search
        </button>

    </form>
</div>
        <div class="table-responsive">
            <table class="doctor-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Specialization</th>
                        <th>Contact</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(mysqli_num_rows($doctors) > 0){ ?>
                    <?php while($d = mysqli_fetch_assoc($doctors)){ ?>
                    <tr>
                        <td><?php echo $d['full_name']; ?></td>
                        <td><?php echo $d['specialization']; ?></td>
                        <td><?php echo $d['contact']; ?></td>
                        <td><?php echo $d['email']; ?></td>
                    </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="4" class="no-data">
                            No doctors found.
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
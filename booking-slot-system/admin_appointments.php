<?php include 'config.php'; ?>
<?php include 'auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin | Appointments</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
body{
    font-family: 'Inter', sans-serif;
    background:#f5f7fb;
}

/* Header */
.page-header{
    background:linear-gradient(135deg,#0d1b2a,#1b263b);
    color:#fff;
    padding:40px 30px;
    border-radius:16px;
}

/* Cards */
.stat-card{
    background:#fff;
    border-radius:14px;
    padding:20px;
    box-shadow:0 10px 30px rgba(0,0,0,.06);
}
.stat-card h6{
    color:#6b7280;
    font-size:14px;
}
.stat-card h3{
    font-weight:700;
}

/* Table */
.table-container{
    background:#fff;
    border-radius:16px;
    padding:20px;
    box-shadow:0 20px 40px rgba(0,0,0,.06);
}
.table th{
    background:#f1f5f9;
    font-weight:600;
    border:none;
}
.table td{
    border-color:#e5e7eb;
}
.badge-slot{
    background:#0d1b2a;
}

/* Footer */
.footer{
    text-align:center;
    color:#6b7280;
    font-size:14px;
    padding:20px;
}
</style>
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container py-5">

    <!-- HEADER -->
    <div class="page-header mb-4">
        <h3 class="fw-bold mb-1">Admin Dashboard</h3>
        <p class="mb-0 opacity-75">Manage and review all booked appointments</p>
    </div>

    <!-- STATS -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <h6>Total Appointments</h6>
                <h3>
                <?php
                $count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM appointments"));
                echo $count['total'];
                ?>
                </h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <h6>Upcoming</h6>
                <h3>
                <?php
                $up = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM appointments WHERE date >= CURDATE()"));
                echo $up['total'];
                ?>
                </h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <h6>Today</h6>
                <h3>
                <?php
                $today = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM appointments WHERE date = CURDATE()"));
                echo $today['total'];
                ?>
                </h3>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-container">
        <h5 class="fw-bold mb-3">All Appointments</h5>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Patient Name</th>
                        <th>Email</th>
                        <th>Date</th>
                        <th>Time Slot</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $data = mysqli_query($conn,"SELECT * FROM appointments ORDER BY date DESC");
                while($a = mysqli_fetch_assoc($data)):
                ?>
                    <tr>
                        <td><?= htmlspecialchars($a['patient_name']) ?></td>
                        <td><?= htmlspecialchars($a['patient_email']) ?></td>
                        <td><?= date("d M Y", strtotime($a['date'])) ?></td>
                        <td>
                            <span class="badge badge-slot">
                                <?= htmlspecialchars($a['slot']) ?>
                            </span>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<div class="footer">
    © <?= date("Y"); ?> Appointment Management System • Admin Panel
</div>

</body>
</html>

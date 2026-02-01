<?php
include 'config.php';

$name  = $_POST['name'];
$email = $_POST['email'];
$date  = $_POST['date'];

$slots = ["10:00 AM","11:00 AM","12:00 PM","2:00 PM","3:00 PM"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Select Appointment Slot</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Inter',sans-serif;
    background:#f5f7fb;
}

/* Hero */
.hero{
    background:linear-gradient(135deg,#0d1b2a,#1b263b);
    color:#fff;
    padding:60px 20px;
    border-radius:0 0 30px 30px;
}

/* Cards */
.card-soft{
    background:#fff;
    border-radius:16px;
    box-shadow:0 20px 40px rgba(0,0,0,.06);
}

/* Slot Buttons */
.slot-btn{
    border-radius:12px;
    padding:14px;
    font-weight:600;
    transition:.2s;
}
.slot-btn:hover{
    background:#0d1b2a;
    color:#fff;
}

/* Info box */
.info-box{
    background:#eef2ff;
    border-radius:14px;
    padding:20px;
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

<!-- HERO -->
<section class="hero text-center mb-5">
    <h2 class="fw-bold mb-2">Choose Your Appointment Time</h2>
    <p class="opacity-75 mb-0">
        Select an available slot for <strong><?= htmlspecialchars($date) ?></strong>
    </p>
</section>

<div class="container">

    <!-- PATIENT INFO -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card-soft p-4">
                <h6 class="text-muted mb-2">Patient Details</h6>
                <p class="mb-1"><strong>Name:</strong> <?= htmlspecialchars($name) ?></p>
                <p class="mb-0"><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="info-box">
                <h6 class="fw-semibold mb-1">Important Note</h6>
                <p class="mb-0">
                    Please arrive 10 minutes before your selected time.
                </p>
            </div>
        </div>
    </div>

    <!-- SLOTS -->
    <div class="card-soft p-4 mb-5">
        <h5 class="fw-bold mb-3">Available Slots</h5>

        <div class="row g-3">
        <?php foreach($slots as $slot): ?>

        <?php
        $check = mysqli_query($conn,
        "SELECT * FROM appointments WHERE date='$date' AND slot='$slot'"
        );
        if(mysqli_num_rows($check)==0):
        ?>

        <div class="col-md-4 col-sm-6">
            <form method="post">
                <input type="hidden" name="name" value="<?= $name ?>">
                <input type="hidden" name="email" value="<?= $email ?>">
                <input type="hidden" name="date" value="<?= $date ?>">
                <input type="hidden" name="slot" value="<?= $slot ?>">
                <button class="btn btn-outline-dark w-100 slot-btn">
                    <?= $slot ?> <small class="text-success">(Available)</small>
                </button>
            </form>
        </div>

        <?php endif; endforeach; ?>
        </div>
    </div>

</div>

<?php
if(isset($_POST['slot'])){
    mysqli_query($conn,
    "INSERT INTO appointments (patient_name,patient_email,date,slot)
     VALUES ('$name','$email','$date','".$_POST['slot']."')"
    );
    echo "<script>
        alert('Appointment Booked Successfully!');
        window.location='appointment.php';
    </script>";
}
?>

<div class="footer">
    © <?= date("Y"); ?> Clinic Appointment System
</div>

</body>
</html>

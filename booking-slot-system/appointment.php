<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Appointment</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
body{
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f8fafc, #eef2f7);
}

/* Hero */
.hero{
    height: 50vh;
    background: linear-gradient(135deg, #0d1b2a, #1b263b);
    color:#fff;
    padding:80px 20px;
    text-align:center;
}
.hero h1{
    font-weight:700;
}
.hero p{
    max-width:600px;
    margin:auto;
    opacity:.9;
}

/* Card */
.appointment-card{
    background:#fff;
    border-radius:16px;
    box-shadow:0 20px 50px rgba(0,0,0,.08);
    margin-top:-140px;
    position:relative;
    z-index:10;
}

/* Form */
.form-control{
    padding:12px 14px;
    border-radius:10px;
}
.form-control:focus{
    box-shadow:none;
    border-color:#0d1b2a;
}
.btn-primary{
    background:#0d1b2a;
    border:none;
    padding:12px;
    border-radius:10px;
    font-weight:600;
}
.btn-primary:hover{
    background:#1b263b;
}

/* Trust */
.trust-box{
    text-align:center;
    padding:30px;
}
.trust-box h6{
    font-weight:600;
}
.trust-box p{
    font-size:14px;
    color:#6b7280;
}

/* Footer */
.footer{
    background:#0d1b2a;
    color:#cbd5e1;
    padding:20px;
    text-align:center;
    font-size:14px;
}
</style>
</head>

<body>

<?php include 'navbar.php'; ?>

<!-- HERO SECTION -->
<section class="hero">
    <h1>Book Your Appointment</h1>
    <p>Schedule your appointment in just a few clicks. Choose your preferred date and check available time slots instantly.</p>
</section>

<!-- APPOINTMENT FORM -->
<div class="container">
    <div class="appointment-card mx-auto p-4 p-md-5" style="max-width:600px">
        <h4 class="mb-2 fw-bold">Get Started</h4>
        <p class="text-muted mb-4">Fill in your details to check available slots.</p>

        <form action="slots.php" method="post">
            <input class="form-control mb-3" name="name" placeholder="Your Full Name" required>
            <input class="form-control mb-3" name="email" type="email" placeholder="Email Address" required>
            <input type="date" class="form-control mb-4" name="date" required>

            <button class="btn btn-primary w-100">Check Available Slots</button>
        </form>
    </div>
</div>

<!-- TRUST SECTION -->
<div class="container py-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="trust-box">
                <h6>⏱ Fast Booking</h6>
                <p>Book appointments instantly without any delays.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="trust-box">
                <h6>🔒 Secure Data</h6>
                <p>Your information is protected and kept private.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="trust-box">
                <h6>📅 Flexible Scheduling</h6>
                <p>Choose a time that fits your schedule perfectly.</p>
            </div>
        </div>
    </div>
</div>

<!-- FOOTER -->
<div class="footer">
    © <?php echo date("Y"); ?> Appointment System • Designed by Asif Web Developer
</div>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EBMC Appointment System</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Hero background image */
        .hero {
            background: url('/images/hospital-bg.jpg') center/cover no-repeat;
            height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            padding: 0 20px;
            text-align: center;
        }

        .hero::before {
            content: "";
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: linear-gradient(
                rgba(0, 0, 0, 0.65),
                rgba(0, 0, 0, 0.35)
            );
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 850px;
            animation: fadeIn 1.2s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .btn-cta {
            padding: 14px 34px;
            font-size: 1.2rem;
            font-weight: 600;
            border-radius: 8px;
        }

        .navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,0.25);
        }

        .logo-img {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 8px;
        }

        /* Hero logo */
        .hero-logo {
            width: 110px;
            border-radius: 50%;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">

        {{-- Logo + brand --}}
        <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ url('/') }}">
            <img src="/images/ebmc-logo.jpg" class="logo-img">
            EBMC Virac
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link active" href="{{ url('/') }}">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#about">About App</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#how-to-book">How to Book</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/login') }}">Login</a>
                </li>

            </ul>
        </div>

    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">

        <!-- Hero Logo -->
        <img src="/images/ebmc-logo.jpg" class="hero-logo">

        <h1 class="display-4 fw-bold mb-3">Fast, Easy & Reliable Healthcare</h1>

        <p class="lead mt-3">
            Book your appointment at <strong>EBMC Virac Hospital</strong> online — no long queues,
            no manual logbooks. Let the hospital review your request in advance.
        </p>

        <p class="fst-italic mb-4">
            "Development of a Web-Based Appointment and Management System 
            with SMS Notification for EBMC Virac Hospital"
        </p>

        <a href="#how-to-book" class="btn btn-primary btn-cta mt-3">
            Learn How to Book
        </a>
    </div>
</section>

<!-- About App Section -->
<section id="about" class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-4 fw-bold">About the EBMC Appointment System</h2>

        <p class="text-center mx-auto mb-3" style="max-width: 850px;">
            The EBMC Virac Appointment System provides a convenient way for patients to book 
            consultations ahead of time. This web-based platform removes manual logbooks and 
            reduces hospital congestion. It enables staff to organize appointments efficiently 
            while ensuring a smooth patient flow.
        </p>

        <p class="text-center mx-auto" style="max-width: 850px;">
            Integrated SMS notifications keep patients informed about appointment status,
            improving communication and reducing waiting time at the hospital.
        </p>
    </div>
</section>

<!-- How to Book Section -->
<section id="how-to-book" class="py-5">
    <div class="container">
        <h2 class="text-center mb-4 fw-bold">How to Book an Appointment</h2>

        <div class="row g-4 justify-content-center">

            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <h3 class="fw-bold">1</h3>
                        <h5 class="fw-semibold">Access the System</h5>
                        <p>Visit the EBMC Appointment System and login or create an account.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <h3 class="fw-bold">2</h3>
                        <h5 class="fw-semibold">Fill Out Appointment Details</h5>
                        <p>Select department, doctor, date & time, then submit your request.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <h3 class="fw-bold">3</h3>
                        <h5 class="fw-semibold">Wait for SMS Confirmation</h5>
                        <p>EBMC staff will review your request and notify you via SMS.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3">
    <small>&copy; {{ date('Y') }} EBMC Virac Hospital — Appointment System</small>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

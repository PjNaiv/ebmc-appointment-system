<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient | EBMC Appointment System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">

    <!-- TOP BAR -->
    <nav class="navbar navbar-light bg-white shadow-sm mb-4">
        <div class="container d-flex justify-content-between">
            <h4 class="m-0">EBMC Patient Portal</h4>
            <div>
                <strong>{{ auth()->user()->name }}</strong>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        {{ $slot }}
    </div>

</body>
</html>

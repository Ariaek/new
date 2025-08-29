<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $employee_name = $_POST['employee_name'];
    $days_worked = (int)$_POST['days_worked'];
    $daily_rate = (float)$_POST['daily_rate'];
    $cash_advance = (float)$_POST['cash_advance'];

    $gross_pay = $days_worked * $daily_rate;
    $net_pay = $gross_pay - $cash_advance;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payslip</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Payslip</h4>
        </div>
        <div class="card-body">
            <p><strong>Employee Name:</strong> <?= htmlspecialchars($employee_name) ?></p>
            <p><strong>Total Days of Work:</strong> <?= $days_worked ?></p>
            <p><strong>Daily Rate:</strong> ₱<?= number_format($daily_rate, 2) ?></p>
            <p><strong>Gross Pay:</strong> ₱<?= number_format($gross_pay, 2) ?></p>
            <p><strong>Cash Advance:</strong> ₱<?= number_format($cash_advance, 2) ?></p>
            <hr>
            <h5><strong>Net Pay:</strong> ₱<?= number_format($net_pay, 2) ?></h5>
        </div>
    </div>
</div>

</body>
</html>


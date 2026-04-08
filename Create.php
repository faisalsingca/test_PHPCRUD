<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    Employee System
    <a href="index.php">Home</a>
    <a href="create.php">Add Employee</a>
</nav>

<div class="container">
    <h2>Add Employee</h2>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $name         = $_POST['name'];
        $position     = $_POST['position'];
        $rate_per_day = $_POST['rate_per_day'];
        $start_date   = $_POST['start_date'];
        $end_date     = $_POST['end_date'];
        $days_absent  = $_POST['days_absent'];

        // Count total days between start and end date (inclusive)
        $start          = new DateTime($start_date);
        $end            = new DateTime($end_date);
        $diff           = $start->diff($end);
        $total_work_days = $diff->days + 1; // +1 to include the start day itself

        // Compute salary
        $worked_days = $total_work_days - $days_absent;
        $salary      = $worked_days * $rate_per_day;

        $sql = "INSERT INTO employees (name, position, rate_per_day, start_date, end_date, total_work_days, days_absent, salary)
                VALUES ('$name', '$position', '$rate_per_day', '$start_date', '$end_date', '$total_work_days', '$days_absent', '$salary')";

        if ($conn->query($sql)) {
            echo "<div class='alert'>Employee added successfully. Total work days: $total_work_days | Salary: $salary</div>";
        } else {
            echo "<div class='alert'>Error: " . $conn->error . "</div>";
        }
    }
    ?>

    <form method="POST" action="create.php">

        <label>Name</label>
        <input type="text" name="name" required>

        <label>Position</label>
        <select name="position">
            <option value="Manager">Manager</option>
            <option value="Cashier">Cashier</option>
        </select>

        <label>Rate Per Day</label>
        <input type="number" name="rate_per_day" required>

        <label>Start Date</label>
        <input type="date" name="start_date" required>

        <label>End Date</label>
        <input type="date" name="end_date" required>

        <label>Days Absent</label>
        <input type="number" name="days_absent" value="0" required>

        <input type="submit" value="Submit">
        <a href="index.php" class="btn">Cancel</a>

    </form>
</div>

</body>
</html>
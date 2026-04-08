<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    Employee System
    <a href="index.php">Home</a>
    <a href="create.php">Add Employee</a>
</nav>

<div class="container">
    <h2>Edit Employee</h2>

    <?php
    $id     = $_GET['id'];
    $sql    = "SELECT * FROM employees WHERE id = '$id'";
    $result = $conn->query($sql);
    $row    = $result->fetch_assoc();

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $name         = $_POST['name'];
        $position     = $_POST['position'];
        $rate_per_day = $_POST['rate_per_day'];
        $start_date   = $_POST['start_date'];
        $end_date     = $_POST['end_date'];
        $days_absent  = $_POST['days_absent'];

        // Recount total days between start and end date (inclusive)
        $start           = new DateTime($start_date);
        $end             = new DateTime($end_date);
        $diff            = $start->diff($end);
        $total_work_days = $diff->days + 1;

        // Recompute salary
        $worked_days = $total_work_days - $days_absent;
        $salary      = $worked_days * $rate_per_day;

        $sql = "UPDATE employees
                SET name            = '$name',
                    position        = '$position',
                    rate_per_day    = '$rate_per_day',
                    start_date      = '$start_date',
                    end_date        = '$end_date',
                    total_work_days = '$total_work_days',
                    days_absent     = '$days_absent',
                    salary          = '$salary'
                WHERE id = '$id'";

        if ($conn->query($sql)) {
            header("Location: index.php?updated=1");
            exit();
        } else {
            echo "<div class='alert'>Error: " . $conn->error . "</div>";
        }
    }
    ?>

    <form method="POST" action="edit.php?id=<?php echo $id; ?>">

        <label>Name</label>
        <input type="text" name="name" value="<?php echo $row['name']; ?>" required>

        <label>Position</label>
        <select name="position">
            <option value="Manager" <?php if ($row['position'] == 'Manager') echo 'selected'; ?>>Manager</option>
            <option value="Cashier" <?php if ($row['position'] == 'Cashier') echo 'selected'; ?>>Cashier</option>
        </select>

        <label>Rate Per Day</label>
        <input type="number" name="rate_per_day" value="<?php echo $row['rate_per_day']; ?>" required>

        <label>Start Date</label>
        <input type="date" name="start_date" value="<?php echo $row['start_date']; ?>" required>

        <label>End Date</label>
        <input type="date" name="end_date" value="<?php echo $row['end_date']; ?>" required>

        <label>Days Absent</label>
        <input type="number" name="days_absent" value="<?php echo $row['days_absent']; ?>" required>

        <input type="submit" value="Update">
        <a href="index.php" class="btn">Cancel</a>

    </form>
</div>

</body>
</html>
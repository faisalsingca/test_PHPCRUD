<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Employees</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    Employee System
    <a href="index.php">Home</a>
    <a href="create.php">Add Employee</a>
</nav>

<div class="container">
    <h2>Employee List</h2>

    <?php
    if (isset($_GET['deleted'])) {
        echo "<div class='alert'>Employee deleted.</div>";
    }
    if (isset($_GET['updated'])) {
        echo "<div class='alert'>Employee updated.</div>";
    }
    if (isset($_GET['added'])) {
        echo "<div class='alert'>Employee added.</div>";
    }
    ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Position</th>
            <th>Rate/Day</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Total Days</th>
            <th>Absent</th>
            <th>Salary</th>
            <th>Action</th>
        </tr>

        <?php
        $sql    = "SELECT * FROM employees";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['id']              . "</td>";
                echo "<td>" . $row['name']            . "</td>";
                echo "<td>" . $row['position']        . "</td>";
                echo "<td>" . $row['rate_per_day']    . "</td>";
                echo "<td>" . $row['start_date']      . "</td>";
                echo "<td>" . $row['end_date']        . "</td>";
                echo "<td>" . $row['total_work_days'] . "</td>";
                echo "<td>" . $row['days_absent']     . "</td>";
                echo "<td>" . $row['salary']          . "</td>";
                echo "<td>
                        <a href='edit.php?id=" . $row['id'] . "' class='btn'>Edit</a>
                        <a href='delete.php?id=" . $row['id'] . "' class='btn'
                           onclick=\"return confirm('Are you sure you want to delete this employee?')\">Delete</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='10'>No employees found.</td></tr>";
        }
        ?>

    </table>
</div>

</body>
</html>
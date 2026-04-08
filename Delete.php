<?php
include 'config.php';

$id  = $_GET['id'];
$sql = "DELETE FROM employees WHERE id = '$id'";

if ($conn->query($sql)) {
    header("Location: index.php?deleted=1");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>
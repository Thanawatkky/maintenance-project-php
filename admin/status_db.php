<?php
session_start();
require '../db.php';

if (isset($_GET['id']) && isset($_GET['st'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $st = mysqli_real_escape_string($conn, $_GET['st']);
    
    if ($st == 'in_progress') {
        // Assign Technician
        $tech = isset($_GET['tech_name']) ? mysqli_real_escape_string($conn, $_GET['tech_name']) : 'Admin';
        $sql = "UPDATE repairs SET status = '$st', technician_name = '$tech' WHERE id = '$id'";
        if(mysqli_query($conn, $sql)) {
            if(isset($_GET['ref']) && $_GET['ref'] == 'manage') {
                header("Location: manage_repairs.php");
            } else {
                header("Location: index.php");
            }
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } elseif ($st == 'completed') {
        // Complete Job
        $solution = isset($_GET['solution_detail']) ? mysqli_real_escape_string($conn, $_GET['solution_detail']) : '';
        // 1. Update repairs first
        $updateSql = "UPDATE repairs SET status = '$st', complete_date = NOW(), solution_detail = '$solution' WHERE id = '$id'";
        if(mysqli_query($conn, $updateSql)) {
            if(isset($_GET['ref']) && $_GET['ref'] == 'manage') {
                header("Location: manage_repairs.php");
            } else {
                header("Location: index.php");
            }
        } else {
            echo "Error: " . mysqli_error($conn);
        }
        
    } else {
        // Cancelled or other
        // 1. Update repairs
        $updateSql = "UPDATE repairs SET status = '$st' WHERE id = '$id'";
        if(mysqli_query($conn, $updateSql)) {
            if(isset($_GET['ref']) && $_GET['ref'] == 'manage') {
                header("Location: manage_repairs.php");
            } else {
                header("Location: index.php");
            }
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }

    
} else {
    header("Location: index.php");
}
?>
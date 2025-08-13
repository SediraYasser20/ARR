<?php
require 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Start a transaction
    $pdo->beginTransaction();

    try {
        // Delete from class_student table
        $stmt = $pdo->prepare("DELETE FROM class_student WHERE student_id = ?");
        $stmt->execute([$id]);

        // Delete from attendance table
        $stmt = $pdo->prepare("DELETE FROM attendance WHERE student_id = ?");
        $stmt->execute([$id]);

        // Delete from students table
        $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
        $stmt->execute([$id]);

        // Commit the transaction
        $pdo->commit();

        header("Location: students_list.php?msg=تم حذف الطالب بنجاح");
        exit;
    } catch (Exception $e) {
        // Rollback the transaction if something failed
        $pdo->rollBack();
        echo "Failed: " . $e->getMessage();
    }
} else {
    header("Location: students_list.php");
    exit;
}
?>

<?php
require 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Start a transaction
    $pdo->beginTransaction();

    try {
        // Delete from class_student table
        $stmt = $pdo->prepare("DELETE FROM class_student WHERE class_id = ?");
        $stmt->execute([$id]);

        // Delete from attendance table
        $stmt = $pdo->prepare("DELETE FROM attendance WHERE session_id IN (SELECT id FROM sessions WHERE class_id = ?)");
        $stmt->execute([$id]);

        // Delete from sessions table
        $stmt = $pdo->prepare("DELETE FROM sessions WHERE class_id = ?");
        $stmt->execute([$id]);

        // Delete from classes table
        $stmt = $pdo->prepare("DELETE FROM classes WHERE id = ?");
        $stmt->execute([$id]);

        // Commit the transaction
        $pdo->commit();

        header("Location: classes_list.php?msg=تم حذف الفصل بنجاح");
        exit;
    } catch (Exception $e) {
        // Rollback the transaction if something failed
        $pdo->rollBack();
        echo "Failed: " . $e->getMessage();
    }
} else {
    header("Location: classes_list.php");
    exit;
}
?>

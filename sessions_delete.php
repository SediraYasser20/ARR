<?php
require 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Start a transaction
    $pdo->beginTransaction();

    try {
        // Delete from attendance table
        $stmt = $pdo->prepare("DELETE FROM attendance WHERE session_id = ?");
        $stmt->execute([$id]);

        // Delete from sessions table
        $stmt = $pdo->prepare("DELETE FROM sessions WHERE id = ?");
        $stmt->execute([$id]);

        // Commit the transaction
        $pdo->commit();

        header("Location: sessions_list.php?msg=تم حذف الجلسة بنجاح");
        exit;
    } catch (Exception $e) {
        // Rollback the transaction if something failed
        $pdo->rollBack();
        echo "Failed: " . $e->getMessage();
    }
} else {
    header("Location: sessions_list.php");
    exit;
}
?>

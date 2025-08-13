<?php require_once 'config.php'; ?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>نظام تسجيل الحضور</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 0;
            background-color: #f8f9fa;
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2, h3 {
            color: #007bff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #dee2e6;
            text-align: right;
        }
        th {
            background-color: #007bff;
            color: #fff;
        }
        a.btn {
            display: inline-block;
            padding: 8px 12px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        a.btn:hover {
            background-color: #0056b3;
        }
        a.btn-danger {
            background-color: #dc3545;
        }
        a.btn-danger:hover {
            background-color: #c82333;
        }
        nav {
            background-color: #343a40;
            padding: 10px 0;
            text-align: center;
        }
        nav a {
            color: #fff;
            text-decoration: none;
            padding: 10px 15px;
            margin: 0 5px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        nav a:hover {
            background-color: #495057;
        }
        hr {
            border: 0;
            border-top: 1px solid #dee2e6;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9em;
            color: #6c757d;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }
        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }
        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }
    </style>
</head>
<body>
<div class="container">
    <h2 style="text-align: center;">نظام تسجيل الحضور والغياب</h2>
    <nav>
        <a href="index.php">الرئيسية</a>
        <a href="classes_list.php">الفصول الدراسية</a>
        <a href="students_list.php">الطلاب</a>
        <a href="sessions_list.php">الجلسات</a>
        <a href="attendance.php">تسجيل الحضور</a>
        <a href="report_class.php">تقارير الفصول</a>
        <a href="report_student.php">تقارير الطلاب</a>
    </nav>
    <hr>

<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Management</title>
    <style>
        * { box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }
        body { margin: 0; background: #f4f6f8; color: #222; }
        nav {
            background: #1f2937; color: white; padding: 14px 24px;
            display: flex; gap: 20px; align-items: center;
        }
        nav a { color: white; text-decoration: none; font-weight: 500; }
        nav a:hover { color: #93c5fd; }
        nav .brand { font-size: 18px; font-weight: 700; margin-right: auto; }

        main { max-width: 960px; margin: 30px auto; padding: 0 20px; }
        h1 { margin-top: 0; }

        .alert {
            padding: 12px 16px; border-radius: 6px; margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
        .alert-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

        table {
            width: 100%; border-collapse: collapse; background: white;
            border-radius: 8px; overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        th { background: #f9fafb; font-size: 13px; text-transform: uppercase; letter-spacing: 0.4px; color: #6b7280; }
        tr:last-child td { border-bottom: none; }

        .btn {
            display: inline-block; padding: 8px 14px; border-radius: 6px;
            text-decoration: none; font-size: 14px; cursor: pointer;
            border: none; font-weight: 500;
        }
        .btn-primary { background: #2563eb; color: white; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-warning { background: #f59e0b; color: white; }
        .btn-danger  { background: #dc2626; color: white; }
        .btn-secondary { background: #e5e7eb; color: #374151; }

        form { background: white; padding: 24px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        label { display: block; margin-bottom: 6px; font-weight: 500; font-size: 14px; }
        input, select {
            width: 100%; padding: 10px 12px; border: 1px solid #d1d5db;
            border-radius: 6px; font-size: 14px; margin-bottom: 16px;
        }
        input:focus { outline: 2px solid #2563eb; border-color: #2563eb; }

        .actions { display: flex; gap: 8px; }
        .empty { text-align: center; padding: 40px; color: #6b7280; }
    </style>
</head>
<body>
<nav>
    <div class="brand">🎓 Student Management</div>
    <a href="index.php">All Students</a>
    <a href="create.php">+ Add Student</a>
</nav>
<main>

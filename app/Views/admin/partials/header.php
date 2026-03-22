<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin Panel') ?></title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f3f3;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        .admin-sidebar {
            width: 240px;
            background: #1f1f1f;
            color: white;
            padding: 24px 16px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
        }

        .admin-brand {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .admin-greeting {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 35px;
        }

        .admin-menu {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .admin-menu a {
            color: white;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 8px;
            display: block;
            transition: 0.2s ease;
        }

        .admin-menu a:hover,
        .admin-menu a.active {
            background: white;
            color: #111;
            font-weight: 600;
        }

        .logout-link {
            position: absolute;
            bottom: 30px;
            left: 16px;
            right: 16px;
        }

        .logout-link a {
            color: white;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 8px;
            display: block;
            background: #2a2a2a;
        }

        .admin-content {
            margin-left: 240px;
            width: calc(100% - 240px);
            padding: 30px;
        }

        .page-card {
            background: white;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 16px;
        }

        .placeholder-box {
            padding: 20px;
            background: #fafafa;
            border: 1px solid #ddd;
            border-radius: 10px;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table th,
        .admin-table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        .btn {
            display: inline-block;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-green {
            background: #26a637;
            color: white;
        }

        .btn-blue {
            background: #2f80ed;
            color: white;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .stat-box {
            border-radius: 14px;
            padding: 24px;
            color: white;
            font-size: 20px;
            font-weight: bold;
        }

        .stat-blue {
            background: #2f80ed;
        }

        .stat-green {
            background: #27ae60;
        }

        .stat-dark {
            background: #1f1f1f;
        }
    </style>
</head>
<body>
<div class="admin-layout">
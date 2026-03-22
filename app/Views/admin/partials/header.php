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
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .admin-greeting {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 40px;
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
        }

        .page-title {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<div class="admin-layout">
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin Panel') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}
body {
    font-family: 'Poppins', sans-serif;
    letter-spacing: 0.2px;
}
        body { background: #f4f4f4; color: #111; }
        .admin-layout { display: flex; min-height: 100vh; }
        .admin-sidebar {
            width: 250px;
            background: #1f1f1f;
            color: #fff;
            padding: 24px 16px;
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
        }
        .brand { font-size: 24px; font-weight: 700; margin-bottom: 16px; }
        .greeting { font-size: 26px; font-weight: 700; margin-bottom: 32px; }
        .menu { display: flex; flex-direction: column; gap: 10px; }
        .menu a {
            color: #fff;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 10px;
            display: block;
        }
        .menu a:hover, .menu a.active {
            background: #fff;
            color: #111;
            font-weight: 700;
        }
        .logout-box { position: absolute; left: 16px; right: 16px; bottom: 24px; }
        .logout-box a {
            display: block;
            background: #2c2c2c;
            color: #fff;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 10px;
        }
        .admin-content {
            margin-left: 250px;
            width: calc(100% - 250px);
            padding: 28px;
        }
        .page-title {
            font-size: 30px;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .card {
            background: #fff;
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
            margin-bottom: 22px;
        }
        .section-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }
        .stat-box {
            border-radius: 16px;
            padding: 24px;
            color: #fff;
        }
        .stat-box small {
            display: block;
            font-size: 14px;
            margin-bottom: 8px;
            opacity: 0.95;
        }
        .stat-box h2 {
            font-size: 34px;
            margin: 0;
        }
        .blue { background: #2f80ed; }
        .green { background: #27ae60; }
        .dark { background: #1f1f1f; }
        .table-wrap { overflow-x: auto; }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
            vertical-align: middle;
            font-size: 14px;
        }
        th { background: #f7f7f7; }
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }
        .badge-active { background: #d4f5dd; color: #1e7e34; }
        .badge-expired { background: #ffe0e0; color: #b02a37; }
        .badge-inactive { background: #ececec; color: #555; }
        .btn, button.btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 10px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-weight: 700;
        }
        .btn-blue { background: #2f80ed; color: #fff; }
        .btn-green { background: #27ae60; color: #fff; }
        .btn-red { background: #d64545; color: #fff; }
        .flash-success, .flash-error {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
        }
        .flash-success { background: #e8f8ec; color: #1e7e34; }
        .flash-error { background: #ffe7e7; color: #b02a37; }
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; margin-bottom: 8px; font-weight: 700; }
        .form-control {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #ccc;
            border-radius: 10px;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .muted { color: #666; font-style: italic; }
        .bar-group { margin-bottom: 14px; }
        .bar-label { display: flex; justify-content: space-between; margin-bottom: 6px; font-weight: 700; }
        .bar-bg {
            width: 100%;
            height: 16px;
            background: #ebebeb;
            border-radius: 999px;
            overflow: hidden;
        }
        .bar-fill {
            height: 100%;
            background: #2f80ed;
            border-radius: 999px;
        }
        @media (max-width: 900px) {
            .stats-grid, .grid-2 { grid-template-columns: 1fr; }
            .admin-sidebar { position: static; width: 100%; height: auto; }
            .admin-content { margin-left: 0; width: 100%; }
            .admin-layout { flex-direction: column; }
            .logout-box { position: static; margin-top: 18px; }
        }
    </style>
</head>
<body>
<div class="admin-layout">
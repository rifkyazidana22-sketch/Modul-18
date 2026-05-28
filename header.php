<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Source Sans Pro', Arial, sans-serif;
            background: #f4f6f9;
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: #343a40;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
        }

        .sidebar-brand {
            background: #212529;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid #4b545c;
        }

        .sidebar-brand span {
            color: white;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .sidebar-brand i {
            color: #1abc9c;
            font-size: 22px;
        }

        .sidebar-menu {
            padding: 10px 0;
        }

        .menu-label {
            color: #8a9bb0;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
            padding: 12px 20px 6px;
            text-transform: uppercase;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 20px;
            color: #c2c7d0;
            text-decoration: none;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: #2c3136;
            color: white;
        }

        .sidebar a.active {
            background: #1abc9c;
            color: white;
        }

        .sidebar a i {
            width: 18px;
            text-align: center;
            font-size: 14px;
        }

        .sidebar hr {
            border-color: #4b545c;
            margin: 8px 0;
        }

        /* MAIN */
        .main {
            margin-left: 250px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* TOPBAR */
        .topbar {
            background: white;
            padding: 12px 24px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar .page-title {
            font-size: 16px;
            font-weight: 600;
            color: #343a40;
        }

        .topbar .user-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #6c757d;
        }

        .topbar .user-info .badge {
            font-size: 11px;
        }

        /* CONTENT */
        .content {
            flex: 1;
            padding: 24px;
        }

        /* FOOTER */
        .footer {
            background: white;
            border-top: 1px solid #dee2e6;
            padding: 12px 24px;
            text-align: center;
            font-size: 13px;
            color: #6c757d;
        }

        /* CARD */
        .card {
            border: none;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
            border-radius: 6px;
        }

        .card-header {
            background: white;
            border-bottom: 1px solid #f0f0f0;
            font-weight: 600;
            font-size: 14px;
            color: #343a40;
            padding: 14px 18px;
        }

        /* TABLE */
        .table th {
            font-size: 13px;
            font-weight: 600;
        }

        .table td {
            font-size: 13px;
            vertical-align: middle;
        }

        /* BUTTON */
        .btn-sm {
            font-size: 12px;
            padding: 4px 10px;
        }
    </style>
</head>
<body>
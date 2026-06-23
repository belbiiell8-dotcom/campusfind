<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' . APP_NAME : APP_NAME; ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom Style Accent -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f6f8fb;
            color: #2c3e50;
        }
        .navbar-brand {
            font-weight: 700;
            color: #0d6efd !important;
        }
        .main-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            background-color: #ffffff;
        }
        .btn-primary {
            border-radius: 8px;
            font-weight: 500;
        }
        .nav-link.active {
            color: #0d6efd !important;
            font-weight: 600;
        }
        .similarity-badge {
            font-size: 0.9em;
            padding: 6px 12px;
            border-radius: 50px;
        }
        .footer-text {
            color: #7f8c8d;
        }
    </style>
</head>
<body>

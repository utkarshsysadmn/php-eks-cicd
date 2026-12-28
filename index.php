<?php
$appName = "PHP EKS CI/CD Demo";
$environment = getenv("APP_ENV") ?: "Development";
$version = getenv("APP_VERSION") ?: "1.0.0";
$hostname = gethostname();
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($appName); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 40px;
        }
        .container {
            background: white;
            max-width: 650px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
        }
        h1 { color: #2563eb; }
        p { font-size: 18px; }
    </style>
</head>
<body>
    <div class="container">
        <h1><?php echo htmlspecialchars($appName); ?></h1>
        <p><strong>Environment:</strong> <?php echo htmlspecialchars($environment); ?></p>
        <p><strong>Application Version:</strong> <?php echo htmlspecialchars($version); ?></p>
        <p><strong>PHP Version:</strong> <?php echo PHP_VERSION; ?></p>
        <p><strong>Web Server:</strong> Apache</p>
        <p><strong>Hostname:</strong> <?php echo htmlspecialchars($hostname); ?></p>
    </div>
</body>
</html>
<!-- GitHub webhook automation test -->

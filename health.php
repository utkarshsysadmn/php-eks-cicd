<?php

header("Content-Type: application/json");

echo json_encode([
    "status" => "healthy",
    "application" => "PHP EKS CI/CD Demo",
    "version" => getenv("APP_VERSION") ?: "1.0.0",
    "hostname" => gethostname()
]);


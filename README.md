# PHP EKS CI/CD Demo

A PHP 8.3 application running on Apache.

## Features
- PHP application
- Docker containerization
- Health check endpoint
- Environment variables
- Kubernetes deployment planned
- Jenkins CI/CD planned
- AWS ECR and EKS planned
- Helm, Prometheus and Grafana planned

## Run locally

docker build -t php-eks-cicd:v1 .
docker run -d --name php-eks-cicd-test -p 8082:80 php-eks-cicd:v1

## URLs
- Application: http://localhost:8082
- Health: http://localhost:8082/health.php

output "ecr_repository_name" {
  description = "Name of the ECR repository"
  value       = aws_ecr_repository.php_app.name
}

output "ecr_repository_url" {
  description = "URL of the ECR repository"
  value       = aws_ecr_repository.php_app.repository_url
}

output "ecr_repository_arn" {
  description = "ARN of the ECR repository"
  value       = aws_ecr_repository.php_app.arn
}

output "ecr_registry_id" {
  description = "AWS account ID owning the repository"
  value       = aws_ecr_repository.php_app.registry_id
}

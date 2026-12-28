resource "aws_ecr_repository" "php_app" {
  name                 = "php-eks-cicd"
  image_tag_mutability = "MUTABLE"

  image_scanning_configuration {
    scan_on_push = true
  }

  encryption_configuration {
    encryption_type = "AES256"
  }

  tags = {
    Name        = "php-eks-cicd"
    Project     = "php-eks-cicd"
    Environment = "learning"
    ManagedBy   = "Terraform"
  }
}

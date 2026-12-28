terraform {
  backend "s3" {
    bucket       = "devops-jenkins-terraform-state-419676625339"
    key          = "php-eks-cicd/ecr/terraform.tfstate"
    region       = "us-east-1"
    encrypt      = true
    use_lockfile = true
  }
}

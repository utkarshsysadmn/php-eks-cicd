pipeline {
    agent any

    environment {
        IMAGE_NAME       = 'php-eks-cicd'
        AWS_REGION       = 'us-east-1'
        AWS_ACCOUNT_ID   = '419676625339'
        ECR_REPOSITORY   = 'php-eks-cicd'
        ECR_REGISTRY     = '419676625339.dkr.ecr.us-east-1.amazonaws.com'
        ECR_IMAGE        = '419676625339.dkr.ecr.us-east-1.amazonaws.com/php-eks-cicd'
    }

    options {
        timestamps()
        skipDefaultCheckout(true)
    }

    stages {

        stage('Checkout') {
            steps {
                checkout scm
            }
        }

        stage('Validate') {
            steps {
                sh '''
                    set -eu
                    test -f Dockerfile
                    test -f index.php
                    test -f health.php
                    echo "Application validation passed"
                '''
            }
        }

        stage('Docker Build') {
            steps {
                sh '''
                    set -eu

                    docker build \
                      -t ${IMAGE_NAME}:${BUILD_NUMBER} \
                      -t ${IMAGE_NAME}:latest .

                    docker images ${IMAGE_NAME}
                '''
            }
        }

        stage('ECR Login') {
            steps {
                sh '''
                    set -eu

                    aws ecr get-login-password \
                      --region ${AWS_REGION} \
                    | docker login \
                      --username AWS \
                      --password-stdin ${ECR_REGISTRY}
                '''
            }
        }

        stage('Push Image to ECR') {
            steps {
                sh '''
                    set -eu

                    docker tag \
                      ${IMAGE_NAME}:${BUILD_NUMBER} \
                      ${ECR_IMAGE}:${BUILD_NUMBER}

                    docker tag \
                      ${IMAGE_NAME}:latest \
                      ${ECR_IMAGE}:latest

                    docker push ${ECR_IMAGE}:${BUILD_NUMBER}
                    docker push ${ECR_IMAGE}:latest

                    echo "Docker images pushed successfully to ECR"
                '''
            }
        }
    }

    post {
        always {
            sh '''
                docker logout ${ECR_REGISTRY} || true
            '''
        }

        success {
            echo 'CI/CD build and ECR push completed successfully!'
        }

        failure {
            echo 'Pipeline failed. Check the console logs.'
        }
    }
}

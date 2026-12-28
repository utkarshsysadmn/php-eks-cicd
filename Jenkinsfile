pipeline {
    agent any

    environment {
        IMAGE_NAME = 'php-eks-cicd'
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
                    docker build \
                      -t ${IMAGE_NAME}:${BUILD_NUMBER} \
                      -t ${IMAGE_NAME}:latest .

                    docker images ${IMAGE_NAME}
                '''
            }
        }
    }

    post {
        success {
            echo 'Docker build completed successfully!'
        }
        failure {
            echo 'Pipeline failed!'
        }
    }
}

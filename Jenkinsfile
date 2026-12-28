pipeline {
    agent any

    options {
        timestamps()
        skipDefaultCheckout(true)
    }

    stages {

        stage('Checkout') {
            steps {
                checkout scm

                sh '''
                    echo "GitHub checkout successful"
                    git rev-parse --short HEAD
                    ls -la
                '''
            }
        }

        stage('Validate Application') {
            steps {
                sh '''
                    set -eu

                    test -f Dockerfile
                    test -f index.php
                    test -f health.php
                    test -f .dockerignore

                    echo "Application validation successful"
                    grep 'APP_VERSION' Dockerfile
                '''
            }
        }

        stage('Docker Environment Check') {
            steps {
                sh '''
                    set -eu

                    echo "Checking Jenkins user..."
                    whoami

                    echo "Checking Docker CLI..."
                    command -v docker
                    docker --version

                    echo "Checking Docker daemon access..."
                    docker info

                    echo "Docker is accessible from Jenkins!"
                '''
            }
        }
    }

    post {
        success {
            echo 'CI pipeline completed successfully!'
        }

        failure {
            echo 'Pipeline failed. Check the console logs.'
        }
    }
}

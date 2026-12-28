pipeline {
    agent any

    options {
        timestamps()
    }

    stages {

        stage('Checkout') {
            steps {
                checkout scm

                sh '''
                    echo "GitHub source code checkout successful"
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

                    echo "All required application files are present."
                    echo "Application version:"
                    grep 'APP_VERSION' Dockerfile
                '''
            }
        }
    }

    post {
        success {
            echo 'CI pipeline completed successfully!'
        }

        failure {
            echo 'CI pipeline failed. Check the console logs.'
        }
    }
}

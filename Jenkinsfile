pipeline {
    agent any

    stages {
        stage('Build') {
            steps {
                echo "Build stage is running"
                // Example build step
                sh 'echo Compiling source code...'   // For Linux/macOS agent
                // bat 'echo Compiling source code...' // Use this for Windows agent
            }
        }

        stage('Test') {
            steps {
                echo "Test stage is running"
                // Example test step
                sh 'echo Running unit tests...'
            }
        }

        stage('Deploy') {
            steps {
                echo "Deploy stage is running"
                // Example deploy step
                sh 'echo Deploying application...'
            }
        }
    }

    post {
        always {
            echo "Pipeline completed."
        }
        success {
            echo "Pipeline succeeded! 🎉"
        }
        failure {
            echo "Pipeline failed! ❌"
        }
    }
}

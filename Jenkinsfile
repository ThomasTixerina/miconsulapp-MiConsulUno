//Jenkinsfile

def projectChanged = false;

pipeline{
    agent { label 'miconsul-builder'}
    triggers { pollSCM('H/1 * * * *')} // Poll this branch every 1 minute

    stages {
        stage("Checkout"){
            steps{
                script{
                    echo "Checkout the application for env ${env.BRANCH_NAME}"
                    echo "Checking if config.toml file was changed..."
                    def changedFiles = sh(script: "git diff --name-only HEAD HEAD~1", returnStdout: true).trim().split('\n')
                    projectChanged = changedFiles.contains('config.toml')
    
                    if (!projectChanged){
                        echo "No changes were made to config.toml file. Exiting pipeline..."
                        currentBuild.result = 'SUCCESS'
                        return
                    } else {
                        echo "Detected change in config.toml. Proceeding with the pipeline..."
                    }
                }
            }
        }
        stage("Get pipeline secrets"){
            when {expression { projectChanged }}
            steps{
                script{

                    echo 'Getting the branch name for retrieving secrets'
                    def branch = env.BRANCH_NAME
                    echo "Found branch: ${branch}"
                
                    echo 'Retrieving the secrets'
                    try{
                        echo 'Inside the try'
                        withCredentials([
                            secretText(credentialsId: "MICOSUL-PHP-${branch}/MYSQL_HOST", variable: 'MYSQL_HOST'),
                            secretText(credentialsId: "MICOSUL-PHP-${branch}/MYSQL_USER", variable: 'MYSQL_USER'),
                            secretText(credentialsId: "MICOSUL-PHP-${branch}/MYSQL_PASSWORD", variable: 'MYSQL_PASSWORD'),
                            secretText(credentialsId: "MICOSUL-PHP-${branch}/MYSQL_DB", variable: 'MYSQL_DB'),
                            secretText(credentialsId: "MICOSUL-MYSQL-${branch}/MYSQL_ROOT_PASSWORD", variable: 'MYSQL_ROOT_PASSWORD'),
                            secretText(credentialsId: "MICOSUL-MYSQL-${branch}/MYSQL_DATABASE", variable: 'MYSQL_DATABASE'),
                        ]){
                            // Export as environment variables for use in shell
                            env.MYSQL_HOST = MYSQL_HOST
                            env.MYSQL_USER = MYSQL_USER
                            env.MYSQL_PASSWORD = MYSQL_PASSWORD
                            env.MYSQL_DB = MYSQL_DB
                            env.MYSQL_ROOT_PASSWORD = MYSQL_ROOT_PASSWORD
                            env.MYSQL_DATABASE = MYSQL_DATABASE
                        }
                        echo 'Retrieved secrets for pipeline'
                    }
                    catch(Exception err){
                        echo "Deployment failed! Error details below:"
                        // Log the error message to the console
                        echo "Error message: ${err.getMessage()}"
                        
                        // (Optional) Mark the build as FAILED immediately
                        currentBuild.result = 'FAILURE'
                    }
                    
                }
            }
        }
        stage("Get Env and define dynamic variables"){
            when {expression { projectChanged }}
            steps{
                script{
                    def branch = env.BRANCH_NAME
                    def branch_name
                    def php_container_name
                    def php_contaier_args
                    def php_container_port
                    def mysql_container_name
                    def mysql_container_args
                    def mysql_container_port

                    switch(branch) {
                        case 'main':
                            branch_name = "prod"
                            php_container_port = 9000
                            mysql_container_port = 9001
                            break
                        case 'uat':
                            branch_name = "uat"
                            php_container_port = 8000
                            mysql_container_port = 8001
                        case 'dev':
                            branch_name = "dev"
                            php_conatiner_port = 7000
                            mysql_container_port = 7001
                        default:
                            echo "No environment was detected please review the branch that was triggered: ${branch}"
                            error("Error getting the environment, exiting the pipeline")
                    }

                    php_container_name = "miconsul-php-apache-${branch_name}"
                    env.PHP_CONTAINER_ARGS = "--name ${php_container_name} -d -p ${php_container_port}:80"
                    
                    echo "Defined container name: ${php_container_name}"
                    echo "Defined container args as: ${env.PHP_CONTAINER_ARGS}"
                }
            }
        }
        stage("Extract Version"){
            when {expression { projectChanged }}
            steps{
                script{
                    env.VERSION = sh(
                        script: 'grep "version" config.toml | cut -d\'=\' -f2 | tr -d \' "\'', 
                        returnStdout: true
                    ).trim()
                    
                    echo "Detected version: ${env.VERSION}"
                }
            }
        }
        stage("Build"){
            when {expression { projectChanged }}
            steps{
                script{
                    echo 'Pending'
                }
            }
        }
        stage("Deploy"){
            when {expression { projectChanged }}
            steps{
                script{
                    echo 'Pending'
                }
            }
        }
    }
}
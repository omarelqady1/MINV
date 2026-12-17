<?php

namespace App;



class Auth{
    public function signUp()
    {
        if(isset($_POST['signUpBtn'])){

            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $hashPassword = \password_hash($password, PASSWORD_DEFAULT);
            $confirmPassword = $_POST['confirm_password'];
            
            if($confirmPassword != $password){
                \App\Alert::printMessage("please confirm the password right", "danger");
                return;
            }

            $myDB = new DB();
            $insertQuery = "INSERT INTO `user` (name, email, password) VALUES (?, ?, ?)";

            $prepareStmt = $myDB->connection->prepare($insertQuery);
            $prepareStmt->bind_param('sss', $username, $email, $hashPassword);

            $checkQuery = $prepareStmt->execute();

            if($checkQuery){
                header("Location: SignIn.php?signUpFinished=1");
            } 
            else{
                \App\Alert::printMessage("please confirm the password right", "danger");
            }
        }
    }
    public function signIn()
    {
        if(isset($_POST['logInBtn'])){
            $email = $_POST['email'];
            $password = $_POST['password'];

            $myDB = new DB();
            $selectQuery = "SELECT * FROM `user` WHERE email = ?";
            $prepareObj = $myDB->connection->prepare($selectQuery);

            $check = $prepareStmt->bind_param('s', $email);
            $prepareStmt->execute();

            if(!$check){
                \App\Alert::printMessage("Something wrong happend", "danger");
                return;
            }
            
            $resultObj = $prepareObj->get_result();

            if(!$resultObj->num_rows){
                \App\Alert::printMessage("No user with this email", "danger");
                return;
            }

            $row = $resultObj->fetch_assoc();

            $dbPassword = $row['password'];
            if(!\password_verify($password, $dbPassword)){
                \App\Alert::printMessage("Password Incorrect", "danger");
                return;                
            }


        }
    }
    public function signOut()
    {
        
    }
}
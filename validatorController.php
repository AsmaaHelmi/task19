<?php
require 'Validator.php';
if($_SERVER['REQUEST_METHOD']=="POST"){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $confirmedPassword=$_POST['confirmedPassword'];


}

$validator->required($name,"name");
$validator->minValue($name,"name",1);
$validator->maxValue($name,"name",20);
$validator->required($email,"email");
$validator->required($password,"password");
$validator->validatePassword($password);
$validator->required($confirmedPassword,"confirmedPassword");
$validator->confirmed($confirmedPassword,$password,"confirmedPassword");
$errors=$validator->getErrors();
if(empty($errors)){
    echo "success";
}else
{print_r($errors);}



<?php
include "../../tools/ReadUrl.php";
include "../../tools/curlFuntion.php";

$username = $_POST["username"];
$password = $_POST["password"];
session_start();

$url = strval(UrlSite2()).'/Users/login/login.php';

$data = array(
    'username' => filter_var($username, FILTER_SANITIZE_EMAIL),
    'password' =>  base64_encode($password)
);

try {
    $response = CurlCall($url,$data);
    
    //curl_close($ch);

if ($response === false) {
    header("Location: ../../index.php?error=2");
    exit;
} else {
    $_SESSION['jwt'] = strval($response);
    $_SESSION['Mail'] = $username;

    //echo $response;

    if ($_SESSION['jwt'] == "Error") {
        header("Location: ../../index.php?error=2");
        exit();
    } else {
        header("Location: ../../views/home/home.php");
        exit();
    }
}
} catch (\Throwable $th) {
    header("Location: ../../index.php?error=3");
}finally{
    curl_close($ch);
}

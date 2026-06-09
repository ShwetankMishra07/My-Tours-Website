<?php
if(isset($name) || isset($email) || isset($phone) || isset($subject) || isset($message)){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $subject=$_POST['subject'];
    $message=$_POST['message'];

    //database connection

    $conn = new mysqli('127.0.0.1','root','','booking');
    if($conn->connect_error){
        die('Connection Failed : '.$conn->connect_error);
    }
    else{
        $stmt = $conn->prepare("insert into  booked(name,email,phone,subject,message)values(?,?,?,?,?)");
        $stmt->bind_param("ssiss",$name,$email,$phone,$subject,$message);
        $stmt->execute();
        echo "Your data has ben recorded.We will contact you for further process...";
        $stmt->close();
        $conn->lose();
    }
}
?>

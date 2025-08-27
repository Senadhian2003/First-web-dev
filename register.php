<?php

$fullname = $_POST['fullname'];
$email  = $_POST['email'];
$username = $_POST['username'];
$password = $_POST['password'];




if (!empty($fullname) || !empty($email) || !empty($username) || !empty($password) )
{

$host = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "login";



// Create connection
$conn = mysqli_connect($host, $dbusername, $dbpassword, $dbname);

if (mysqli_connect_error()){
  die('Connect Error ('. mysqli_connect_errno() .') '
    . mysqli_connect_error());
}
else{
  $SELECT = "SELECT email From signup Where email = ? Limit 1";
  $INSERT = "INSERT Into signup (fullname , email ,username,password)values(?,?,?,?)";

//Prepare statement

     $stmt = $conn->prepare($SELECT);

     $stmt->bind_param("s", $email);
     $stmt->execute();

     $stmt->bind_result($email);
     $stmt->store_result();

     $rnum = $stmt->num_rows;



     //checking username
      if ($rnum==0) {
  //    $stmt->close();


      $stmt1 = $conn->prepare("INSERT Into signup (fullname , email ,username,password)values(?,?,?,?)");

      $stmt1->bind_param('ssss', $fullname , $email ,$username,$password);
      $stmt1->execute();



      echo "New record inserted sucessfully";
    }
      else {
      echo "Someone already register using this email";
     }


     $conn->close();
}
} else {
 echo "All field are required";
 die();
}
?>

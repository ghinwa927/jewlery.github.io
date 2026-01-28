
<?php

//define("db_server","sql100.infinityfree.com");
//define("db_user","if0_37987100");
//define("db_password","YezEGrexcfm9");
//define("db_dname","if0_37987100_jewelry");


define("db_server","localhost");
define("db_user","root");
define("db_password","");
define("db_dname","jewelry");

$conn = mysqli_connect(db_server,db_user,db_password,db_dname);
 
if(!$conn){
    alert("error connecting the server".mysqli_connect_error());
}

$db= new mysqli(db_server,db_user,db_password,db_dname);

if($db -> connect_error){
    die("connection failed: ". $db->connect_error);
}
?>
<?php

//update_is_type_status.php

include_once('inc/database_connection.php');

session_start();
//check the typing
if( $_POST["cur"] !== '' ){
echo "is not empty!!";
}else{
    echo "is empty!!";
}
$check = $connect->prepare("SELECT * FROM login WHERE user_id=? LIMIT 1 ");
$check->execute(array($_POST["cur"]));
$rows = $check->fetchAll();
$count = count($rows);
    if( $count > 0 ){
        foreach($rows as $row){
            $username = $row['username'];
         
        }
     

        $update_typing = $connect->prepare("UPDATE typing SET user_to=? WHERE user_from=?  ");
        $update_typing->execute(array($username,$_SESSION['username']));

    }else{
        $username='';
        $update_typing = $connect->prepare("UPDATE typing SET user_to=? WHERE user_from=?  ");
        $update_typing->execute(array($username,$_SESSION['username']));
    }
    

    


//

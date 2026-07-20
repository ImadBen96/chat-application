<?php

//fetch_user_chat_history.php

include_once('inc/database_connection.php');

session_start();
//check if the user is typing
if( isset($_POST['to_user_name']) ){

    $select_typing = $connect->prepare("SELECT * FROM typing WHERE user_from = ?  LIMIT 1 ");
    $select_typing->execute(array($_POST['to_user_name']));
    $rows = $select_typing->fetchAll();
  
    
    foreach( $rows as $row ){
        $user_to = $row['user_to'];
        
    }
    
    
    if( $user_to == $_SESSION['username'] ){
        echo "TYPING!!!!!";
    }else{
        echo "Not Typing !!";
    }


}







?>
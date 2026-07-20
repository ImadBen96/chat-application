<?php 

include_once('inc/database_connection.php');    
session_start();




    $query = "
        SELECT * FROM login 
        WHERE user_id != '".$_SESSION['user_id']."' 
        ";

        $statement = $connect->prepare($query);

        $statement->execute();

        $result = $statement->fetchAll();

        foreach ($result as $row) {
            

            $get_triping = fetch_is_type_status($row['user_id'], $connect);
            echo $get_triping;
        }

?>
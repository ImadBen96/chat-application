
<?php

//insert_chat.php

include_once('inc/database_connection.php');

session_start();


$data = array(
    ':to_user_id' => $_POST['get_id'],
    ':from_user_id' => $_SESSION['user_id'],
    ':chat_message' => $_POST['get_val'],
    ':status' => '1',
    ':think' =>  $_POST['ext'],
);

$query = "
INSERT INTO chat_message
(to_user_id, from_user_id, chat_message, status,think)
VALUES (:to_user_id, :from_user_id, :chat_message, :status,:think)
";

$statement = $connect->prepare($query);

if ($statement->execute($data)) {
    echo fetch_user_chat_history($_SESSION['user_id'], $_POST['to_user_id'], $connect);
}

?>

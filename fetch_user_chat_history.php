<?php

//fetch_user_chat_history.php

include_once('inc/database_connection.php');

session_start();

echo fetch_user_chat_history($_SESSION['user_id'], $_POST['to_user_id'], $connect);

?>
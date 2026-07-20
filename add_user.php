<?php

//update_is_type_status.php

include 'database_connection.php';

session_start();
if (isset($_POST['to_user_id'])) {
    $query = " UPDATE login_details SET cur_user = '" . $_POST["to_user_id"] . "' WHERE login_details_id = '" . $_SESSION["login_details_id"] . "'
    ";

    $statement = $connect->prepare($query);

    $statement->execute();
}

<?php

// Error Reporting Turn On
ini_set('error_reporting', E_ALL);

// Setting up the time zone
date_default_timezone_set('Africa/Casablanca');
//database_connection.php

$connect = new PDO("mysql:host=localhost;dbname=chat;charset=utf8mb4", "root", "");


function fetch_user_last_activity($user_id, $connect)
{
    $query = "
 SELECT * FROM login_details
 WHERE user_id = '$user_id'
 ORDER BY last_activity DESC
 LIMIT 1
 ";
    $statement = $connect->prepare($query);
    $statement->execute();
    $result = $statement->fetchAll();
    foreach ($result as $row) {
        return $row['last_activity'];
    }
}

function fetch_user_chat_history($from_user_id, $to_user_id, $connect)
{
    //chek if user is typing

    $select_typing = $connect->prepare("SELECT * FROM typing WHERE id=? ");
    $select_typing->execute(array($to_user_id));
    $cols = $select_typing->fetchAll();
    foreach ($cols as $col) {
        $user_to = $col['user_to'];
    }
    if ($user_to == $_SESSION['username']) {
        $slect_photo2 = $connect->prepare("SELECT user_id,photo FROM login WHERE user_id=?");
        $slect_photo2->execute(array($to_user_id));
        $solx = $slect_photo2->fetchAll();
        foreach ($solx as $sol) {
                    $photo = $sol['photo'];
                }      
             
        $typing = '<div class="chat-item chat-left chat-typing" style=""><img src="'.$photo.'"><div class="chat-details"><div class="chat-text"></div></div></div>';

    } else {
        $typing = '';
    }

    $query = "
    SELECT * FROM chat_message
    WHERE (from_user_id = '" . $from_user_id . "'
    AND to_user_id = '" . $to_user_id . "')
    OR (from_user_id = '" . $to_user_id . "'
    AND to_user_id = '" . $from_user_id . "')
    ORDER BY timestamp ASC
    ";
    $statement = $connect->prepare($query);
    $statement->execute();
    $result = $statement->fetchAll();
    $output = '<ul class="list-unstyled">';
    foreach ($result as $row) {

  

        $user_name = '';
        if ($row["from_user_id"] == $from_user_id) {

            $slect_photo = $connect->prepare("SELECT user_id,username,photo FROM login WHERE user_id=? ");
            $slect_photo->execute(array($from_user_id));
            $cols = $slect_photo->fetchAll();
            foreach ($cols as $col) {
                $photo = $col['photo'];
                $username = $col['username'];
            }
            //user from
           
           /*

                 if ($row['think'] == 'mp4') {

                $new_mesg = '<img class="show_video" id="' . $row["chat_message"] . '"  src="upload/mp4.png" />';
            }elseif ($row['think'] == 'jpg' || $row['think'] == 'png' ) {
            $new_mesg = '<img class="get_image" style="border-radius: 2px !important;max-width: 300px;" src="' . $row["chat_message"] . '" />';
            }elseif ($row['think'] == 'mp3'){
                
                $new_mesg = '<a download href="'.$row["chat_message"].'" target="_blank"><img    src="upload/mp3.png" /></a>';

            }elseif ($row['think'] == 'pdf'){
                //$new_mesg ='<a href="'.$row["chat_message"].'" target="_blank" download>Newsletter</a>';
                 $new_mesg = '<a  href="'.$row["chat_message"].'" target="_blank" download><img    src="upload/new_pdf.png"  /></a>'; 
            }elseif( $row['think'] == 'txt' ){
                $new_mesg = '<a  href="'.$row["chat_message"].'" target="_blank" download><img    src="upload/txt.png" /></a>';
            }elseif ( $row['think'] == 'docx' ) {
                 $new_mesg = '<a  href="'.$row["chat_message"].'" target="_blank" download><img src="upload/docx.png" /></a>';
            }elseif( $row['think'] == 'doc' ){
                $new_mesg = '<a  href="'.$row["chat_message"].'" target="_blank" download><img src="upload/doc.png" /></a>';
            }elseif( $row['think'] == 'rar' ){
                $new_mesg = '<a  href="'.$row["chat_message"].'" target="_blank" download><img src="upload/rar.png" /></a>';
            }elseif( $row['think'] == 'zip' ){
                $new_mesg = '<a  href="'.$row["chat_message"].'" target="_blank" download><img src="upload/zip.png" /></a>';
            }else {
                $new_mesg = $row["chat_message"];
            }

           */

            //$user_name = '<img style="width: 50px;border-radius: 50%;" src="'. $photo .'" /></b>';

            $output .= '
            <div class="chat-item chat-right" style="">

                <img src="'.$photo.'" />
                <div class="chat-details">

                <div class="chat-text">
                    <div style="display: flow-root;font-size: 18px;font-weight: bold;"><p class="text-right" style="color:#FFF;font-weight:bold;font-size:12px;margin-bottom:0px;">'.$username.'</p><p class="text-right" style="color:#FFF;font-weight:bold;margin-bottom:0px;">'.$row["chat_message"].'</p></div>
                    <div>'.$row['timestamp'].'</div>
                    </div>
                    
                </div>
            </div>

            ';
            //<div class="chat-time">' . $row['timestamp'] . '</div>

            /*
        <div class="chat-item chat-right" style="">
        <img src="">
        <div class="chat-details">
        <div class="chat-text">'. $row["chat_message"] .'</div>
        <div class="chat-time">'.$row['timestamp'].'</div>
        </div>
        </div>
         */
        } else {
               if ($row['think'] == 'mp4') {

                $new_mesg = '<img class="show_video" id="' . $row["chat_message"] . '"  src="upload/mp4.png" />';
            } elseif ($row['think'] == 'jpg' || $row['think'] == 'png' ) {
                $new_mesg = '<img class="get_image" style="border-radius: 2px !important;max-width: 300px;" src="' . $row["chat_message"] . '" />';
            }elseif ($row['think'] == 'mp3'){
                
                $new_mesg = '<a download href="'.$row["chat_message"].'" target="_blank"><img    src="upload/mp3.png" /></a>';

            }elseif ($row['think'] == 'pdf'){
                //$new_mesg ='<a href="'.$row["chat_message"].'" target="_blank" download>Newsletter</a>';
                 $new_mesg = '<a download="870.pdf" href="'.$row["chat_message"].'" target="_blank"><img    src="upload/new_pdf.png" /></a>'; 
            }elseif( $row['think'] == 'txt' ){
                $new_mesg = '<a  href="'.$row["chat_message"].'" target="_blank" download><img    src="upload/txt.png" /></a>';
            }elseif ( $row['think'] == 'docx' ) {
                 $new_mesg = '<a  href="'.$row["chat_message"].'" target="_blank" download><img src="upload/docx.png" /></a>';
            }elseif( $row['think'] == 'doc' ){
                $new_mesg = '<a  href="'.$row["chat_message"].'" target="_blank" download><img src="upload/doc.png" /></a>';
            }elseif( $row['think'] == 'rar' ){
                $new_mesg = '<a  href="'.$row["chat_message"].'" target="_blank" download><img src="upload/rar.png" /></a>';
            }elseif( $row['think'] == 'zip' ){
                $new_mesg = '<a  href="'.$row["chat_message"].'" target="_blank" download><img src="upload/zip.png" /></a>';
            }else {
                $new_mesg = $row["chat_message"];
            }
            //
            $select_to = $connect->prepare("SELECT user_id,username,photo FROM login WHERE user_id=?");
            $select_to->execute(array($to_user_id));
            $pols = $select_to->fetchAll();
            foreach ($pols as $pol) {
                  $photo = $pol['photo'];
                  $username = $pol['username'];
              }  
            //for to user
            //$user_name = '<b class="text-danger">' . get_user_name($row['from_user_id'], $connect) . '</b>';
             
            $output .= '

                <div class="chat-item chat-left" style="">
                        <img src="'.$photo.'">
                     <div class="chat-details">
                        <div class="chat-text">
                            <div style="display: flow-root;font-size: 18px;font-weight: bold;">
                            <p class="text-left" style="color:#000;font-weight:bold;font-size:12px;margin-bottom:0px;">'.$username.'</p>
                            <p class="text-left" style="color:#CCC;font-weight:bold;margin-bottom:0px;">'.$new_mesg.'</p>

                            </div>
                            <div style="color:#CCC;">'.$row['timestamp'].'</div>
                        </div>
                          
                     </div>
                </div>';

            /*
        <li class="text-left">
        <p>' . $user_name . ' - ' . $new_mesg . '
        <div align="left">
        - <small><em>' . $row['timestamp'] . '</em></small>
        </div>
        </p>
        </li>

         */

        }

    }

    $output .= $typing . '</ul>';
    $query = "
 UPDATE chat_message
 SET status = '0'
 WHERE from_user_id = '" . $to_user_id . "'
 AND to_user_id = '" . $from_user_id . "'
 AND status = '1'
 ";
    $statement = $connect->prepare($query);
    $statement->execute();
    return $output;
}

function get_user_name($user_id, $connect)
{
    $query = "SELECT username FROM login WHERE user_id = '$user_id'";
    $statement = $connect->prepare($query);
    $statement->execute();
    $result = $statement->fetchAll();
    foreach ($result as $row) {
        return $row['username'];
    }
}

function count_unseen_message($from_user_id, $to_user_id, $connect)
{
    $query = "
 SELECT * FROM chat_message
 WHERE from_user_id = '$from_user_id'
 AND to_user_id = '$to_user_id'
 AND status = '1'
 ";
    $statement = $connect->prepare($query);
    $statement->execute();
    $count = $statement->rowCount();
    $output = '';
    if ($count > 0) {
        $output = '<span class="label label-success">' . $count . '</span>';
    }
    return $output;
}

function fetch_is_type_status($user_id, $connect)
{
    $query = "
 SELECT is_type FROM login_details
 WHERE user_id = '" . $user_id . "'
 ORDER BY last_activity DESC
 LIMIT 1
 ";
    $statement = $connect->prepare($query);
    $statement->execute();
    $result = $statement->fetchAll();
    $output = '';
    foreach ($result as $row) {
        if ($row["is_type"] == 'yes') {
            $output = ' - <small><em><span class="text-muted">Typing...</span></em></small>';
        }
    }
    return $output;
}
?>
<script>


</script>

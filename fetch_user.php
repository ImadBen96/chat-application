 <?php

//fetch_user.php

include_once('inc/database_connection.php');


session_start();

$query = "
SELECT * FROM login 
WHERE user_id != '".$_SESSION['user_id']."' 
";

$statement = $connect->prepare($query);

$statement->execute();

$result = $statement->fetchAll();



echo ' <ul class="chat-list list-unstyled m-b-0">';
foreach($result as $row)
{
$photo = $row['photo'];
$status = '';
$current_timestamp = strtotime(date("Y-m-d H:i:s") . '- 10 second');
$current_timestamp = date('Y-m-d H:i:s', $current_timestamp);
$user_last_activity = fetch_user_last_activity($row['user_id'], $connect);


 if($user_last_activity > $current_timestamp)
 {
  $status = 'Online';
 }
 else
 {
  $status = 'Offline';
 }


    ?>
    <li class="clearfix" data-user='<?php echo $row['user_id']; ?>' data-name='<?php echo $row['username']; ?>' data-photo='<?php echo $photo; ?>' >
          <img style="width:45px;" src="<?php echo $photo; ?>" alt="avatar">
            <div style="width: 78%;" class="about">
                   <div style="display: flex;justify-content: space-between;" class="name"><?php echo $row['username']; ?>


                    <?php 
                    $get_count = count_unseen_message($row['user_id'], $_SESSION['user_id'], $connect);

                    //$get_triping = fetch_is_type_status($row['user_id'], $connect);
                 
                    
                      
                    ?>  
                   
                    <!-- 
                        <div   id="get_message"><?php //echo $get_triping; ?></div>
                    -->
                    <div  id="triping">
                      
                      <?php 
                          if ( $get_count !== 0 ) { ?>
                            <div class="col-auto">
                                <div style="width: 20px;border-radius: 50%;padding-left: 5px;" class="card-circle l-bg-green text-white">
                                  <?php echo  $get_count; ?>
                                </div>
                          </div>
                            <?php
                             
                          }else{

                          }
                      
                      ?>
                        
                      </div>
                     
                  
                    
                   </div>

                      <div class="status">
                         
                                  <?php
                                    if ( $status == 'Online' ) {
                                       echo '<div class="text-success text-small font-600-bold"><i class="fas fa-circle"></i> Online</div>';

                                     }else{
                                      echo '<div class="text-small font-weight-600 text-muted"><i class="fas fa-circle"></i> Offline</div>';
                                      echo $user_last_activity;
                                      ?>
                                      <script type="text/javascript">
                                        console.log(<?php echo $user_last_activity; ?>)
                                      </script>
                                      <?php
                                     } 
                                  ?>
                      </div>
            </div>
    </li>
    <?php
}

echo '</ul>';




?>





                            

                          
                            
                          
                            
                          
                          
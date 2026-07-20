<?php include_once('header.php'); ?>

<?php
if(isset($_POST['form1'])) {
    
    // updating the database
    $statement = $connect->prepare("UPDATE ltbl_setting_contact SET contact_address=?, contact_email=?, contact_phone=?, contact_map_iframe=? WHERE id=1");
    $statement->execute(array($_POST['contact_address'],$_POST['contact_email'],$_POST['contact_phone'],$_POST['contact_map_iframe']));

    $success_message = 'Contact setting is updated successfully.';
    
}

$statement = $connect->prepare("SELECT * FROM ltbl_setting_contact WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);                           
foreach ($result as $row) {
    $contact_address    = $row['contact_address'];
    $contact_email      = $row['contact_email'];
    $contact_phone      = $row['contact_phone'];
    $contact_map_iframe = $row['contact_map_iframe'];
}
?>
<div class="main-content">
	 
           <?php if($error_message): ?>
            <div class="alert alert-success alert-dismissible show fade">
                      <div class="alert-body">
                        <button class="close" data-dismiss="alert">
                          <span>×</span>
                        </button>
                        <?php echo $error_message; ?>
                      </div>
                    </div>
            
            
           
            <?php endif; ?>

            <?php if($success_message): ?>
            	<div class="alert alert-success alert-dismissible show fade">
                      <div class="alert-body">
                        <button class="close" data-dismiss="alert">
                          <span>×</span>
                        </button>
                        <?php echo $success_message; ?>
                      </div>
                    </div>
            
            <?php endif; ?>
        <section class="section">
          <div class="row">
          	<div class="col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="card card-secondary">
                  <div class="card-header">
                    <h3><i style="font-size: inherit;" class="fas fa-arrow-circle-right"></i> Setting - Contact</h3>
                  </div>
                  <div class="card-body">
                                <form class="form-horizontal" action="" method="post">
                <div class="box box-info">
                    <div class="box-body">
                        <div class="form-group">
                            <label for="" class="col-lg-6 control-label">Contact Address </label>
                            <div class="col-sm-6">
                                <textarea class="form-control" name="contact_address" style="height:70px;"><?php echo $contact_address; ?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-lg-6 control-label">Contact Email </label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="contact_email" value="<?php echo $contact_email; ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-lg-6 control-label">Contact Phone Number </label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="contact_phone" value="<?php echo $contact_phone; ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-lg-6 control-label">Contact Map iFrame </label>
                            <div class="col-sm-8">
                                <textarea class="form-control" name="contact_map_iframe" style="height:200px !important;"><?php echo $contact_map_iframe; ?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-sm-2 control-label"></label>
                            <div class="col-sm-6">
                                <button type="submit" class="btn btn-success pull-left" name="form1">Update</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
                
                  </div>
                </div>
        
        </div>
            
        
           
          

          
          
          </div>
       
     
          
         
        </section>



<?php include_once('footer.php'); ?>
<?php require_once('header.php'); ?>


<?php
if(isset($_POST['form1'])) {
    
    // updating the database
    $statement = $connect->prepare("UPDATE tbl_setting_footer SET  footer_about=?, footer_copyright=? WHERE id=1");
    $statement->execute(array($_POST['footer_about'],$_POST['footer_copyright']));

    $success_message = 'Footer setting is updated successfully.';
    
}

$statement = $connect->prepare("SELECT * FROM tbl_setting_footer WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);                           
foreach ($result as $row) {
 
    $footer_about      = $row['footer_about'];
    $footer_copyright  = $row['footer_copyright'];
}
?>
<div class="main-content">
	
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
                    <h3><i style="font-size: inherit;" class="fas fa-arrow-circle-right"></i> Setting - Footer</h3>
                  </div>
                  <div class="card-body">
                       <form class="form-horizontal" action="" method="post">
                <div class="box box-info">
                    <div class="box-body">
                     
                        <div class="form-group">
                            <label for="" class="col-lg-6 control-label">Footer - About Us </label>
                            <div class="col-sm-9">
                                
                                <textarea class="form-control summernote" name="footer_about"><?php echo $footer_about; ?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-lg-6 control-label">Footer - Copyright </label>
                            <div class="col-sm-9">
                                <input class="form-control" type="text" name="footer_copyright" value="<?php echo $footer_copyright; ?>">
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


<?php require_once('footer.php'); ?>
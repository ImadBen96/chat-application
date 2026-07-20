<?php require_once('header.php'); ?>


	<?php
if(isset($_POST['form1'])) {
    $valid = 1;

    $path = $_FILES['photo_logo']['name'];
    $path_tmp = $_FILES['photo_logo']['tmp_name'];

    if($path == '') {
        $valid = 0;
        $error_message .= 'You must have to select a photo<br>';
    } else {
        $ext = pathinfo( $path, PATHINFO_EXTENSION );
        $file_name = basename( $path, '.' . $ext );
        if( $ext!='jpg' && $ext!='png' && $ext!='jpeg' && $ext!='gif' ) {
            $valid = 0;
            $error_message .= 'You must have to upload jpg, jpeg, gif or png file<br>';
        }
    }

    if($valid == 1) {
        // removing the existing photo
        $statement = $connect->prepare("SELECT * FROM tbl_setting_logo WHERE id=1");
        $statement->execute();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);                           
        foreach ($result as $row) {
            $logo = $row['logo'];
            unlink('../assets/uploads/'.$logo);
        }

        // updating the data
        $final_name = 'logo'.'.'.$ext;
        move_uploaded_file( $path_tmp, '../assets/uploads/'.$final_name );

        // updating the database
        $statement = $connect->prepare("UPDATE tbl_setting_logo SET logo=? WHERE id=1");
        $statement->execute(array($final_name));

        $success_message = 'Logo is updated successfully.';
        
    }
}
?>
<?php
	$statement = $connect->prepare("SELECT * FROM tbl_setting_logo WHERE id=1");
	$statement->execute();
	$result = $statement->fetchAll(PDO::FETCH_ASSOC);                           
	foreach ($result as $row) {
	    $logo = $row['logo'];
	}
?>

            
 
<div class="main-content">
	<?php if($error_message): ?>
           <div class="alert alert-danger alert-dismissible show fade">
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
                    <h3><i style="font-size: inherit;" class="fas fa-arrow-circle-right"></i> Setting - Logo</h3>
                  </div>
                  <div class="card-body">
            <form  action="" method="post" enctype="multipart/form-data">
                <div class="box box-info">
                    <div class="box-body">
                        <div class="form-group">
                            <label for="" class="col-lg-2 control-label">Existing Photo</label>
                            <div class="col-lg-6" style="padding-top:6px;">
                               
                                <img src="../assets/uploads/<?php echo $logo; ?>" class="existing-photo" style="border-radius: 10px;height: 150px;width: 100%;" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-sm-2 control-label">New Photo</label>
                            <div class="col-sm-6" style="padding-top:6px;">
                                <input type="file" name="photo_logo" >
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-sm-2 control-label"></label>
                            <div class="col-sm-6">
                                <button type="submit" class="btn btn-primary" name="form1">Update Logo</button>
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
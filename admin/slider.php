<?php require_once('header.php'); ?>

<?php
if(isset($_POST['form1'])) {
  $valid = 1;

  $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];

    if($path!='') {
        $ext = pathinfo( $path, PATHINFO_EXTENSION );
        $file_name = basename( $path, '.' . $ext );
        if( $ext!='jpg' && $ext!='png' && $ext!='jpeg' && $ext!='gif' ) {
            $valid = 0;
            $error_message .= 'You must have to upload jpg, jpeg, gif or png file<br>';
        }
    } else {
      $valid = 0;
        $error_message .= 'You must have to select a photo<br>';
    }

  if($valid == 1) {

    // getting auto increment id
    $statement = $connect->prepare("SHOW TABLE STATUS LIKE 'tbl_slider'");
    $statement->execute();
    $result = $statement->fetchAll();
    foreach($result as $row) {
      $ai_id=$row[10];
      echo $row[10];

    }


    $final_name = 'slider-'.$ai_id.'.'.$ext;
        move_uploaded_file( $path_tmp, '../assets/uploads/'.$final_name );
       
  
    
         $statement = $connect->prepare("UPDATE  tbl_slider SET photo=?,heading=?,heading_text=?  WHERE id=? ");
    $statement->execute(array($final_name,$_POST['heading'],$_POST['heading_text'],"1"));
    
      
    $success_message = 'Slider is added successfully!';

    unset($_POST['heading']);
    unset($_POST['heading_text']);
  }
}
?>
<?php 
	$select_slider = $connect->prepare("SELECT * FROM tbl_slider WHERE id=? ");
	$select_slider->execute(array("1"));
	$rows = $select_slider->fetchAll();
	foreach ($rows as $row) {
		$heading = $row['heading'];
		$heading_text = $row['heading_text'];
		$photo = $row['photo'];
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
                    <h3><i style="font-size: inherit;" class="fas fa-arrow-circle-right"></i> Setting - Slider</h3>
                  </div>
                  <div class="card-body">
            <form  action="" method="post" enctype="multipart/form-data">
                <div class="box box-info">
                    <div class="box-body">
                    	 <div class="form-group">
                            <label for="" class="col-lg-2 control-label">Heading</label>
                            <div class="col-lg-6" style="padding-top:6px;">
                               <textarea  name="heading" class="form-control"><?php echo $heading; ?></textarea>
                            </div>
                        </div>
                         <div class="form-group">
                            <label for="" class="col-lg-2 control-label">Heading Text</label>
                            <div class="col-lg-6" style="padding-top:6px;">
                               <textarea name="heading_text" class="form-control"><?php echo $heading_text; ?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-lg-2 control-label">Existing Photo</label>
                            <div class="col-lg-6" style="padding-top:6px;">
                               
                                <img src="../assets/uploads/<?php echo $photo; ?>" class="existing-photo" style="border-radius: 10px;height: 150px;width: 100%;" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-sm-2 control-label">New Photo</label>
                            <div class="col-sm-6" style="padding-top:6px;">
                                <input type="file" name="photo" >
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
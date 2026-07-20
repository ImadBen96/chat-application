<?php
//upload.php
if ($_FILES["file"]["name"] != '') {
    $test = explode('.', $_FILES["file"]["name"]);
    $ext = strtolower(end($test));
    $name = rand(100, 999) . '.' . $ext;
    $location = 'upload/' . $name;
    move_uploaded_file($_FILES["file"]["tmp_name"], $location);
    if(   $ext  == 'jpg' || $ext == 'gif' || $ext == 'png' || $ext == 'jpeg'  ){
        echo '<img style="height:460px;" src="' . $location . '"  class="img-thumbnail" />';
    }elseif( $ext == 'mp3' ){
        echo '<audio controls><source src="'.$location.'" /></audio> ';
    }elseif( $ext == 'pdf' ){
        echo '<img id="' . $location . '" src="upload/pdf2.png" />';
    }elseif( $ext == 'mp4' ){
        echo '<video style="width:100%;" controls="controls" ><source src="'.$location.'" /></video>';
    }elseif( $ext == 'txt' ){
        
         echo '<img id="' . $location . '" src="upload/txt.png" />';
    }elseif ( $ext == 'docx' ) {
        echo '<img id="' . $location . '" src="upload/docx.png" />';
    }elseif ( $ext == 'doc' ) {
        echo '<img id="' . $location . '" src="upload/doc.png" />';
    }elseif ( $ext == 'rar' ) {
        echo '<img id="' . $location . '" src="upload/rar.png" />';
    }elseif ( $ext == 'zip' ) {
        echo '<img id="' . $location . '" src="upload/zip.png" />';
    }
}

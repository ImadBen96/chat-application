<?php
session_start();
if(!isset($_SESSION['user_id']))
{
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">


<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Chat Users</title>
  <!-- General CSS Files -->
  <link rel="stylesheet" href="assets/css/app.min.css">
  <!-- Template CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/components.css">
  <!-- Custom style CSS -->
  <link rel="stylesheet" href="assets/css/custom.css">
  <link rel='shortcut icon' type='image/x-icon' href='assets/img/favicon.ico' />
  <!--  -->
  <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
  <link rel="stylesheet" href="https://cdn.rawgit.com/mervick/emojionearea/master/dist/emojionearea.min.css">


  <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.2.2/jquery.form.js"></script>

  <style type="text/css">



    /* width */
::-webkit-scrollbar {
  width: 7px;
}


/* Track */
::-webkit-scrollbar-track {
  box-shadow: inset 0 0 5px grey;
  border-radius: 10px;
}

/* Handle */
::-webkit-scrollbar-thumb {
  background: rgb(66, 66, 66);
  border-radius: 10px;
}

/* Handle on hover */
::-webkit-scrollbar-thumb:hover {
  background: #FFF;
}
/* for mozilla */
:root{
  scrollbar-face-color: red; /* Firefox 63 compatibility */
  scrollbar-track-color: red; /* Firefox 63 compatibility */
  scrollbar-color: rgb(66, 66, 66) #FFF;
  scrollbar-width: thin;

  }

  .typing-indicator {
    background-color: #F5F5F5;
    width: 18%;
    border-radius: 30%;
    padding: 1rem 1.5rem 2rem;

    position: relative;
    animation: 2s pulse infinite ease-out;
    margin-bottom: 30px;
}
.typing-indicator::before,
.typing-indicator::after {
     content: '';
     position: absolute;
     bottom: -11px;
     left: -11px;
     height: 20px;
     width: 20px;
     border-radius: 50%;
     background-color: #F5F5F5;
 }
.typing-indicator::after {
     height: 10px;
     width: 10px;
     left: -17px;
     bottom: -17px;
 }
 .typing-indicator span {
    height: 15px;
    width: 15px;
    float: left;
    margin: 0 1px;
    background-color: #9E9EA1;
    display: block;
    border-radius: 50%;
    opacity: 0.4;
}
.typing-indicator span:nth-child(1)
{
    animation: 1s blink infinite .3333s;
}

.typing-indicator span:nth-child(2)
{
    animation: 1s blink infinite .6666s;
}

.typing-indicator span:nth-child(3)
{
    animation: 1s blink infinite .9999s;
}
@keyframes blink
{
    50%
    {
        opacity: 1;
    }
}
@keyframes pulse
{
    50% {
        transform: scale(1.05);
    }
}

.emojionearea.emojionearea-inline>.emojionearea-button{
    top: 13px !important;
    right: 61px !important;
}

/*upload images*/
.image_upload
{
  position: absolute;
    top: 8px;
    right: -29px;
    z-index: 99999;
}
.image_upload > form > input
{
    display: none;
}

.image_upload img
{
    width: 24px;
    cursor: pointer;
}

.emojionearea-button{
  z-index: 99999 !important;
}
.chat-box .chat-content .chat-item.chat-right .chat-details .chat-text{
  background-color: #fb9678 !important;
}
.show_video{
  cursor: pointer;
}
#choose_filess{
    font-size: 19px !important;
    position: relative;
    top: 5px;
    right: -11px;
}


#go_button{
     width: 50px;
    height: 50px;
    position: absolute;
    /* top: 0; */
    right: 16px;
    bottom: 90px;
    border-radius: 50%;
    box-shadow: 0 1px 1px 0 rgba(0, 0, 0, .06), 0 2px 5px 0 rgba(0, 0, 0, .2);
    cursor: pointer;
}
#go_button > i{
     line-height: 50px;
    padding: 2px 19px;
}
  
.get_image{
  cursor: pointer;
}  
.card .card-warning{
  width: 50%;
    margin: 104px auto;
}
  
           .translated-ltr{margin-top:-40px;}
      .translated-ltr{margin-top:-40px;}
      .goog-te-banner-frame {display: none;margin-top:-20px;}

      .goog-logo-link {
         display:none !important;
      } 

      .goog-te-gadget{
         color: transparent !important;
      }
  </style>
   
</head>

<body>
  <div class="loader"></div>
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
      <div class="navbar-bg"></div>
      <nav style="left: 0px;" class="navbar navbar-expand-lg main-navbar sticky">
        <div class="form-inline mr-auto">
          <ul class="navbar-nav mr-3">
            
            <li><a href="#" class="nav-link nav-link-lg fullscreen-btn">
                <i data-feather="maximize"></i>
              </a></li>

          </ul>
        </div>

        <ul class="navbar-nav navbar-right">

          <li class="dropdown"><a href="#" data-toggle="dropdown"
              class="nav-link dropdown-toggle nav-link-lg nav-link-user"> <img alt="image" src="assets/img/user.png"
                class="user-img-radious-style"> <span class="d-sm-none d-lg-inline-block"></span></a>
            <div class="dropdown-menu dropdown-menu-right pullDown">
              <div class="dropdown-title">Hello User</div>
              <!-- 
                  <a href="profile.html" class="dropdown-item has-icon"> <i class="far
                    fa-user"></i> Profile
              </a>
              -->
              <div class="dropdown-divider"></div>
              <a href="logout.php" class="dropdown-item has-icon text-danger"> <i class="fas fa-sign-out-alt"></i>
                Logout
              </a>
            </div>
          </li>
        </ul>
      </nav>

      <?php //include_once 'header.php';?>
      <!-- Main Content -->
      <div style="padding-left: 30px !important;" class="main-content">
        <section class="section">
          <div class="section-body">
        <div id="google_translate_element_id"></div>
    

            <div class="row">
              <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">
                <div class="card">
                  <div class="body">
                    <div id="plist" class="people-list">

                      <div class="chat-search">
                        <input type="text" class="form-control" placeholder="Search..." />
                      </div>
                      <div class="m-b-20">

                        <div id="chat-scroll">


                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-9 col-lg-9">


                <div class="card">
                  <div style="padding: 15px;" class="chat">
                    <div style="border-bottom: 0px;padding:0px; " class="chat-header">
                      <div class="photo">
                        <img src="" />
                      </div>
                      <div class="chat-about">
                        <div  class="chat-with"></div>
                        <div id="get_typing"></div>
                        <div class="chat-num-messages"></div>

                      </div>
                    </div>
                  </div>

                  <div class="chat-box" id="mychatbox">
                    <div  style="overflow-y: scroll;scrollbar-width: thin;" class="card-body chat-content">
                      <!-- -->
                        <div class="card l-bg-green">
                            <div class="card-statistic-3">
                              <div class="card-icon card-icon-large"><i class="fa fa-award"></i></div>
                              <div class="card-content">
                                <h4 class="card-title">Welcome <?php echo $_SESSION['username']; ?></h4>
                                <span>Please search users and start chat.</span>
                                
                               
                              </div>
                            </div>
                          </div>
                      <!-- -->
                     <div id="emji"></div>
                    </div>

                    <div class="card-footer chat-form">
                    </div>
                  </div>

                </div>
                <div id="group_chat_message"></div>

              </div>
            </div>
          </div>
        </section>
        <div class="settingSidebar">
          <a href="javascript:void(0)" class="settingPanelToggle"> <i class="fa fa-spin fa-cog"></i>
          </a>
          <div class="settingSidebar-body ps-container ps-theme-default">
            <div class=" fade show active">
              <div class="setting-panel-header">Setting Panel
              </div>
              <div class="p-15 border-bottom">
                <h6 class="font-medium m-b-10">Select Layout</h6>
                <div class="selectgroup layout-color w-50">
                  <label class="selectgroup-item">
                    <input type="radio" name="value" value="1" class="selectgroup-input-radio select-layout" checked>
                    <span class="selectgroup-button">Light</span>
                  </label>
                  <label class="selectgroup-item">
                    <input type="radio" name="value" value="2" class="selectgroup-input-radio select-layout">
                    <span class="selectgroup-button">Dark</span>
                  </label>
                </div>
              </div>
              <div class="p-15 border-bottom">
                <h6 class="font-medium m-b-10">Sidebar Color</h6>
                <div class="selectgroup selectgroup-pills sidebar-color">
                  <label class="selectgroup-item">
                    <input type="radio" name="icon-input" value="1" class="selectgroup-input select-sidebar">
                    <span class="selectgroup-button selectgroup-button-icon" data-toggle="tooltip"
                      data-original-title="Light Sidebar"><i class="fas fa-sun"></i></span>
                  </label>
                  <label class="selectgroup-item">
                    <input type="radio" name="icon-input" value="2" class="selectgroup-input select-sidebar" checked>
                    <span class="selectgroup-button selectgroup-button-icon" data-toggle="tooltip"
                      data-original-title="Dark Sidebar"><i class="fas fa-moon"></i></span>
                  </label>
                </div>
              </div>
              <div class="p-15 border-bottom">
                <h6 class="font-medium m-b-10">Color Theme</h6>
                <div class="theme-setting-options">
                  <ul class="choose-theme list-unstyled mb-0">
                    <li title="white" class="active">
                      <div class="white"></div>
                    </li>
                    <li title="cyan">
                      <div class="cyan"></div>
                    </li>
                    <li title="black">
                      <div class="black"></div>
                    </li>
                    <li title="purple">
                      <div class="purple"></div>
                    </li>
                    <li title="orange">
                      <div class="orange"></div>
                    </li>
                    <li title="green">
                      <div class="green"></div>
                    </li>
                    <li title="red">
                      <div class="red"></div>
                    </li>
                  </ul>
                </div>
              </div>
              <div class="p-15 border-bottom">
                <div class="theme-setting-options">
                  <label class="m-b-0">
                    <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input"
                      id="mini_sidebar_setting">
                    <span class="custom-switch-indicator"></span>
                    <span class="control-label p-l-10">Mini Sidebar</span>
                  </label>
                </div>
              </div>
              <div class="p-15 border-bottom">
                <div class="theme-setting-options">
                  <label class="m-b-0">
                    <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input"
                      id="sticky_header_setting">
                    <span class="custom-switch-indicator"></span>
                    <span class="control-label p-l-10">Sticky Header</span>
                  </label>
                </div>
              </div>
              <div class="mt-4 mb-4 p-3 align-center rt-sidebar-last-ele">
                <a href="#" class="btn btn-icon icon-left btn-primary btn-restore-theme">
                  <i class="fas fa-undo"></i> Restore Default
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
     
    </div>
  </div>
    <div class="modal fade Mymodal" id="0" >
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <input id="ext" type="hidden" name='ext'  value=""  />
              </div>
              <div style="margin: auto;" class="modal-body">

              </div>
              <div class="modal-footer">
                <button  type="button" name="send_chat" class="btn btn-primary send_think">
                  <i class="far fa-paper-plane"></i>
                </button>
              </div>
            </div>
          </div>
    </div>
    <!-- for a video -->
    <div class="modal fade video" id="0" >
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <button style='position: relative;top: -13px;right: -9px;' type="button" class="close" data-dismiss="modal">&times;</button>

              </div>
              <div  class="slow_video">
                  <video style="width:100%;" controls src=""    />
              </div>
              <div class="modal-footer">

              </div>
            </div>
          </div>
    </div>
    <!--for images -->
      <div class="modal fade photo_me" id="0" >
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <button style='position: relative;top: -13px;right: -9px;' type="button" class="close" data-dismiss="modal">&times;</button>

              </div>
              <div  class="show_photo">
                  <img style="width:100%;" src="" />
              </div>
              <div class="modal-footer">

              </div>
            </div>
          </div>
    </div>
  <!-- General JS Scripts -->
  <script src="assets/js/app.min.js"></script>
  <!-- JS Libraies -->
  <!-- Page Specific JS File -->
  <script src="assets/js/page/chat.js"></script>
  <!-- Template JS File -->
  <script src="assets/js/scripts.js"></script>
  <!-- Custom JS File -->
  <script src="assets/js/custom.js"></script>
  <script src="jquery.nicescroll.min.js"></script>
  <script src="https://cdn.rawgit.com/mervick/emojionearea/master/dist/emojionearea.min.js"></script>

</body>

</html>




 <script>
   

$(document).ready(function(){

  fetch_user();

  setInterval(function(){
              update_last_activity();
              //fetch_user();
              //update_chat_history_data();

            }, 2000);


 
      

    
   

 function fetch_user()
 {
  $.ajax({
   url:"fetch_user.php",
   method:"POST",
   success:function(data){
    $('#chat-scroll').html(data);
   }
  })
 }

 //tryping




 function update_last_activity()
 {
  $.ajax({
   url:"update_last_activity.php",
   success:function()
   {

   }
  })
 }

});



    function make_chat_dialog_box(to_user_id,to_user_name)
       {

        var modal_content = '<div style="position:relative;"  id="user_dialog_'+to_user_id+'" class="user_dialog" title="You have chat with '+to_user_name+'">';

        modal_content += '<div  class="card-body chat-content chat_history"   data-touserid="'+to_user_id+'" id="chat_history_'+to_user_id+'">';
        modal_content +=  fetch_user_chat_history(to_user_id);
        modal_content += '</div>';
        modal_content += '<div class="form-group">';
        modal_content += '</div><div class="form-group" align="right">';
        modal_content += '</div></div>';
        modal_content += '<div id="go_button"><i class="fas fa-chevron-down"></i></div>';
        modal_content += '<div id="google_translate_element_id"></div>';
        model_footer = ' <div class="image_upload">';
        model_footer += '<form id="uploadImage" method="POST" >';
        model_footer +='<label id="choose_filess"" for="file"><i class="icon fa fa-paperclip"></i></label>';
        model_footer +=' <input type="file" name="file" id="file" data-id="'+to_user_id+'"   />';
        model_footer +='<div style="width:150px;" id="uploaded_image"></div>';
        model_footer +='</form>';
        model_footer +='</div>';


        model_footer  += '<input  name="chat_message_'+to_user_id+'" id="chat_message_'+to_user_id+'"    class="form-control set_message" data-id="'+to_user_id+'" /><button style="z-index: 99999999999999;" type="button" name="send_chat" id="'+to_user_id+'" class="btn btn-primary send_chat"><i class="far fa-paper-plane"></i></button></div>';
        $('.card-body').html(modal_content);
        $('.card-footer').html(model_footer);

        

       }
      
        $(document).on('click', '#go_button', function() {
          
              var get_height = $('.chat-box .chat-content')[0].scrollHeight;
               $('.chat-box .chat-content').scrollTop(get_height);
         
          
       });
       


   $(document).on('click', '.clearfix', function() {

    setTimeout(function(){
          var get_height = $('.chat-box .chat-content')[0].scrollHeight;
          $('.chat-box .chat-content').scrollTop(get_height);

       }, 400);


     var to_user_id = $(this).data('user');
     var to_user_name = $(this).data('name');

     make_chat_dialog_box(to_user_id,to_user_name);


          $.ajax({
            url:"add_user.php",
            method:"POST",
            data:{to_user_id:to_user_id},
                success:function(data)
                       {

                       }
          })





     $('.chat-with').text( $(this).data('name') );
     $('.photo').find('img').attr('src',$(this).data('photo'));
     

       

       $('#chat_message_'+to_user_id).emojioneArea({
              useSprite: false
            });

      //

   });

/*

      
   $(document).on('keyup', '.set_message', function(event){
               if (event.keyCode === 13) {
                   $('.set_message').focus();
                    var  to_user_id =  $('button').attr('id');
                    console.log(to_user_id);
                    //var to_user_id = $('.send_chat').attr('id');
                    var chat_message = $('#chat_message_'+to_user_id).val();

                    if ( chat_message == '' ) {
                          alert('plz put any message');
                    }else{
                         setTimeout(function(){
                         var get_new_height = $('.chat-box .chat-content')[0].scrollHeight;
                          $('.chat-box .chat-content').scrollTop(get_new_height);
                                      console.log( get_new_height );
                                   }, 300);


                         $.ajax({
                             url:"insert_chat.php",
                             method:"POST",
                             data:{to_user_id:to_user_id, chat_message:chat_message},
                             success:function(data)
                             {
                             $('#chat_message_'+to_user_id).val('');
                             var element = $('#chat_message_'+to_user_id).emojioneArea();
                             element[0].emojioneArea.setText('');
                              $('#chat_history_'+to_user_id).html(data);
                             }
                            })



                    }



            }
         });

*/

         






   $(document).on('click', '.send_chat', function(){

          var to_user_id = $(this).attr('id');
          var chat_message = $('#chat_message_'+to_user_id).val();

          if ( chat_message == '' ) {
              alert('plz put any message');
          }else{


             setTimeout(function(){
                 var get_new_height = $('.chat-box .chat-content')[0].scrollHeight;
                  $('.chat-box .chat-content').scrollTop(get_new_height);
                              console.log( get_new_height );
                           }, 300);

              $.ajax({
                 url:"insert_chat.php",
                 method:"POST",
                 data:{to_user_id:to_user_id, chat_message:chat_message},
                 success:function(data)
                 {
                $('#chat_message_'+to_user_id).val('');
                var element = $('#chat_message_'+to_user_id).emojioneArea();
                 element[0].emojioneArea.setText('');
                  $('#chat_history_'+to_user_id).html(data);
                 }
                })
          }

         });



   //fetch user chat
   function fetch_user_chat_history(to_user_id)
     {
      $.ajax({
       url:"fetch_user_chat_history.php",
       method:"POST",
       data:{to_user_id:to_user_id},
       success:function(data){
        $('#chat_history_'+to_user_id).html(data);
       }
      })
     }
    /*
             //tryping message
              function typing(to_user_id,to_user_name){
                console.log(to_user_name);
                  $.ajax({
                      url:"typing.php",
                      method:"POST",
                      data:{to_user_name:to_user_name},
                      success:function(data){
                        $('#get_typing_'+to_user_id).html(data);
                      }
                  })
              }

              //update Typing
                function update_typing(){
                  $('.chat_history').each(function(){
                    var to_user_id = $(this).data('touserid');
                    var to_user_name = $(this).data('name');
                    typing(to_user_id,to_user_name);
                  });
                }


    */
     //update chat
     function update_chat_history_data()
       {
          $('.chat_history').each(function(){
          var to_user_id = $(this).data('touserid');
          fetch_user_chat_history(to_user_id);
          });
       }

       //click on button icon
        $(document).on('click', '.ui-button-icon', function(){
          $('.user_dialog').dialog('destroy').remove();
        });


        if ($("#chat-scroll").length) {

          $("#chat-scroll").css({
            height: 400
          }).niceScroll();
        }




  //make triping

   $(document).on('focus', '.set_message', function(){

        var cur =  $('button').attr('id');
        console.log(cur);
        $.ajax({
         url:"update_is_type_status.php",
         method:"POST",
         data:{cur:cur},
         success:function()
         {

         }
        })
  });








      $(document).on('blur', '.set_message', function(){
          var cur =  "";
          console.log( cur );
          $.ajax({
          url:"update_is_type_status.php",
          method:"POST",
          data:{cur:cur},
          success:function()
          {

          }
        })
    });










   //F5
   /*

      
         $(document).ready(function() {

    $(window).keydown(function(event){

      if(event.keyCode == 116) {

           var cur =  "";
            console.log( cur );
            $.ajax({
            url:"update_is_type_status.php",
            method:"POST",
            data:{cur:cur},
            success:function()
            {

            }
            })

      }

    });

});


   */



    $(window).on("load", function (){

  var cur =  "";
            console.log( cur );
            $.ajax({
            url:"update_is_type_status.php",
            method:"POST",
            data:{cur:cur},
            success:function()
            {

            }
            })
});



$(document).ready(function(){
    $(document).on('change', '#file', function(){
      var id = $(this).data('id');
      var name = document.getElementById("file").files[0].name;
      var form_data = new FormData();
      var ext = name.split('.').pop().toLowerCase();
      $('#ext').val(ext);

      console.log(ext);

      if(jQuery.inArray(ext, ['gif','png','jpg','jpeg','mp3','mp4','pdf','txt','docx','doc','rar','zip']) == -1)
      {
      alert("Invalid  File");
      }
      var oFReader = new FileReader();
      oFReader.readAsDataURL(document.getElementById("file").files[0]);
      var f = document.getElementById("file").files[0];
      var fsize = f.size||f.fileSize;
      if(fsize > 200000000)
      {
      alert("File Size is very big");
      }
      else
      {

      form_data.append("file", document.getElementById('file').files[0]);
      $.ajax({
        url:"upload.php",
        method:"POST",
        data: form_data,
        contentType: false,
        cache: false,
        processData: false,
        beforeSend:function(){
        $('.modal-body').html("<label class='text-success'>Image Uploading...</label>");
        },
        success:function(data)
        {

            $('.Mymodal').modal();
            $('.Mymodal').attr('id',id);
            $('.modal-body').html(data);
        }
      });
      }
    });
});

  $(document).ready(function(){
    $(document).on('click', '.send_think', function(){

          var get_id = $('.Mymodal').attr('id');
          var ext = $('#ext').val();

          if( ext == "jpg" || ext == "gif" || ext == "png" || ext == "jpeg" ){
            var get_val = $('.Mymodal').find('img').attr('src');
          }

          if( ext == 'mp3' ){
            var get_val = $('.Mymodal').find('source').attr('src');
          }
          if( ext == 'mp4' ){
            var get_val = $('.Mymodal').find('source').attr('src');
          }
          if( ext == 'pdf' ){
            var get_val = $('.Mymodal').find('img').attr('id');
          }
          if( ext == 'txt' ){
            var get_val = $('.Mymodal').find('img').attr('id');
          }
          if( ext == 'docx' ){
            var get_val = $('.Mymodal').find('img').attr('id');
          }
          if( ext == 'doc' ){
            var get_val = $('.Mymodal').find('img').attr('id');
          }
          if( ext == 'rar' ){
            var get_val = $('.Mymodal').find('img').attr('id');
          }
          if( ext == 'zip' ){
            var get_val = $('.Mymodal').find('img').attr('id');
          }
          $.ajax({
                url:"insert_think.php",
                method:"POST",
                data:{get_val:get_val,get_id:get_id,ext:ext},
                success:function()
                {
                  $('.Mymodal').modal("hide");
                }
          })
    });

  });

//
$(document).on('click', '.show_video', function() {
    var id = $(this).attr('id');
    $('.video').modal();
    $('.slow_video').find('video').attr('src',id);
    $('video').play();

});

 //show the photo
          $(document).on('click', '.get_image', function(){
              var get_image = $(this).attr('src');
              $('.photo_me').modal();
              $('.show_photo').find('img').attr('src',get_image);
          });


//traduction
       
 

 </script>

 <script type="text/javascript">
  (function(){var gtConstEvalStartTime = new Date();/*

 Copyright The Closure Library Authors.
 SPDX-License-Identifier: Apache-2.0
*/
function d(b){var a=document.getElementsByTagName("head")[0];a||(a=document.body.parentNode.appendChild(document.createElement("head")));a.appendChild(b)}function _loadJs(b){var a=document.createElement("script");a.type="text/javascript";a.charset="UTF-8";a.src=b;d(a)}function _loadCss(b){var a=document.createElement("link");a.type="text/css";a.rel="stylesheet";a.charset="UTF-8";a.href=b;d(a)}function _isNS(b){b=b.split(".");for(var a=window,c=0;c<b.length;++c)if(!(a=a[b[c]]))return!1;return!0}
function _setupNS(b){b=b.split(".");for(var a=window,c=0;c<b.length;++c)a.hasOwnProperty?a.hasOwnProperty(b[c])?a=a[b[c]]:a=a[b[c]]={}:a=a[b[c]]||(a[b[c]]={});return a}window.addEventListener&&"undefined"==typeof document.readyState&&window.addEventListener("DOMContentLoaded",function(){document.readyState="complete"},!1);
if (_isNS('google.translate.Element')){return}(function(){var c=_setupNS('google.translate._const');c._cest = gtConstEvalStartTime;gtConstEvalStartTime = undefined;c._cl='fr';c._cuc='googleTranslateElementInit';c._cac='';c._cam='';c._ctkk='442287.2505968143';var h='translate.googleapis.com';var s=(true?'https':window.location.protocol=='https:'?'https':'http')+'://';var b=s+h;c._pah=h;c._pas=s;c._pbi=b+'/translate_static/img/te_bk.gif';c._pci=b+'/translate_static/img/te_ctrl3.gif';c._pli=b+'/translate_static/img/loading.gif';c._plla=h+'/translate_a/l';c._pmi=b+'/translate_static/img/mini_google.png';c._ps=b+'/translate_static/css/translateelement.css';c._puh='translate.google.com';_loadCss(c._ps);_loadJs(b+'/translate_static/js/element/main_fr.js');})();})();
 </script> 



 <script>
      function googleTranslateElementInit() {
            new google.translate.TranslateElement( 
                {pageLanguage: 'en'},  
                'google_translate_element_id' 
            );  
        } 
 </script>
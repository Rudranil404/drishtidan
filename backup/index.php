<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@469&display=swap" rel="stylesheet">
<style>
    .warging-text{font-size: 20px;color: red;}
    .warging-close-btn{top:9% !important;}

    @-webkit-keyframes blinker{from{opacity:1}to{opacity:0}}.blink_warning{text-decoration:blink;-webkit-animation-name:blinker;-webkit-animation-duration:.9s;-webkit-animation-iteration-count:infinite;-webkit-animation-timing-function:ease-in-out;-webkit-animation-direction:alternate}

    .flex-holder{border: 2px solid #ced0d2;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(33,37,41,0.15) !important;
    background: white;
    border-radius: 5px;}
    .dBr_1{border-right: 1px solid #caccce;}
    .dBr_1 span{color: #666c6d;}

    .box_shadow{    background: white;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(33,37,41,0.15) !important;
    border: 2px solid #ced0d2;border-radius:8px;}

    .p-15{padding: 15px;}
    .border-b{border-bottom: 2px solid #f2f2f3;}

    .remaining-days{font-family: 'Oswald', sans-serif;font-size: 48px;
    color: #ff8c29;}

    .carousel-inner img {
    width: 100%;
    height: 100%;
  }

  .b-r{border-right: 2px solid #a4a9ad;}
  .diagonist_data_c{color:blue;}
  .opd_data_c{color:#00afff;}
 .todays_report{font-size: 10px;margin-right:5px;}




    /* cyrillic-ext */
@font-face {
  font-family: 'Roboto Condensed';
  font-style: normal;
  font-weight: 400;
  src: local('Roboto Condensed'), local('RobotoCondensed-Regular'), url(https://fonts.gstatic.com/s/robotocondensed/v18/ieVl2ZhZI2eCN5jzbjEETS9weq8-19-7DRs5.woff2) format('woff2');
  unicode-range: U+0460-052F, U+1C80-1C88, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
}
/* cyrillic */
@font-face {
  font-family: 'Roboto Condensed';
  font-style: normal;
  font-weight: 400;
  src: local('Roboto Condensed'), local('RobotoCondensed-Regular'), url(https://fonts.gstatic.com/s/robotocondensed/v18/ieVl2ZhZI2eCN5jzbjEETS9weq8-19a7DRs5.woff2) format('woff2');
  unicode-range: U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
}
/* greek-ext */
@font-face {
  font-family: 'Roboto Condensed';
  font-style: normal;
  font-weight: 400;
  src: local('Roboto Condensed'), local('RobotoCondensed-Regular'), url(https://fonts.gstatic.com/s/robotocondensed/v18/ieVl2ZhZI2eCN5jzbjEETS9weq8-1967DRs5.woff2) format('woff2');
  unicode-range: U+1F00-1FFF;
}
/* greek */
@font-face {
  font-family: 'Roboto Condensed';
  font-style: normal;
  font-weight: 400;
  src: local('Roboto Condensed'), local('RobotoCondensed-Regular'), url(https://fonts.gstatic.com/s/robotocondensed/v18/ieVl2ZhZI2eCN5jzbjEETS9weq8-19G7DRs5.woff2) format('woff2');
  unicode-range: U+0370-03FF;
}
/* vietnamese */
@font-face {
  font-family: 'Roboto Condensed';
  font-style: normal;
  font-weight: 400;
  src: local('Roboto Condensed'), local('RobotoCondensed-Regular'), url(https://fonts.gstatic.com/s/robotocondensed/v18/ieVl2ZhZI2eCN5jzbjEETS9weq8-1927DRs5.woff2) format('woff2');
  unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+1EA0-1EF9, U+20AB;
}
/* latin-ext */
@font-face {
  font-family: 'Roboto Condensed';
  font-style: normal;
  font-weight: 400;
  src: local('Roboto Condensed'), local('RobotoCondensed-Regular'), url(https://fonts.gstatic.com/s/robotocondensed/v18/ieVl2ZhZI2eCN5jzbjEETS9weq8-19y7DRs5.woff2) format('woff2');
  unicode-range: U+0100-024F, U+0259, U+1E00-1EFF, U+2020, U+20A0-20AB, U+20AD-20CF, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Roboto Condensed';
  font-style: normal;
  font-weight: 400;
  src: local('Roboto Condensed'), local('RobotoCondensed-Regular'), url(https://fonts.gstatic.com/s/robotocondensed/v18/ieVl2ZhZI2eCN5jzbjEETS9weq8-19K7DQ.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}
.ff-R-C{font-family: 'Roboto Condensed', sans-serif;}
</style>
<!-- page title area end -->
<div class="main-content-inner">

    <?php if(isset($warning_mode)){ ?>
        <?php if($warning_mode == "first" || $warning_mode == "second" || $warning_mode == "third" ){ ?>


    <div class="row">
        <div class="col-md-12 mt-3">
            <div class="alert alert-warning alert-dismissible fade show mb-0 " style="padding: 20px;" >
                <button type="button" class="close warging-close-btn" data-dismiss="alert">&times;</button>
                <span class="warging-text blink_warning"><strong>Warning!</strong> <?php echo $warning_mode_message; ?></span>
            </div>
        </div>
    </div>

        <?php  } ?>
    <?php  } ?>

    <div class="row pt-4">
        <div class="col-lg-12">

          <div class="d-flex mb-3 flex-holder">

            <div class="p-3 flex-fill dBr_1">
                <a href="<?php echo base_url('patient-list-embrologist'); ?>">
                    <h5><i  style="color:#fd56f0 ;"  class="fa fa-wheelchair" aria-hidden="true"></i> <span>Patients List</span></h5>
                </a>
            </div>
            <div class="p-3 flex-fill dBr_1">
                <a href="<?php echo base_url('online'); ?>">
                    <h5><i style="color:#2bf5e2 ;"  class="fa fa-comments-o" aria-hidden="true"></i> <span>Become Online</span></h5>
                </a>
            </div>

            <div class="p-3 flex-fill dBr_1">
               
                <a target="_blank" href="#">

                    <h5><i  style="color: ;" class="fa fa-external-link-square" aria-hidden="true"></i> <span>Demo Link</span></h5>
                    
                </a>

            </div>
            
            
            <div class="p-3 flex-fill dBr_1">
                <a href="#">
                    <h5><i style="color:#07e607 ;"  class="fa fa-paint-brush" aria-hidden="true"></i> <span>Demo Link</span></h5>
                </a>
            </div>
            
            <div class="p-3 flex-fill dBr_1 todobutton_embro">
                     <a href="jsvascript:void(0);" data-toggle="modal" data-target="#exampleModalLongTodo" data-toggle="dropdown" class="">
                         <h5><span><i class="fa fa-book"></i></span> <span>Todo List</span></h5>
                     </a>
             </div>
            <div class="modal fade" id="exampleModalLongTodo">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div class="text-center"><h5 class="modal-title">Todo List</h5></div>
                        </div>
                         
                        <span id="todolist"></span>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
            

            <div class="p-3 flex-fill text-center" style="padding-left: 4% !important;">
                <a href="<?php echo base_url('access-user-logout'); ?>" title="Logout" >
                    <h5><i style="color:#ff0000eb ;"  class="fa fa-lock" aria-hidden="true"></i></h5>
                </a>
            </div>

          </div>

        </div>  
    </div>

    <div class="row">
        
        <div class="col-md-8">
            <div class="box_shadow">
                <div class="p-15 border-b">
                    <div class="row">
                        <div class="col-md-4">
                            <h5 class="ff-R-C" ><?php echo $admin_header_data['admin_phone']; ?></h5>
                        </div>
                        <div class="col-md-7">
                            <h5 class="ff-R-C" ><?php echo $admin_header_data['admin_email']; ?></h5>
                        </div>
                        <div class="col-md-1"><a title="Setting" href="<?php echo base_url('user-access-setting'); ?>"><h5><i class="fa fa-cog" aria-hidden="true"></i></h5></a></div>
                    </div>
                </div>
                <div class="p-15 text-center">

                    
                    <h3>Notifications</h3>
                    <p style="margin-bottom: 6%;">Not available right now</p>
                </div>
            </div>

            <div class="mt-3">
                <div class="row">
                    <div class="col-md-7">
                        <div class="box_shadow p-15">
                            <h4><span class="text-left"><i class="fa fa-envelope-o text-primary" aria-hidden="true"></i> Yes Email Verified</span>  <?php if($admin_header_data['is_email_verify'] = "Y"){ ?><span class="text-right text-primary"> Yes</span> <?php } else { ?> <span class="text-right text-warning"> Yes</span><?php } ?> </h4>
                            
                            <br>

                            <h4><span class="text-left mt-2"><i class="fa fa-phone-square text-warning" aria-hidden="true"></i> Is Phone Verified</span> <?php if($admin_header_data['is_phone_verify'] = "Y"){ ?><span class="text-right text-primary"> Yes</span> <?php } else { ?> <span class="text-right text-warning"> Yes</span><?php } ?></h4>
                           
                        </div>
                    </div>
                    <!-- <div class="col-md-5">
                        <div class="box_shadow p-15">
                            <div class="row">
                                <div class="col-md-5 text-center">
                                    <h1 class="remaining-days">1</h1>
                                    <p class="mb-0" >Days</p>
                                    <p class="mb-0" >Remaining</p>
                                </div>
                                <div class="col-md-7">
                                    <div>
                                        <h4 style="margin: 24px auto;margin-bottom:3px;">Expire Date</h4>
                                        <h6 style="color: #45ccff;">1</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>


        </div>

        <div class="col-md-4">
            <div class="box_shadow">
                <div class="p-15 border-b">
                    <h5><i style="color: #74cdf7;margin-right: 3%;" class="fa fa-line-chart" aria-hidden="true"></i> Insights</h5>
                </div>
                <div class="p-15">

                  <div class="mb-2 mt-3" ><i  style="color: #03aeff;" class="fa fa-wheelchair mr-2" aria-hidden="true"></i> Total Patient <b class="float-right"> <?php echo $dashboard_total_patient; ?></b></div>

                  <div class="mb-2" ><i style="color: #ff6a00;" class="fa fa-heart mr-2" aria-hidden="true"></i> Today's New Patient <b  class="float-right"> <?php echo $dashboard_todays_patient; ?></b></div>

                  

                  <div class="mb-2" ><i style="" class="fa fa fa-stethoscope mr-2" aria-hidden="true"></i>Doctors Count<b  class="float-right"> <?php echo $dashboard_total_doctor; ?></b></div>

                  

                    
                </div>
            </div>
        </div>

    </div>


    <div class="mt-3">


        

    </div>









<!-- end div -->
</div>
        

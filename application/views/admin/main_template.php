<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

// Loading Header
//$this->load->view('template/header',$general);
?>


<!DOCTYPE html>
<html lang="en" data-textdirection="ltr" class="loading">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <meta name="description" content="The Mug Cafe">
        <meta name="author" content="PIXINVENT">
        <title>The Mug Cafe (Administrator)</title>
        <link rel="apple-touch-icon" sizes="60x60" href="<?php echo base_url(); ?>application/assets/app-assets/images/ico/apple-icon-60.png">
        <link rel="apple-touch-icon" sizes="76x76" href="<?php echo base_url(); ?>application/assets/app-assets/images/ico/apple-icon-76.png">
        <link rel="apple-touch-icon" sizes="120x120" href="<?php echo base_url(); ?>application/assets/app-assets/images/ico/apple-icon-120.png">
        <link rel="apple-touch-icon" sizes="152x152" href="<?php echo base_url(); ?>application/assets/app-assets/images/ico/apple-icon-152.png">
        <link rel="shortcut icon" type="image/x-icon" href="<?php echo base_url(); ?>application/assets/app-assets/images/ico/favicon.ico">
        <link rel="shortcut icon" type="image/png" href="<?php echo base_url(); ?>application/assets/app-assets/images/ico/favicon-32.png">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-touch-fullscreen" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="default">

        <script src="<?php echo base_url(); ?>application/assets/app-assets/js/core/libraries/jquery.min.js" type="text/javascript"></script>

        <!-- BEGIN VENDOR CSS-->
        <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>application/assets/app-assets/css/bootstrap.css">
        <!-- font icons-->
        <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>application/assets/app-assets/fonts/icomoon.css">
        <!-- Font Awesome -->
        <link href="<?php echo base_url(); ?>application/assets/app-assets/fonts/font-awesome/css/font-awesome.min.css" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>application/assets/app-assets/fonts/flag-icon-css/css/flag-icon.min.css">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>application/assets/app-assets/vendors/css/sliders/slick/slick.css">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>application/assets/app-assets/vendors/css/extensions/pace.css">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>application/assets/app-assets/vendors/css/ui/prism.min.css">
        <!-- END VENDOR CSS-->
        <!-- BEGIN ROBUST CSS-->
        <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>application/assets/app-assets/css/bootstrap-extended.css">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>application/assets/app-assets/css/app.css">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>application/assets/app-assets/css/colors.css">
        <!-- END ROBUST CSS-->

        <!-- BEGIN Custom CSS-->
        <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>application/assets/css/style.css">
        <!-- END Custom CSS-->

        <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>application/assets/app-assets/css/plugins/animate/animate.css">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>/application/assets/app-assets/vendors/css/tables/datatable/dataTables.bootstrap4.min.css">

        <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>/application/assets/app-assets/vendors/css/pickers/pickadate/pickadate.css">



    </head>
    <body data-open="hover" data-menu="horizontal-top-icon-menu" data-col="2-columns" class="horizontal-layout horizontal-top-icon-menu 2-columns ">

        <!-- navbar-fixed-top-->
        <nav class="header-navbar navbar navbar-with-menu navbar-static-top navbar-dark navbar-border">
            <div class="navbar-wrapper">
                <div class="navbar-header">
                    <ul class="nav navbar-nav">
                        <!--                <li class="nav-item mobile-menu hidden-md-up float-xs-left">-->
                        <!--                    <a class="nav-link nav-menu-main menu-toggle hidden-xs"><i class="icon-menu5 font-large-1"></i></a>-->
                        <!--                </li>-->
                        <li class="nav-item">
                            <a href="index.html" class="navbar-brand nav-link"><img alt="The Mug Cafe logo" src="<?php echo base_url(); ?>application/assets/images/logo.png" alt="The Mug Cafe logo" data-expand="<?php echo base_url(); ?>application/assets/images/logo.png" data-collapse="<?php echo base_url(); ?>application/assets/images/logo.png" class="brand-logo"></a>
                        </li>
                        <li class="nav-item hidden-md-up float-xs-right">
                            <a data-toggle="collapse" data-target="#navbar-mobile" class="nav-link open-navbar-container"><i class="icon-ellipsis pe-2x icon-icon-rotate-right-right"></i></a>
                        </li>
                    </ul>
                </div>


                <div class="navbar-container content container-fluid">
                    <div class="top-links pull-left">
                        <ul class="nav navbar-nav">
                            <li class="nav-item">
                                <a href="<?php echo base_url(); ?>" class="nav-link"><i class="icon-home4"></i>Home</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo base_url('admin/Customers'); ?>" class="nav-link"><i class="icon-users3"></i>Customers</a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link" data-toggle="modal" data-target="#bounceInDown"><i class="icon-refresh2"></i>Sync All</a>
                            </li>
                        </ul>
                    </div>
                    <div class="collapse navbar-toggleable-sm">
                        <ul class="nav navbar-nav float-xs-right">
                            <li class="dropdown dropdown-user nav-item">
                                <a href="#" data-toggle="dropdown" class="dropdown-toggle nav-link dropdown-user-link">
                                    <span class="avatar">
                                        <i class="icon-user"></i>
                                    </span>
                                    <span class="user-name"><?php echo $this->session->userdata('cup_name'); ?></span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <!--                                <a href="#" class="dropdown-item"><i class="icon-head"></i> Edit Profile</a>-->
                                    <a href="<?php echo base_url('admin/Users/changePassword') ?>" class="dropdown-item"><i class="icon-key2"></i> Change Password</a>
                                    <!--                                <div class="dropdown-divider"></div>-->
                                    <a href="<?php echo base_url('logout') ?>" class="dropdown-item"><i class="icon-power3"></i> Logout</a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <!-- ////////////////////////////////////////////////////////////////////////////-->

        <div class="app-content content container-fluid">
            <div class="content-wrapper">
                <div class="content-header row">
                    <div class="content-header-left col-md-12 col-xs-12">
                        <h2 class="content-header-title mb-0"><?php echo $general['title']; ?></h2>
                    </div>
                    <div class="content-header-lead col-xs-12 mt-2">
                        <p class="lead"></p>
                    </div>
                </div>

                <div class="content-body">
                    <div class="row">
                        <?php
                        // Loading Page
                        $this->load->view($general['page'], $general);
                        ?>
                    </div>
                </div>
            </div>
            <!-- ////////////////////////////////////////////////////////////////////////////-->


            <footer class="footer footer-static footer-light">
                <p class="clearfix text-muted text-sm-center mb-0 px-2">
                    <span class="float-md-left d-xs-block d-md-inline-block">Copyright  &copy; 2018 Cup & Couch, All rights reserved. </span>
                    <span class="float-md-right d-xs-block d-md-inline-block">Developed By Waqood </span>
                </p>
            </footer>

            <!-- BEGIN VENDOR JS-->

            <script src="<?php echo base_url(); ?>application/assets/app-assets/vendors/js/ui/tether.min.js" type="text/javascript"></script>
            <script src="<?php echo base_url(); ?>application/assets/app-assets/js/core/libraries/bootstrap.min.js" type="text/javascript"></script>
            <script src="<?php echo base_url(); ?>application/assets/app-assets/vendors/js/ui/perfect-scrollbar.jquery.min.js" type="text/javascript"></script>
            <script src="<?php echo base_url(); ?>application/assets/app-assets/vendors/js/ui/unison.min.js" type="text/javascript"></script>
            <script src="<?php echo base_url(); ?>application/assets/app-assets/vendors/js/ui/blockUI.min.js" type="text/javascript"></script>
            <script src="<?php echo base_url(); ?>application/assets/app-assets/vendors/js/ui/jquery.matchHeight-min.js" type="text/javascript"></script>
            <script src="<?php echo base_url(); ?>application/assets/app-assets/vendors/js/ui/jquery-sliding-menu.js" type="text/javascript"></script>
            <script src="<?php echo base_url(); ?>application/assets/app-assets/vendors/js/sliders/slick/slick.min.js" type="text/javascript"></script>
            <script src="<?php echo base_url(); ?>application/assets/app-assets/vendors/js/ui/screenfull.min.js" type="text/javascript"></script>
            <script src="<?php echo base_url(); ?>application/assets/app-assets/vendors/js/extensions/pace.min.js" type="text/javascript"></script>
            <!-- BEGIN VENDOR JS-->
            <!-- BEGIN PAGE VENDOR JS-->
            <script type="text/javascript" src="<?php echo base_url(); ?>application/assets/app-assets/vendors/js/ui/jquery.sticky.js"></script>
            <script type="text/javascript" src="<?php echo base_url(); ?>application/assets/app-assets/vendors/js/charts/jquery.sparkline.min.js"></script>
            <script src="<?php echo base_url(); ?>application/assets/app-assets/vendors/js/ui/prism.min.js" type="text/javascript"></script>
            <!-- END PAGE VENDOR JS-->
            <!-- BEGIN ROBUST JS-->
            <script src="<?php echo base_url(); ?>application/assets/app-assets/js/core/app-menu.js" type="text/javascript"></script>
            <script src="<?php echo base_url(); ?>application/assets/app-assets/js/core/app.js" type="text/javascript"></script>
            <!-- END ROBUST JS-->
            <!-- BEGIN PAGE LEVEL JS-->
            <script type="text/javascript" src="<?php echo base_url(); ?>application/assets/app-assets/js/scripts/ui/breadcrumbs-with-stats.js"></script>
            <!-- END PAGE LEVEL JS-->

            <script src="<?php echo base_url(); ?>/application/assets/app-assets/vendors/js/tables/jquery.dataTables.min.js"></script>
            <script src="<?php echo base_url(); ?>/application/assets/app-assets/vendors/js/tables/datatable/dataTables.bootstrap4.min.js"></script>
            <script src="<?php echo base_url(); ?>/application/assets/app-assets/vendors/js/pickers/pickadate/picker.js"></script>
            <script src="<?php echo base_url(); ?>/application/assets/app-assets/vendors/js/pickers/pickadate/picker.date.js"></script>
            <script src="<?php echo base_url(); ?>/application/assets/app-assets/vendors/js/pickers/pickadate/legacy.js"></script>


    </body>
</html>


<?php
// Loading Footer
//$this->load->view('template/footer',$general);
?>


<div class="modal animated bounceInDown text-xs-left" id="bounceInDown" tabindex="-1" role="dialog" aria-labelledby="myModalLabel47" aria-hidden="true">
    <div class="modal-dialog popup" role="document" id="syncPopup">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Syncing All</h4>
            </div>
            <div class="card-body">
                <div class="card-block">
                    <div id="syncingDiv" style="display:none">
                        <img src="<?php echo base_url(); ?>application/assets/images/loading-icon.gif">
                    </div>
                    <div id="syncingDone" style="display:none">
                        <i class="icon-ios-checkmark-outline"></i>
                    </div>


                    <button type="button" class="btn btn-outline-primary" id="startSync">Start Sync</button>
                    <button type="button" class="btn btn-warning" data-dismiss="modal">Cancel</button>

                    <script>
                        $(document).ready(function ($) {
                            $("#syncPopup #startSync").click(function () {
                                startSyncAll();
                            });
                        });

                        function startSyncAll() {
                            $("#syncPopup #syncingDiv").show();
                            $("#syncPopup .btn").hide();

                            jQuery.ajax(
                                    {
                                        url: "<?php echo base_url('admin/Sync/syncAll'); ?>",
                                        success: function (result) {
                                            $("#syncPopup #syncingDone").show();
                                            $("#syncPopup #syncingDiv").hide();
                                            return false;
                                        }
                                    });
                            return false;
                        }
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>
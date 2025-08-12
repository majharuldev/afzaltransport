<?php
    ob_start(); 
    session_start();
    include('classes/operation_admin.php');

    $objOperationAdmin=new operation_admin();


    if($_SESSION['is_loged'] == null){
        header("Location:auth/login.php");
    }
    else{
        if ($_SESSION['type'] == 'dealer') {
            header("Location:dealer/");    
         }
    }

    // Get the current page filename
    $current_page = basename($_SERVER['PHP_SELF']);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>H K Logistics</title>

    <!--Favicon -->
    <link rel="icon" href="./dist/img/85x85.png" type="image/x-icon" />
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- fullCalendar -->
    <link rel="stylesheet" href="plugins/fullcalendar/main.css">
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <!-- bootstrap -->
    <link rel="stylesheet" href="plugins/bootstrap/bootstrap.min.css">
    <!-- Select2 -->
    <link rel="stylesheet" href="plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="plugins/select2-bootstrap4-theme/select2-bootstrap4.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- JQVMap -->
    <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css">
    <!-- Ekko Lightbox -->
    <link rel="stylesheet" href="plugins/ekko-lightbox/ekko-lightbox.css">

    <!-- Theme style -->
    <link rel="stylesheet" href="dist/css/adminlte.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
    <!-- summernote -->
    <link rel="stylesheet" href="plugins/summernote/summernote-bs4.min.css">
    <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!--tracking js-->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />



</head>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">

    <div class="wrapper">

        <!-- Preloader -->
        <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__shake" src="dist/img/tramessy.svg" alt="droplogo" height="60" width="180">
        </div>

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="index.php" class="nav-link">Home</a>
                </li>
                <li class="nav-item d-none d-sm-inline-block" hidden>
                    <a href="contacts.php" class="nav-link" hidden>Contact</a>
                </li>
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">

                <li class="nav-item">
                    <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <img src="dist/img/avatar.png" class="user-image img-circle elevation-2" alt="User Image" height="26" width="26">
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a href="#" class="dropdown-item" hidden>
                            <i class="fas fa-user mr-2"></i> Profile
                        </a>
                        <div class="dropdown-divider" hidden></div>
                        <a href="setting.php" class="dropdown-item" hidden>
                            <i class="fas fa-cog mr-2"></i> Setting
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="action-logout.php" class="dropdown-item">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </a>
                    </div>
                </li>

            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar main-sidebar-custom sidebar-light-primary elevation-4">

            <!-- Brand Logo -->
            <a href="./" class="brand-link">
                <img src="dist/img/tramessy.svg" alt="AdminLTE Logo" class="brand-image" style="width:80%; height:80px;">

            </a>

            <!-- Sidebar -->
            <div class="sidebar">

                <!-- Sidebar user (optional) -->
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        <img src="./dist/img/avatar.png" class="img-circle elevation-2" alt="User Image">
                    </div>
                    <div class="info">
                        <a class="brand-text d-block font-weight-bold">Admin</a>
                    </div>
                </div>

                <!-- SidebarSearch Form -->
                <div class="form-inline">
                    <div class="input-group" data-widget="sidebar-search">
                        <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
                        <div class="input-group-append">
                            <button class="btn btn-sidebar">
                                <i class="fas fa-search fa-fw"></i>
                            </button>
                        </div>
                    </div>
                </div>


                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                        <!----Dashboard---->
                        <li class="nav-item <?php echo ($current_page == 'index.php') ? 'menu-open' : ''; ?>">
                            <a href="./" class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-th"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <!-----------fleet management------------->

                        <li class="nav-item <?php echo ($current_page == 'own-trip-list.php' || $current_page == 'vehicle-manage.php' || $current_page == 'maintaince.php' || $current_page == 'create_trip.php'|| $current_page == 'vehicle-driver-list.php'|| $current_page == 'own-vehicle-list.php') ? 'menu-open' : ''; ?>">
                            <a href="#" class="nav-link <?php echo ($current_page == 'own-trip-list.php' || $current_page == 'vehicle-manage.php' || $current_page == 'item-list.php' || $current_page == 'vehicle-driver-list.php' || $current_page == 'create_trip.php'|| $current_page == 'own-vehicle-list.php') ? 'active' : ''; ?>">
                                <i class="nav-icon fa fa-car" aria-hidden="true"></i>
                                <p>Fleet Management</p> <i class="fas fa-angle-left right"></i>

                            </a>

                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="own-vehicle-list.php" class="nav-link <?php echo ($current_page == 'own-vehicle-list.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p>Vehicle List</p>
                                    </a>
                                </li>


                                <li class="nav-item">
                                    <a href="vehicle-driver-list.php" class="nav-link <?php echo ($current_page == 'vehicle-driver-list.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p> Driver List</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="own-trip-list.php" class="nav-link <?php echo ($current_page == 'own-trip-list.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p>Trip List</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="maintaince.php" class="nav-link <?php echo ($current_page == 'maintaince.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p>Maintenance</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="item-list.php" class="nav-link <?php echo ($current_page == 'item-list.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p>Spare & Parts List</p>
                                    </a>
                                </li>


                            </ul>


                        </li>




                        <!-----Mis Report----->
                        <li class="nav-item <?php echo ($current_page == 'single_requirment.php' || $current_page == 'vendor-trip-list.php' || $current_page == 'report.php') ? 'menu-open' : ''; ?>" hidden>
                            <a href="#" class="nav-link <?php echo ($current_page == 'single_requirment.php' || $current_page == 'vendor-trip-list.php' || $current_page == 'report.php') ? 'active' : ''; ?>">
                                <i class="nav-icon fa fa-truck"></i>
                                <p>Trip <i class="fas fa-angle-left right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="single_requirment.php" class="nav-link <?php echo ($current_page == 'single_requirment.php') ? 'active' : ''; ?>">
                                        <!--  <i class=" nav-icon fa fa-edit" style="margin-left:15px;"></i>-->
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p> Trip Book</p>
                                    </a>
                                </li>



                                <li class="nav-item">
                                    <a href="vendor-trip-list.php" class="nav-link <?php echo ($current_page == 'vendor-trip-list.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p> Booking List </p>
                                    </a>
                                </li>

                            </ul>
                        </li>



                        <!--Vendor List Menu-->
                        <li class="nav-item <?php echo ($current_page == 'add-vendor.php' || $current_page == 'vendor-list.php' || $current_page == 'update-vendor.php' || $current_page == 'vendor-report-list.php') ? 'menu-open' : ''; ?>">
                            <a href="#" class="nav-link <?php echo ($current_page == 'add-vendor.php' || $current_page == 'vendor-list.php' || $current_page == 'update-vendor.php' || $current_page == 'vendor-report-list.php') ? 'active' : ''; ?>">
                                <i class="nav-icon fa fa-users" aria-hidden="true"></i>
                                <p>Vendor Management<i class="fas fa-angle-left right"></i></p>
                            </a>

                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="add-vendor.php" class="nav-link <?php echo ($current_page == 'add-vendor.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p> Add Vendor </p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="vendor-list.php" class="nav-link <?php echo ($current_page == 'vendor-list.php' || $current_page == 'update-vendor.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p>All Vendor List</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="vendor-report-list.php" class="nav-link <?php echo ($current_page == 'vendor-report-list.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p>Vendor Report</p>
                                    </a>
                                </li>

                            </ul>


                        </li>

                        <!--Vehicle List Menu-->

                        <li class="nav-item <?php echo (
                        $current_page == 'add-vehicle.php' || 
                        $current_page == 'vehicle-list.php' || 
                     
                        $current_page == 'vendor-trip-list.php' || 
                        $current_page == 'bill-list.php' || 
                        $current_page == 'approved-bill.php'
                    ) ? 'menu-open' : ''; ?>">

                            <a href="#" class="nav-link <?php echo (
                            $current_page == 'add-vehicle.php' || 
                            $current_page == 'vehicle-list.php' || 
                        
                            $current_page == 'vendor-trip-list.php' || 
                            $current_page == 'bill-list.php' || 
                            $current_page == 'approved-bill.php'
                                ) ? 'active' : ''; ?>">
                                <i class="nav-icon fa fa-truck" aria-hidden="true"></i>
                                <p>Rent <i class="fas fa-angle-left right"></i></p>
                            </a>

                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="add-vehicle.php" class="nav-link <?php echo ($current_page == 'add-vehicle.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p>Add Vehicle</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="vehicle-list.php" class="nav-link <?php echo (
                                    $current_page == 'vehicle-list.php' || 
                                    $current_page == 'update-vehicle.php'
                                        ) ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p>All Vehicle List</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="vendor-trip-list.php" class="nav-link <?php echo ($current_page == 'vendor-trip-list.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p>Booking List</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="bill-list.php" class="nav-link <?php echo ($current_page == 'bill-list.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p>Bill List</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="approved-bill.php" class="nav-link <?php echo ($current_page == 'approved-bill.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p>Approved Bill List</p>
                                    </a>
                                </li>
                            </ul>
                        </li>



                        <!-----Payment Report------>
                        <li class="nav-item <?php echo ($current_page == 'bill-list.php' || $current_page == 'approved-bill.php') ? 'menu-open' : ''; ?>" hidden>
                            <a href="#" class="nav-link <?php echo ($current_page == 'bill-list.php' || $current_page == 'approved-bill.php') ? 'active' : ''; ?>">
                                <i class="nav-icon far fa-calendar-alt"></i>
                                <p>Payment Report<i class="fas fa-angle-left right"></i></p>
                            </a>

                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="bill-list.php" class="nav-link <?php echo ($current_page == 'bill-list.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p> Bill List </p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="approved-bill.php" class="nav-link <?php echo ($current_page == 'approved-bill.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p> Approved Bill List
                                            <!--<i class="fas ion-cash right"></i>-->
                                        </p>
                                    </a>
                                </li>

                            </ul>


                        </li>






                        <!--   vehicle Requisition   -->

                        <li class="nav-item <?php echo in_array($current_page, ['manage-requi.php', 'requi-type.php', 'requi-purpose.php', 'dealers.php']) ? 'menu-open' : ''; ?>">
                            <a href="#" class="nav-link <?php echo in_array($current_page, ['manage-requi.php', 'requi-type.php', 'requi-purpose.php', 'dealers.php']) ? 'active' : ''; ?>">
                                <ion-icon name="car"></ion-icon>
                                <p>Requiremts <i class="fas fa-angle-left right"></i></p>
                            </a>

                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="manage-requi.php" class="nav-link <?php echo ($current_page == 'manage-requi.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p>Manage Requisition</p>
                                    </a>
                                </li>


                            </ul>
                        </li>





                        <!-- Transport Business Model -->
                        <?php
                                $business_pages = ['income-list.php', 'expense-list.php', 'vendor-income.php', 'vendor-expense.php'];
                                $is_business_active = in_array($current_page, $business_pages);
                                ?>

                        <li class="nav-item <?php echo $is_business_active ? 'menu-open' : ''; ?>">
                            <a href="#" class="nav-link <?php echo $is_business_active ? 'active' : ''; ?>">
                                <ion-icon name="logo-usd"></ion-icon>
                                <p>Business Statement <i class="fas fa-angle-left right"></i></p>
                            </a>

                            <ul class="nav nav-treeview" >
                                <li class="nav-item" hidden>
                                    <a href="income-list.php" class="nav-link <?php echo ($current_page == 'income-list.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p>Own Income</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="expense-list.php" class="nav-link <?php echo ($current_page == 'expense-list.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p>Own Expense</p>
                                    </a>
                                </li>

                                <li class="nav-item" hidden>
                                    <a href="vendor-income.php" class="nav-link <?php echo ($current_page == 'vendor-income.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p>Vendor Income</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="vendor-expense.php" class="nav-link <?php echo ($current_page == 'vendor-expense.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p>Vendor Expense</p>
                                    </a>
                                </li>
                            </ul>
                        </li>




                        <!--SMS Portal Menu-->
                        <li class="nav-item <?php echo ($current_page == 'loading.php' || $current_page == 'loading-list.php' || $current_page == 'trip-cancel.php') ? 'menu-open' : ''; ?>" hidden>
                            <a href="#" class="nav-link <?php echo ($current_page == 'loading.php' || $current_page == 'loading-list.php') ? 'active' : ''; ?>">
                                <i class=" nav-icon   fa fa-envelope"></i>
                                <p>Sms Notification<i class="fas fa-angle-left right"></i></p>
                            </a>

                            <ul class="nav nav-treeview">
                                <li class="nav-item" hidden>
                                    <a href="loading.php" class="nav-link <?php echo ($current_page == 'loading.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p>Loading sms</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="loading-list.php" class="nav-link <?php echo ($current_page == 'loading-list.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p>All Loading List</p>
                                    </a>
                                </li>
                                <li class="nav-item" hidden>
                                    <a href="delivery.php" class="nav-link <?php echo ($current_page == 'delivery.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p>Delivery Sms</p>
                                    </a>
                                </li>
                                <li class="nav-item" hidden>
                                    <a href="trip-cancel.php" class="nav-link <?php echo ($current_page == 'trip-cancel.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p>Trip Cancel Sms</p>
                                    </a>
                                </li>

                            </ul>
                        </li>


                        <!--  tracking -->

                        <li class="nav-item <?php echo ($current_page == 'loading.php' || $current_page == 'loading-list.php' || $current_page == 'trip-cancel.php') ? 'menu-open' : ''; ?>">
                            <a href="#" class="nav-link <?php echo ($current_page == 'loading.php' || $current_page == 'loading-list.php') ? 'active' : ''; ?>">
                                <ion-icon name="location" style="margin-left:5px"></ion-icon>
                                <p>Tracking<i class="fas fa-angle-left right"></i></p>
                            </a>

                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="tracking.php" class="nav-link <?php echo ($current_page == 'loading.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p> Vehice</p>
                                    </a>
                                </li>

                            </ul>


                        </li>



                        <!--User List Menu-->
                        <li class="nav-item <?php echo ($current_page == 'add-user.php' || $current_page == 'users.php' || $current_page == 'update-user.php'|| $current_page == 'dealers.php') ? 'menu-open' : ''; ?>" hidden>
                            <a href="#" class="nav-link <?php echo ($current_page == 'add-user.php' || $current_page == 'users.php' || $current_page == 'update-user.php' || $current_page == 'dealers.php') ? 'active' : ''; ?>">
                                <i class="nav-icon fa fa-user-circle" aria-hidden="true"></i>
                                <p>Users Control <i class="fas fa-angle-left right"></i></p>
                            </a>

                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="add-user.php" class="nav-link <?php echo ($current_page == 'add-user.php' || $current_page == 'update-user.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p> Add User </p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="users.php" class="nav-link <?php echo ($current_page == 'users.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p>All Users</p>
                                    </a>
                                </li>

                                <li class="nav-item" hidden>
                                    <a href="dealers.php" class="nav-link <?php echo ($current_page == 'dealers.php') ? 'active' : ''; ?>">
                                        <i class="far fa-dot-circle" style="margin-left:15px;"></i>
                                        <p>Customer Account</p>
                                    </a>
                                </li>

                            </ul>

                        </li>


                        <!-----Setting------>
                        <li class="nav-item <?php echo ($current_page == 'setting.php') ? 'menu-open' : ''; ?>" hidden>
                            <a href="setting.php" class="nav-link <?php echo ($current_page == 'setting.php') ? 'active' : ''; ?>">
                                <i class="nav-icon fa fa-cog fa-spin"></i>
                                <p>Setting</p>
                            </a>
                        </li>

                    </ul>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->

            <div class="sidebar-custom">
                <a href="#" class="btn btn-link"><i class="fas fa-cogs" style="color:#11375b; "></i></a>
                <a href="#" class="btn btn-secondary hide-on-collapse pos-right" style="background-color:#11375b; ">Help</a>
            </div>
            <!-- /.sidebar-custom -->
        </aside>
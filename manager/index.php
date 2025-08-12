<?php 
    include('./include/header.php');
?>

<?php
     $getLastReport = $objOperationAdmin->getReportByStatus("LAST");
     
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">REPORT </h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item active">REPORT </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->

    <!-- Small boxes (Stat box)  Start-->
    <section class="content">
        <div class="container-fluid">

            <!-- TRIP &vehicle row -->
            <div class="row">
                <!-- Total Magazine Order Start-->
                <div class="col-lg-3 col-6">
                    <!-- small box -->

                    <div class="small-box bg-green">
                        <div class="inner">
                            <h3>
                                <?php 
                                    $getTotalTrip = $objOperationAdmin->getTotalTripCount(); 
                                    echo $getTotalTrip;
                                ?>
                            </h3>
                            <p> Own Trip </p>
                        </div>
                        <div class="icon">
                            <!--<i class="nav-icon fa fa-users"></i>-->
                            <i class="nav-icon fa fa-truck"></i>
                        </div>
                        <a href="own-trip-list.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>

                </div>

                <!-- Total Event -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-cyan">
                        <div class="inner">
                            <h3>
                                <?php 
                                    $getTotalVehicle = $objOperationAdmin->getTotalVehicleCount(); 
                                    echo $getTotalVehicle;
                                ?>
                            </h3>

                            <p>Total Vehicle </p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-pie-graph"></i>
                        </div>
                        <a href="own-vehicle-list.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                <!-- Total Event Registration -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-olive">
                        <div class="inner">
                            <h3>
                                <?php 
                                    $getTotalVendor = $objOperationAdmin->getTotalVendorCount(); 
                                    echo $getTotalVendor;
                                ?>
                            </h3>

                            <p>Total Vendor</p>
                        </div>
                        <div class="icon">
                            <!--<i class="nav-icon fa fa-user"></i>-->
                            <i class="nav-icon fa fa-users"></i>
                        </div>
                        <a href="vendor-list.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                <!-- Total Registerd User -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-teal">
                        <div class="inner">
                            <h3>
                                <?php 
                                    $getTotalDealer = $objOperationAdmin->getTotalDealerCount(); 
                                    echo $getTotalDealer;
                                ?>
                            </h3>

                            <p>Total Customer</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-person-add"></i>
                        </div>
                        <a href="dealer-list.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>
            
         
            
            <div class="row">
               <div class="col-md-3 col-sm-6 col-12" hidden>
                    <div class="info-box">
                        <span class="info-box-icon bg-warning"><i class="far ion-card"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">  Today Own Income</span>
                            <span class="info-box-number">
                                <?php 
                                 $todayCost = $objOperationAdmin->getTodayIncome();
                                echo $todayCost . " টাকা";
                                ?>
                            </span>
                        </div>
                    </div>

                </div>
                
                   <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-danger"><i class="far ion-card"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text"> Today Own Expense</span>
                            <span class="info-box-number">
                                <?php 
                                 $todayCost = $objOperationAdmin->getTodayExpense();
                                echo $todayCost . " টাকা";
                                ?>
                            </span>
                        </div>
                    </div>
                </div>
                <!--today -->
                <div class="col-md-3 col-sm-6 col-12" hidden>
                    <div class="info-box">
                        <span class="info-box-icon bg-warning"><i class="far ion-card"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text"> Today Vendor Income</span>
                            <span class="info-box-number">
                                <?php 
                                 $todayCost = $objOperationAdmin->getTodayVendorIncome();
                                echo $todayCost . " টাকা";
                                ?>
                            </span>
                        </div>
                    </div>
                </div>
                
                  <!--today vendor Expense -->
                
                 <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-danger"><i class="far ion-card"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text"> Today Vendor Expense</span>
                            <span class="info-box-number">
                                <?php 
                                 $todayCost = $objOperationAdmin->getTodayVendorExpense();
                                echo $todayCost . " টাকা";
                                ?>
                            </span>
                        </div>
                    </div>
                </div>
            
            </div>
            
            <!--mainataince cost row  -->
            
              <div class="row">

                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex">
                                <p class="d-flex flex-column">
                                    <span class="text-bold text-lg">Weekly Report</span>
                                    <span></span>
                                </p>
                                <p class="ml-auto d-flex flex-column text-right">
                                    <span class="text-success">
                                        <i class="fas fa-arrow-up"></i> 12.5%
                                    </span>
                                    <span class="text-muted">Since last week</span>
                                </p>
                            </div>
                            <!-- /.d-flex -->

                            <div class="position-relative mb-4">
                                <canvas id="visitors-chart" height="200"></canvas>
                            </div>

                            <div class="d-flex flex-row justify-content-end">
                                <span class="mr-2">
                                    <i class="fas fa-square text-cyan"></i> This Week
                                </span>

                                <span>
                                    <i class="fas fa-square text-gray"></i> Last Week
                                </span>
                            </div>
                        </div>
                    </div>
                    <!-- /.card -->
                </div>

                <!-- /.col-md-6 -->
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex">
                                <p class="d-flex flex-column">
                                    <span class="text-bold text-lg">Rent Cost </span>
                                    <span>Monthly</span>
                                </p>
                                <p class="ml-auto d-flex flex-column text-right">
                                    <span class="text-muted">Since last year</span>
                                </p>

                            </div>
                            <div class="chart">
                                <div class="chartjs-size-monitor">
                                    <div class="chartjs-size-monitor-expand">
                                        <div class=""></div>
                                    </div>
                                    <div class="chartjs-size-monitor-shrink">
                                        <div class=""></div>
                                    </div>
                                </div>
                                <canvas id="barChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%; display: block; width: 338px;" width="338" height="250" class="chartjs-render-monitor"></canvas>
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <!-- /.col-md-6 -->
            </div>
            
            
            
            <div class="row">
            <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-success"><i class="far ion-card"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">Today maintaince </span>
                            <span class="info-box-number">
                                <?php 
                                 $todayCost = $objOperationAdmin->getTodayMaintainceCost();
                                echo $todayCost . " টাকা";
                                ?>
                            </span>
                        </div>
                    </div>

                </div>
                
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-info"><i class="far ion-card"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">  Total Maintaince </span>
                            <span class="info-box-number">
                                <?php 
                               $monthCost = $objOperationAdmin->getTotamMaintaince();
                                echo $monthCost . " টাকা";
                                ?>
                            </span>
                        </div>
                    </div>

                </div>
                
                
                  <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-olive"><i class="far ion-card"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">Monthly Maintaince</span>
                            <span class="info-box-number">
                                <?php 
                               $monthCost = $objOperationAdmin->getMonthMaintainceCost();
                                echo $monthCost . " টাকা";
                                ?>
                            </span>
                        </div>
                    </div>

                </div>
                
                  <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-success"><i class="far ion-card"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">Yearly Maintaince </span>
                            <span class="info-box-number">
                                <?php 
                                $monthCost = $objOperationAdmin->getYearlyMaintainceCost();
                                $total = array_sum($monthCost); // সব মাসের খরচ যোগ করে

                                echo $total . " টাকা";
                                ?>

                            </span>
                        </div>
                    </div>

                </div>
                
                
                
                
            
             </div>
            
            
            <!--   weekly report  graph -->
            
          
        </div>
    </section>

</div>


<?php
    include('include/footer.php');
?>


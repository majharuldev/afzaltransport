<?php 
    include('include/header.php');
?>

<?php 

    $d_id= "";
    
    if(isset($_GET['dealer_id'])){
        $d_id = $_GET['dealer_id'];
    }

    //For load graph data 
    echo "<input type='hidden' id='dealer_id' value='".$d_id."'/>"; 
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"> Customer Dashboard </h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item active">Customer Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->


    <!-- Small boxes (Stat box)  Start-->
    <section class="content">
        <div class="container-fluid">

            <div class="row">
                <!-- Total Magazine Order Start-->
                <div class="col-lg-3 col-6">
                    <!-- small box -->

                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><?php
                                    $getAllReport = $objOperationAdmin->getSupplyCountInfoByDelearId($d_id, "All");
                                    $row_count = mysqli_num_rows($getAllReport);
                                    echo $row_count;
                                ?>
                            </h3>

                            <p> Total Supply </p>


                        </div>
                        <div class="icon">
                            <!--<i class="nav-icon fa fa-users"></i>-->

                            <i class="fa fa-truck"></i>
                        </div>
                        <a href="trip-list.php?dealer_id=<?php echo $d_id; ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>


                </div>

                <!-- Total Event Registration -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-cyan">
                        <div class="inner">
                            <h3><?php
                                    $getAllReport = $objOperationAdmin->getSupplyCountInfoByDelearId($d_id, "pending");
                                    $row_count = mysqli_num_rows($getAllReport);
                                    echo $row_count;
                                ?>
                            </h3>

                            <p>Supply Process</p>
                        </div>
                        <div class="icon">
                            <!--<i class="nav-icon fa fa-user"></i>-->
                            <i class="fa fa-hand-paper"></i>
                        </div>
                        <a href="trip-list.php?dealer_id=<?php echo $d_id; ?>&status=pending" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                <!-- Total Event -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-olive">
                        <div class="inner">
                            <h3><?php
                                    $getAllReport = $objOperationAdmin->getSupplyCountInfoByDelearId($d_id, "cancel");
                                    $row_count = mysqli_num_rows($getAllReport);
                                    echo $row_count;
                                ?>
                            </h3>

                            <p>Cancel </p>
                        </div>
                        <div class="icon">
                            <i class="fa fa-thumbs-down"></i>
                        </div>
                        <a href="trip-list.php?dealer_id=<?php echo $d_id; ?>&status=cancel" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                <!-- Total Registerd User -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?php
                                    $getAllReport = $objOperationAdmin->getSupplyCountInfoByDelearId($d_id, "done");
                                    $row_count = mysqli_num_rows($getAllReport);
                                    echo $row_count;
                                ?>
                            </h3>

                            <p>Supply Done</p>
                        </div>
                        <div class="icon">
                            <i class=" fa fa-ambulance"></i>
                        </div>
                        <a href="trip-list.php?dealer_id=<?php echo $d_id; ?>&status=done" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="row">

                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title text-bold ">Supply Chart</h3>
                        </div>
                        <div class="card-body">
                            <!-- /.d-flex -->

                            <div class="position-relative mb-4">
                                <canvas id="dealer-sales-chart" height="240"></canvas>
                            </div>
                        </div>
                    </div>
                    <!-- /.card -->
                </div>
                
                <div class="col-lg-6">

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title text-bold ">Total Delivery Qty</h3>
                        </div>
                        <div class="card-body">
                            <div class="chart">
                                <div class="chartjs-size-monitor">
                                    <div class="chartjs-size-monitor-expand">
                                        <div class=""></div>
                                    </div>
                                    <div class="chartjs-size-monitor-shrink">
                                        <div class=""></div>
                                    </div>
                                </div>
                                <canvas id="totalDeliveryBarChart"  height="260" class="chartjs-render-monitor"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                
                
            </div>
            

        </div>
        
    </section>

</div>

<?php
    include('include/footer.php');
?>
<?php 
    include('./include/header.php');
?>

<?php
     $getLastReport = $objOperationAdmin->getReportByStatus("LAST");
     
?>


<style>
    .customf {

        /*  font-family: 'Baloo Da 2', cursive;*/

        font-family: 'Noto Sans Bengali', sans-serif;
        font-size: 16px;


    }
</style>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header customf">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"> রিপোর্ট </h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.html">হোম</a></li>
                        <li class="breadcrumb-item active">রিপোর্ট </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->

    <!-- Small boxes (Stat box)  Start-->
    <section class="content customf">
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
                            <p> মোট ট্রিপ </p>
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

                            <p>মোট গাড়ি </p>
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
                                    $getTodyaTrip = $objOperationAdmin->getTodayTripCount(); 
                                    echo $getTodyaTrip;
                                ?>
                            </h3>

                            <p>আজকের ট্রিপ</p>
                        </div>
                        <div class="icon">
                            <!--<i class="nav-icon fa fa-user"></i>-->
                            <i class="nav-icon fa fa-users"></i>
                        </div>
                        <a href="own-trip-list.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                <!-- Total Registerd User -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-teal">
                        <div class="inner">
                            <h3>
                                 <?php 
                                    $getcustomer = $objOperationAdmin->getTotalDealerCount(); 
                                    echo $getcustomer; // ✅ Use the correct variable
                                ?>
                            </h3>

                            <p>মোট কাস্টমার</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-person-add"></i>
                        </div>
                        <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-warning"><i class="far ion-card"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text"> আজকের আয়</span>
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
                            <span class="info-box-text"> আজকের খরচ</span>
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
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-warning"><i class="far ion-card"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">মাসিক আয়</span>
                            <span class="info-box-number">
                                <?php 
                                 $monthlyIncome = $objOperationAdmin->getCurrentMonthRentTotal();
                                echo $monthlyIncome . " টাকা";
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
                            <span class="info-box-text"> মাসিক খরচ</span>
                            <span class="info-box-number">
                                <?php 
                                 $monthlyExpense = $objOperationAdmin->getCurrentMonthRunTotal();
                                echo $monthlyExpense . " টাকা";
                                ?>
                            </span>
                        </div>
                    </div>
                </div>

            </div>



            <div class="row">

                <div class="col-md-6">

                    <div class="card">
                        <div class="card-header">
                            <h3 class="text-bold text-lg">রিমাইন্ডার </h3>
                        </div>

                        <!-- /.card-header -->
                        <div class="card-body p-0">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th style="width: 10px">#</th>
                                        <th>গাড়ি নম্বর</th>
                                        <th> ডকুমেন্টসমূহ</th>
                                        <th style="width: 40px">মেয়াদউত্তীর্ণ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                $result = $objOperationAdmin->getVehicleExpiryReminder(); // Your function
                                $rows = [];
                                $i = 1;

                                    while ($row = mysqli_fetch_assoc($result)) {
                                        $vehicle = $row['vehicle_zone'].$row['vehicle_serial'].$row['vehicle_number'];
                                        foreach ([
                                            'tax_date' => 'Tax Token',
                                            'route_permit_date' => 'Route Permit',
                                            'fitnes_date' => 'Fitness Date',
                                            'reg_date' => 'Reg Date'
                                        ] as $key => $label) {
                                            if (!empty($row[$key])) {
                                                $expDate = date('Y-m-d', strtotime($row[$key]));
                                                $today = date('Y-m-d');
                                                $diff = (strtotime($expDate) - strtotime($today)) / (60 * 60 * 24);
                                                if ($diff <= 7 && $diff >= 0) {
                                    // Color badge depending on days left
                                                    if ($diff <= 2) {
                                        $badge = "danger";
                                                    } elseif ($diff <= 5) {
                                        $badge = "warning";
                                    } else {
                                        $badge = "primary";
                                    }

                                    echo "<tr>
                                            <td>{$i}.</td>
                                            <td>{$vehicle}</td>
                                            <td>{$label}</td>
                                            <td><span class='badge bg-{$badge}'>{$diff} days</span></td>
                                          </tr>";
                                    $i++;
                                            }
                                        }
                                    }
                                }

                                if ($i === 1) {
                                   echo "<tr><td colspan='4'>পরবর্তী 30 দিনের মধ্যে কোনো ডকুমেন্টের মেয়াদ শেষ হচ্ছে না।</td></tr>";

                                }
                                ?>
                                </tbody>

                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->


                    <!-- /.card -->
                </div>

                <!-- /.col-md-6 -->
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex">
                                <p class="d-flex flex-column">
                                    <span class="text-bold text-lg">ভাড়া খরচ</span>
                                    <span>মাসিক</span>
                                </p>
                                <p class="ml-auto d-flex flex-column text-right">
                                    <span class="text-muted">গত বছর থেকে</span>
                                </p>
                            </div>
                            <div class="chart">
                                <canvas id="barChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%; display: block; width: 338px;" width="338" height="250"></canvas>
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>

                <!-- /.col-md-6 -->
            </div>

            <div class="row">
                <!-- আজকের রক্ষণাবেক্ষণ খরচ -->
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-success"><i class="far ion-card"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">আজকের মেইনটেনেন্স </span>
                            <span class="info-box-number">
                                <?php 
                        $todayCost = $objOperationAdmin->getTodayMaintainceCost();
                        echo $todayCost . " টাকা";
                    ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- মোট রক্ষণাবেক্ষণ খরচ -->
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-info"><i class="far ion-card"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">মোট মেইনটেনেন্স </span>
                            <span class="info-box-number">
                                <?php 
                        $totalCost = $objOperationAdmin->getTotamMaintaince();
                        echo $totalCost . " টাকা";
                    ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- মাসিক রক্ষণাবেক্ষণ খরচ -->
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-olive"><i class="far ion-card"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">মাসিক মেইনটেনেন্স </span>
                            <span class="info-box-number">
                                <?php 
                        $monthCost = $objOperationAdmin->getMonthMaintainceCost();
                        echo $monthCost . " টাকা";
                    ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- বার্ষিক রক্ষণাবেক্ষণ খরচ -->
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-success"><i class="far ion-card"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">বার্ষিক মেইনটেনেন্স </span>
                            <span class="info-box-number">
                                <?php 
                        $yearCost = $objOperationAdmin->getYearlyMaintainceCost();
                        $total = array_sum($yearCost);
                        echo $total . " টাকা";
                    ?>
                            </span>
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
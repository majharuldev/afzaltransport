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
                    <h1 class="m-0">Busniess Report</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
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
                
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-success"><i class="far ion-card"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">Total Income</span>
                            <span class="info-box-number">
                                <?php 
                                    $getTotalCost = $objOperationAdmin->getTotalIncome(); 
                                    echo "৳ ".$getTotalCost;
                                ?>
                            </span>
                        </div>
                        
                    </div>
                    
                </div>
                
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-cyan"><i class="far ion-social-usd"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">Today Expense</span>
                            <span class="info-box-number">
                                <?php 
                                    $getTodayCost = $objOperationAdmin->getTotalExpense(); 
                                    echo "৳ ".$getTodayCost;
                                ?>
                            </span>
                        </div>
                        
                    </div>
                    
                </div>
                
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-olive"><i class="far ion-arrow-graph-up-right"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">Today Profit</span>
                            <span class="info-box-number">
                                <?php 
                                    $getThisMonthCost = $objOperationAdmin->getCurrentMonthTotalAmountReport(); 
                                    echo "৳ ".$getThisMonthCost;
                                ?>
                            </span>
                        </div>
                        
                    </div>
                    
                </div>
                
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-teal"><i class="far ion-cash"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">This Month Income</span>
                            <span class="info-box-number">
                                <?php 
                                    $getThisYearCost = $objOperationAdmin->getCurrentYearTotalAmountReport(); 
                                    echo "৳ ".$getThisYearCost;
                                ?>
                            </span>
                        </div>
                        
                    </div>
                    
                </div>
                
            </div>

            <div class="row" hidden>
                
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex">
                                <p class="d-flex flex-column">
                                    <span class="text-bold text-lg">Weekly Report</span>
                                    <span>All Dealer</span>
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
                                    <span class="text-bold text-lg">Supply Report</span>
                                    <span>Monthly</span>
                                </p>
                                <p class="ml-auto d-flex flex-column text-right">
                                    <span class="text-muted">Since last year</span>
                                </p>
                            </div>
                            <!-- /.d-flex -->

                            <div class="position-relative mb-4">
                                <canvas id="sales-chart" height="200"></canvas>
                            </div>

                            <div class="d-flex flex-row justify-content-end">
                                <span class="mr-2">
                                    <i class="fas fa-square text-cyan"></i> This year
                                </span>

                                <span>
                                    <i class="fas fa-square text-gray"></i> Last year
                                </span>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.col-md-6 -->
            </div>

           

        </div>
    </section>

</div>


<?php
    include('include/footer.php');
?>


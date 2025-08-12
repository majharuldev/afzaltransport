<?php 
    include('include/header.php');
?>

<?php
    $getDealerList = $objOperationAdmin->getDealerList();
?>
   
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Customer Report</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="./">Home</a></li>
                                <li class="breadcrumb-item active">Customer Report</li>
                            </ol>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">

                            <!-- /.card -->

                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title"> Report </h3>
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body">
                                    <table id="example1" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th style="width:75px;">Name</th>
                                                <th style="width:75px;">Mobile</th>
                                                <th style="width:20%;">Shop Name</th>
                                                <th>Location</th>
                                                <th hidden>Total Deliver</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while($dealerData=mysqli_fetch_array($getDealerList)){ ?>
                                            <tr>
                                                <td><?php echo $dealerData['id'] ?></td>
                                                <td class="dealer-name"><?php echo $dealerData['dealer_name']; ?></td>
                                                <td class="dealer-mobile"><?php echo $dealerData['dealer_mobile'] ?></td>

                                                <td><?php echo $dealerData['business_name']."<br>".$dealerData['business_type'] ?></td>
                                                <td><?php echo $dealerData['address'].", ".$dealerData['district']; ?></td>

                                                <td class="dealer-total" hidden><?php echo $dealerData['total_deliver']; ?></td>
                                                <td class="dealer-status">
                                                    <?php if($dealerData['status']=="0") { ?>
                                                    <span class="badge badge-warning">Disable</span>
                                                    <?php } else if($dealerData['status']=="1"){ ?>
                                                    <span class="badge badge-success">Active</span>
                                                    <?php }  ?>
                                                </td>



                                                <td>
                                                    <div class="btn-group">
                                                        <a href="dealer-report-graph.php?dealer_id=<?php echo $dealerData['id']; ?>"><button type="button" class="btn bg-gradient-success btn-sm">
                                                                <i class="fas ion-ios-pulse-strong"></i>
                                                            </button></a>

                                                        <a class="ml-1" href="trip-list.php?dealer_id=<?php echo $dealerData['id']; ?>"><button type="button" class="btn bg-gradient-info btn-sm" data-toggle="modal">
                                                                <i class="fas ion-ios-list-outline"></i>
                                                            </button></a>

                                                    </div>
                                                </td>
                                            </tr>
                                            <?php } ?>

                                        </tbody>
                                        
                                    </table>
                                </div>
                                <!-- /.card-body -->
                            </div>
                            
                        </div>
                    </div>
                </div>
                
                
            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->




<?php 
    include('include/footer.php');
?>
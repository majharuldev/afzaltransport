<?php 
    include('include/header.php');
?>

<?php
    $getVendorList = $objOperationAdmin->getVendorList();
?>
   
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Vendor Report</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="./">Home</a></li>
                                <li class="breadcrumb-item active">Dealer Report</li>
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
                                    <h3 class="card-title">All Vendor Report </h3>
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body">
                                    <table id="example1" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Sl</th>
                                                <th>Name</th>
                                                <th>Mobile</th>
                                                <th hidden>Email</th>
                                                <th>Rent Cate.</th>
                                                <th>Work Area</th>
                                                <th>Trip </th>
                                                <th>Pending Bill</th>
                                                <th>Approved Bill</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $rowCount= 1; while($userData=mysqli_fetch_array($getVendorList)){ ?>
                                            <tr data-id="<?php echo $userData['id']; ?>">
                                                <td><?php echo $rowCount ++; ?></td>
                                                <td class="vendor-name"><?php echo $userData['vendor_name']; ?></td>
                                                <td class="vendor-mobile"><?php echo $userData['vendor_mobile']; ?></td>
                                                <td class="vendor-email" hidden><?php echo $userData['vendor_email']; ?></td>
                                                <td class="vendor-rent-cate"><?php echo $userData['rent_cate']; ?></td>
                                                <td class="vendor-work-area"><?php echo $userData['work_area']; ?></td>
                                                <td class="vendor-trip">
                                                    <a href="vendor-trip-report.php?vendor_id=<?php echo $userData['id']; ?>">
                                                    <?php 
                                                            $getAllReport = $objOperationAdmin->getBillSingleVendorBillInfo($userData['id']);
                                                            $row_count = mysqli_num_rows($getAllReport);
                                                            echo $row_count; ?>
                                                    </a>
                                                </td>
                                                <td class="vendor-status"> 
                                                        <?php 
                                                            $due_amount = 0;
                                                            $approved_amount = 0;
                                                            $getAllAmount = $objOperationAdmin->getBillSingleVendorBillInfo($userData['id']);
                                                            while($rentData=mysqli_fetch_array($getAllAmount)){
                                                                if($rentData['bill_rec']=="pending"){
                                                                    $due_amount+=$rentData['rent_amount'];
                                                                }
                                                                else{
                                                                    $approved_amount+=$rentData['rent_amount'];
                                                                }
                                                                
                                                            }
                                                            echo $due_amount; ?>
                                                </td>
                                                <td class="text-black"><?php echo $approved_amount; ?></td>
                                                
                                                <td>
                                                    <div class="btn-group">
                                                        <a class="ml-1" href="vendor-trip-report.php?vendor_id=<?php echo $userData['id']; ?>"><button type="button" class="btn bg-gradient-info btn-sm" >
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
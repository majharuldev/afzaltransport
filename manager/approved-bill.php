<?php 
    include('include/header.php');
?>

<?php
    $getUserList = $objOperationAdmin->getApprovedBill();
?>
   
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1> Approved Bill List</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="./">Home</a></li>
                                <li class="breadcrumb-item active"> Approved  Bill List</li>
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
                                    <h3 class="card-title">Approved Bill Information </h3>
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body">
                                    <table id="example1" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th style="width:70px;">Date </th>
                                                <th>LoadPoint</th>
                                                <th>UnLoadPoint</th>
                                                <th>Vehicle No </th>
                                                <th>Vendor Name </th>
                                                <th>RentCost</th>
                                             
                                                <th>Verify</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $rowCount=1;  while($userData=mysqli_fetch_array($getUserList)){ ?>
                                            <tr>
                                             
                                               <td><?php echo $rowCount ++ ?></td>
                                                <td><?php echo $userData['date']; ?></td>
                                                <td><?php echo $userData['load_point'] ?></td>
                                                <td><?php echo $userData['unload_point'] ?></td>
                                                <td><?php echo $userData['vehicle_no'] ?></td>
                                        
                                           <td>

                                               <?php 
                                                    $user_id = $userData['vendor_id']; // Assign the vendor_id to $user_id directly
                                                    $getVendor = $objOperationAdmin->getVendorInfoById($user_id); // Call the method with the user_id

                                                    if ($getVendor) { // Check if the query result is valid
                                                        $getDealerInfo = mysqli_fetch_array($getVendor, MYSQLI_ASSOC); // Fetch associative array

                                                        if ($getDealerInfo) { // Check if data is fetched
                                                            echo $getDealerInfo['vendor_name']; // Display vendor_name
                                                        } else {
                                                            echo "Not found."; // Handle no data case
                                                        }
                                                    } else {
                                                        echo "Error retrieving vendor information."; // Handle query failure
                                                    }
                                               ?>
                                           </td>
                                                <td><?php echo $userData['rent_amount']; ?></td>
                                             
                                                <td><?php echo $userData['bill_rec']; ?></td>
                                             
                                            
                                                <td>
                                                    <div class="text-center">
                                                          
                                                            <a class="text-center" href=""><button type="button" class="btn bg-gradient-success btn-sm">
                                                               <i class="far fa-eye"></i>
                                                            </button></a>
                                                        </div>
                                                </td>
                                            </tr>
                                            <?php } ?>
                                            
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>ID</th>
                                                <th style="width:70px;">Date </th>
                                                <th>LoadPoint</th>
                                                <th>UnLoadPoint</th>
                                                <th>Vehicle No </th>
                                                <th>Vendor Name </th>
                                                <th>RentCost</th>
                                                <th>Status</th>
                                                <th>Action</th>

                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                <!-- /.card-body -->
                            </div>
                            <!-- /.card -->
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- /.row -->
                </div>
                <!-- /.container-fluid -->
            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->

<?php 
    include('include/footer.php');
?>
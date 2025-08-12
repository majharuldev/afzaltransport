<?php 
    include('include/header.php');
?>

<?php
    $getUserList = $objOperationAdmin->getBillInfo();
    if(isset($_GET['vendor_id'])){
        $getUserList = $objOperationAdmin->getBillSingleVendorBillInfo($_GET['vendor_id']);
    }
?>
   
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Vendor Trip Report</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="./">Home</a></li>
                                <li class="breadcrumb-item active">MIS List</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">

                            <!-- /.card -->

                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">All Trip Information </h3>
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
                                                <th>DealerName </th>
                                                <th>RentCost</th>
                                                <th>Status</th>
                                                <th>Verify</th>
                                                <th hidden>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while($userData=mysqli_fetch_array($getUserList)){ ?>
                                            <tr>
                                             
                                               <td><?php echo $userData['id'] ?></td>
                                                <td><?php echo $userData['date']; ?></td>
                                                <td><?php echo $userData['load_point'] ?></td>
                                                <td><?php echo $userData['unload_point'] ?></td>
                                                <td><?php echo $userData['dealer_name'] ?></td>
                                                <td><?php echo $userData['rent_amount']; ?></td>
                                             
                                                <td class="vehicle-status">
                                                    <?php if($userData['status']=="pending") { ?>
                                                    <span class="badge badge-warning">Pending</span>
                                                    <?php } else if($userData['status']=="done"){ ?>
                                                    <span class="badge badge-success">Done</span>
                                                    <?php }  ?>
                                                </td>
                                                <td><?php echo $userData['bill_rec']; ?></td>
                                             
                                            
                                                <td hidden>
                                                    <div class="text-center">
                                                          
                                                            <a class="text-center" href="bill-review.php?user_id=<?php echo $userData['id'] ?>"><button type="button" class="btn btn-success btn-sm">
                                                               <i class="far fa-save"></i>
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
                            <!-- /.card -->
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- /.row -->
                </div>
                <!-- /.container-fluid -->


                <!-- /.modal -->
                <div class="modal fade" id="modal-sm">
                    <div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            
                            <form id="modal-form" method="post" action="mis-list.php">
                                
                                
                                <div class="modal-header">
                                    <h4 class="modal-title">Daily Report Statement</h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                
                                <div class="modal-body">
                                    <input type="text" name="daily_report_id" class="form-control" id="daily_report_id" hidden>
                                    <div class="form-group">
                                        <label>Statement update</label>
                                        <select class="form-control select2" name="statement" id="statement" style="width: 100%;">
                                            <option value="Pending">Pending</option>
                                            <option value="Process">Process</option>
                                            <option value="Done">Done</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="modal-footer justify-content-between">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    <button type="submit" name="updateAdmin"  class="btn btn-primary">Save changes</button>
                                </div>
                            </form>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                    <!-- /.modal-dialog -->
                </div>
                <!-- /.modal -->
                
            </section>
            <!-- /.content -->
            </div>
        <!-- /.content-wrapper -->

<script>
    function sendStrings(id, status) {
        document.getElementById("daily_report_id").value = id;
        document.getElementById("statement").value = status;

        // Update the select2 plugin to display the correct value
        let selectElement = document.getElementById("type");
        for (let i = 0; i < selectElement.options.length; i++) {
            if (selectElement.options[i].value === status) {
                selectElement.selectedIndex = i;
                break;
            }
        }

        // If using Select2 plugin, trigger change event to update display
        $('.select2').val(status).trigger('change');
    }
</script>

<?php 
    include('include/footer.php');
?>
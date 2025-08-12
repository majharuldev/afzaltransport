<?php 
    include('include/header.php');
?>

<?php
    $getAllReport = $objOperationAdmin->getAllRentTrip();
    
             if (isset($_GET['filter'])) {
            $start_date = $_GET['start_date'];
            $end_date = $_GET['end_date'];

         $getAllReport = $objOperationAdmin->getVendorIncomeFilter($start_date, $end_date);
     }


?>


<?php
 
    $result = "";
    $msg = "";

    if(isset($_POST['updateAdmin'])){
           
          $daily_report_id =  $getAllReport['daily_report_id'];
          $statement = $_POST['statement'];

            $sendresult = $objOperationAdmin->updateDailyReport($daily_report_id);
        
        
            if ($sendresult) {
              $result = "yes";
            } 
            else {
              $result = "no";
            } 

    }

?>
<style>
    thead th {
        background-color: #11375b;
        /* Blue */
        color: white;
        text-align: center;
    }

    .btn-navy {
        background-color: #11375b;
        /* Custom Navy Color */
        color: white;
        border: none;
    }

    .btn-navy:hover {
        background-color: #003366;
        /* Darker shade for hover effect */
    }
</style>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Vendor Trip List</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="./">Home</a></li>
                        <li class="breadcrumb-item active">Trip List</li>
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
                    <div class="card">
                        <div class="card-header">

                            <form method="GET" action="">

                                <div class="row p-2 ">

                                    <div class="col-md-4 col-sm-6 d-flex align-items-center">
                                        <label for="start_date" class="mr-2 mb-0" style="white-space: nowrap;">From </label>
                                        <div class="input-group date" id="start_date_picker" data-target-input="nearest" style="flex: 1;">
                                            <input type="text" name="start_date" id="start_date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#start_date_picker" placeholder="example: 15-07-2024" required>
                                            <div class="input-group-append" data-target="#start_date_picker" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-6 d-flex align-items-center">
                                        <label for="end_date" class="mr-2 mb-0" style="white-space: nowrap;">To</label>
                                        <div class="input-group date" id="end_date_picker" data-target-input="nearest" style="flex: 1;">
                                            <input type="text" name="end_date" id="end_date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#end_date_picker" placeholder="example: 15-07-2024" required>
                                            <div class="input-group-append" data-target="#end_date_picker" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-sm-6 d-flex ">

                                        <button class="btn bg-gradient-navy" type="submit" name="filter"> Filter </button>

                                    </div>
                                </div>

                            </form>
                            <div class="d-flex justify-content-end">
                                <a href="single_requirment.php" style="margin-left: auto;">
                                    <button class="ml-auto btn bg-gradient-navy">Add<i class="nav-icon fa ion-plus" style="margin-left:5px"></i></button>
                                </a>

                            </div>

                        </div>
                        <div class="card-body">
                            <!-- Add responsive wrapper -->
                            <div class="table-responsive">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>ID</th>
                                            <th style="width:70px;">Date</th>
                                            <th>Load</th>
                                            <th>UnLoad</th>
                                            <th>Customer</th>
                                            <th>VendorName</th>
                                            <th>OrginalRent</th>
                                            <th>VendorRent</th>
                                            <th>SmsSent</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $totalRentAmount = 0;
                                        $totalVendorRent = 0;

                                while($userData = mysqli_fetch_array($getAllReport)) { 
                                    $totalRentAmount += $userData['rent_amount'];
                                    $totalVendorRent += $userData['vendor_rent'];
                                        ?>
                                        <tr>
                                            <td><?php echo $userData['id']; ?></td>
                                            <td><?php echo $userData['date']; ?></td>
                                            <td><?php echo $userData['load_point']; ?></td>
                                            <td><?php echo $userData['unload_point']; ?></td>
                                            <td><?php echo $userData['dealer_name']; ?></td>
                                            <td>
                                                <?php 
                                        $user_id = $userData['vendor_id'];
                                        $getVendor = $objOperationAdmin->getVendorInfoById($user_id);
                                        if ($getVendor) {
                                            $getDealerInfo = mysqli_fetch_array($getVendor, MYSQLI_ASSOC);
                                            echo $getDealerInfo ? $getDealerInfo['vendor_name'] : "Not found.";
                                        } else {
                                            echo "Error retrieving vendor information.";
                                        }
                                                ?>
                                            </td>
                                            <td><?php echo $userData['rent_amount']; ?></td>
                                            <td><?php echo $userData['vendor_rent']; ?></td>
                                            <td>
                                                <?php echo $userData['sms_sent'] == 1 ? 'Yes' : ''; ?>
                                                <div class="btn-group">
                                                    <a class="ml-1" href="load-sms.php?user_id=<?php echo $userData['id'] ?>">
                                                        <button type="button" class="btn btn-info btn-sm" <?php echo $userData['sms_sent'] == 1 ? 'hidden' : ''; ?>>
                                                            <i class="fas fa-sms"></i>
                                                        </button>
                                                    </a>
                                                    <button type="button" class="btn btn-default btn-sm" hidden>
                                                        <i class="fas fa-print"></i>
                                                    </button>
                                                </div>
                                            </td>
                                            <td><?php echo $userData['status']; ?></td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="update-single-req.php?user_id=<?php echo $userData['id']; ?>" class="ml-0">
                                                        <button type="button" class="btn bg-gradient-success btn-sm">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                    </a>
                                                    <button type="button" class="btn bg-gradient-danger btn-sm" onclick="confirmDelete('<?php echo $userData['id']; ?>')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>

                                    <!-- Footer Sum Part -->
                                    <tfoot class="table-grey">
                                        <tr>
                                            <th colspan="6" class="text-end">Total:</th>
                                            <th><?php echo number_format($totalRentAmount, 2); ?></th>
                                            <th><?php echo number_format($totalVendorRent, 2); ?></th>
                                            <th colspan="3"></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Include necessary scripts -->

                <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>


                <script>
                    $(document).ready(function() {
                        $('#example').DataTable(); // Initialize DataTables
                    });

                    function confirmDelete(Id) {
                        Swal.fire({
                            title: 'Are you sure?',
                            text: "You won't be able to revert this!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#d33',
                            cancelButtonColor: '#3085d6',
                            confirmButtonText: 'Yes, delete it!',
                            cancelButtonText: 'Cancel'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "admin_action.php?single_trip_status=delete&&id=" + Id;
                            }
                        });
                    }
                </script>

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
                            <button type="submit" name="updateAdmin" class="btn btn-primary">Save changes</button>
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



<script>
            $(document).ready(function() {
                $('#start_date_picker').datetimepicker({
                    format: 'DD-MM-YYYY'
                });

                $('#end_date_picker').datetimepicker({
                    format: 'DD-MM-YYYY',
                    useCurrent: false // Prevents default date
                });

                // Set end date picker to only show dates after the start date
                $('#start_date_picker').on("change.datetimepicker", function(e) {
                    $('#end_date_picker').datetimepicker('minDate', e.date);
                });

                $('#end_date_picker').on("change.datetimepicker", function(e) {
                    $('#start_date_picker').datetimepicker('maxDate', e.date);
                });
            });
     </script>



<?php 
    include('include/footer.php');
?>
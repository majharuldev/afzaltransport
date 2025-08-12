<?php 
    include('include/header.php');
?>

<?php
    $getALLIncome = [];
    $totalRentAmount = 0;

    if (isset($_GET['filter'])) {
        $start_date = $_GET['start_date'];
        $end_date = $_GET['end_date'];

        $getALLIncomeData = $objOperationAdmin->getVendorIncomeFilter($start_date, $end_date);
        $getALLIncome = $getALLIncomeData['result'];
        $totalRentAmount = $getALLIncomeData['total_rent_amount'];
    } else {
        $data = $objOperationAdmin->getExRentTrip();
        while ($row = mysqli_fetch_assoc($data)) {
            $getALLIncome[] = $row;
            $totalRentAmount += floatval($row['rent_amount']);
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
                    <h1> Vendor Income List</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="./">Home</a></li>
                        <li class="breadcrumb-item active">Income List</li>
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


                        </div>
                        <div class="card-body">
                            <!-- Add responsive wrapper -->
                            <div class="table-responsive">
                                <?php
    $rowCount = 1;
    $totalRentAmount = 0;
    $totalVendorRent = 0;
?>
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th style="width:70px;">Date</th>
                                            <th>Vehicle</th>
                                            <th>Load</th>
                                            <th>UnLoad</th>
                                            <th>Customer</th>
                                            <th>OrginalRent</th>
                                            <th>VendorRate</th>
                                            <th>Income</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($getALLIncome as $userData) {
                                            $totalRentAmount += floatval($userData['rent_amount']);
                                            $totalVendorRent += floatval($userData['vendor_rent']);
                                        ?>
                                        <tr data-id="<?php echo $userData['id']; ?>">
                                            <td><?php echo $rowCount++; ?></td>
                                            <td><?php echo $userData['date']; ?></td>
                                            <td><?php echo $userData['vehicle_no']; ?></td>
                                            <td><?php echo $userData['load_point']; ?></td>
                                            <td><?php echo $userData['unload_point']; ?></td>
                                            <td><?php echo $userData['dealer_name']; ?></td>
                                            <td><?php echo number_format($userData['rent_amount'], 2); ?></td>
                                            <td><?php echo number_format($userData['vendor_rent'], 2); ?></td>
                                            <td>
                                                <p class="text-green">
                                                    <?php echo number_format($userData['rent_amount'] - $userData['vendor_rent'], 2); ?>
                                                </p>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="update-vendor-income.php?req_id=<?php echo $userData['id']; ?>" class="ml-0">
                                                        <button type="button" class="btn bg-gradient-success btn-sm">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>

                                    <!-- ✅ Total Row -->
                                    <tfoot>
                                        <tr>
                                            <td colspan="6" class="text-right"><strong>Total:</strong></td>
                                            <td><strong><?php echo number_format($totalRentAmount, 2); ?></strong></td>
                                            <td><strong><?php echo number_format($totalVendorRent, 2); ?></strong></td>
                                            <td><strong class="text-success">
                                                    <?php echo number_format($totalRentAmount - $totalVendorRent, 2); ?>
                                                </strong></td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>

                            </div>
                        </div>
                    </div>
                    </div>

                    </div>
                    <!-- /.row -->
                    </div>

                    <!-----Dealer popup Model-Xl----->
                    <div class="modal fade" id="modal-default">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Trip Income Information</h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <th style="width: 170px">Name</th>
                                                <td id="modal-name">username</td>
                                            </tr>
                                            <tr>
                                                <th style="width: 170px">Mobile</th>
                                                <td id="modal-mobile">mobile</td>
                                            </tr>
                                            <tr>
                                                <th style="width: 170px">Emergency Contact</th>
                                                <td id="modal-emergency">Emergency</td>
                                            </tr>
                                            <tr>
                                                <th style="width: 170px">Address</th>
                                                <td id="modal-address">Address</td>
                                            </tr>
                                            <tr>
                                                <th style="width: 170px">NID</th>
                                                <td id="modal-nid">Size</td>
                                            </tr>
                                            <tr>
                                                <th style="width: 170px">Licence No.</th>
                                                <td id="modal-licence">Work Area</td>
                                            </tr>
                                            <tr>
                                                <th style="width: 170px">Licence Expire</th>
                                                <td id="modal-expire">0</td>
                                            </tr>
                                            <tr>
                                                <th style="width: 170px">Note</th>
                                                <td id="modal-note">0</td>
                                            </tr>
                                            <tr>
                                                <th style="width: 170px">Status</th>
                                                <td id="modal-status">Active</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn bg-gradient-navy" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                            <!-- /.modal-content -->
                        </div>
                        <!-- /.modal-dialog -->
                    </div>

                    </section>
                    </div>

        <!-- Include necessary scripts -->
        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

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
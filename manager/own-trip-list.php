<?php 
    include('include/header.php');
?>



<?php
    /*---get all data----*/
        $getUserList = $objOperationAdmin->getOwnAllTripReport();

       
        if (isset($_GET['filter'])) {
            $start_date = $_GET['start_date'];
            $end_date = $_GET['end_date'];

            $getUserList = $objOperationAdmin->getTripListFilter($start_date, $end_date);
            
        }
 ?>



<!--pop message -->


<?php if (isset($_SESSION['message'])): ?>
<script>
    Swal.fire({
        icon: '<?= $_SESSION['message_type'] == "success" ? "success" : "error" ?>',
        title: '<?= $_SESSION['message_type'] == "success" ? "Deleted!" : "Oops!" ?>',
        text: '<?= $_SESSION['message'] ?>',
        confirmButtonColor: '#3085d6'
    });
</script>
<?php
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
    endif;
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
                    <h1>Own Trip List</h1>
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


                    <script>
                        <?php if ($result == "yes") { ?>
                        Swal.fire({
                            text: ' Report Updated!',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = 'trip-list.php'; // Redirect to success page
                            }
                        });
                        <?php } else if (  (!$resutl) && $result == "no") { ?>
                        Swal.fire({
                            title: 'Error',
                            text: 'Something went wrong.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                        <?php } ?>
                    </script>

                    <div class="card">
                        <div class="card-header">


                            <form method="GET" action="own-trip-list.php">

                                <div class="row p-5">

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
                                <a href="create_trip.php">
                                    <button class="btn bg-gradient-navy">Add <i class="nav-icon fa ion-plus"></i></button>
                                </a>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th style="width:70px;">Date</th>
                                        <th>Driver Name</th>
                                        <th>Driver Mobile</th>
                                        <th>Vehicle No</th>
                                        <th>Load Point</th>
                                        <th>Unload Point</th>
                                        <th>Trip Time</th>
                                        <th>Trip Cost</th>
                                        <th>Other Cost</th>
                                        <th>Running Total</th>
                                        <th>Customer Name</th>
                                        <th>Rent</th>
                                        <th>Advance Pay</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php 
                                      $rowNumber = 1;
                                      $totalTripCost = 0;
                                      $totalOtherCost = 0;
                                      $totalRunningTotal = 0;
                                      $totalRent = 0;
                                      $totalAdvancePay = 0;

                                      while($tripData = mysqli_fetch_array($getUserList)) { 
                                          $tripCost = (float)$tripData['trip_cost'];
                                          $otherCost = (float)$tripData['run_other_cost'];
                                          $runTotal = (float)$tripData['run_total'];
                                          $rent = (float)$tripData['rent'];
                                          $advancePay = (float)$tripData['advance_pay'];

                                          $totalTripCost += $tripCost;
                                          $totalOtherCost += $otherCost;
                                          $totalRunningTotal += $runTotal;
                                          $totalRent += $rent;
                                          $totalAdvancePay += $advancePay;
                                      ?>
                                    <tr>
                                        <td><?php echo $rowNumber++; ?></td>
                                        <td><?php echo htmlspecialchars($tripData['date']); ?></td>
                                        <td><?php echo htmlspecialchars($tripData['driver_name']); ?></td>
                                        <td><?php echo htmlspecialchars($tripData['driver_mobile']); ?></td>
                                        <td><?php echo htmlspecialchars($tripData['vehicle_no']); ?></td>
                                        <td><?php echo htmlspecialchars($tripData['load_point']); ?></td>
                                        <td><?php echo htmlspecialchars($tripData['unload_point']); ?></td>
                                        <td><?php echo htmlspecialchars($tripData['trip_time']); ?></td>
                                        <td><?php echo number_format($tripCost, 2); ?></td>
                                        <td><?php echo number_format($otherCost, 2); ?></td>
                                        <td><?php echo number_format($runTotal, 2); ?></td>
                                        <td><?php echo htmlspecialchars($tripData['customer_name']); ?></td>
                                        <td><?php echo number_format($rent, 2); ?></td>
                                        <td><?php echo number_format($advancePay, 2); ?></td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="update-trip.php?req_id=<?php echo $tripData['id'] ?>">
                                                    <button type="button" class="btn bg-gradient-success btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                </a>
                                                <button type="button" class="btn bg-gradient-danger btn-sm ml-1" onclick="confirmDelete('<?php echo $tripData['id']; ?>')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>

                                <tfoot>
                                    <tr style="font-weight: bold; background-color: #d9edf7;">
                                        <td colspan="8" align="right">Total:</td>
                                        <td><?php echo number_format($totalTripCost, 2); ?></td>
                                        <td><?php echo number_format($totalOtherCost, 2); ?></td>
                                        <td><?php echo number_format($totalRunningTotal, 2); ?></td>
                                        <td></td> <!-- Customer Name -->
                                        <td><?php echo number_format($totalRent, 2); ?></td>
                                        <td><?php echo number_format($totalAdvancePay, 2); ?></td>
                                        <td></td> <!-- Action -->
                                    </tr>
                                </tfoot>
                            </table>

                            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                            <script>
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
                                            window.location.href = "admin_action.php?trip_status=delete&&id=" + Id;
                                        }
                                    });
                                }
                            </script>
                        </div>





                    </div>

                </div>

            </div>

        </div>

    </section>

</div>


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
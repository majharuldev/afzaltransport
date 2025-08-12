<?php 
    include('include/header.php');
?>

<?php
$totalRun = 0;
$getALLIncome = [];

    if (isset($_GET['filter'])) {
        $start_date = $_GET['start_date'];
        $end_date = $_GET['end_date'];

        $getALLIncomeData = $objOperationAdmin->getTripExpenseFilter($start_date, $end_date);
        $getALLIncome = $getALLIncomeData['result'];
        $totalRun = $getALLIncomeData['total_run'];
    }

    else {
        // যদি ফিল্টার না করা হয় তাহলে সব রিপোর্ট দেখাও
        $getALLIncome = [];
        $data = $objOperationAdmin->getOwnAllTripReport();
            while($row = mysqli_fetch_assoc($data)) {
                $getALLIncome[] = $row;
                $totalRun += floatval($row['run_total']);
            }
        }
?>


<style>
    thead th {
        background-color: #11375b;
        /* Blue */
        color: white;
        text-align: center;
        width: 120px;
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
    
    
    .customf{
            
/*         // font-family: 'Baloo Da 2', cursive;*/

           font-family: 'Noto Sans Bengali', sans-serif;
          font-size: 15px;

            
        }
    
    
    
</style>



<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper customf">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1> খরচের তালিকা </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="./">হোম</a></li>
                        <li class="breadcrumb-item active"> খরচের তালিকা </li>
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
                                <div class="row p-3">

                                    <div class="col-md-5 col-sm-6 d-flex align-items-center">
                                        <label for="start_date" class="mr-2 mb-0" style="white-space: nowrap;">শুরুর তারিখ</label>
                                        <div class="input-group date" id="start_date_picker" data-target-input="nearest" style="flex: 1;">
                                            <input type="text" name="start_date" id="start_date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#start_date_picker" placeholder="উদাহরণ: 15-07-2024" required>
                                            <div class="input-group-append" data-target="#start_date_picker" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5 col-sm-6 d-flex align-items-center">
                                        <label for="end_date" class="mr-2 mb-0" style="white-space: nowrap;">শেষ তারিখ</label>
                                        <div class="input-group date" id="end_date_picker" data-target-input="nearest" style="flex: 1;">
                                            <input type="text" name="end_date" id="end_date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#end_date_picker" placeholder="উদাহরণ: 15-07-2024" required>
                                            <div class="input-group-append" data-target="#end_date_picker" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-2 col-sm-6 d-flex align-items-center">
                                        <button class="btn bg-gradient-navy" type="submit" name="filter">বাছাই করুন</button>
                                    </div>

                                </div>
                            </form>



                            <a href="daily-expense.php" style="margin-left: auto;" hidden>
                                <button class="ml-auto btn btn-navy"><i class="nav-icon fa ion-plus" style="margin-left:5px;"></i></button>
                            </a>

                        </div>
                        <div class="card-body">
                            <!-- Add responsive wrapper -->
                            <div class="table-responsive">
                                <table id="example1" class="table table-bordered table-striped w-100">
                                    <thead class="table-dark">
                                        <tr>
                                            <th> ক্রমিক </th>
                                            <th> তারিখ </th>
                                            <th> গাড়ী </th>
                                            <th> চালকের নাম </th>
                                            <th> তেল </th>
                                            <th> অন্যান্য খরচ </th>
                                            <th> মোট খরচ </th>
                                            <th> অ্যাকশন </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                                $rowCount = 1;
                                                $totalTrip = 0;
                                                $totalOther = 0;
                                                $totalTotal = 0;

                                                foreach($getALLIncome as $userData) { 
                                                    $tripCost = (float)($userData['fuel_cost'] ?? 0);
                                                    $otherCost = (float)($userData['run_other_cost'] ?? 0);
                                                    $totalCost = (float)($userData['run_total'] ?? 0);

                                                    $totalTrip += $tripCost;
                                                    $totalOther += $otherCost;
                                                    $totalTotal += $totalCost;
                                      ?>
                                        <tr>
                                            <td><?= $rowCount++ ?></td>
                                            <td><?= $userData['date'] ?></td>
                                            <td><?= $userData['vehicle_no'] ?></td>
                                            <td><?= $userData['driver_name'] ?></td>
                                            <td><?= number_format($tripCost, 2) ?></td>
                                            <td><?= number_format($otherCost, 2) ?></td>
                                            <td><?= number_format($totalCost, 2) ?></td>
                                            <td>
                                                <a href="update-trip-expense.php?req_id=<?= $userData['id'] ?>" class="btn btn-success btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>

                                    <!-- Footer row for totals -->
                                    <tfoot class="table-secondary fw-bold">
                                        <tr>
                                            <td colspan="4" class="text-end">Total:</td>
                                            <td><?= number_format($totalTrip, 2) ?></td>
                                            <td><?= number_format($totalOther, 2) ?></td>
                                            <td><?= number_format($totalTotal, 2) ?></td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>



                        </div>
                    </div>
                </div>

                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>



        <!-----Dealer popup Model-Xl----->
        <div class="modal fade" id="modal-default">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Trip Expense Information</h4>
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
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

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
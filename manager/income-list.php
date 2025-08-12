<?php 
    include('include/header.php');
?>

<?php
$totalrent = 0;
$getALLIncome = [];

if (isset($_GET['filter'])) {
    $start_date = $_GET['start_date'];
    $end_date = $_GET['end_date'];

    $getALLIncomeData = $objOperationAdmin->getIncomeFilter($start_date, $end_date);
    $getALLIncome = $getALLIncomeData['result'];
    $totalrent = $getALLIncomeData['rent']; // ✅ এখানে ঠিক করে নিয়েছি
} else {
    $getALLIncome = [];
    $data = $objOperationAdmin->getOwnAllTripReport();
    while($row = mysqli_fetch_assoc($data)) {
        $getALLIncome[] = $row;
        $totalrent += floatval($row['rent']);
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
                    <h1>Income List</h1>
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
                            <div class="row align-items-center" style="display: flex; width: 100%;">
                                <h3 class="card-title">All Information</h3>


                                <form method="GET" action="income-list.php">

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



                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Add responsive wrapper -->
                            <div class="table-responsive">
                                <table id="example1" class="table table-bordered table-striped text-center">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>ID</th>
                                            <th>Date</th>
                                            <th>Vehicle</th>
                                            <th>Load</th>
                                            <th>UnLoad</th>
                                            <th>Customer</th>
                                            <th>RentExp</th>
                                            <th>Demurrage</th>
                                            <th>RentAmount</th>
                                            <th>Profit</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $rowCount = 1;
                                            $totalRent = 0;
                                            $totalDemurrage = 0;
                                            $totalRunExp = 0;
                                            $totalProfit = 0;

                                            foreach ($getALLIncome as $userData) {
                                                $rent = (float)($userData['rent'] ?? 0);
                                                $demurrage = (float)($userData['demurrage_charge'] ?? 0);
                                                $runExp = (float)($userData['run_total'] ?? 0);
                                                $profit = $rent + $demurrage - $runExp;

                                                $totalRent += $rent;
                                                $totalDemurrage += $demurrage;
                                                $totalRunExp += $runExp;
                                                $totalProfit += $profit;

                                                $profitClass = $profit < 0 ? 'text-danger' : 'text-success';
                                            ?>
                                      <tr data-id="<?= $userData['id']; ?>">
                                            <td><?= $rowCount++; ?></td>
                                            <td><?= $userData['date']; ?></td>
                                            <td><?= $userData['vehicle_no']; ?></td>
                                            <td><?= $userData['load_point']; ?></td>
                                            <td><?= $userData['unload_point']; ?></td>
                                            <td><?= $userData['customer_name']; ?></td>
                                           <td><?= number_format($runExp, 2); ?></td>
                                           
                                            <td><?= number_format($demurrage, 2); ?></td>
                                            <td><?= number_format($rent, 2); ?></td>
                                            <td class="<?= $profitClass; ?>"><?= number_format($profit, 2); ?></td>
                                            <td>
                                                <a href="update-trip-income.php?req_id=<?= $userData['id']; ?>" class="btn btn-success btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                    <tfoot class="table-secondary fw-bold">
                                        <tr>
                                            <td colspan="6" class="text-end">Total:</td>
                                              <td><?= number_format($totalRunExp, 2); ?></td>
                                        
                                            <td><?= number_format($totalDemurrage, 2); ?></td>
                                              <td><?= number_format($totalRent, 2); ?></td>
                                            <td><?= number_format($totalProfit, 2); ?></td>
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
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


    .customf {

        /*         // font-family: 'Baloo Da 2', cursive;*/

        font-family: 'Noto Sans Bengali', sans-serif;
        font-size: 15px;


    }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="customf">ট্রিপের তালিকা</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="./"> হোম </a></li>
                        <li class="breadcrumb-item active">ট্রিপের তালিকা</li>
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

                            <div class="d-flex justify-content-end">
                                <a href="create_trip.php">
                                    <button class="btn bg-gradient-navy"><i class="nav-icon fa ion-plus"></i></button>
                                </a>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th class="customf"> ক্রমিক </th>
                                            <th class="customf" style="width:70px;">তারিখ</th>
                                            <th class="customf">চালক/গাড়ি</th>

                                            <th class="customf">লোড/আনলোড </th>
                                            <th class="customf"> তৈরিকারী  </th>
                                            <th class="customf">ট্রিপখরচ </th>
                                            <th class="customf">ভাড়া</th>
                                            <th class="customf">লাভ</th>
                                            <th class="customf"> স্ট্যাটাস </th>
                                            <th class="customf"> অ্যাকশন </th>

                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php 
                                $rowNumber = 1;
                                $totalTripCost = 0;
                                $totalOtherCost = 0;
                                $totalRunningTotal = 0;
                                $totalRent = 0;
                                $totalProfit = 0;

                                while($tripData = mysqli_fetch_array($getUserList)) { 
                                    $tripCost = (float)$tripData['trip_cost'];
                                    $otherCost = (float)$tripData['run_other_cost'];
                                    $runTotal = (float)$tripData['run_total'];
                                    $rent = (float)$tripData['rent'];
                                    $demurrage = (float)($tripData['demurrage_charge'] ?? 0);
                                    $runExp = (float)($tripData['run_total'] ?? 0); // or use run_expense if applicable

                                    $profit = $rent + $demurrage - $runExp;

                                    $totalTripCost += $tripCost;
                                    $totalOtherCost += $otherCost;
                                    $totalRunningTotal += $runTotal;
                                    $totalRent += $rent;
                                    $totalProfit += $profit;

                                    $profitClass = $profit < 0 ? 'text-danger' : 'text-success';
                                        ?>
                                        <tr>
                                            <td><?php echo $rowNumber++; ?></td>
                                            <td><?php echo htmlspecialchars($tripData['date']); ?></td>
                                            <td>
                                                <?php 
                                           echo "চালক:". htmlspecialchars($tripData['driver_name']) . ' (' . htmlspecialchars($tripData['vehicle_no']) . ')'; 
                                                ?>
                                            </td>

                                            <td>
                                                <?php 
                                        echo htmlspecialchars($tripData['load_point']) . ' - ' . htmlspecialchars($tripData['unload_point']); 
                                            ?>
                                            </td>
                                            <td> <?php echo htmlspecialchars($tripData['created_by']); ?>     </td>
                                            <td><?php echo number_format($runTotal, 2); ?></td>
                                            <td><?php echo number_format($rent, 2); ?></td>
                                            <td class="<?= $profitClass; ?>"><?= number_format($profit, 2); ?></td>
                                            <td><?php echo htmlspecialchars($tripData['status']); ?></td>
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
                                            <td colspan="5" align="right">Total:</td>
                                            <td><?php echo number_format($totalRunningTotal, 2); ?></td>
                                            <td><?php echo number_format($totalRent, 2); ?></td>
                                            <td><?= number_format($totalProfit, 2); ?></td>
                                            <td colspan="2"></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>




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
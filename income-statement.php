<?php 
    include('include/header.php');
?>

<?php

    $getIncome = $objOperationAdmin->getMonthlyStatement(); 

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
<div class="content-wrapper customf">

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1> মাসিক হিসাব </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="./">হোম</a></li>
                        <li class="breadcrumb-item active"> হিসাব </li>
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

                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr style="background-color: #1c3c64; color: white; font-weight: bold;">
                                            <th>ক্রমিক</th>
                                            <th>মাস</th>
                                            <th>মোট আয়</th>
                                            <th>ট্রিপ খরচ</th>
                                            <th>রক্ষণাবেক্ষণ খরচ</th>
                                            <th>বেতন ও অন্যান্য</th>
                                            <th>মোট খরচ</th>
                                            <?php if ($_SESSION['type'] == "admin") { ?>
                                            <th>নিট লাভ</th>
                                            <?php } ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
        $sl = 1;
        $grandIncome = 0;
        $grandTrip = 0;
        $grandMaintain = 0;
        $grandOther = 0;

        if ($getIncome) {
            while ($row = mysqli_fetch_array($getIncome)) {
                $net = $row['total_income'] - $row['total_expense'];
                $grandIncome += $row['total_income'];
                $grandTrip += $row['trip_expense'];
                $grandMaintain += $row['maintain_expense'];
                $grandOther += $row['extra_expense'];
        ?>
                                        <tr>
                                            <td><?php echo $sl++; ?></td>
                                            <td><?php echo date("F Y", strtotime($row['month'] . "-01")); ?></td>
                                            <td style="color:green;"><?php echo number_format($row['total_income'], 2); ?></td>
                                            <td style="color:red;"><?php echo number_format($row['trip_expense'], 2); ?></td>
                                            <td style="color:red;"><?php echo number_format($row['maintain_expense'], 2); ?></td>
                                            <td style="color:red;"><?php echo number_format($row['extra_expense'], 2); ?></td>
                                            <td style="color:red;"><?php echo number_format($row['total_expense'], 2); ?></td>
                                            <?php if ($_SESSION['type'] == "admin") { ?>
                                            <td style="font-weight: bold;"><?php echo number_format($net, 2); ?></td>
                                            <?php } ?>
                                        </tr>
                                        <?php
            }
        }
        ?>
                                    </tbody>
                                    <tfoot>
                                        <tr style="background-color: #d9edf7; font-weight: bold;">
                                            <td colspan="2" align="right">Total:</td>
                                            <td style="color:green"><?php echo number_format($grandIncome, 2); ?></td>
                                            <td><?php echo number_format($grandTrip, 2); ?></td>
                                            <td><?php echo number_format($grandMaintain, 2); ?></td>
                                            <td><?php echo number_format($grandOther, 2); ?></td>
                                            <td><?php echo number_format($grandTrip + $grandMaintain + $grandOther, 2); ?></td>
                                            <?php if ($_SESSION['type'] == "admin") { ?>
                                            <td><?php echo number_format($grandIncome - ($grandTrip + $grandMaintain + $grandOther), 2); ?></td>
                                            <?php } ?>
                                        </tr>
                                    </tfoot>
                                </table>


                            </div>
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
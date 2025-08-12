<?php 
    include('include/header.php');
?>

<?php

    $getUserList = $objOperationAdmin->getBillInfo();
 

    if (isset($_GET['filter'])) {
        $start_date = $_GET['start_date'];
        $end_date = $_GET['end_date'];

                
        $getUserList = $objOperationAdmin->getRangeBillReport($start_date, $end_date);
        //echo $start_date."<br>".$end_date;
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
                    <h1>Bill List</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="./">Home</a></li>
                        <li class="breadcrumb-item active">Bill List</li>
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
                        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                            <h3 class="card-title">All Bill Information </h3>
                        </div>

                        <form method="GET" action="">

                            <div class="row p-3">


                                <div class="col-md-2 col-sm-6 d-flex align-items-center">

                                </div>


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



                                <div class="col-md-2 col-sm-6 d-flex align-items-center">

                                    <button class="btn bg-gradient-navy" type="submit" name="filter"> Filter </button>

                                </div>

                            </div>

                        </form>

                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th style="width:70px;">Date </th>
                                        <th>LoadPoint</th>
                                        <th>UnLoadPoint</th>
                                        <th>Customer </th>
                                        <th>VendorName </th>
                                        <th>RentCost</th>

                                        <th>Verify</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $rowCount=1; while($userData=mysqli_fetch_array($getUserList)){ ?>
                                    <tr>

                                        <td><?php echo $rowCount ++; ?></td>
                                        <td><?php echo $userData['date']; ?></td>
                                        <td><?php echo $userData['load_point'] ?></td>
                                        <td><?php echo $userData['unload_point'] ?></td>
                                        <td><?php echo $userData['dealer_name'] ?></td>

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

                                                <a class="text-center" href="bill-review.php?user_id=<?php echo $userData['id'] ?>"><button type="button" class="btn bg-gradient-success btn-sm">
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
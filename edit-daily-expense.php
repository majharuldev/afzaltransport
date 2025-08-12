<?php 
    include('include/header.php');


  if(isset($_GET['user_id'])){
            $_SESSION['id'] = $_GET['user_id'];
            $user_id = $_GET['user_id'];
        }
        else if(isset($_SESSION['id'])){
            $user_id = $_SESSION['id'];
        }

      $getDaily=$objOperationAdmin->getDailyExpenByID($user_id);

      $getInfo=mysqli_fetch_array($getDaily);


     $result = "";
    $msg = "";
    if(isset($_POST['saveData'])){

       
        $saveTrip=$objOperationAdmin->updateDailyExpense($_POST,$user_id);
        
        if($saveTrip){
            $result = "yes";
        }
        else{
            $result = "no";
        }

    }

?>

<style>
    .border-sty {
        border: 1px solid navy;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 10px
    }

    .border-st {
        border: 1px solid navy;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 10px
    }

    .center-label {
        display: flex;
        justify-content: center;
        align-items: center;
        color: orange;
        margin-bottom: 20px;

    }

    .row {
        display: flex;
        margin-bottom: 15px;
    }


    .swal2-popup {
        width: 330px;
        /* Adjust the width as needed */
        height: 330px;
        /* This will adjust the height based on the content */
        // max-width: 80%; /* Optional: To make it responsive */
        padding: 20px;
        /* Optional: Adjust padding if needed */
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
                    <h1>দৈনিক খরচ</h1>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php">হোম</a></li>
                        <li class="breadcrumb-item active">দৈনিক খরচ</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <div class="card card-solid">


            <div class="row">
                <!-- left column -->
                <div class="col-md-12">
                    <!-- jquery validation -->
                    <div class="card-navy">
                        <div class="card-header">
                            <h3 class="card-title">খরচের ফর্ম</h3>

                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form id="newEventForm" enctype="multipart/form-data" method="post">

                            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                            <script>
                                <?php if ($result == "yes") { ?>
                                Swal.fire({
                                    // title: 'Success',
                                    text: '  Expense Update !',
                                    icon: 'success',
                                    confirmButtonText: 'OK',
                                    customClass: {
                                        popup: 'swal2-popup'
                                    }
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.location.href = 'daily-expense-list.php'; // Change to your success page
                                    }
                                });

                                <?php } else if ($result == "no") { ?> Swal.fire({
                                    title: 'Error',
                                    text: 'Something Went wrong.',
                                    icon: 'error',
                                    confirmButtonText: 'OK',
                                    customClass: {
                                        popup: 'swal2-popup'
                                    }
                                });
                                <?php } ?>
                            </script>

                            <div class="card-body">

                                <div class="">

                                    <div class="row">
                                        <div class="col-md-6 col-sm-4">
                                            <label for="tripdatetime"> তারিখ *</label>
                                            <div class="input-group date" id="tripdatetime" data-target-input="nearest">
                                                <input type="text" name="date" id="trip_date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#trip_date" placeholder="example: 15/07/2024" value="<?php echo $getInfo['date']; ?>">
                                                <div class="input-group-append" data-target="#tripdatetime" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="form-group col-6">
                                            <label for="dealer_name">প্রাপকের নাম</label>
                                            <input id="price" type="text" value="<?php echo $getInfo['paid_to']; ?>" name="paid_to" class="form-control" required placeholder=" Paid to">

                                        </div>
                                    </div>

                                    <div class="row">


                                        <div class="col-md-6 col-sm-4">
                                            <label for="price"> পরিমাণ </label>
                                            <input id="price" value="<?php echo $getInfo['amount']; ?>" type="number" name="amount" class="form-control" required placeholder=" Pay Amount">
                                        </div>

                                        <div class="col-md-6 col-sm-4">
                                            <label for="price">মন্তব্য</label>
                                            <input id="price" type="text" value="<?php echo $getInfo['remarks']; ?>" name="remarks" class="form-control" required placeholder="Remarks">
                                        </div>

                                    </div>



                                </div>


                            </div>
                            <div class="card-footer">
                                <button type="submit" name="saveData" class="btn  bg-gradient-navy btn-lg">সেভ</button>
                            </div>
                        </form>

                    </div>

                </div>

            </div>

        </div>

    </section>

</div>


<script>
    $(document).ready(function() {
        // When the dealer_name select changes
        $('#dealer_name').change(function() {
            // Get the selected option's data-id attribute value
            var dealerId = $(this).find(':selected').data('id');
            // Set the dealer_id input value to the selected dealer's ID
            $('#dealer_id').val(dealerId);
        });
    });
</script>

<script>
    $(document).ready(function() {
        // When the client_name select changes
        $('#client_name').change(function() {
            // Get the selected option's data attributes
            var vendorId = $(this).find(':selected').data('vendor-id');
            var vehicleId = $(this).find(':selected').data('vehicle-id');

            // Set the vendor_id and vehicle_id input values
            $('#vendor_id').val(vendorId);
            $('#vehicle_id').val(vehicleId);
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var today = new Date();
        var day = String(today.getDate()).padStart(2, '0');
        var month = String(today.getMonth() + 1).padStart(2, '0'); // Months are zero-based
        var year = today.getFullYear();
        var formattedDate = day + '-' + month + '-' + year;
        document.getElementById('trip_date').value = formattedDate;
    });
</script>

<?php 
    include('include/footer.php');
?>
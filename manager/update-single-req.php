<?php
    include('include/header.php');
?>


<?php 

  if(isset($_GET['user_id'])){
        $_SESSION['id'] = $_GET['user_id'];
        $user_id = $_GET['user_id'];
    }
    else if(isset($_SESSION['id'])){
        $user_id = $_SESSION['id'];
    }
   $getall = $objOperationAdmin->getSingleTrip($user_id);
    $getDealerInfo=mysqli_fetch_array($getall);




?>



<?php

       $getUserList = $objOperationAdmin->getDealerList(); 
      $getVehicle = $objOperationAdmin->getvendorVehicle();

    
 
    $result = "";
    $msg = "";
    if(isset($_POST['saveData'])){

       
        $saveTrip=$objOperationAdmin->Update_trip($_POST,$user_id);
        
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
        color: darkorange;
        margin-bottom: 20px;

    }


    .row {
        display: flex;
        margin-bottom: 15px;
    }
    
    
    
     .swal2-popup {
        width: 330px; /* Adjust the width as needed */
        height: 330px; /* This will adjust the height based on the content */
       // max-width: 80%; /* Optional: To make it responsive */
        padding: 20px; /* Optional: Adjust padding if needed */
    }

</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Update Trip Create</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active"> Update Trip Report</li>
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
                            <h3 class="card-title">Trip Update Form</h3>


                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form id="newEventForm" enctype="multipart/form-data" method="post">

                            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                            <script>
                                <?php if ($result == "yes") { ?>
                                Swal.fire({
                                    // title: 'Success',
                                    text: 'Trip  Report Update !',
                                    icon: 'success',
                                    confirmButtonText: 'OK',
                                    customClass: {
                                        popup: 'swal2-popup'
                                    }
                                }) .then((result) => {
                                            if (result.isConfirmed) {
                                                window.location.href = 'vendor-trip-list.php'; // Change to your success page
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

                                <div class=" border-sty">

                                    <div class="row">
                                        <div class="col-md-6 col-sm-4">
                                            <label for="tripdatetime">Date *</label>
                                            <div class="input-group date" id="tripdatetime" data-target-input="nearest">
                                                <input type="text" name="date" id="trip_date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#trip_date" placeholder="example: 15/07/2024">
                                                <div class="input-group-append" data-target="#tripdatetime" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="form-group col-6">
                                            <label for="dealer_name">Customer Name</label>
                                            <select id="dealer_name" class="select11 form-control" name="dealer_name" required>
                                                <option value="<?php echo $getDealerInfo['dealer_name']; ?>" selected><?php echo $getDealerInfo['dealer_name']; ?></option>
                                                <optgroup>
                                                    <?php while($userData=mysqli_fetch_array($getUserList)){ ?>
                                                    <option value="<?php echo $userData['dealer_name'] ?>" data-id="<?php echo $userData['id']; ?>">
                                                        <?php echo $userData['dealer_name']; ?> - <?php echo $userData['district'] ?>
                                                    </option>
                                                    <?php } ?>
                                                </optgroup>
                                            </select>
                                            <input id="dealer_id" name="dealer_id" class="form-control" readonly hidden>
                                        </div>
                                    </div>

                                    <div class="row">

                                        <div class="col-md-6 col-sm-4">
                                            <label for="price"> Load point</label>
                                            <input id="price" type="text" name="load_point" class="form-control" required placeholder=" Load point" value="<?php echo $getDealerInfo['load_point']; ?>">
                                        </div>

                                        <div class="col-md-6 col-sm-4">
                                            <label for="price"> Unload point</label>
                                            <input id="price" type="text" name="unload_point" class="form-control" required placeholder="Unload point" value="<?php echo $getDealerInfo['unload_point']; ?>">
                                        </div>

                                    </div>


                                    <div class="row">

                                        <div class="col-md-4 col-sm-4">
                                            <label for="category"> Orginal  Rent</label>
                                            <input type="text" name="rent_amount" class="form-control" required placeholder="Rent Amount"  value="<?php echo $getDealerInfo['rent_amount']; ?>">

                                        </div> 
                                        
                                        <div class="col-md-4 col-sm-4">
                                            <label for="category"> Vendor  Rent </label>
                                            <input type="text" name="vendor_rent" class="form-control" required placeholder="Rent Amount"  value="<?php echo $getDealerInfo['vendor_rent']; ?>">

                                        </div>
                                        <div class="col-md-4 col-sm-4">
                                            <label for="client_name">Vehicle Number</label>
                                            <select id="client_name" class="select2 form-control" name="vehicle_no" required>
                                                <option value="<?php echo $getDealerInfo['vehicle_no']; ?>" selected> <?php echo $getDealerInfo['vehicle_no']; ?></option>
                                                <optgroup>
                                                    <?php while ($userData = mysqli_fetch_array($getVehicle)) { ?>
                                                    <option value="<?php echo $userData['vehicle_zone']; ?>-<?php echo $userData['vehicle_serial']; ?> <?php echo $userData['vehicle_number']; ?>" data-vendor-id="<?php echo $userData['vendor_id']; ?>" data-vehicle-id="<?php echo $userData['id']; ?>">
                                                        <?php echo $userData['vehicle_zone']; ?> - <?php echo $userData['vehicle_serial']; ?> <?php echo $userData['vehicle_number']; ?>
                                                    </option>
                                                    <?php } ?>
                                                </optgroup>
                                            </select>
                                            <input id="vendor_id" name="vendor_id" class="form-control" readonly hidden>
                                            <input id="vehicle_id" name="vehicle_id" class="form-control" readonly hidden>
                                        </div>

                                    </div>

                                    <div class="row">

                                        <div class="col-md-6 col-sm-4">
                                            <label for="category">Driver Name</label>
                                            <input type="text" name="driver_name" class="form-control" required placeholder="Driver Name"  value="<?php echo $getDealerInfo['driver_name']; ?>">

                                        </div>
                                        <div class="col-md-6 col-sm-4">
                                            <label for="category">Driver Mobile</label>
                                            <input type="text" name="driver_mobile" class="form-control" required placeholder="Driver Mobile" value="<?php echo $getDealerInfo['driver_mobile']; ?>">

                                        </div>

                                    </div>

                                </div>


                                  <div class="border-st">

                                    <label class="center-label"> Damarage Section!</label>
                                
                                        <div class="row">
                                            <div class="col-md-4 col-sm-4">
                                                <label for="Trip_Cost">Damarage Day</label>
                                                <input id="damarage_day" type="number" name="demurrage_time"  class="form-control" placeholder="Trip Cost" oninput="calculateDTotal()" value="<?php echo $getDealerInfo['demurrage_time']; ?>" >
                                            </div>

                                            <div class="col-md-4 col-sm-4">
                                                <label for="Other">Damarage rate</label>
                                                <input id="d_rate" type="number" name="demurrage_rate" class="form-control" placeholder="Other Cost"   value="<?php echo $getDealerInfo['demurrage_rate']; ?>" oninput="calculateDTotal()">
                                            </div>

                                            <div class="col-md-4 col-sm-4">
                                                <label for="total"> Damarage  Total </label>
                                                <input id="d_total" type="number" name="demurrage_charge" class="form-control" placeholder="Total" value="<?php echo $getDealerInfo['demurrage_charge']; ?>" readonly>
                                            </div>
                                        </div>

                                        <script>
                                        function calculateDTotal() {
                                            let day = parseFloat(document.getElementById('damarage_day').value) || 0;
                                            let drate = parseFloat(document.getElementById('d_rate').value) || 0;
                                            document.getElementById('d_total').value = day * drate;
                                        }
                                        </script>

                                </div>
                                
                                

                                <div class="border-st">

                                    <label class="center-label"> Sms And chalan Section </label>

                                    <div class="row">

                                        <div class="col-md-6 col-sm-4">

                                            <label for="revenue">Chalan No</label>
                                            <input id="revenue" type="number" name="chalan_no" class="form-control" required min="0" placeholder="Chalan No" value="<?php echo $getDealerInfo['chalan_no']; ?>">

                                        </div>

                                        <div class="col-md-6 col-sm-4">
                                            <label for="send_sms">SMS Sent Done *</label>
                                            <select id="send_sms" class="select2 form-control" name="sms_sent" required readonly>

                                                <option value="1">Yes</option>
                                                <option value="0">No</option>
                                            </select>
                                        </div>

                                    </div>

                                </div>


                            </div>
                            <div class="card-footer">
                                <button type="submit" name="saveData" class="btn  bg-gradient-navy btn-lg">Update</button>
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

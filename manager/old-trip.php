<?php
    include('include/header.php');
?>

<?php

    $getDriverList = $objOperationAdmin->getOwnVehicleDriverList(); 
    $getVehicle = $objOperationAdmin->getOwnVehicleList();

    
 
    $result = "";
    $msg = "";
    if(isset($_POST['saveData'])){

       
        $saveTrip=$objOperationAdmin->save_trip($_POST);
        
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
        border: 1px solid green;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 10px
    }

    .border-st {
        border: 1px solid blue;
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
                    <h1>Trip Create</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">Trip Report</li>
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
                    <div class="card card-success">
                        <div class="card-header">
                            <h3 class="card-title">Trip  Create Form</h3>


                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form id="newEventForm" enctype="multipart/form-data" method="post">

                            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                            <script>
                                <?php if ($result == "yes") { ?>
                                Swal.fire({
                                    // title: 'Success',
                                    text: 'Trip  Report Save !',
                                    icon: 'success',
                                    confirmButtonText: 'OK',
                                    customClass: {
                                        popup: 'swal2-popup'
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
                                    
                                      <label class="center-label"> Trip & Distatination section!</label>
                                    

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
                                            <label for="dealer_name">Driver Name</label>
                                            <select id="dealer_name" class="select11 form-control" name="dealer_name" required>
                                                <option value="" selected></option>
                                                <optgroup>
                                                    <?php while($userData=mysqli_fetch_array($getDriverList)){ ?>
                                                    <option value="<?php echo $userData['driver_name'] ?>" data-id="<?php echo $userData['driver_id']; ?>">
                                                        <?php echo $userData['driver_name']; ?>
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
                                            <input id="price" type="text" name="load_point" class="form-control" required placeholder=" Load point">
                                        </div>

                                        <div class="col-md-6 col-sm-4">
                                            <label for="price"> Unload point</label>
                                            <input id="price" type="text" name="unload_point" class="form-control" required placeholder="Unload point">
                                        </div>

                                    </div>


                                    <div class="row">

                                        <div class="col-md-6 col-sm-4">
                                            <label for="category">Fuel Cost</label>
                                            <input type="text" name="rent_amount" class="form-control" required placeholder="Rent Amount">

                                        </div>
                                        <div class="col-md-6 col-sm-4">
                                            <label for="client_name">Vehicle Number</label>
                                            <select id="client_name" class="select2 form-control" name="vehicle_no" required>
                                                <option value="" selected></option>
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
                                            <label for="category">Distance Km</label>
                                            <input type="number" name="driver_name" class="form-control" required placeholder="ex 22 km">

                                        </div>
                                        <div class="col-md-6 col-sm-4">
                                            <label for="category">Driver Commision</label>
                                            <input type="number" name="driver_mobile" class="form-control" required placeholder="Commision">

                                        </div>

                                    </div>
                                    
                                    <div class="row">
                                    
                                    <div class="col-md-6 col-sm-4">
                                            <label for="category">Others Cost</label>
                                            <input type="number" name="driver_name" class="form-control" required placeholder="ex 22 km">

                                        </div>
                                    
                                    </div>
                                    
                                    
                                    
                                
                                </div>



                                <div class="border-st">

                                    <label class="center-label"> Product section!</label>
                                    <div class="row">

                                        <div class="col-md-6 col-sm-6">
                                            <label for="labour_qty">Product Type</label>
                                            <select id="labor_qty" class="select2 form-control" name="product_type">
                                                <option value="Box">Box</option>
                                                <option value="Ton">Ton</option>
                                                <option value="Unit">Unit</option>

                                            </select>
                                        </div>

                                        <div class="col-md-6 col-sm-6">
                                            <label for="price"> Product Quantity</label>
                                            <input id="labor_rate" type="text" name="product_qty" class="form-control" placeholder="Product Quantity">
                                        </div>

                                    </div>


                                    <label class="center-label"> Sms And chalan Section </label>

                                    <div class="row">

                                        <div class="col-md-6 col-sm-4">

                                            <label for="revenue">Chalan No</label>
                                            <input id="revenue" type="number" name="chalan_no" class="form-control" required min="0" placeholder="Chalan No">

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
                                <button type="submit" name="saveData" class="btn btn-block bg-gradient-primary btn-lg">Submit</button>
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

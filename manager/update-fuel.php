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
   $getall = $objOperationAdmin->getFuelById($user_id);
    $getfuelInfo=mysqli_fetch_array($getall);

    ?>

    <?php


         $getOwnVehicleDriverList = $objOperationAdmin->getOwnVehicleDriverList();
         $getUserList = $objOperationAdmin->getDealerList();
         $getVehicle = $objOperationAdmin->getVehicleList();



         $result = "";
         $msg = "";
         if(isset($_POST['saveData'])){
       
        $saveTrip=$objOperationAdmin->updateFuel($_POST,$user_id);
        
        if($saveTrip){
            $result = "yes";
        }
        else{
            $result = "no";
        }

    }
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 hidden>Edit Fuel</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">Fuel</li>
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
                            <h3 class="card-title">Edit Fuel</h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form id="newEventForm" enctype="multipart/form-data" method="post">

                            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                            <script>
                                <?php if ($result == "yes") { ?>
                                Swal.fire({
                                    // title: 'Success',
                                    text: 'Fuel Data Updated !',
                                    icon: 'success',
                                    confirmButtonText: 'OK',
                                    customClass: {
                                        popup: 'swal2-popup'
                                    }
                                }).then((result) => {
                                            if (result.isConfirmed) {
                                                window.location.href = 'fuel-list.php'; // Change to your success page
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
                                            <label for="tripdatetime">  Fueling  Date *</label>
                                            <div class="input-group date" id="tripdatetime" data-target-input="nearest">
                                                <input type="text" name="date" id="trip_date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#trip_date" placeholder="example: 15/07/2024" value="<?php echo $getfuelInfo['date']; ?>">
                                                <div class="input-group-append" data-target="#tripdatetime" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                            </div>


                                           <div class="col-md-6 col-sm-4">
                                                <label for="dealer_name">Driver Name</label>
                                                <select id="driver_name" class="select2 form-control" name="driver_name" required>
                                                    <optgroup>
                                                        <?php while ($driverData = mysqli_fetch_array($getOwnVehicleDriverList)) { ?>
                                                        <option value="<?php echo $driverData['driver_name']; ?>" data-vehicle-id="">
                                                            <?php echo $driverData['driver_name']; ?>
                                                        </option>

                                                        <?php } ?>
                                                    </optgroup>
                                                </select>
                                            </div>


                                            </div>

                                            <div class="row">
                                        <div class="col-md-6 col-sm-4">
                                            <label for="price"> Vehicle Name</label>
                                            
                                              <select id="client_name" class="select2   form-control" name="vehicle_no" required>
                                                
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

                                        <div class="col-md-6 col-sm-4">
                                            <label for="price"> Fuel Type</label>
                                             <select id="dealer_name" class="select11 form-control" name="fuel_type" required>
                                                <option value="Routine maintaince">Gasoline</option>
                                           
                                                <option value="Diesel" >Diesel</option>
                                                <option value="CNG " >CNG</option>
                                                <option value="Octen" >Octen</option>
                                                <option value="Petrol" > Petrol</option>
                                                
                                                
                                                
                                            </select>
                                        </div>

                                    </div>


                                    <div class="row">

                                        <div class="col-md-6 col-sm-4">
                                            <label for="category">Gallons/Liters of Fuel*</label>
                                            <input type="text" name="liters_of_fuel" class="form-control" required placeholder="Gallons/Liters of Fuel" value="<?php echo $getfuelInfo['liters_of_fuel']; ?>">

                                        </div>
                                        <div class="col-md-6 col-sm-4">
                                            <label for="client_name">Cost per Gallon/Liter*</label>
                                            
                                            <input id="price" type="text" name="cost_per_liter" class="form-control" required placeholder="Cost per Gallon/Liter" value="<?php echo $getfuelInfo['cost_per_liter']; ?>">
                                        </div>

                                    </div>

                                    <div class="row">

                                        <div class="col-md-6 col-sm-4">
                                            <label for="category">Total Cost*</label>
                                            <input type="text" name="total_cost" class="form-control" required placeholder="Total Cost" value="<?php echo $getfuelInfo['total_cost']; ?>">

                                        </div>
                                        <div class="col-md-6 col-sm-4">
                                            <label for="category">Odometer Reading*</label>
                                            <input type="text" name="odometer_reading" class="form-control" required placeholder="Odometer Reading " value="<?php echo $getfuelInfo['odometer_reading']; ?>">

                                        </div>

                                    </div>

                                </div>



                                    <div class="row">

                                        <div class="col-md-12 col-sm-4">

                                            <label for="revenue">Notes</label>
                                           <textarea id="comments" name="notes" class="form-control" placeholder="Type your comments here..."><?php echo $getfuelInfo['notes']; ?></textarea><br>

                                        </div>

                                      
                                    </div>

                              

                            </div>
                            <div class="card-footer">
                                <button type="submit" name="saveData" class="btn  bg-gradient-navy btn-lg">Submit</button>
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

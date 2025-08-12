<?php
    include('include/header.php');
?>

<?php
 $getOwnVehicleDriverList = $objOperationAdmin->getOwnVehicleDriverList();
       $getUserList = $objOperationAdmin->getDealerList();
       $getVehicle = $objOperationAdmin->getVehicleList();
       $getAllReport = $objOperationAdmin->getParts();
 
    $result = "";
    $msg = "";
    if(isset($_POST['saveData'])){

       
        $saveTrip=$objOperationAdmin->saveMainTaince($_POST);
        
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

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">Maintenance</li>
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
                            <h3 class="card-title">Create New Maintenance </h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form id="newEventForm" enctype="multipart/form-data" method="post">

                            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                            <script>
                                <?php if ($result == "yes") { ?>
                                Swal.fire({
                                    // title: 'Success',
                                    text: 'Maintaince Data Save !',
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

                                <div class="">

                                    <div class="row">
                                        <div class="col-md-6 col-sm-4">
                                            <label for="tripdatetime"> Maintenance Date *</label>
                                            <div class="input-group date" id="tripdatetime" data-target-input="nearest">
                                                <input type="text" name="date" id="trip_date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#trip_date" placeholder="example: 15/07/2024">
                                                <div class="input-group-append" data-target="#tripdatetime" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="form-group col-6">
                                            <label for="dealer_name">Service Type</label>
                                            <select id="dealer_name" class="select11 form-control" name="service_type" required>
                                                <option value="maintaince" selected>maintaince</option>
                                                <option value="General">General</option>


                                            </select>
                                            <input id="dealer_id" name="dealer_id" class="form-control" readonly hidden>
                                        </div>
                                    </div>

                                    <div class="row">


                                        <div class="col-md-6 col-sm-4">
                                            <label for="price">Spare& Parts</label>


                                            <select id="driver_name" class="select11 form-control" name="service_name" required>
                                                <optgroup>
                                                    <?php while ($ItemData = mysqli_fetch_array($getAllReport)) { ?>
                                                    <option value="<?php echo $ItemData['item_name']; ?>" data-vehicle-id="">
                                                        <?php echo $ItemData['item_name']; ?>
                                                    </option>

                                                    <?php } ?>
                                                </optgroup>
                                            </select>
                                        </div>

                                        <div class="col-md-6 col-sm-4">
                                            <label for="price"> Maintenance Type</label>
                                            <select id="dealer_name" class="select11 form-control" name="maintaince_type" required>
                                                <option value="Routine maintaince">Routine maintaince</option>
                                                <option value=" Preventive  maintaince"> Preventive maintaince</option>
                                                <option value="Sheduled maintaince "> Sheduled maintaince</option>
                                                <option value=" Seasonal maintaince"> Seasonal maintaince</option>
                                                <option value=" Safety  maintaince"> Safety maintaince</option>



                                            </select>
                                        </div>

                                    </div>


                                    <div class="row">

                                        <div class="col-md-6 col-sm-4">
                                            <label for="category">Cost</label>
                                            <input type="text" name="cost" class="form-control" required placeholder="cost">

                                        </div>
                                        <div class="col-md-6 col-sm-4">
                                            <label for="client_name">Vehicle Number</label>
                                            <select id="client_name" class="select11  form-control" name="vehicle_no" required>

                                                <optgroup label="Available Vehicles">
                                                <?php while ($userData = mysqli_fetch_array($getVehicle)) { ?>
                                                    <option 
                                                        value="<?php echo $userData['vehicle_zone'] . '-' . $userData['vehicle_serial'] . ' ' . $userData['vehicle_number']; ?>" 
                                                        data-vendor-id="<?php echo $userData['vendor_id']; ?>" 
                                                        data-vehicle-id="<?php echo $userData['id']; ?>">
                                                        <?php echo $userData['vehicle_zone'] . ' - ' . $userData['vehicle_serial'] . ' ' . $userData['vehicle_number']; ?>
                                                    </option>
                                                <?php } ?>
                                            </optgroup>

                                            </select>
                                         
                                           
                                        </div>

                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 col-sm-4">
                                            <label for="category">Charge By</label>
                                            <input type="text" name="charge" class="form-control" required placeholder="Charge By ">
                                        </div>
                                        
                                        <div class="col-md-6 col-sm-4">
                                            <label for="category">Total Cost</label>
                                            <input type="text" name="total_cost" class="form-control" required placeholder="Total Cost">
                                        </div>
                                    </div>
                                </div>
                                
                
                                <div>
                                    <div class="row">
                                        <div class="col-md-6 col-sm-6">
                                            <label for="labour_qty">Priority</label>
                                            <select id="labor_qty" class="select2 form-control" name="priority">
                                                <option value="Low">Low</option>
                                                <option value="High">High</option>
                                                <option value="Medium">Medium</option>

                                            </select>
                                        </div>

                                        <div class="col-md-6 col-sm-6">
                                            <label for="price">Service For</label>

                                            <select id="driver_name" class="select2 form-control" name="service_for" required>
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
                                        <div class="col-md-12 col-sm-4">
                                            <label for="revenue">Notes</label>
                                            <textarea id="comments" name="notes" class="form-control" placeholder="Type your comments here..."></textarea><br>
                                        </div>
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

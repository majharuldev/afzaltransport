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
                        <li class="breadcrumb-item active">Vehicle Requisition</li>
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
                            <h3 class="card-title">Add Requisition </h3>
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


                                <div class="container">
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>Requisition for *</label>
                                            <input type="text" name="requisition_for" class="form-control" required />
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Vehicle type *</label>
                                            <input type="text" name="vehicle_type" class="form-control" required />
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>Where from *</label>
                                            <input type="text" name="where_from" class="form-control" required />
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Where to *</label>
                                            <input type="text" name="where_to" class="form-control" required />
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>Pick up</label>
                                            <input type="text" name="pick_up" class="form-control" />
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Requisition date</label>
                                            <input type="date" name="requisition_date" class="form-control" />
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>Time from</label>
                                            <input type="time" name="time_from" class="form-control" />
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Time to</label>
                                            <input type="time" name="time_to" class="form-control" />
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>Tolerance duration *</label>
                                            <input type="text" name="tolerance_duration" class="form-control" required />
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Number of passengers</label>
                                            <input type="number" name="number_of_passenger" class="form-control" min="1" />
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>Driven by *</label>
                                            <input type="text" name="driven_by" class="form-control" required />
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Purpose *</label>
                                            <input type="text" name="purpose" class="form-control" required />
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Details *</label>
                                        <textarea name="details" class="form-control" required></textarea>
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

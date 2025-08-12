<?php
    include('include/header.php');
?>

<?php
    $result = "";

    if(isset($_GET['req_id'])){
        $_SESSION['req_id'] = $_GET['req_id'];
        $req_id = $_GET['req_id'];
    }
    else if(isset($_SESSION['req_id'])){
        $req_id = $_SESSION['req_id'];
    }
    $getTripInfo = $objOperationAdmin->getOwnTripById($req_id);
    $getTripData =mysqli_fetch_array($getTripInfo);


     $getDriverList = $objOperationAdmin->getOwnVehicleDriverList(); 
    $getVehicle = $objOperationAdmin->getOwnVehiclDriverByName();

    

    if(isset($_POST['saveData'])){

       
        $saveTrip=$objOperationAdmin->update_OwnTrip($_POST,$req_id);
        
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
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
    <div class="col-sm-6 customf">
        <h1>ট্রিপ আপডেট করুন</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="index.php">হোম</a></li>
            <li class="breadcrumb-item active">ট্রিপ</li>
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
                    <div class="card card-navy">
                        <div class="card-header">
                            <h3 class="card-title customf">ট্রিপ আপডেট ফরম</h3>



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
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.location.href = 'own-trip-list.php'; // Change to your success page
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

                            <div class="card-body customf">

                                <!-- ট্রিপ ও গন্তব্য সেকশন -->
                                <div class="border-sty">
                                    <label class="center-label">ট্রিপ ও গন্তব্য সেকশন</label>

                                    <div class="row">
                                        <div class="col-md-6 col-sm-4">
                                            <label for="tripdatetime">তারিখ *</label>
                                            <div class="input-group date" id="tripdatetime" data-target-input="nearest">
                                                <input type="text" name="date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#tripdatetime" value="<?php echo $getTripData['date']; ?>">
                                                <div class="input-group-append" data-target="#tripdatetime" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group col-6">
                                            <label for="trip_time">ট্রিপের সময়</label>
                                            <input class="form-control" type="text" name="trip_time" value="<?php echo $getTripData['trip_time']; ?>" placeholder="ট্রিপ সময়">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 col-sm-4">
                                            <label for="load_point">লোড পয়েন্ট</label>
                                            <input type="text" name="load_point" class="form-control" required placeholder="লোড পয়েন্ট" value="<?php echo $getTripData['load_point']; ?>">
                                        </div>

                                        <div class="col-md-6 col-sm-4">
                                            <label for="unload_point">আনলোড পয়েন্ট</label>
                                            <input type="text" name="unload_point" class="form-control" required placeholder="আনলোড পয়েন্ট" value="<?php echo $getTripData['unload_point']; ?>">
                                        </div>
                                    </div>
                                </div>

                                <!-- গাড়ি ও ড্রাইভার তথ্য -->
                                <div class="border-sty">
                                    <label class="center-label">গাড়ি ও ড্রাইভারের তথ্য</label>

                                    <div class="row">
                                        <div class="col-md-4 col-sm-4">
                                            <label for="vehicle_no">গাড়ি নম্বর</label>
                                            <select id="vehicle_no" class="select12 form-control" name="vehicle_no" required>
                                                <option value="<?php echo $getTripData['vehicle_no']; ?>">
                                                    <?php echo $getTripData['vehicle_no']; ?>
                                                </option>
                                                <?php while ($vehicle = mysqli_fetch_array($getVehicle)) { ?>
                                                <option value="<?php echo $vehicle['vehicle_zone'] . '-' . $vehicle['vehicle_serial'] . ' ' . $vehicle['vehicle_number']; ?>" data-driver-name="<?php echo $vehicle['driver_name']; ?>" data-driver-mobile="<?php echo $vehicle['driver_mobile']; ?>">
                                                    <?php echo $vehicle['vehicle_zone'] . ' - ' . $vehicle['vehicle_serial'] . ' ' . $vehicle['vehicle_number']; ?>
                                                </option>
                                                <?php } ?>
                                            </select>
                                        </div>

                                        <div class="col-md-4 col-sm-4">
                                            <label for="driver_name">ড্রাইভারের নাম</label>
                                            <input id="driver_name" type="text" name="driver_name" class="form-control" placeholder="ড্রাইভারের নাম" value="<?php echo $getTripData['driver_name']; ?>">
                                        </div>

                                        <div class="col-md-4 col-sm-4">
                                            <label for="driver_mobile">ড্রাইভারের মোবাইল</label>
                                            <input id="driver_mobile" type="text" name="driver_mobile" class="form-control" placeholder="মোবাইল নম্বর" value="<?php echo $getTripData['driver_mobile']; ?>">
                                        </div>
                                    </div>

                                    <script>
                                        $('#vehicle_no').on('change', function() {
                                            var driverName = $(this).find('option:selected').data('driver-name');
                                            var driverMobile = $(this).find('option:selected').data('driver-mobile');
                                            $('#driver_name').val(driverName || '');
                                            $('#driver_mobile').val(driverMobile || '');
                                        });
                                    </script>
                                </div>

                                <!-- চলমান খরচ -->
                                <div class="border-st">
                                    <label class="center-label">চলমান খরচ</label>

                                    <div class="row">
                                        <div class="col-md-4 col-sm-4">
                                            <label for="fuel_cost">জ্বালানি খরচ</label>
                                            <input id="fuel_cost" type="number" name="fuel_cost" class="form-control" value="<?php echo $getTripData['fuel_cost']; ?>" oninput="calculateTotal()">
                                        </div>
                                        <div class="col-md-4 col-sm-4">
                                            <label for="toll">টোল</label>
                                            <input id="toll" type="number" name="toll" class="form-control" value="<?php echo $getTripData['toll']; ?>" oninput="calculateTotal()">
                                        </div>
                                        <div class="col-md-4 col-sm-4">
                                            <label for="police">পুলিশ খরচ</label>
                                            <input id="police" type="number" name="police" class="form-control" value="<?php echo $getTripData['police']; ?>" oninput="calculateTotal()">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4 col-sm-4">
                                            <label for="trip_com">কমিশন</label>
                                            <input id="trip_com" type="number" name="trip_com" class="form-control" value="<?php echo $getTripData['trip_com']; ?>" oninput="calculateTotal()">
                                        </div>
                                        <div class="col-md-4 col-sm-4">
                                            <label for="labour">শ্রমিক খরচ</label>
                                            <input id="labour" type="number" name="labour" class="form-control" value="<?php echo $getTripData['labour']; ?>" oninput="calculateTotal()">
                                        </div> 
                                        
                                        <div class="col-md-4 col-sm-4">
                                            <label for="labour">খোরাকী  </label>
                                            <input id="fooding" type="number" name="fooding" class="form-control" value="<?php echo $getTripData['fooding']; ?>" oninput="calculateTotal()">
                                        </div>
                                       
                                    </div>
                                    
                                    <div class="row">
                                    
                                     <div class="col-md-4 col-sm-4">
                                            <label for="run_other_cost">অন্যান্য</label>
                                            <input id="run_other_cost" type="number" name="run_other_cost" class="form-control" value="<?php echo $getTripData['run_other_cost']; ?>" oninput="calculateTotal()">
                                        </div>
                                        <div class="col-md-4 col-sm-4">
                                            <label for="total">মোট</label>
                                            <input id="total" type="number" name="run_total" class="form-control" readonly value="<?php echo $getTripData['run_total']; ?>">
                                        </div>
                                    
                                    
                                    
                                    </div>
                                    
                                    
                                    

                                    <script>
                                        function calculateTotal() {
                                            const ids = ['fuel_cost', 'toll', 'police', 'trip_com', 'labour', 'fooding', 'run_other_cost'];
                                            let total = 0;
                                            ids.forEach(id => {
                                                total += parseFloat(document.getElementById(id).value) || 0;
                                            });
                                            document.getElementById('total').value = total;
                                        }
                                    </script>
                                </div>

                                <!-- ড্যামারেজ -->
                                <div class="border-st">
                                    <label class="center-label">ড্যামারেজ সেকশন</label>

                                    <div class="row">
                                        <div class="col-md-4 col-sm-4">
                                            <label for="damarage_day">ড্যামারেজ দিন</label>
                                            <input id="damarage_day" type="number" name="demurrage_time" class="form-control" value="<?php echo $getTripData['demurrage_time']; ?>" oninput="calculateDTotal()">
                                        </div>
                                        <div class="col-md-4 col-sm-4">
                                            <label for="d_rate">ড্যামারেজ রেট</label>
                                            <input id="d_rate" type="number" name="demurrage_rate" class="form-control" value="<?php echo $getTripData['demurrage_rate']; ?>" oninput="calculateDTotal()">
                                        </div>
                                        <div class="col-md-4 col-sm-4">
                                            <label for="d_total">ড্যামারেজ মোট</label>
                                            <input id="d_total" type="number" name="demurrage_charge" class="form-control" readonly value="<?php echo $getTripData['demurrage_charge']; ?>">
                                        </div>
                                    </div>

                                    <script>
                                        function calculateDTotal() {
                                            let day = parseFloat(document.getElementById('damarage_day').value) || 0;
                                            let rate = parseFloat(document.getElementById('d_rate').value) || 0;
                                            document.getElementById('d_total').value = day * rate;
                                        }
                                    </script>
                                </div>

                                <!-- কাস্টমার ও পেমেন্ট -->
                                <div class="border-st">
                                    <label class="center-label">কাস্টমার ও পেমেন্ট</label>

                                    <div class="row">
                                        <div class="col-md-3 col-sm-4">
                                            <label for="customer_name">কাস্টমারের নাম</label>
                                            <input type="text" name="customer_name" class="form-control" value="<?php echo $getTripData['customer_name']; ?>" placeholder="কাস্টমারের নাম">
                                        </div>

                                        <div class="col-md-3 col-sm-4">
                                            <label for="rent">ভাড়া</label>
                                            <input type="text" name="rent" class="form-control" value="<?php echo $getTripData['rent']; ?>" required placeholder="ভাড়ার পরিমাণ">
                                        </div>

                                        <div class="col-md-3 col-sm-4">
                                            <label for="advance_pay">অগ্রিম</label>
                                            <input type="text" name="advance_pay" class="form-control" value="<?php echo $getTripData['advance_pay']; ?>" placeholder="অগ্রিম পরিমাণ">
                                        </div>

                                        <div class="col-md-3 col-sm-4">
                                            <label for="vehicle_status">স্ট্যাটাস *</label>
                                            <select name="status" class="form-control" required>
                                                <option value="<?php echo $getTripData['status']; ?>"><?php echo $getTripData['status']; ?></option>
                                                <option value="Paid">Paid</option>
                                                <option value="Unpaid">Unpaid</option>
                                            </select>
                                        </div>
                                        
                                         <input type="hidden" name="created_by" value="<?php echo $_SESSION['full_name']; ?>" />
                                    </div>
                                </div>
                            </div>



                            <div class="card-footer">
                                <button type="submit" name="saveData" class="btn  bg-gradient-navy btn-lg customf">সেভ</button>
                            </div>
                        </form>

                    </div>

                </div>

            </div>

        </div>

    </section>

</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#dealer_name').change(function() {
            var driverMobile = $(this).find(':selected').data('mobile');
            $('#driver_mobile').val(driverMobile);
        });
    });
</script>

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
<?php
    include('include/header.php');
?>

<?php

    $getDriverList = $objOperationAdmin->getOwnVehicleDriverList(); 
    $getVehicle = $objOperationAdmin->getOwnVehiclDriverByName();

    
 
    $result = "";
    $msg = "";
    if(isset($_POST['saveData'])){

       
        $saveTrip=$objOperationAdmin->save_OwnTrip($_POST);
        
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
        width: 330px;
        /* Adjust the width as needed */
        height: 330px;
        /* This will adjust the height based on the content */
        // max-width: 80%; /* Optional: To make it responsive */
        padding: 20px;
        /* Optional: Adjust padding if needed */
    }
    
    .customf{
            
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
                    <h1>ট্রিপ তৈরি </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right customf">
                        <li class="breadcrumb-item"><a href="index.php">হোম</a></li>
                        <li class="breadcrumb-item active">ট্রিপ তৈরি </li>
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
                <div class="col-md-12">
                    <div class="card card-navy">
                        <div class="card-header">
                            <h3 class="card-title customf">ট্রিপ তৈরি ফর্ম</h3>
                        </div>

                        <form id="newEventForm" enctype="multipart/form-data" method="post">
                            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                            <script>
                                <?php if ($result == "yes") { ?>
                                Swal.fire({
                                    text: 'ট্রিপ রিপোর্ট সংরক্ষণ হয়েছে!',
                                    icon: 'success',
                                    confirmButtonText: 'ঠিক আছে'
                                });
                                <?php } else if ($result == "no") { ?>
                                Swal.fire({
                                    title: 'ত্রুটি',
                                    text: 'কিছু ভুল হয়েছে।',
                                    icon: 'error',
                                    confirmButtonText: 'ঠিক আছে'
                                });
                                <?php } ?>
                            </script>

                            <div class="card-body customf">

                                <!-- ট্রিপ ও গন্তব্য -->
                                <div class="border-sty">
                                    <label class="center-label">ট্রিপ ও গন্তব্য</label>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="tripdatetime">তারিখ *</label>
                                            <div class="input-group date" id="tripdatetime" data-target-input="nearest">
                                                <input type="text" name="date" id="trip_date" class="form-control datetimepicker-input" placeholder="উদাহরণ: 15/07/2024">
                                                <div class="input-group-append" data-target="#tripdatetime">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-6">
                                            <label for="dealer_name">ট্রিপ সময়</label>
                                            <input class="form-control" type="text" name="trip_time" placeholder="ট্রিপ সময়" />
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="price">লোড পয়েন্ট</label>
                                            <input id="price" type="text" name="load_point" class="form-control" required placeholder="লোড পয়েন্ট">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="price">আনলোড পয়েন্ট</label>
                                            <input id="price" type="text" name="unload_point" class="form-control" required placeholder="আনলোড পয়েন্ট">
                                        </div>
                                    </div>
                                </div>

                                <!-- গাড়ি ও ড্রাইভারের তথ্য -->
                                <div class="border-sty">
                                    <label class="center-label">গাড়ি ও ড্রাইভারের তথ্য</label>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="client_name">গাড়ির নম্বর</label>
                                            <select id="client_name" class="select12 form-control" name="vehicle_no" required>
                                                <option value=""></option>
                                                <?php while ($vehicle = mysqli_fetch_array($getVehicle)) { ?>
                                                <option value="<?php echo $vehicle['vehicle_zone'] . '-' . $vehicle['vehicle_serial'] . ' ' . $vehicle['vehicle_number']; ?>" data-driver-name="<?php echo $vehicle['driver_name']; ?>" data-driver-mobile="<?php echo $vehicle['driver_mobile']; ?>">
                                                    <?php echo $vehicle['vehicle_zone'] . ' - ' . $vehicle['vehicle_serial'] . ' ' . $vehicle['vehicle_number']; ?>
                                                </option>
                                                <?php } ?>
                                            </select>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="driver_name">ড্রাইভারের নাম</label>
                                            <input id="driver_name" type="text" name="driver_name" class="form-control" readonly>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="driver_mobile">ড্রাইভারের মোবাইল</label>
                                            <input id="driver_mobile" type="text" name="driver_mobile" class="form-control" readonly>
                                        </div>
                                    </div>

                                    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                                    <script>
                                        $('#client_name').on('change', function() {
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
                                        <div class="col-md-4">
                                            <label for="fuel_cost">জ্বালানি খরচ</label>
                                            <input id="fuel_cost" type="number" name="fuel_cost" class="form-control" placeholder="জ্বালানি খরচ" oninput="calculateTotal()">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="toll">টোল</label>
                                            <input id="toll" type="number" name="toll" class="form-control" placeholder="টোল" oninput="calculateTotal()">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="police">পুলিশ খরচ</label>
                                            <input id="police" type="number" name="police" class="form-control" placeholder="পুলিশ খরচ" oninput="calculateTotal()">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="trip_com">কমিশন</label>
                                            <input id="trip_com" type="number" name="trip_com" class="form-control" placeholder="কমিশন" oninput="calculateTotal()">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="labour">শ্রমিক</label>
                                            <input id="labour" type="number" name="labour" class="form-control" placeholder="শ্রমিক খরচ" oninput="calculateTotal()">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="labour"> খোরাকী </label>
                                            <input id="food" type="number" name="fooding" class="form-control" placeholder="খোরাকী" oninput="calculateTotal()">
                                        </div>
                                     
                                    </div>
                                    
                                    
                                     <div class="row">
                                    
                                    
                                       <div class="col-md-4">
                                            <label for="run_other_cost">অন্যান্য</label>
                                            <input id="run_other_cost" type="number" name="run_other_cost" class="form-control" placeholder="অন্যান্য খরচ" oninput="calculateTotal()">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="total">মোট</label>
                                            <input id="total" type="number" name="run_total" class="form-control" readonly>
                                        </div>
                                    
                                    
                                    
                                    </div>

                                    <script>
                                        function calculateTotal() {
                                            const ids = ['fuel_cost', 'toll', 'police', 'trip_com', 'labour', 'food', 'run_other_cost'];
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
                                    <label class="center-label">ড্যামারেজ</label>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="damarage_day">ড্যামারেজ দিন</label>
                                            <input id="damarage_day" type="number" name="demurrage_time" class="form-control" oninput="calculateDTotal()">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="d_rate">ড্যামারেজ রেট</label>
                                            <input id="d_rate" type="number" name="demurrage_rate" class="form-control" oninput="calculateDTotal()">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="d_total">মোট ড্যামারেজ</label>
                                            <input id="d_total" type="number" name="demurrage_charge" class="form-control" readonly>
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

                                <!-- গ্রাহক ও পেমেন্ট -->
                                <div class="border-st">
                                    <label class="center-label">গ্রাহক ও পেমেন্ট</label>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="category">গ্রাহকের নাম</label>
                                            <input type="text" name="customer_name" class="form-control" placeholder="গ্রাহকের নাম">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="category">গ্রাহকের মোবাইল</label>
                                            <input type="text" name="customer_mobile" class="form-control" placeholder="গ্রাহকের মোবাইল">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="category">ঠিকানা</label>
                                            <input type="text" name="customer_address" class="form-control" placeholder="ঠিকানা">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="category">ভাড়া</label>
                                            <input type="text" name="rent" class="form-control" placeholder="ভাড়া" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="category">অ্যাডভান্স পেমেন্ট</label>
                                            <input type="text" name="advance_pay" class="form-control" placeholder="অ্যাডভান্স পেমেন্ট">
                                        </div>
                                          <input type="hidden" name="created_by" value="<?php echo $_SESSION['full_name']; ?>" />
                                    </div>
                                </div>

                            </div>

                            <div class="card-footer">
                                <button type="submit" name="saveData" class="btn bg-gradient-navy btn-lg customf"> সেভ </button>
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
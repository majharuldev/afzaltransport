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
                        <li class="breadcrumb-item"><a href="index.php">হোম</a></li>
                        <li class="breadcrumb-item active">রক্ষণাবেক্ষণ</li>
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
                <!-- বাম কলাম -->
                <div class="col-md-12">
                    <!-- জেকুয়েরি ভ্যালিডেশন -->
                    <div class="card-navy">
                        <div class="card-header">
                            <h3 class="card-title">নতুন রক্ষণাবেক্ষণ তৈরি করুন</h3>
                        </div>
                        <!-- ফর্ম শুরু -->
                        <form id="newEventForm" enctype="multipart/form-data" method="post">

                            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                            <script>
                                <?php if ($result == "yes") { ?>
                                Swal.fire({
                                    text: 'রক্ষণাবেক্ষণ তথ্য সংরক্ষিত হয়েছে!',
                                    icon: 'success',
                                    confirmButtonText: 'ঠিক আছে',
                                    customClass: {
                                        popup: 'swal2-popup'
                                    }
                                });
                                <?php } else if ($result == "no") { ?>
                                Swal.fire({
                                    title: 'ত্রুটি',
                                    text: 'কিছু একটা ভুল হয়েছে।',
                                    icon: 'error',
                                    confirmButtonText: 'ঠিক আছে',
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
                                            <label for="tripdatetime">রক্ষণাবেক্ষণের তারিখ *</label>
                                            <div class="input-group date" id="tripdatetime" data-target-input="nearest">
                                                <input type="text" name="date" id="trip_date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#trip_date" placeholder="উদাহরণ: ১৫/০৭/২০২৪">
                                                <div class="input-group-append" data-target="#tripdatetime" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group col-6">
                                            <label for="dealer_name">সার্ভিসের ধরন</label>
                                            <select id="dealer_name" class="select11 form-control" name="service_type" required>
                                                <option value="maintaince" selected>রক্ষণাবেক্ষণ</option>
                                                <option value="General">সাধারণ</option>
                                            </select>
                                            <input id="dealer_id" name="dealer_id" class="form-control" readonly hidden>
                                        </div>
                                    </div>

                                    <div class="row">

                                        <div class="col-md-6 col-sm-4">
                                            <label for="price">স্পেয়ার পার্টস</label>
                                            <select class="select2" name="service_name[]" multiple="multiple" data-placeholder="Select Spare Parts" style="width: 100%;">
                                                <optgroup>
                                                    <?php while ($ItemData = mysqli_fetch_array($getAllReport)) { ?>
                                                    <option value="<?php echo $ItemData['item_name']; ?>">
                                                        <?php echo $ItemData['item_name']; ?>
                                                    </option>
                                                    <?php } ?>
                                                </optgroup>
                                            </select>
                                        </div>


                                        <div class="col-md-6 col-sm-4">
                                            <label for="price">রক্ষণাবেক্ষণের প্রকার</label>
                                            <select id="dealer_name" class="select11 form-control" name="maintaince_type" required>
                                                <option value="Routine maintaince">রুটিন রক্ষণাবেক্ষণ</option>
                                                <option value="Preventive maintaince">প্রতিরোধমূলক রক্ষণাবেক্ষণ</option>
                                                <option value="Sheduled maintaince">নির্ধারিত রক্ষণাবেক্ষণ</option>
                                                <option value="Seasonal maintaince">ঋতুভিত্তিক রক্ষণাবেক্ষণ</option>
                                                <option value="Safety maintaince">নিরাপত্তা রক্ষণাবেক্ষণ</option>
                                            </select>
                                        </div>

                                    </div>

                                    <div class="row">

                                        <div class="col-md-6 col-sm-4">
                                            <label for="category"> পা্টসের দাম </label>
                                            <input id="cost" type="text" name="cost" class="form-control" required placeholder="ব্যয়ের পরিমাণ লিখুন">
                                        </div>

                                        <div class="col-md-6 col-sm-4">
                                            <label for="client_name">যানবাহনের নম্বর</label>
                                            <select id="client_name" class="select11 form-control" name="vehicle_no" required>
                                                <optgroup label="উপলব্ধ যানবাহন">
                                                    <?php while ($userData = mysqli_fetch_array($getVehicle)) { ?>
                                                    <option value="<?php echo $userData['vehicle_zone'] . '-' . $userData['vehicle_serial'] . ' ' . $userData['vehicle_number']; ?>" data-vendor-id="<?php echo $userData['vendor_id']; ?>" data-vehicle-id="<?php echo $userData['id']; ?>">
                                                        <?php echo $userData['vehicle_zone'] . ' - ' . $userData['vehicle_serial'] . ' ' . $userData['vehicle_number']; ?>
                                                    </option>
                                                    <?php } ?>
                                                </optgroup>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 col-sm-4">
                                            <label for="category">চার্জ </label>
                                            <input id="charge" type="text" name="charge" class="form-control" required placeholder="চার্জ প্রদানের ">
                                        </div>

                                        <div class="col-md-6 col-sm-4">
                                            <label for="category">মোট খরচ</label>
                                            <input id="total" type="text" name="total_cost" class="form-control" required placeholder="মোট খরচ লিখুন">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 col-sm-6">
                                            <label for="labour_qty">অগ্রাধিকার</label>
                                            <select id="labor_qty" class="select2 form-control" name="priority">
                                                <option value="Low">কম</option>
                                                <option value="High">উচ্চ</option>
                                                <option value="Medium">মধ্যম</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6 col-sm-6">
                                            <label for="price">যার জন্য সার্ভিস</label>
                                            <select id="driver_name" class="select2 form-control" name="service_for" required>
                                                <optgroup>
                                                    <?php while ($driverData = mysqli_fetch_array($getOwnVehicleDriverList)) { ?>
                                                    <option value="<?php echo $driverData['driver_name']; ?>">
                                                        <?php echo $driverData['driver_name']; ?>
                                                    </option>
                                                    <?php } ?>
                                                </optgroup>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12 col-sm-4">
                                            <label for="revenue">মন্তব্য</label>
                                            <textarea id="comments" name="notes" class="form-control" placeholder="এখানে আপনার মন্তব্য লিখুন..."></textarea><br>
                                        </div>


                                    </div>
                                    <input type="hidden" name="created_by" value="<?php echo $_SESSION['full_name']; ?>" />
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" name="saveData" class="btn bg-gradient-navy btn-lg">জমা দিন</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


        </div>

    </section>

</div>


<script>
    // ফাংশন: মোট খরচ হিসাব করা
    function calculateTotal() {
        const cost = parseFloat(document.getElementById('cost').value) || 0;
        const charge = parseFloat(document.getElementById('charge').value) || 0;
        const total = cost + charge;
        document.getElementById('total').value = total.toFixed(2); // দুই দশমিক পর্যন্ত দেখাবে
    }

    // যখন ইউজার টাইপ করবে তখন হিসাব হবে
    document.getElementById('cost').addEventListener('input', calculateTotal);
    document.getElementById('charge').addEventListener('input', calculateTotal);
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
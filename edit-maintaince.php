<?php
    include('include/header.php');
?>

<?php

      $getOwnVehicleDriverList = $objOperationAdmin->getOwnVehicleDriverList();
       $getUserList = $objOperationAdmin->getDealerList();
       $getVehicle = $objOperationAdmin->getVehicleList();
       $getAllReport = $objOperationAdmin->getParts();
 
        if(isset($_GET['user_id'])){
            $_SESSION['id'] = $_GET['user_id'];
            $user_id = $_GET['user_id'];
        }
        else if(isset($_SESSION['id'])){
            $user_id = $_SESSION['id'];
        }



      $getmaintaince=$objOperationAdmin->getMaintainceById($user_id);

      $getInfo=mysqli_fetch_array($getmaintaince);
        


    $result = "";
    $msg = "";
    if(isset($_POST['saveData'])){

       
        $saveTrip=$objOperationAdmin->updateMaintaince($_POST,$user_id);
        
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
                        <li class="breadcrumb-item active">Maintaince</li>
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
                    <div class="card-navy">
                        <div class="card-header">
                            <h3 class="card-title">মেইন্টেনেন্স এডিট ফর্ম</h3>
                        </div>

                        
                        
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
                        <form id="editMaintainceForm" enctype="multipart/form-data" method="post">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="trip_date">মেইন্টেনেন্স তারিখ *</label>
                                        <div class="input-group date" id="tripdatetime" data-target-input="nearest">
                                            <input type="text" name="date" id="trip_date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#trip_date" placeholder="উদাহরণ: 15/07/2024" value="<?= $getInfo['date']; ?>">
                                            <div class="input-group-append" data-target="#tripdatetime" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="service_type">সার্ভিস টাইপ *</label>
                                        <select id="service_type" class="select11 form-control" name="service_type" required>
                                            <option value="<?= $getInfo['service_type']; ?>" selected><?= $getInfo['service_type']; ?></option>
                                            <option value="maintaince">মেইন্টেনেন্স</option>
                                            <option value="General">সাধারণ</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mt-2">
                                    <div class="col-md-6 col-sm-4">
                                        <label for="price">স্পেয়ার পার্টস</label>
                                        <select class="select2" name="service_name[]" multiple="multiple" data-placeholder="Select Spare Parts" style="width: 100%;" required>
                                            <optgroup>
                                                <?php while ($ItemData = mysqli_fetch_array($getAllReport)) { ?>
                                                <option value="<?php echo $ItemData['item_name']; ?>">
                                                    <?php echo $ItemData['item_name']; ?>
                                                </option>
                                                <?php } ?>
                                            </optgroup>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="maintaince_type">মেইন্টেনেন্স ধরণ *</label>
                                        <select id="maintaince_type" class="select11 form-control" name="maintaince_type" required>
                                            <option value="<?= $getInfo['maintaince_type']; ?>" selected><?= $getInfo['maintaince_type']; ?></option>
                                            <option value="Routine maintaince">নিয়মিত</option>
                                            <option value="Preventive maintaince">প্রতিরোধমূলক</option>
                                            <option value="Sheduled maintaince">নির্ধারিত</option>
                                            <option value="Seasonal maintaince">ঋতুভিত্তিক</option>
                                            <option value="Safety maintaince">নিরাপত্তা</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <label for="cost">খরচ *</label>
                                        <input type="text" name="cost" class="form-control" placeholder="খরচ লিখুন" required value="<?= $getInfo['cost']; ?>">
                                    </div>


                                    <div class="col-md-6 col-sm-4">
                                        <label for="client_name"> গাড়ির নম্বর</label>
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


                                </div>

                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <label for="charge">চার্জ করেছেন *</label>
                                        <input type="text" name="charge" class="form-control" placeholder="যিনি চার্জ করেছেন" required value="<?= $getInfo['charge']; ?>">
                                    </div>

                                    <div class="col-md-6">
                                        <label for="total_cost">মোট খরচ *</label>
                                        <input type="text" name="total_cost" class="form-control" placeholder="মোট খরচ লিখুন" required value="<?= $getInfo['total_cost']; ?>">
                                    </div>
                                </div>

                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <label for="priority">প্রাধান্য *</label>
                                        <select id="priority" class="select2 form-control" name="priority">
                                            <option value="<?= $getInfo['priority']; ?>" selected><?= $getInfo['priority']; ?></option>
                                            <option value="Low">কম</option>
                                            <option value="Medium">মাঝারি</option>
                                            <option value="High">উচ্চ</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="service_for">কার জন্য সার্ভিস</label>
                                        <input type="text" name="service_for" class="form-control" value="<?= $getInfo['service_for']; ?>">
                                    </div>
                                </div>

                                <div class="row mt-2">
                                    <div class="col-md-12">
                                        <label for="notes">মন্তব্য</label>
                                        <textarea id="notes" name="notes" class="form-control" placeholder="মন্তব্য লিখুন..."><?= $getInfo['notes']; ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" name="saveData" class="btn bg-gradient-navy btn-lg">সংরক্ষণ করুন</button>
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
<?php
    include('include/header.php');
?>

<?php
    $getUserList = $objOperationAdmin->getVendorList();
 $getOwnVehicleDriverList = $objOperationAdmin->getOwnVehicleDriverList();

    $result= "";
    if(isset($_POST['submitVehicle'])){

        
        $setVehicle = $objOperationAdmin->save_new_vehicle($_POST);
        if($setVehicle){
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

    .center-label {
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 20px;
        margin-bottom: 15px;
    }
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>গাড়ি যোগ করুন</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                       <li class="breadcrumb-item"><a href="#">হোম</a></li>
    <li class="breadcrumb-item active" aria-current="page">গাড়ি যোগ করুন</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <div class="card card-solid">
            <div>
<div class="row">
    <!-- left column -->
    <div class="col-md-12">
        <!-- jquery validation -->
        <div class="card card-navy">
            <div class="card-header">
                <h3 class="card-title">গাড়ির তথ্য</h3>
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <form id="newsAndMediaForm" method="post">
                <script>
                    <?php if ($result == "yes") { ?>
                    Swal.fire({
                        title: 'সফল',
                        text: 'নতুন গাড়ি সফলভাবে যোগ করা হয়েছে!',
                        icon: 'success',
                        confirmButtonText: 'ঠিক আছে',
                        customClass: {
                            popup: 'swal2-popup'
                        }
                    });
                    <?php } else if ($result == "no") { ?> 
                    Swal.fire({
                        title: 'ত্রুটি',
                        text: 'কিছু সমস্যা হয়েছে!',
                        icon: 'error',
                        confirmButtonText: 'ঠিক আছে',
                        customClass: {
                            popup: 'swal2-popup'
                        }
                    });
                    <?php } ?>
                </script>
                <div class="card-body">

                    <div class="row">
                        <div class="form-group col-6">
                            <label for="vehicle_name">গাড়ির নাম/মডেল</label>
                            <input id="vehicle_name" type="text" name="vehicle_name" class="form-control" placeholder="উদাহরণ: Tata Ex2" required>
                        </div>

                        <div class="form-group col-6">
                            <label for="vendor_name">ড্রাইভারের নাম</label>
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
                        <div class="form-group  col-6">
                            <label for="category">গাড়ির ধরণ *</label>
                            <select id="category" class="select4 form-control" name="vehicle_category" required>
                                <option value="Truck">ট্রাক</option>
                                <option value="Pickup">পিকআপ</option>
                                <option value="Covered Van">কভার্ড ভ্যান</option>
                                <option value="Trailor">ট্রেইলার</option>
                                <option value="Freezer Van">ফ্রিজার ভ্যান</option>
                                <option value="Car">গাড়ি</option>
                            </select>
                        </div>

                        <div class="form-group col-6">
                            <label for="size">গাড়ির সাইজ/ধারণ ক্ষমতা *</label>
                            <select id="size" class="select5 form-control" name="vehicle_size" required disabled>
                                <option value=""></option>
                                <!-- Truck Sizes -->
                                <option value="14 Feet" data-category="Truck">১৪ ফুট</option>
                                <option value="16 Feet" data-category="Truck">১৬ ফুট</option>
                                <option value="18 Feet" data-category="Truck">১৮ ফুট</option>
                                <option value="20 Feet" data-category="Truck">২০ ফুট</option>
                                <option value="23 Feet" data-category="Truck">২৩ ফুট</option>

                                <!-- Pickup Sizes -->
                                <option value="7 Feet" data-category="Pickup">৭ ফুট</option>
                                <option value="9 Feet" data-category="Pickup">৯ ফুট</option>
                                <option value="12 Feet" data-category="Pickup">১২ ফুট</option>

                                <!-- Covered Van Sizes -->
                                <option value="7 Feet" data-category="Covered Van">৭ ফুট</option>
                                <option value="9 Feet" data-category="Covered Van">৯ ফুট</option>
                                <option value="12 Feet" data-category="Covered Van">১২ ফুট</option>
                                <option value="14 Feet" data-category="Covered Van">১৪ ফুট</option>
                                <option value="16 Feet" data-category="Covered Van">১৬ ফুট</option>
                                <option value="18 Feet" data-category="Covered Van">১৮ ফুট</option>
                                <option value="20 Feet" data-category="Covered Van">২০ ফুট</option>
                                <option value="23 Feet" data-category="Covered Van">২৩ ফুট</option>

                                <!-- Tailor Sizes -->
                                <option value="20 Feet" data-category="Tailor">২০ ফুট</option>
                                <option value="40 Feet" data-category="Tailor">৪০ ফুট</option>

                                <!-- Freezer Van Sizes -->
                                <option value="7 Feet" data-category="Freezer Van">৭ ফুট</option>
                                <option value="10 Feet" data-category="Freezer Van">১০ ফুট</option>
                                <option value="12 Feet" data-category="Freezer Van">১২ ফুট</option>
                                <option value="16 Feet" data-category="Freezer Van">১৬ ফুট</option>
                                <option value="18 Feet" data-category="Freezer Van">১৮ ফুট</option>
                                <option value="20 Feet" data-category="Freezer Van">২০ ফুট</option>
                            </select>
                        </div>
                    </div>

                    <div class=" border-sty">

                        <label class="center-label">পরিবহন নিবন্ধন নম্বর</label>
                        <div class="row">
                            <div class="form-group col-4">
                                <label for="vehicle_zone">নিবন্ধন জেলা *</label>
                                <select id="vehicle_zone" class="select6 form-control" name="vehicle_zone" required>
                                    <option value="">-- জেলা নির্বাচন করুন --</option>
                                    <option value="Dhaka Metro">ঢাকা মেট্রো</option>
                                    <option value="Chatto Metro">চট্টগ্রাম মেট্রো</option>
                                    <option value="Sylhet Metro">সিলেট মেট্রো</option>
                                    <option value="Rajshahi Metro">রাজশাহী মেট্রো</option>
                                    <option value="Khulna Metro">খুলনা মেট্রো</option>
                                    <option value="Rangpur Metro">রংপুর মেট্রো</option>
                                    <option value="Barisal Metro">বরিশাল মেট্রো</option>
                                    <!-- ... বাকি জেলা গুলো একইভাবে ... -->
                                </select>
                            </div>
                            <div class="form-group col-4">
                                <label for="vehicle_serial">নিবন্ধন সিরিয়াল *</label>
                                <select id="vehicle_serial" class="select7 form-control" name="vehicle_serial" required>
                                    <option value="">-- নির্বাচন করুন --</option>
                                    <option value="Ta">টা</option>
                                    <option value="Tha">থা</option>
                                    <option value="Da">ডা</option>
                                    <option value="Dha">ঢা</option>
                                    <option value="Na">না</option>
                                    <option value="Ma">মা</option>
                                    <option value="Sha">শা</option>
                                </select>
                            </div>
                            <div class="form-group col-4">
                                <label for="vehicle_number">নিবন্ধন নম্বর *</label>
                                <input id="vehicle_number" type="text" name="vehicle_number" class="form-control" placeholder="উদাহরণ: 45-5465" maxlength="7" required>
                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <div class="form-group  col-6">
                            <label for="reservationeventdatetime">নিবন্ধনের তারিখ</label>
                            <div class="input-group date" id="tripdatetime" data-target-input="nearest">
                                <input type="text" name="reg_date" id="trip_date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#trip_date" placeholder="উদাহরণ: 15/07/2024">
                                <div class="input-group-append" data-target="#tripdatetime" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-6">
                            <label for="vehicle_status">স্ট্যাটাস *</label>
                            <select id="vehicle_status" class="select3 form-control" name="vehicle_status" required>
                                <option value=""></option>
                                <option value="1">সক্রিয়</option>
                                <option value="0">নিষ্ক্রিয়</option>
                            </select>
                        </div>

                    </div>


                    <!--       row start-->

                    <div class="row">
                        <div class="form-group col-4">
                            <label for="Tax">ট্যাক্সের তারিখ</label>
                            <div class="input-group date" id="taxdatetime" data-target-input="nearest">
                                <input type="text" name="tax_date" id="Tax" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#taxdatetime" placeholder="উদাহরণ: 15/07/2024">
                                <div class="input-group-append" data-target="#taxdatetime" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group col-4">
                            <label for="trip_date">রুট পারমিটের তারিখ</label>
                            <div class="input-group date" id="tripdatedatetime" data-target-input="nearest">
                                <input type="text" name="route_permit_date" id="trip_date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#tripdatedatetime" placeholder="উদাহরণ: 15/07/2024">
                                <div class="input-group-append" data-target="#tripdatedatetime" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-4">
                            <label for="trip_date">ফিটনেসের তারিখ</label>
                            <div class="input-group date" id="fitnessdate" data-target-input="nearest">
                                <input type="text" name="fitnes_date" id="fitnes_date" class="form-control datetimepicker-input" data-target="#fitnessdate" placeholder="উদাহরণ: 15/07/2024">
                                <div class="input-group-append" data-target="#fitnessdate" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    <button type="submit" name="submitVehicle" class="btn  bg-gradient-navy btn-lg">সাবমিট</button>
                </div>
            </form>
        </div>
        <!-- /.card -->
    </div>
</div>

            </div>

        </div>
        <!-- /.card -->

    </section>
    <!-- /.content -->
</div>
<script>
    document.getElementById('vehicle_number').addEventListener('input', function(e) {
        let value = e.target.value;

        // Allow only digits and hyphen
        value = value.replace(/[^\d-]/g, '');

        // Enforce the pattern "45-5465"
        if (value.length > 0 && value.length <= 2) {
            // First part (2 digits)
            value = value.replace(/(\d{2})/, '$1');
        } else if (value.length > 2) {
            // Second part (hyphen + 4 digits)
            value = value.replace(/(\d{2})(-?)(\d{0,4})/, '$1-$3');
        }

        // Limit the length to 7 characters
        if (value.length > 7) {
            value = value.substring(0, 7);
        }

        // Update the input value
        e.target.value = value;
    });
</script>
<script>
    $(document).ready(function() {
        if (typeof $.fn.datetimepicker !== 'undefined') {
            $('#taxdatetime, #tripdatedatetime, #fitnessdate').datetimepicker({
                format: 'DD-MM-YYYY',
                icons: {
                    time: 'fa fa-clock',
                    date: 'fa fa-calendar',
                    up: 'fa fa-chevron-up',
                    down: 'fa fa-chevron-down',
                    previous: 'fa fa-chevron-left',
                    next: 'fa fa-chevron-right'
                }
            });
        } else {
            console.error("Datetimepicker library is missing!");
        }
    });
</script>



<?php 
    include('include/footer.php');
?>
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
                    <h1>Add Own Vehicle</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Add Own Vehicle</li>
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
                                <h3 class="card-title">Vehicle Information </h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <form id="newsAndMediaForm" method="post">
                                <script>
                                    <?php if ($result == "yes") { ?>
                                    Swal.fire({
                                        title: 'Success',
                                        text: 'Add New Vehicle Successful!',
                                        icon: 'success',
                                        confirmButtonText: 'OK',
                                        customClass: {
                                            popup: 'swal2-popup'
                                        }
                                    });

                                    <?php } else if ($result == "no") { ?> Swal.fire({
                                        title: 'Error',
                                        text: 'Something Went wrong!',
                                        icon: 'error',
                                        confirmButtonText: 'OK',
                                        customClass: {
                                            popup: 'swal2-popup'
                                        }
                                    });
                                    <?php } ?>
                                </script>
                                <div class="card-body">

                                    <div class="row">
                                        <div class="form-group col-6">
                                            <label for="vehicle_name">Vehicle Name/Model</label>
                                            <input id="vehicle_name" type="text" name="vehicle_name" class="form-control" placeholder="exam: Tata Ex2" required>
                                        </div>

                                        <div class="form-group col-6">
                                            <label for="vendor_name">Driver Name</label>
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
                                        <div class="form-group  col-6">
                                            <label for="category">Vehicle Category *</label>
                                            <select id="category" class="select4 form-control" name="vehicle_category" required>
                                                <option value="Truck">Truck</option>
                                                <option value="Pickup">Pickup</option>
                                                <option value="Covered Van">Covered Van</option>
                                                <option value="Trailor">Trailor</option>
                                                <option value="Freezer Van">Freezer Van</option>
                                                <option value="Car">Car</option>

                                            </select>
                                        </div>

                                        <div class="form-group col-6">
                                            <label for="size">Vehicle Size/Capacity *</label>
                                            <select id="size" class="select5 form-control" name="vehicle_size" required disabled>
                                                <option value=""></option>
                                                <!-- Truck Sizes -->
                                                <option value="14 Feet" data-category="Truck">14 Feet</option>
                                                <option value="16 Feet" data-category="Truck">16 Feet</option>
                                                <option value="18 Feet" data-category="Truck">18 Feet</option>
                                                <option value="20 Feet" data-category="Truck">20 Feet</option>
                                                <option value="23 Feet" data-category="Truck">23 Feet</option>

                                                <!-- Pickup Sizes -->
                                                <option value="7 Feet" data-category="Pickup">7 Feet</option>
                                                <option value="9 Feet" data-category="Pickup">9 Feet</option>
                                                <option value="12 Feet" data-category="Pickup">12 Feet</option>

                                                <!-- Covered Van Sizes -->
                                                <option value="7 Feet" data-category="Covered Van">7 Feet</option>
                                                <option value="9 Feet" data-category="Covered Van">9 Feet</option>
                                                <option value="12 Feet" data-category="Covered Van">12 Feet</option>
                                                <option value="14 Feet" data-category="Covered Van">14 Feet</option>
                                                <option value="16 Feet" data-category="Covered Van">16 Feet</option>
                                                <option value="18 Feet" data-category="Covered Van">18 Feet</option>
                                                <option value="20 Feet" data-category="Covered Van">20 Feet</option>
                                                <option value="23 Feet" data-category="Covered Van">23 Feet</option>

                                                <!-- Tailor Sizes -->
                                                <option value="20 Feet" data-category="Tailor">20 Feet</option>
                                                <option value="40 Feet" data-category="Tailor">40 Feet</option>

                                                <!-- Freezer Van Sizes -->
                                                <option value="7 Feet" data-category="Freezer Van">7 Feet</option>
                                                <option value="10 Feet" data-category="Freezer Van">10 Feet</option>
                                                <option value="12 Feet" data-category="Freezer Van">12 Feet</option>
                                                <option value="16 Feet" data-category="Freezer Van">16 Feet</option>
                                                <option value="18 Feet" data-category="Freezer Van">18 Feet</option>
                                                <option value="20 Feet" data-category="Freezer Van">20 Feet</option>

                                                <!-- Other categories sizes can be added similarly -->
                                            </select>
                                        </div>
                                    </div>

                                    <div class=" border-sty">

                                        <label class="center-label"> Transport Registration Number</label>
                                        <div class="row">
                                            <div class="form-group col-4">
                                                <label for="vehicle_zone">Registration Zone *</label>
                                                <select id="vehicle_zone" class="select6 form-control" name="vehicle_zone" required>
                                                    <option value="">-- Select Zone --</option>
                                                    <option value="Dhaka Metro">Dhaka Metro</option>
                                                    <option value="Chatto Metro">Chattogram Metro</option>
                                                    <option value="Sylhet Metro">Sylhet Metro</option>
                                                    <option value="Rajshahi Metro">Rajshahi Metro</option>
                                                    <option value="Khulna Metro">Khulna Metro</option>
                                                    <option value="Rangpur Metro">Rangpur Metro</option>
                                                    <option value="Barisal Metro">Barisal Metro</option>

                                                    <option value="Dhaka">Dhaka</option>
                                                    <option value="Narayanganj">Narayanganj</option>
                                                    <option value="Gazipur">Gazipur</option>
                                                    <option value="Tangail">Tangail</option>
                                                    <option value="Manikgonj">Manikganj</option>
                                                    <option value="Munshigonj">Munshiganj</option>
                                                    <option value="Faridpur">Faridpur</option>
                                                    <option value="Rajbari">Rajbari</option>
                                                    <option value="Narsingdi">Narsingdi</option>
                                                    <option value="Kishorgonj">Kishoreganj</option>
                                                    <option value="Shariatpur">Shariatpur</option>
                                                    <option value="Gopalgonj">Gopalganj</option>
                                                    <option value="Madaripur">Madaripur</option>

                                                    <option value="Chattogram">Chattogram</option>
                                                    <option value="Cumilla">Cumilla</option>
                                                    <option value="Feni">Feni</option>
                                                    <option value="Brahmanbaria">Brahmanbaria</option>
                                                    <option value="Noakhali">Noakhali</option>
                                                    <option value="Chandpur">Chandpur</option>
                                                    <option value="Lokkhipur">Lakhsmipur</option>
                                                    <option value="Bandarban">Bandarban</option>
                                                    <option value="Rangamati">Rangamati</option>
                                                    <option value="CoxsBazar">Cox's Bazar</option>
                                                    <option value="Khagrasori">Khagrachari</option>

                                                    <option value="Barisal">Barisal</option>
                                                    <option value="Barguna">Barguna</option>
                                                    <option value="Bhola">Bhola</option>
                                                    <option value="Patuakhali">Patuakhali</option>
                                                    <option value="Pirojpur">Pirojpur</option>
                                                    <option value="Jhalokati">Jhalokathi</option>

                                                    <option value="Khulna">Khulna</option>
                                                    <option value="Kustia">Kushtia</option>
                                                    <option value="Jashore">Jashore</option>
                                                    <option value="Chuadanga">Chuadanga</option>
                                                    <option value="Satkhira">Satkhira</option>
                                                    <option value="Bagerhat">Bagerhat</option>
                                                    <option value="Meherpur">Meherpur</option>
                                                    <option value="Jhenaidah">Jhenaidah</option>
                                                    <option value="Norail">Narail</option>
                                                    <option value="Magura">Magura</option>

                                                    <option value="Rangpur">Rangpur</option>
                                                    <option value="Ponchogor">Panchagarh</option>
                                                    <option value="Thakurgaon">Thakurgaon</option>
                                                    <option value="Kurigram">Kurigram</option>
                                                    <option value="Dinajpur">Dinajpur</option>
                                                    <option value="Nilfamari">Nilphamari</option>
                                                    <option value="Lalmonirhat">Lalmonirhat</option>
                                                    <option value="Gaibandha">Gaibandha</option>

                                                    <option value="Rajshahi">Rajshahi</option>
                                                    <option value="Pabna">Pabna</option>
                                                    <option value="Bagura">Bogura</option>
                                                    <option value="Joypurhat">Joypurhat</option>
                                                    <option value="Nouga">Naogaon</option>
                                                    <option value="Natore">Natore</option>
                                                    <option value="Sirajgonj">Sirajganj</option>
                                                    <option value="Chapainawabganj">Chapainawabganj</option>

                                                    <option value="Sylhet">Sylhet</option>
                                                    <option value="Habiganj">Habiganj</option>
                                                    <option value="Moulvibazar">Moulvibazar</option>
                                                    <option value="Sunamgonj">Sunamganj</option>

                                                    <option value="Mymensingh">Mymensingh</option>
                                                    <option value="Netrokona">Netrokona</option>
                                                    <option value="Jamalpur">Jamalpur</option>
                                                    <option value="Sherpur">Sherpur</option>
                                                </select>


                                            </div>
                                            <div class="form-group col-4">
                                                <label for="vehicle_serial">Registration serial *</label>
                                                <select id="vehicle_serial" class="select7 form-control" name="vehicle_serial" required>
                                                    <option value="">-- Select --</option>
                                                    <option value="Ta">Ta</option>
                                                    <option value="Tha">Tha</option>
                                                    <option value="Da">Da</option>
                                                    <option value="Dha">Dha</option>
                                                    <option value="Na">Na</option>
                                                    <option value="Ma">Ma</option>
                                                    <option value="Sha">Sha</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-4">
                                                <label for="vehicle_number">Registration Number *</label>
                                                <input id="vehicle_number" type="text" name="vehicle_number" class="form-control" placeholder="45-5465" maxlength="7" required>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="row">
                                        <div class="form-group  col-6">
                                            <label for="reservationeventdatetime">Registration Date</label>
                                            <div class="input-group date" id="tripdatetime" data-target-input="nearest">
                                                <input type="text" name="reg_date" id="trip_date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#trip_date" placeholder="example: 15/07/2024">
                                                <div class="input-group-append" data-target="#tripdatetime" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-6">
                                            <label for="vehicle_status">Status *</label>
                                            <select id="vehicle_status" class="select3 form-control" name="vehicle_status" required>
                                                <option value=""></option>
                                                <option value="1">Active</option>
                                                <option value="0">Inactive</option>
                                            </select>
                                        </div>

                                    </div>


                                    <!--       row start-->

                                    <div class="row">
                                        <div class="form-group col-4">
                                            <label for="Tax">Tax Date</label>
                                            <div class="input-group date" id="taxdatetime" data-target-input="nearest">
                                                <input type="text" name="tax_date" id="Tax" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#taxdatetime" placeholder="example: 15/07/2024">
                                                <div class="input-group-append" data-target="#taxdatetime" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group col-4">
                                            <label for="trip_date">Route Permit Date</label>
                                            <div class="input-group date" id="tripdatedatetime" data-target-input="nearest">
                                                <input type="text" name="route_permit_date" id="trip_date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#tripdatedatetime" placeholder="example: 15/07/2024">
                                                <div class="input-group-append" data-target="#tripdatedatetime" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-4">
                                            <label for="trip_date">Fitness Date</label>
                                            <div class="input-group date" id="fitnessdate" data-target-input="nearest">
                                                <input type="text" name="fitnes_date" id="fitnes_date" class="form-control datetimepicker-input" data-target="#fitnessdate" placeholder="15/07/2024">
                                                <div class="input-group-append" data-target="#fitnessdate" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <!-- /.card-body -->
                                <div class="card-footer">
                                    <button type="submit" name="submitVehicle" class="btn  bg-gradient-navy btn-lg">Submit</button>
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
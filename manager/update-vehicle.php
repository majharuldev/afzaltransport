<?php
    include('include/header.php');
?>

<?php
    $getUserList = $objOperationAdmin->getVendorList();



 if(isset($_GET['user_id'])){
        $_SESSION['id'] = $_GET['user_id'];
        $user_id = $_GET['user_id'];
    }
    else if(isset($_SESSION['id'])){
        $user_id = $_SESSION['id'];
    }
    $getVehicle = $objOperationAdmin->getvehicleInfoById($user_id);
    $VehicleInfo=mysqli_fetch_array($getVehicle);


    $result= "";
    if(isset($_POST['submitVehicle'])){

        
        $updateVechi = $objOperationAdmin->update_vehi($_POST,$user_id);
        if($updateVechi){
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
        color: cadetblue;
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
                    <h1>Update Vehicle</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Update Vehicle</li>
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
                                            // title: 'Success',
                                            text: ' Vehicle  Update  Successful!',
                                            icon: 'success',
                                            confirmButtonText: 'OK',
                                            customClass: {
                                                popup: 'swal2-popup'
                                            }
                                        })
                                        .then((result) => {
                                            if (result.isConfirmed) {
                                                window.location.href = 'own-vehicle-list.php'; // Change to your success page
                                            }
                                        });

                                    <?php } else if ($result == "no") { ?> Swal.fire({
                                        // title: 'Error',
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
                                            <input id="vehicle_name" type="text" name="vehicle_name" class="form-control" placeholder="exam: Tata Ex2" value="<?php echo $VehicleInfo['vehicle_name'] ?>" required>
                                        </div>

                                        <div class="form-group col-6">
                                            <label for="vendor_name">Vendor Name</label>
                                            <select id="vendor_name" class="select8 form-control" name="vendor_id" required>

                                                <option value="0">Own</option>
                                                <optgroup label="Thirt Party Vendor">
                                                    <?php while($userData=mysqli_fetch_array($getUserList)){ ?>
                                                    <option value="<?php echo $userData['id'] ?>"><?php echo $userData['vendor_name']; ?>-
                                                        <?php echo $userData['work_area'] ?></option>
                                                    <?php } ?>
                                                </optgroup>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="form-group  col-6">
                                            <label for="category">Vehicle Category *</label>
                                            <select id="category" class="select4 form-control" name="vehicle_category" required>
                                                <option value="<?php echo $VehicleInfo['vehicle_category'] ?>"><?php echo $VehicleInfo['vehicle_category'] ?></option>
                                                <option value="Truck">ট্রাক</option>
                                                <option value="Pickup">পিকআপ</option>
                                                <option value="Covered Van">কভার্ড ভ্যান</option>
                                                <option value="Trailor">ট্রেইলর</option>
                                                <option value="Freezer Van">ফ্রিজার ভ্যান</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-6">
                                            <input id="vehicle_size" value="<?php echo $VehicleInfo['vehicle_size'] ?>" hidden>
                                            <label for="size">Vehicle Size/Capacity *</label>
                                            <select id="size" class="select5 form-control" name="vehicle_size" required>
                                                <option value="<?php echo $VehicleInfo['vehicle_size'] ?>"><?php echo $VehicleInfo['vehicle_size'] ?></option>

                                                <!-- Truck Sizes -->
                                                <option value="14 Feet" data-category="Truck" <?php if ($VehicleInfo['vehicle_size'] == '14 Feet') echo 'selected'; ?>>14 Feet</option>
                                                <option value="16 Feet" data-category="Truck" <?php if ($VehicleInfo['vehicle_size'] == '16 Feet') echo 'selected'; ?>>16 Feet</option>
                                                <option value="18 Feet" data-category="Truck" <?php if ($VehicleInfo['vehicle_size'] == '18 Feet') echo 'selected'; ?>>18 Feet</option>
                                                <option value="20 Feet" data-category="Truck" <?php if ($VehicleInfo['vehicle_size'] == '20 Feet') echo 'selected'; ?>>20 Feet</option>
                                                <option value="23 Feet" data-category="Truck" <?php if ($VehicleInfo['vehicle_size'] == '23 Feet') echo 'selected'; ?>>23 Feet</option>

                                                <!-- Pickup Sizes -->
                                                <option value="7 Feet" data-category="Pickup" <?php if ($VehicleInfo['vehicle_size'] == '7 Feet') echo 'selected'; ?>>7 Feet</option>
                                                <option value="9 Feet" data-category="Pickup" <?php if ($VehicleInfo['vehicle_size'] == '9 Feet') echo 'selected'; ?>>9 Feet</option>
                                                <option value="12 Feet" data-category="Pickup" <?php if ($VehicleInfo['vehicle_size'] == '12 Feet') echo 'selected'; ?>>12 Feet</option>

                                                <!-- Covered Van Sizes -->
                                                <option value="7 Feet" data-category="Covered Van" <?php if ($VehicleInfo['vehicle_size'] == '7 Feet') echo 'selected'; ?>>7 Feet</option>
                                                <option value="9 Feet" data-category="Covered Van" <?php if ($VehicleInfo['vehicle_size'] == '9 Feet') echo 'selected'; ?>>9 Feet</option>
                                                <option value="12 Feet" data-category="Covered Van" <?php if ($VehicleInfo['vehicle_size'] == '12 Feet') echo 'selected'; ?>>12 Feet</option>
                                                <option value="14 Feet" data-category="Covered Van" <?php if ($VehicleInfo['vehicle_size'] == '14 Feet') echo 'selected'; ?>>14 Feet</option>
                                                <option value="16 Feet" data-category="Covered Van" <?php if ($VehicleInfo['vehicle_size'] == '16 Feet') echo 'selected'; ?>>16 Feet</option>
                                                <option value="18 Feet" data-category="Covered Van" <?php if ($VehicleInfo['vehicle_size'] == '18 Feet') echo 'selected'; ?>>18 Feet</option>
                                                <option value="20 Feet" data-category="Covered Van" <?php if ($VehicleInfo['vehicle_size'] == '20 Feet') echo 'selected'; ?>>20 Feet</option>
                                                <option value="23 Feet" data-category="Covered Van" <?php if ($VehicleInfo['vehicle_size'] == '23 Feet') echo 'selected'; ?>>23 Feet</option>

                                                <!-- Tailor Sizes -->
                                                <option value="20 Feet" data-category="Tailor" <?php if ($VehicleInfo['vehicle_size'] == '20 Feet') echo 'selected'; ?>>20 Feet</option>
                                                <option value="40 Feet" data-category="Tailor" <?php if ($VehicleInfo['vehicle_size'] == '40 Feet') echo 'selected'; ?>>40 Feet</option>

                                                <!-- Freezer Van Sizes -->
                                                <option value="7 Feet" data-category="Freezer Van" <?php if ($VehicleInfo['vehicle_size'] == '7 Feet') echo 'selected'; ?>>7 Feet</option>
                                                <option value="10 Feet" data-category="Freezer Van" <?php if ($VehicleInfo['vehicle_size'] == '10 Feet') echo 'selected'; ?>>10 Feet</option>
                                                <option value="12 Feet" data-category="Freezer Van" <?php if ($VehicleInfo['vehicle_size'] == '12 Feet') echo 'selected'; ?>>12 Feet</option>
                                                <option value="16 Feet" data-category="Freezer Van" <?php if ($VehicleInfo['vehicle_size'] == '16 Feet') echo 'selected'; ?>>16 Feet</option>
                                                <option value="18 Feet" data-category="Freezer Van" <?php if ($VehicleInfo['vehicle_size'] == '18 Feet') echo 'selected'; ?>>18 Feet</option>
                                                <option value="20 Feet" data-category="Freezer Van" <?php if ($VehicleInfo['vehicle_size'] == '20 Feet') echo 'selected'; ?>>20 Feet</option>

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
                                                    <option value="Dhaka Metro" <?php if ($VehicleInfo['vehicle_zone'] == 'Dhaka Metro') echo 'selected'; ?>>Dhaka Metro</option>
                                                    <option value="Chatto Metro" <?php if ($VehicleInfo['vehicle_zone'] == 'Chatto Metro') echo 'selected'; ?>>Chatto Metro</option>
                                                    <option value="Sylhet Metro" <?php if ($VehicleInfo['vehicle_zone'] == 'Sylhet Metro') echo 'selected'; ?>>Sylhet Metro</option>
                                                    <option value="Rajshahi Metro" <?php if ($VehicleInfo['vehicle_zone'] == 'Rajshahi Metro') echo 'selected'; ?>>Rajshahi Metro</option>
                                                    <option value="Khulna Metro" <?php if ($VehicleInfo['vehicle_zone'] == 'Khulna Metro') echo 'selected'; ?>>Khulna Metro</option>
                                                    <option value="Rangpur Metro" <?php if ($VehicleInfo['vehicle_zone'] == 'Rangpur Metro') echo 'selected'; ?>>Rangpur Metro</option>
                                                    <option value="Barisal Metro" <?php if ($VehicleInfo['vehicle_zone'] == 'Barisal Metro') echo 'selected'; ?>>Barisal Metro</option>

                                                    <option value="Dhaka" <?php if ($VehicleInfo['vehicle_zone'] == 'Dhaka') echo 'selected'; ?>>Dhaka</option>
                                                    <option value="Narayanganj" <?php if ($VehicleInfo['vehicle_zone'] == 'Narayanganj') echo 'selected'; ?>>Narayanganj</option>
                                                    <option value="Gazipur" <?php if ($VehicleInfo['vehicle_zone'] == 'Gazipur') echo 'selected'; ?>>Gazipur</option>
                                                    <option value="Tangail" <?php if ($VehicleInfo['vehicle_zone'] == 'Tangail') echo 'selected'; ?>>Tangail</option>
                                                    <option value="Manikgonj" <?php if ($VehicleInfo['vehicle_zone'] == 'Manikgonj') echo 'selected'; ?>>Manikgonj</option>
                                                    <option value="Munshigonj" <?php if ($VehicleInfo['vehicle_zone'] == 'Munshigonj') echo 'selected'; ?>>Munshigonj</option>
                                                    <option value="Faridpur" <?php if ($VehicleInfo['vehicle_zone'] == 'Faridpur') echo 'selected'; ?>>Faridpur</option>
                                                    <option value="Rajbari" <?php if ($VehicleInfo['vehicle_zone'] == 'Rajbari') echo 'selected'; ?>>Rajbari</option>
                                                    <option value="Narsingdi" <?php if ($VehicleInfo['vehicle_zone'] == 'Narsingdi') echo 'selected'; ?>>Narsingdi</option>
                                                    <option value="Kishorgonj" <?php if ($VehicleInfo['vehicle_zone'] == 'Kishorgonj') echo 'selected'; ?>>Kishorgonj</option>
                                                    <option value="Shariatpur" <?php if ($VehicleInfo['vehicle_zone'] == 'Shariatpur') echo 'selected'; ?>>Shariatpur</option>
                                                    <option value="Gopalgonj" <?php if ($VehicleInfo['vehicle_zone'] == 'Gopalgonj') echo 'selected'; ?>>Gopalgonj</option>
                                                    <option value="Madaripur" <?php if ($VehicleInfo['vehicle_zone'] == 'Madaripur') echo 'selected'; ?>>Madaripur</option>

                                                    <option value="Chattogram" <?php if ($VehicleInfo['vehicle_zone'] == 'Chattogram') echo 'selected'; ?>>Chattogram</option>
                                                    <option value="Cumilla" <?php if ($VehicleInfo['vehicle_zone'] == 'Cumilla') echo 'selected'; ?>>Cumilla</option>
                                                    <option value="Feni" <?php if ($VehicleInfo['vehicle_zone'] == 'Feni') echo 'selected'; ?>>Feni</option>
                                                    <option value="Brahmanbaria" <?php if ($VehicleInfo['vehicle_zone'] == 'Brahmanbaria') echo 'selected'; ?>>Brahmanbaria</option>
                                                    <option value="Noakhali" <?php if ($VehicleInfo['vehicle_zone'] == 'Noakhali') echo 'selected'; ?>>Noakhali</option>
                                                    <option value="Chandpur" <?php if ($VehicleInfo['vehicle_zone'] == 'Chandpur') echo 'selected'; ?>>Chandpur</option>
                                                    <option value="Lokkhipur" <?php if ($VehicleInfo['vehicle_zone'] == 'Lokkhipur') echo 'selected'; ?>>Lokkhipur</option>
                                                    <option value="Bandarban" <?php if ($VehicleInfo['vehicle_zone'] == 'Bandarban') echo 'selected'; ?>>Bandarban</option>
                                                    <option value="Rangamati" <?php if ($VehicleInfo['vehicle_zone'] == 'Rangamati') echo 'selected'; ?>>Rangamati</option>
                                                    <option value="CoxsBazar" <?php if ($VehicleInfo['vehicle_zone'] == 'CoxsBazar') echo 'selected'; ?>>CoxsBazar</option>
                                                    <option value="Khagrasori" <?php if ($VehicleInfo['vehicle_zone'] == 'Khagrasori') echo 'selected'; ?>>Khagrasori</option>

                                                    <option value="Barisal" <?php if ($VehicleInfo['vehicle_zone'] == 'Barisal') echo 'selected'; ?>>Barisal</option>
                                                    <option value="Barguna" <?php if ($VehicleInfo['vehicle_zone'] == 'Barguna') echo 'selected'; ?>>Barguna</option>
                                                    <option value="Bhola" <?php if ($VehicleInfo['vehicle_zone'] == 'Bhola') echo 'selected'; ?>>Bhola</option>
                                                    <option value="Patuakhali" <?php if ($VehicleInfo['vehicle_zone'] == 'Patuakhali') echo 'selected'; ?>>Patuakhali</option>
                                                    <option value="Pirojpur" <?php if ($VehicleInfo['vehicle_zone'] == 'Pirojpur') echo 'selected'; ?>>Pirojpur</option>
                                                    <option value="Jhalokati" <?php if ($VehicleInfo['vehicle_zone'] == 'Jhalokati') echo 'selected'; ?>>Jhalokati</option>

                                                    <option value="Khulna" <?php if ($VehicleInfo['vehicle_zone'] == 'Khulna') echo 'selected'; ?>>Khulna</option>
                                                    <option value="Kustia" <?php if ($VehicleInfo['vehicle_zone'] == 'Kustia') echo 'selected'; ?>>Kustia</option>
                                                    <option value="Jashore" <?php if ($VehicleInfo['vehicle_zone'] == 'Jashore') echo 'selected'; ?>>Jashore</option>
                                                    <option value="Chuadanga" <?php if ($VehicleInfo['vehicle_zone'] == 'Chuadanga') echo 'selected'; ?>>Chuadanga</option>
                                                    <option value="Satkhira" <?php if ($VehicleInfo['vehicle_zone'] == 'Satkhira') echo 'selected'; ?>>Satkhira</option>
                                                    <option value="Bagerhat" <?php if ($VehicleInfo['vehicle_zone'] == 'Bagerhat') echo 'selected'; ?>>Bagerhat</option>
                                                    <option value="Meherpur" <?php if ($VehicleInfo['vehicle_zone'] == 'Meherpur') echo 'selected'; ?>>Meherpur</option>
                                                    <option value="Jhenaidah" <?php if ($VehicleInfo['vehicle_zone'] == 'Jhenaidah') echo 'selected'; ?>>Jhenaidah</option>
                                                    <option value="Norail" <?php if ($VehicleInfo['vehicle_zone'] == 'Norail') echo 'selected'; ?>>Norail</option>
                                                    <option value="Magura" <?php if ($VehicleInfo['vehicle_zone'] == 'Magura') echo 'selected'; ?>>Magura</option>

                                                    <option value="Rangpur" <?php if ($VehicleInfo['vehicle_zone'] == 'Rangpur') echo 'selected'; ?>>Rangpur</option>
                                                    <option value="Ponchogor" <?php if ($VehicleInfo['vehicle_zone'] == 'Ponchogor') echo 'selected'; ?>>Ponchogor</option>
                                                    <option value="Thakurgaon" <?php if ($VehicleInfo['vehicle_zone'] == 'Thakurgaon') echo 'selected'; ?>>Thakurgaon</option>
                                                    <option value="Kurigram" <?php if ($VehicleInfo['vehicle_zone'] == 'Kurigram') echo 'selected'; ?>>Kurigram</option>
                                                    <option value="Dinajpur" <?php if ($VehicleInfo['vehicle_zone'] == 'Dinajpur') echo 'selected'; ?>>Dinajpur</option>
                                                    <option value="Nilfamari" <?php if ($VehicleInfo['vehicle_zone'] == 'Nilfamari') echo 'selected'; ?>>Nilfamari</option>
                                                    <option value="Lalmonirhat" <?php if ($VehicleInfo['vehicle_zone'] == 'Lalmonirhat') echo 'selected'; ?>>Lalmonirhat</option>
                                                    <option value="Gaibandha" <?php if ($VehicleInfo['vehicle_zone'] == 'Gaibandha') echo 'selected'; ?>>Gaibandha</option>

                                                    <option value="Rajshahi" <?php if ($VehicleInfo['vehicle_zone'] == 'Rajshahi') echo 'selected'; ?>>Rajshahi</option>
                                                    <option value="Pabna" <?php if ($VehicleInfo['vehicle_zone'] == 'Pabna') echo 'selected'; ?>>Pabna</option>
                                                    <option value="Bagura" <?php if ($VehicleInfo['vehicle_zone'] == 'Bagura') echo 'selected'; ?>>Bagura</option>
                                                    <option value="Joypurhat" <?php if ($VehicleInfo['vehicle_zone'] == 'Joypurhat') echo 'selected'; ?>>Joypurhat</option>
                                                    <option value="Nouga" <?php if ($VehicleInfo['vehicle_zone'] == 'Nouga') echo 'selected'; ?>>Nouga</option>
                                                    <option value="Natore" <?php if ($VehicleInfo['vehicle_zone'] == 'Natore') echo 'selected'; ?>>Natore</option>
                                                    <option value="Sirajgonj" <?php if ($VehicleInfo['vehicle_zone'] == 'Sirajgonj') echo 'selected'; ?>>Sirajgonj</option>
                                                    <option value="Chapainawabganj" <?php if ($VehicleInfo['vehicle_zone'] == 'Chapainawabganj') echo 'selected'; ?>>Chapainawabganj</option>

                                                    <option value="Sylhet" <?php if ($VehicleInfo['vehicle_zone'] == 'Sylhet') echo 'selected'; ?>>Sylhet</option>
                                                    <option value="Habiganj" <?php if ($VehicleInfo['vehicle_zone'] == 'Habiganj') echo 'selected'; ?>>Habiganj</option>
                                                    <option value="Moulvibazar" <?php if ($VehicleInfo['vehicle_zone'] == 'Moulvibazar') echo 'selected'; ?>>Moulvibazar</option>
                                                    <option value="Sunamgonj" <?php if ($VehicleInfo['vehicle_zone'] == 'Sunamgonj') echo 'selected'; ?>>Sunamgonj</option>

                                                    <option value="Mymensingh" <?php if ($VehicleInfo['vehicle_zone'] == 'Mymensingh') echo 'selected'; ?>>Mymensingh</option>
                                                    <option value="Netrokona" <?php if ($VehicleInfo['vehicle_zone'] == 'Netrokona') echo 'selected'; ?>>Netrokona</option>
                                                    <option value="Jamalpur" <?php if ($VehicleInfo['vehicle_zone'] == 'Jamalpur') echo 'selected'; ?>>Jamalpur</option>
                                                    <option value="Sherpur" <?php if ($VehicleInfo['vehicle_zone'] == 'Sherpur') echo 'selected'; ?>>Sherpur</option>
                                                </select>


                                            </div>
                                            <div class="form-group col-4">
                                                <label for="vehicle_serial">Registration serial *</label>
                                               <select id="vehicle_serial" class="select7 form-control" name="vehicle_serial" required>
    <option value="Ta" <?php if ($VehicleInfo['vehicle_serial'] == 'Ta') echo 'selected'; ?>>Ta</option>
    <option value="Tha" <?php if ($VehicleInfo['vehicle_serial'] == 'Tha') echo 'selected'; ?>>Tha</option>
    <option value="DA" <?php if ($VehicleInfo['vehicle_serial'] == 'DA') echo 'selected'; ?>>DA</option>
    <option value="Da" <?php if ($VehicleInfo['vehicle_serial'] == 'Da') echo 'selected'; ?>>Da</option>
    <option value="No" <?php if ($VehicleInfo['vehicle_serial'] == 'No') echo 'selected'; ?>>No</option>
    <option value="Mo" <?php if ($VehicleInfo['vehicle_serial'] == 'Mo') echo 'selected'; ?>>Mo</option>
    <option value="Sa" <?php if ($VehicleInfo['vehicle_serial'] == 'Sa') echo 'selected'; ?>>Sa</option>
</select>


                                            </div>
                                            <div class="form-group col-4">
                                                <label for="vehicle_number">Registration Number *</label>
                                                <input id="vehicle_number" type="text" name="vehicle_number" class="form-control" placeholder="45-5465" maxlength="7" value="<?php echo $VehicleInfo['vehicle_number'] ?>" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group" hidden>
                                        <label for="reservationeventdatetime">Join Date *</label>
                                        <div class="input-group date" id="reservationeventdatetime" data-target-input="nearest">
                                            <input type="text" name="join_date" id="join_date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#join_date" placeholder="Join Date" value="<?php echo $VehicleInfo['join_date'] ?>" required>
                                            <div class="input-group-append" data-target="#reservationeventdatetime" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="row">

                                        <div class="form-group col-6">
                                            <label for="vehicle_status">Status *</label>
                                            <select id="vehicle_status" class="select3 form-control" name="vehicle_status" required>

                                                <option value="1" <?php if (isset($VendorInfo['status']) && $VendorInfo['status'] == '1') echo 'selected'; ?>>Active</option>
                                                <option value="0" <?php if (isset($VendorInfo['status']) && $VendorInfo['status'] == '0') echo 'selected'; ?>>Inactive</option>
                                            </select>
                                        </div>


                                        <div class="form-group col-6">
                                            <label for="vehicle_status">Registration Date</label>
                                            <div class="input-group date" id="tripdatetime" data-target-input="nearest">
                                                <input type="text" name="reg_date" id="trip_date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#tripdatetime" placeholder="example: 15/07/2024" value="<?php echo isset($VehicleInfo['reg_date']) ? date('d/m/Y', strtotime($VehicleInfo['reg_date'])) : ''; ?>">
                                                <div class="input-group-append" data-target="#tripdatetime" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                    <!--    date row start        -->


                                    <div class="row">
                                        <div class="form-group col-4">
                                            <label for="Tax">Tax Date</label>
                                            <div class="input-group date" id="taxdatetime" data-target-input="nearest">
                                                <input type="text" name="tax_date" id="Tax" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#taxdatetime" placeholder="example: 15/07/2024" value="<?php echo isset($VehicleInfo['tax_date']) ? date('d/m/Y', strtotime($VehicleInfo['tax_date'])) : ''; ?>">
                                                <div class="input-group-append" data-target="#taxdatetime" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group col-4">
                                            <label for="trip_date">Route Permit Date</label>
                                            <div class="input-group date" id="tripdatedatetime" data-target-input="nearest">
                                                <input type="text" name="route_permit_date" id="trip_date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#tripdatedatetime" placeholder="example: 15/07/2024" value="<?php echo isset($VehicleInfo['route_permit_date']) ? date('d/m/Y', strtotime($VehicleInfo['route_permit_date'])) : ''; ?>">
                                                <div class="input-group-append" data-target="#tripdatedatetime" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group col-4">
                                            <label for="trip_date">Fitness Date</label>
                                            <div class="input-group date" id="fitnessdate" data-target-input="nearest">
                                                <input type="text" name="fitnes_date" id="fitness_date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#fitnessdate" placeholder="15/07/2024" value="<?php echo isset($VehicleInfo['fitnes_date']) ? date('d/m/Y', strtotime($VehicleInfo['fitnes_date'])) : ''; ?>">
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
    document.addEventListener('DOMContentLoaded', function() {
        var today = new Date();
        var day = String(today.getDate()).padStart(2, '0');
        var month = String(today.getMonth() + 1).padStart(2, '0'); // Months are zero-based
        var year = today.getFullYear();
        var formattedDate = day + '-' + month + '-' + year;
        document.getElementById('join_date').value = formattedDate;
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
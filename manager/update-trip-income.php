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
    $getTripIncome = $objOperationAdmin->getOwnTripById($req_id);
    $getIncomeInfo=mysqli_fetch_array($getTripIncome);


    
    if(isset($_POST['saveData'])){

       
        $saveTrip=$objOperationAdmin->Update_trip_income($_POST,$req_id);
        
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
        width: 330px; /* Adjust the width as needed */
        height: 330px; /* This will adjust the height based on the content */
       // max-width: 80%; /* Optional: To make it responsive */
        padding: 20px; /* Optional: Adjust padding if needed */
    }

</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Update Trip Income</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active"> Update Trip Report</li>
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
                            <h3 class="card-title">Trip Income Update</h3>


                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form id="newEventForm" enctype="multipart/form-data" method="post">
                            
                            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                            <script>
                                <?php if ($result == "yes") { ?>
                                Swal.fire({
                                    // title: 'Success',
                                    text: 'Trip  Income Update !',
                                    icon: 'success',
                                    confirmButtonText: 'OK',
                                    customClass: {
                                        popup: 'swal2-popup'
                                    }
                                }) .then((result) => {
                                            if (result.isConfirmed) {
                                                window.location.href = 'income-list.php'; // Change to your success page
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

                                <div class=" border-sty">

                                    <label class="center-label"> Trip Info Section!</label>

                                    <div class="row">
                                        <div class="col-md-4 col-sm-6">
                                            <label>Date *</label>
                                            <input type="text" class="form-control datetimepicker-input" value="<?php echo $getIncomeInfo['date']; ?>" readonly>

                                        </div>
                                        <div class="col-md-4 col-sm-6">
                                            <label for="client_name">Vehicle Number</label>
                                            <select id="client_name" class="select2 form-control" name="vehicle_no" readonly disabled>
                                                <option selected> <?php echo $getIncomeInfo['vehicle_no']; ?></option>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-4 col-sm-6">
                                            <label>Driver Name</label>
                                            <input  class="form-control" value="<?php echo $getIncomeInfo['driver_name']; ?>" readonly>
                                        </div> 
                                        
                                    </div>

                                    <div class="row">

                                        <div class="col-md-4 col-sm-6">
                                            <label> Load point</label>
                                            <input class="form-control" value="<?php echo $getIncomeInfo['load_point']; ?>" readonly>
                                        </div>

                                        <div class="col-md-4 col-sm-6">
                                            <label> Unload point</label>
                                            <input type="text" class="form-control" value="<?php echo $getIncomeInfo['unload_point']; ?>" readonly>
                                        </div>
                                        
                                        <div class="col-md-4 col-sm-6">
                                            <label for="category">Driver Mobile</label>
                                            <input class="form-control" value="<?php echo $getIncomeInfo['driver_mobile']; ?>" value=""  readonly>

                                        </div>

                                    </div>

                                </div>

                                
                                <!-----Customer & Payment Section!---->
                                <div class="border-st">

                                    <label class="center-label">Payment Section!</label>
                                    
                                    <div class="row">

                                        <div class="col-md-4 col-sm-6">
                                            <label for="category">Demurrage Time (Hour)</label>
                                            <input id="demurrage_time" type="text" name="demurrage_time" class="form-control" value="<?php echo $getIncomeInfo['demurrage_time']; ?>" placeholder="Demurrage Time" required>

                                        </div>

                                        <div class="col-md-4 col-sm-6">
                                            <label for="demurrage_rate">Demurrage Rate (Per hour)</label>
                                            <input id="demurrage_rate" type="text" name="demurrage_rate" class="form-control" value="<?php echo $getIncomeInfo['demurrage_rate']; ?>" placeholder="Demurrage Rate " required>

                                        </div>

                                        <div class="col-md-4 col-sm-6">
                                            <label for="demurrage_charge">Demurrage Charge </label>
                                            <input id="demurrage_charge" type="text" name="demurrage_charge" class="form-control"  value="<?php echo $getIncomeInfo['demurrage_charge']; ?>" placeholder="Demurrage Charge" readonly>

                                        </div>
                                    </div>
                                    
                                    <div class="row">

                                        <div class="col-md-6 col-sm-4">
                                            <label for="rent_amount">Rent Amount</label>
                                            <input id="rent_amount" type="text" name="rent_amount" class="form-control" placeholder="Rent Amount" value="<?php echo $getIncomeInfo['rent']; ?>" required>

                                        </div>
                                        

                                        <div class="col-md-6 col-sm-4">
                                            <label for="total_amount">Total Amount </label>
                                            <input id="total_amount" type="text" name="rent" class="form-control"  value="<?php echo $getIncomeInfo['rent']; ?>" placeholder="Total Amount" readonly>

                                        </div>
                                    </div>
                                    
                                    
                                </div>


                            </div>
                            <div class="card-footer">
                                <button type="submit" name="saveData" class="btn  bg-gradient-navy btn-lg">Update</button>
                            </div>
                        </form>

                    </div>

                </div>

            </div>

        </div>

    </section>

</div>



<script>
    

   document.addEventListener("DOMContentLoaded", () => {

    // Calculate Demarrage charge
    function calculateMileage() {
        const time = parseFloat(document.getElementById("demurrage_time").value) || 0;
        const rate = parseFloat(document.getElementById("demurrage_rate").value) || 0;
        
        const total = time * rate;
        document.getElementById("demurrage_charge").value = total.toFixed(2);
    }

    // Calculate the total cost based on various inputs
    function calculateTotal() {
        const demCharge = parseFloat(document.getElementById("demurrage_charge").value) || 0;
        const rent = parseFloat(document.getElementById("rent_amount").value) || 0;

        const totalCost = demCharge + rent; // Avoid division by zero
        document.getElementById("total_amount").value = totalCost.toFixed(2);
    }

    
    // Attach `input` event listeners for real-time updates
    document.querySelectorAll("#demurrage_time, #demurrage_rate, #demurrage_charge").forEach(input => {
        input.addEventListener("input", calculateMileage);
    });

    document.querySelectorAll("#demurrage_charge, #rent_amount, #demurrage_rate").forEach(input => {
        input.addEventListener("input", calculateTotal);
    });
       
});

    
</script>


<?php 
    include('include/footer.php');
?>

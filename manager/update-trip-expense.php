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
    $getTripExpense = $objOperationAdmin->getOwnTripById($req_id);
    $getExpenseInfo=mysqli_fetch_array($getTripExpense);


    if(isset($_POST['saveData'])){

        $saveTrip=$objOperationAdmin->Update_trip_expense($_POST,$req_id);
        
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
                    <h1>Update Trip Expense</h1>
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
                            <h3 class="card-title">Trip Expense Update</h3>


                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form id="newEventForm" enctype="multipart/form-data" method="post">

                            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                            <script>
                                <?php if ($result == "yes") { ?>
                                Swal.fire({
                                    // title: 'Success',
                                    text: 'Trip  Expense Update !',
                                    icon: 'success',
                                    confirmButtonText: 'OK',
                                    customClass: {
                                        popup: 'swal2-popup'
                                    }
                                }) .then((result) => {
                                            if (result.isConfirmed) {
                                                window.location.href = 'expense-list.php'; // Change to your success page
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
                                            <input type="text" class="form-control datetimepicker-input" value="<?php echo $getExpenseInfo['date']; ?>" readonly>

                                        </div>
                                        <div class="col-md-4 col-sm-6">
                                            <label for="client_name">Vehicle Number</label>
                                            <select id="client_name" class="select2 form-control" name="vehicle_no" readonly disabled>
                                                <option selected> <?php echo $getExpenseInfo['vehicle_no']; ?></option>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-4 col-sm-6">
                                            <label>Driver Name</label>
                                            <input  class="form-control" value="<?php echo $getExpenseInfo['driver_name']; ?>" readonly>
                                        </div> 
                                        
                                    </div>

                                    <div class="row">

                                        <div class="col-md-4 col-sm-6">
                                            <label> Load point</label>
                                            <input class="form-control" value="<?php echo $getExpenseInfo['load_point']; ?>" readonly>
                                        </div>

                                        <div class="col-md-4 col-sm-6">
                                            <label> Unload point</label>
                                            <input type="text" class="form-control" value="<?php echo $getExpenseInfo['unload_point']; ?>" readonly>
                                        </div>

                                        <div class="col-md-4 col-sm-6" hidden>
                                            <label> Distance</label>
                                            <input  id="distance" type="text" class="form-control" value="<?php echo $getExpenseInfo['distance']; ?>" readonly>
                                        </div>
                                        
                                        <div class="col-md-4 col-sm-6">
                                            <label for="category">Driver Mobile</label>
                                            <input class="form-control" value="<?php echo $getExpenseInfo['driver_mobile']; ?>" value=""  readonly>

                                        </div>

                                    </div>

                                </div>


                                <!----Running Cost Section!---->
                             <div class="border-st">

                                    <label class="center-label"> Running Cost Section!</label>
                                   
                          
                                        
                                        <div class="row">
                                            <div class="col-md-4 col-sm-4">
                                                <label for="Trip_Cost">Trip Cost</label>
                                                <input id="Trip_Cost" type="number" name="trip_cost" class="form-control" value="<?php echo $getExpenseInfo['trip_cost'];  ?>" placeholder="Trip Cost" oninput="calculateTotal()">
                                            </div>

                                            <div class="col-md-4 col-sm-4">
                                                <label for="Other">Other Cost</label>
                                                <input id="Other" type="number" name="run_other_cost" class="form-control" value="<?php echo $getExpenseInfo['run_other_cost'];  ?>" placeholder="Other Cost" oninput="calculateTotal()">
                                            </div>

                                            <div class="col-md-4 col-sm-4">
                                                <label for="total">Total</label>
                                                <input id="total" type="number" name="run_total" class="form-control" placeholder="Total" value="<?php echo $getExpenseInfo['run_total'];  ?>" readonly>
                                            </div>
                                        </div>

                                        <script>
                                        function calculateTotal() {
                                            let tripCost = parseFloat(document.getElementById('Trip_Cost').value) || 0;
                                            let otherCost = parseFloat(document.getElementById('Other').value) || 0;
                                            document.getElementById('total').value = tripCost + otherCost;
                                        }
                                        </script>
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

    // Calculate Mileage based on distance and fuel
    function calculateMileage() {
        const fuel = parseFloat(document.getElementById("req_fuel").value) || 0;
        const rate = parseFloat(document.getElementById("fuel_rate").value) || 0;
        
        const fuelCost = fuel * rate;
        document.getElementById("fuel_cost").value = fuelCost.toFixed(2);
    }

    // Calculate the total cost based on various inputs
    function calculateTotal() {
        const fuelCost = parseFloat(document.getElementById("fuel_cost").value) || 0;
        const driverComission = parseFloat(document.getElementById("driverComission").value) || 0;
        const commission = parseFloat(document.getElementById("Commision").value) || 0;
        const serviceCost = parseFloat(document.getElementById("service_cost").value) || 0;
        const fooding = parseFloat(document.getElementById("Fooding").value) || 0;
        const toll = parseFloat(document.getElementById("Toll").value) || 0;
        const nightGuard = parseFloat(document.getElementById("Night").value) || 0;
        const otherCost = parseFloat(document.getElementById("Other").value) || 0;
        const distance = parseFloat(document.getElementById("distance").value) || 0;

        const total = fuelCost + driverComission + commission + serviceCost + fooding + toll + nightGuard + otherCost;
        document.getElementById("total").value = total.toFixed(2);

        const perKm = distance > 0 ? total / distance : 0; // Avoid division by zero
        document.getElementById("per_km_cost").value = perKm.toFixed(2);
    }


    // Attach `input` event listeners for real-time updates
    document.querySelectorAll(" #req_fuel, #fuel_rate").forEach(input => {
        input.addEventListener("input", calculateMileage);
    });

    document.querySelectorAll("#required_fuel, #fuel_rate, #driverComission, #Commision, #service_cost, #Fooding, #Toll, #Night, #Other, #distance").forEach(input => {
        input.addEventListener("input", calculateTotal);
    });


});

    
</script>


<?php 
    include('include/footer.php');
?>

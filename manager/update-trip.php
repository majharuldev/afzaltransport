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


    //Driver Info Load 
    $getDriverList = $objOperationAdmin->getOwnVehicleDriverList(); 
    //Vehicle Info Load
    $getVehicle = $objOperationAdmin->getOwnVehicleList();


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
                    <h1>Trip Create</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">Trip Report</li>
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
                            <h3 class="card-title">Trip  Create Form</h3>


                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form id="newEventForm" enctype="multipart/form-data" method="post">

                            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                            <script>
                                <?php if ($result == "yes") { ?>
                                Swal.fire({
                                    // title: 'Success',
                                    text: 'Update Success !',
                                    icon: 'success',
                                    confirmButtonText: 'OK',
                                    customClass: {
                                        popup: 'swal2-popup'
                                    }
                                }) .then((result) => {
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
                            
                            <div class="card-body">

                                <!-----Trip & Distatination section!----->
                                <div class="border-sty">
                                    
                                      <label class="center-label"> Trip & Distatination section!</label>

                                    <div class="row">
                                        <div class="col-md-6 col-sm-4">
                                            <label for="tripdatetime">Date *</label>
                                            <div class="input-group date" id="tripdatetime" data-target-input="nearest">
                                                <input type="text" name="date"  class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#trip_date" value="<?php echo $getTripData['date']; ?>" placeholder="example: 15/07/2024">
                                                <div class="input-group-append" data-target="#tripdatetime" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group col-6">
                                            <label for="dealer_name">Trip Time</label>

                                            <input class="form-control" type="text" name="trip_time" value="<?php echo $getTripData['trip_time']; ?>" placeholder="trip time" />

                                        </div>
                                    </div>

                                    <div class="row">

                                        <div class="col-md-6 col-sm-4">
                                            <label for="price"> Load point</label>
                                            <input id="price" type="text" name="load_point" class="form-control" value="<?php echo $getTripData['load_point']; ?>" placeholder=" Load point">
                                        </div>

                                        <div class="col-md-6 col-sm-4">
                                            <label for="price"> Unload point</label>
                                            <input id="price" type="text" name="unload_point" class="form-control" value="<?php echo $getTripData['unload_point']; ?>" required placeholder="Unload point">
                                        </div>

                                    </div>

                                </div>
                                
                                <!-----Vehicle & Driver Information !----->
                                <div class="border-sty">

                                    <label class="center-label"> Vehicle &amp; Driver Information !</label>
                                    <div class="row">

                                        <div class="col-md-4 col-sm-4">
                                            <label for="driver_name">Driver Name</label>
                                            
                                            
                                            <select id="driver_name" class="select12 form-control" name="driver_name" required>
                                                <option value="<?php echo $getTripData['driver_name']; ?>" selected><?php echo $getTripData['driver_name']; ?></option>
                                                
                                                <?php while ($driverData = mysqli_fetch_array($getDriverList)) { if ($getTripData['driver_name'] != $driverData['driver_name']) { ?>
                    
                                                <option value="<?php echo $driverData['driver_name']; ?>"  data-id="<?php echo $driverData['driver_id']; ?>" data-mobile="<?php echo $driverData['driver_mobile']; ?>" >
                                                    <?php echo $driverData['driver_name']; ?>
                                                </option>
                                                
                                                <?php }}  ?>
                                            </select>
                                            
                                        </div>

                                        <div class="col-md-4 col-sm-4">
                                            <label for="driver_mobile">Driver Mobile</label>
                                            <input id="driver_mobile" type="text" name="driver_mobile" class="form-control" value="<?php echo $getTripData['driver_mobile']; ?>" required placeholder="Driver Mobile">
                                        </div>

                                        <div class="col-md-4 col-sm-4">
                                            <label for="price">Vehicle no</label>
                                            <select id="client_name" class="select12 form-control" name="vehicle_no" required>
                                                
                                                <option value="" ></option>
                                                
                                                <?php while ($vehicleData = mysqli_fetch_array($getVehicle)) { $vehicle_no = $vehicleData['vehicle_zone']."-".$vehicleData['vehicle_serial']." ".$vehicleData['vehicle_number']; ?>
                                                
                                                <option value="<?php echo $vehicleData['vehicle_zone']; ?>-<?php echo $vehicleData['vehicle_serial']; ?> <?php echo $vehicleData['vehicle_number']; ?>" data-vehicle-id="<?php echo $vehicleData['id']; ?>" <?php if ($getTripData['vehicle_no'] == $vehicle_no) echo "selected" ?>>
                                                    <?php echo $vehicleData['vehicle_zone']; ?> - <?php echo $vehicleData['vehicle_serial']; ?> <?php echo $vehicleData['vehicle_number']; ?>
                                                </option>
                                                
                                                <?php } ?>
                                            </select>
                                        </div>

                                    </div>

                                </div>

                                <!----Running Cost Section!---->
                               <div class="border-st">

                                    <label class="center-label"> Running Cost Section!</label>
                                   
                          
                                        
                                        <div class="row">
                                            <div class="col-md-4 col-sm-4">
                                                <label for="Trip_Cost">Trip Cost</label>
                                                <input id="Trip_Cost" type="number" name="trip_cost" class="form-control" value="<?php echo $getTripData['trip_cost'];  ?>" placeholder="Trip Cost" oninput="calculateTotal()">
                                            </div>

                                            <div class="col-md-4 col-sm-4">
                                                <label for="Other">Other Cost</label>
                                                <input id="Other" type="number" name="run_other_cost" class="form-control" value="<?php echo $getTripData['run_other_cost'];  ?>" placeholder="Other Cost" oninput="calculateTotal()">
                                            </div>

                                            <div class="col-md-4 col-sm-4">
                                                <label for="total">Total</label>
                                                <input id="total" type="number" name="run_total" class="form-control" placeholder="Total" value="<?php echo $getTripData['run_total'];  ?>" readonly>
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
                                
                                   <div class="border-st">

                                    <label class="center-label"> Damarage Section!</label>
                                   
                          
                                        
                                        <div class="row">
                                            <div class="col-md-4 col-sm-4">
                                                <label for="Trip_Cost">Damarage Day</label>
                                                <input id="damarage_day" type="number" name="demurrage_time"  class="form-control" placeholder="Trip Cost" oninput="calculateDTotal()" value="<?php echo $getTripData['demurrage_time'] ;?>">
                                            </div>

                                            <div class="col-md-4 col-sm-4">
                                                <label for="Other">Damarage rate</label>
                                                <input id="d_rate" type="number" name="demurrage_rate" class="form-control" placeholder="Other Cost" value="<?php echo $getTripData['demurrage_rate']; ?>" oninput="calculateDTotal()">
                                            </div>
                                           
                                            <div class="col-md-4 col-sm-4">
                                                <label for="total"> Damarage  Total </label>
                                                <input id="d_total" type="number" name="demurrage_charge" class="form-control" placeholder="Total"  value="<?php echo $getTripData['demurrage_charge']; ?>"  readonly>
                                            </div>
                                        </div>

                                        <script>
                                        function calculateDTotal() {
                                            let day = parseFloat(document.getElementById('damarage_day').value) || 0;
                                            let drate = parseFloat(document.getElementById('d_rate').value) || 0;
                                            document.getElementById('d_total').value = day * drate;
                                        }
                                        </script>

                                </div>
                                
                                <!-----Customer & Payment Section!---->
                                <div class="border-st">

                                    <label class="center-label"> Customer &amp; Payment Section!</label>
                                    
                                    <div class="row">

                                        <div class="col-md-4 col-sm-4">
                                            <label for="category">Customer Name</label>
                                            <input type="text" name="customer_name" class="form-control" value="<?php echo $getTripData['customer_name']; ?>" required placeholder="Customer name">

                                        </div>

                                        <div class="col-md-4 col-sm-4">
                                            <label for="category">Rent Amount</label>
                                            <input type="text" name="rent" class="form-control" value="<?php echo $getTripData['rent']; ?>" required >

                                        </div>

                                        <div class="col-md-4 col-sm-4">
                                            <label for="category">Advance Payment</label>
                                            <input type="text" name="advance_pay" class="form-control" value="<?php echo $getTripData['advance_pay']; ?>" placeholder="Advance payment">

                                        </div>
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


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function(){
        $('#driver_name').change(function(){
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


     <!--  first section calculated-->

<script>
    

   document.addEventListener("DOMContentLoaded", () => {

    // Calculate Mileage based on distance and fuel
    function calculateMileage() {
        const distance = parseFloat(document.getElementById("distance").value) || 0;
        const fuel = parseFloat(document.getElementById("req_fuel").value) || 0;
        const rate = parseFloat(document.getElementById("fuel_rate").value) || 0;
        
        const fuelCost = fuel * rate;
        const mileage = fuel > 0 ? distance / fuel : 0; // Avoid division by zero
        document.getElementById("millage").value = mileage.toFixed(2);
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

    // Calculate fixed costs (e.g., salary, depreciation)
    function calculateFixedCostTotal() {
        const salary = parseFloat(document.getElementById("salary").value) || 0;
        const staffSalary = parseFloat(document.getElementById("staf_salary").value) || 0;
        const rmCost = parseFloat(document.getElementById("rm").value) || 0;
        const depreciation = parseFloat(document.getElementById("Depriciation").value) || 0;
        const renewalCost = parseFloat(document.getElementById("Renewal").value) || 0;
        const bankInterest = parseFloat(document.getElementById("bank").value) || 0;
        const otherCost = parseFloat(document.getElementById("Other_cost").value) || 0;

        const totalFixedCost = salary + staffSalary + rmCost + depreciation + renewalCost + bankInterest + otherCost;
        document.getElementById("total_two").value = totalFixedCost.toFixed(2);
    }

    // Calculate the Grand Total and cost per km
    function calculateGrandTotalAndCostPerKM() {
        const totalOne = parseFloat(document.getElementById("total").value) || 0;
        const totalTwo = parseFloat(document.getElementById("total_two").value) || 0;
        const grandTotal = totalOne + totalTwo;
        document.getElementById("grand_t").value = grandTotal.toFixed(2);

        const goods = parseFloat(document.getElementById("t_goods").value) || 0;
        const distance = parseFloat(document.getElementById("distance").value) || 0;

        const costPerKm = distance > 0 ? grandTotal / distance : 0; // Avoid division by zero
        document.getElementById("cost_per_km").value = costPerKm.toFixed(2);

        const costMT = goods > 0 ? grandTotal / goods : 0; // Avoid division by zero
        document.getElementById("cost_mt").value = costMT.toFixed(2);
    }

    // Attach `input` event listeners for real-time updates
    document.querySelectorAll("#distance, #req_fuel, #fuel_rate").forEach(input => {
        input.addEventListener("input", calculateMileage);
    });

    document.querySelectorAll("#fuel, #driverComission, #Commision, #service_cost, #Fooding, #Toll, #Night, #Other, #distance").forEach(input => {
        input.addEventListener("input", calculateTotal);
    });

    document.querySelectorAll("#salary, #staf_salary, #rm, #Depriciation, #Renewal, #bank, #Other_cost").forEach(input => {
        input.addEventListener("input", calculateFixedCostTotal);
    });

    document.querySelectorAll("#total, #total_two, #t_goods, #distance").forEach(input => {
        input.addEventListener("input", calculateGrandTotalAndCostPerKM);
    });

});

    
</script>


<?php 
    include('include/footer.php');
?>

<?php 
    include('include/header.php');
?>

<?php

    
    $zoneBengali = "";
    $serialBengali = ""; 
    $numberBengali = "";

    // Function to convert English text to Bengali
    
   

    $getVeicleList = $objOperationAdmin->getVendorVehicleList(0);;


?>

<style>
    thead th {
        background-color: #11375b; /* Blue */
        color: white;
        text-align: center;
    }
    
    .btn-navy {
    background-color: #11375b; /* Custom Navy Color */
    color: white;
    border: none;
    }

    .btn-navy:hover {
    background-color: #003366; /* Darker shade for hover effect */
    }
    </style>

    <style>
        .custom-swal-popup {
            max-width: 400px;
            /* Adjust width */
            padding: 20px;
            /* Adjust padding */
            font-size: 1.1rem;
            /* Adjust overall font size */
        }

        .custom-swal-title {
            font-size: 1.5rem;
            /* Adjust title font size */
        }

        .custom-swal-content {
            font-size: 1.2rem;
            /* Adjust content font size */
        }
    </style>


            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

                <?php if (isset($_SESSION['message'])): ?>
                <script>
                    Swal.fire({
                        icon: '<?= $_SESSION['message_type'] == "success" ? "success" : "error" ?>',
                        title: '<?= $_SESSION['message_type'] == "success" ? "Deleted!" : "Oops!" ?>',
                        text: '<?= $_SESSION['message'] ?>',
                        confirmButtonColor: '#3085d6'
                    });
                </script>
                <?php
                    unset($_SESSION['message']);
                    unset($_SESSION['message_type']);
                endif;
                ?>

   
        <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Vehicle List</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="./">Home</a></li>
                                <li class="breadcrumb-item active">Vehicle List</li>
                            </ol>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">

                            <!-- /.card -->

                            <div class="card">
                                <div class="card-header">
                                    <div class="row align-items-center" style="display: flex; width: 100%;">
                                        <h3 class="card-title">All Vehicle Information</h3>
                                        <a href="add-own-vehicle.php" style="margin-left: auto;">
                                            <button class="ml-auto btn btn-navy">Add <i class="nav-icon fa ion-plus"></i></button>
                                        </a>
                                    </div>
                                </div>
                                
                                <!-- /.card-header -->
                                <div class="card-body">
                                    <table id="example1" class="table table-bordered table-striped">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>ID</th>
                                                <th>Vendor</th>
                                                <th>Vehicle</th>
                                                <th>Category</th>
                                                <th>Size</th>
                                                <th>Regi. No</th>
                                                <th hidden> lastTrip</th>
                                                <th hidden>Trip</th>
                                                <th hidden>Trip</th>
                                                <th hidden>Trip</th>
                                                <th hidden>Trip</th>
                                                <th hidden>Trip</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $rowCount= 1; while($vehicleData=mysqli_fetch_array($getVeicleList)){ ?>

                                            <tr data-id="<?php echo $vehicleData['id']; ?>">
                                                <td><?php echo $rowCount; ?></td>
                                                <td class="vendor-name"><?php $id= $vehicleData['vendor_id']; 
                                                          $getVendorInfo = $objOperationAdmin->getVendorNameById($id);
                                                          echo $getVendorInfo; ?>
                                                </td>
                                                <td class="vehicle-name"><?php echo $vehicleData['vehicle_name'] ?></td>
                                                <td class="vehicle-category"><?php echo $vehicleData['vehicle_category'] ?></td>
                                                <td class="vehicle-size"><?php echo $vehicleData['vehicle_size'] ?></td>
                                                <td class="vehicle-reg"><?php 
                                                        $combinedText = $vehicleData['vehicle_zone'] . "-" . $vehicleData['vehicle_serial'] . "  " . $vehicleData['vehicle_number'];
                                                        // Convert the combined text to Bengali
                                                      
                                                        echo $combinedText;                                   
                                                    ?>
                                                </td>

                                                <td class="vehicle-last-trip" hidden><?php echo 
                                                       $vehicleData['last_trip'];
                                                         ?>
                                                </td>
                                                <td class="vehicle-trip" hidden><a href="vehicle-trip-report.php?vehicle_id=<?php echo $vehicleData['id']; ?>"><?php echo $vehicleData['no_trip']; ?></a> </td>
                                                <td class="vehicle-status">
                                                    <?php if($vehicleData['vehicle_status']=="0") { ?>
                                                    <span class="badge badge-warning">Disable</span>
                                                    <?php } else if($vehicleData['vehicle_status']=="1"){ ?>
                                                    <span class="badge badge-success">Active</span>
                                                    <?php }  ?>
                                                </td>


                                                <td class="reg-date" hidden> <?php  echo $vehicleData['reg_date'];?></td>
                                                <td class="fit-date" hidden> <?php  echo $vehicleData['fitnes_date'];?></td>
                                                <td class="road-date" hidden> <?php  echo $vehicleData['route_permit_date'];?></td>
                                                <td class="tax-date" hidden> <?php  echo $vehicleData['tax_date'];?></td>

                                                <td>
                                                    <div class="btn-group">

                                                        <a href="update-vehicle.php?user_id=<?php echo $vehicleData['id'] ?>"><button type="button" class="btn bg-gradient-success btn-sm">
                                                                <i class="fas fa-edit"></i>
                                                            </button></a>

                                                        <a class="ml-1"><button type="button" class="btn bg-gradient-info btn-sm" data-toggle="modal" data-target="#modal-default" onclick="sendStrings('<?php echo $vehicleData['id']; ?>')">
                                                                <i class="fas fa-eye"></i>
                                                            </button></a>

                                                        <a class="ml-1"><button type="button" class="btn bg-gradient-danger  btn-sm" onclick="confirmDelete('<?php echo $vehicleData['id']; ?>')">
                                                                <i class="fas fa-trash"></i>
                                                            </button></a>


                                                    </div>
                                                </td>
                                            </tr>
                                            <?php $rowCount++; } ?>


                                        </tbody>
                                    </table>

                                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                    <script>
                                        function confirmDelete(Id) {
                                            Swal.fire({
                                                title: 'Are you sure?',
                                                text: "You won't be able to revert this!",
                                                icon: 'warning',
                                                showCancelButton: true,
                                                confirmButtonColor: '#d33',
                                                cancelButtonColor: '#3085d6',
                                                confirmButtonText: 'Yes, delete it!',
                                                cancelButtonText: 'Cancel',
                                                customClass: {
                                                    popup: 'custom-swal-popup', // Add custom class for popup
                                                    title: 'custom-swal-title', // Add custom class for title
                                                    content: 'custom-swal-content' // Add custom class for content
                                                }
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    // Redirect to the deletion action
                                                    window.location.href = "admin_action.php?vehicle_status=delete&&id=" + Id;
                                                }
                                            });
                                        }
                                    </script>

                                    <!-- Add the custom CSS -->

                                </div>
                                <!-- /.card-body -->
                            </div>
                            <!-- /.card -->
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- /.row -->
                </div>
                
                
                <div class="modal fade" id="modal-default">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Vehicle Information</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th style="width: 170px">Vendor Name</th>
                                            <td id="modal-vendorname">username</td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Vehicle name</th>
                                            <td id="modal-vehicle">mobile</td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Category</th>
                                            <td id="modal-category">Category</td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Size</th>
                                            <td id="modal-size">Size</td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Regi. No</th>
                                            <td id="modal-regi-no">Work Area</td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Route Permit</th>
                                            <td id="modal-route-date">0</td>
                                        </tr> 
                                        <tr>
                                            <th style="width: 170px">Tax Token</th>
                                            <td id="modal-tax-date">0</td>
                                        </tr>
                                        <tr hidden>
                                            <th style="width: 170px">Total Trip</th>
                                            <td id="modal-total-trip">0</td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Reg Date</th>
                                            <td id="modal-start-service">0</td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Status</th>
                                            <td id="modal-status">Active</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="modal-footer" style="margin-top:-15px;">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                    <!-- /.modal-dialog -->
                </div>
                
                
            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->

      <script>
function sendStrings(id) {
    // Fetch data from the table row
    let row = document.querySelector('tr[data-id="' + id + '"]');
    
    let vendorName = row.querySelector('.vendor-name').innerText;
    let vehicleName = row.querySelector('.vehicle-name').innerText;
    let vehicleCategory = row.querySelector('.vehicle-category').innerText;
    let vehicleSize = row.querySelector('.vehicle-size').innerText;
    let vehicleReg = row.querySelector('.vehicle-reg').innerText;
    let regDate = row.querySelector('.reg-date').innerText;
    let routeDate = row.querySelector('.road-date').innerText;
    let taxDate = row.querySelector('.tax-date').innerText;
    let status = row.querySelector('.vehicle-status').innerText;
    let totalTrip = row.querySelector('.vehicle-trip').innerText;
    // last trip field is hidden, but no modal id was available, so skipping it

    // Set values in the modal
    document.getElementById('modal-vendorname').innerText = vendorName;
    document.getElementById('modal-vehicle').innerText = vehicleName;
    document.getElementById('modal-category').innerText = vehicleCategory;
    document.getElementById('modal-size').innerText = vehicleSize;
    document.getElementById('modal-regi-no').innerText = vehicleReg;
    document.getElementById('modal-start-service').innerText = regDate;
    document.getElementById('modal-route-date').innerText = routeDate;
    document.getElementById('modal-tax-date').innerText = taxDate;
    document.getElementById('modal-status').innerText = status;
    document.getElementById('modal-total-trip').innerText = totalTrip;
}
</script>


<?php 
    include('include/footer.php');
?>
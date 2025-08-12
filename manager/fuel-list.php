<?php 
    include('include/header.php');
?>



<?php

    $d_id= "";
    $status = "";
    
    if(isset($_GET['dealer_id'])){
        $d_id = $_GET['dealer_id'];
    }

    if(isset($_GET['status'])){
        $status = $_GET['status'];
    }
    else{
        $status = "All";
    }



    $getAllReport = $objOperationAdmin->getFuelHistroy(); 

?>

   
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">

        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1> Fuel History</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="./">Home</a></li>
                            <li class="breadcrumb-item active">Fuel</li>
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

                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                        <script>
                            <?php if ($result == "yes") { ?>
                            Swal.fire({
                                text: ' Report Updated!',
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = 'trip-list.php'; // Redirect to success page
                                }
                            });
                            <?php } else if (  (!$resutl) && $result == "no") { ?>
                            Swal.fire({
                                title: 'Error',
                                text: 'Something went wrong.',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                            <?php } ?>
                        </script>

                        <div class="card">
                            <div class="card-header">
                                
                                 <div class="row align-items-center" style="display: flex; width: 100%;">
                                       
                                        <a href="fuel-create.php" style="margin-left: auto;">
                                            <button class="ml-auto btn bg-gradient-navy">Add<i class="nav-icon fa ion-plus" style="margin-left:5px;"></i>  </button>
                                        </a>
                                    </div>
                              
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">

                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Driver Name</th>
                                            <th>Vehicle Name</th>
                                            <th>Fuel Type </th>
                                            <th>Fueling Date& Time</th>
                                            <th>Gallan/Liter</th>
                                            <th>Cost Per Ltr</th>
                                            <th>Total Cost</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $rowNumber = 1; while($tripData=mysqli_fetch_array($getAllReport)){ ?>
                                        <tr data-id="<?php echo $tripData['id']; ?>">
                                            <td><?php echo $tripData['id']; ?></td>
                                           
                                         
                                            <td class="trip-driver-name"><?php echo $tripData['driver_name'] ?></td>
                                            <td class="trip-driver-mobile"><?php echo $tripData['vehicle_no'] ?></td>
                                            <td class="trip-vehicle-no"><?php echo $tripData['fuel_type']; ?></td>
                                            <td class="trip-product-type"><?php echo $tripData['date']; ?></td>
                                            <td class="trip-product-qty"><?php echo $tripData['liters_of_fuel']; ?></td>
                                            <td class="trip-product-qty"><?php echo $tripData['cost_per_liter']; ?></td>
                                        <td class="trip-date"><?php echo $tripData['total_cost']; ?></td>

                                            <td>

                                                <div class="btn-group">
                                                   
                                                    <a href="update-fuel.php?user_id=<?php echo $tripData['id']; ?>"><button type="button" class="btn bg-gradient-info btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                          
                                                        </button>
                                                    </a>
                                                  
                                                  
                                                <button type="button" class="btn bg-gradient-danger btn-sm" onclick="confirmDelete('<?php echo $tripData['id']; ?>')">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                </div>

                                            </td>

                                        </tr>
                                        <?php $rowNumber++; } ?>

                                    </tbody>

                                </table>
                            </div>

                        </div>

                    </div>

                </div>

            </div>
            
                <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
                            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                            <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
                            
                            
                            <script>
                                $(document).ready(function() {
                                    $('#example1').DataTable(); // Initialize DataTables
                                });

                                function confirmDelete(Id) {
                                    Swal.fire({
                                        title: 'Are you sure?',
                                        text: "You won't be able to revert this!",
                                        icon: 'warning',
                                        showCancelButton: true,
                                        confirmButtonColor: '#d33',
                                        cancelButtonColor: '#3085d6',
                                        confirmButtonText: 'Yes, delete it!',
                                        cancelButtonText: 'Cancel'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href = "admin_action.php?fuel=delete&&id=" + Id;
                                        }
                                    });
                                }
                            </script>
            
                <!-----Popup Model------>
                <div class="modal fade" id="modal-default">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Trip Information</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th style="width: 160px">Date</th>
                                            <td id="modal-username"></td>
                                        </tr>
                                        <tr>
                                            <th style="width: 160px">Driver Name</th>
                                            <td id="modal-mobile"></td>
                                        </tr>
                                        <tr>
                                            <th style="width: 160px">Driver Mobile</th>
                                            <td id="modal-email"></td>
                                        </tr>
                                        <tr>
                                            <th style="width: 160px">Vehicle No</th>
                                            <td id="modal-rent-category"></td>
                                        </tr>
                                        <tr>
                                            <th style="width: 160px">Product Type</th>
                                            <td id="modal-work-area"></td>
                                        </tr>
                                        <tr>
                                            <th style="width: 160px">Product Qty</th>
                                            <td id="modal-total-vehicle">0</td>
                                        </tr>
                                        <tr>
                                            <th style="width: 160px">Chalan No</th>
                                            <td id="modal-total-trip">0</td>
                                        </tr>
                                        <tr>
                                            <th style="width: 160px">Note</th>
                                            <td id="modal-note" class="text-success">0</td>
                                        </tr>
                                        <tr>
                                            <th style="width: 160px">Status</th>
                                            <td id="modal-join">0</td>
                                        </tr>
                                        <tr hidden>     <!---Next update Chalan Image Show---->
                                            <td colspan="2"><img style="display: block; margin: auto; max-width: 100%; max-height: 150px; width: auto; height: auto;" src="upload/chalan/DealerId-2-12-09-2024_13-07-06.png"></td>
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

    </div>

    <script>
        function sendStrings(id) {
            // Fetch data from the table row
            let row = document.querySelector('tr[data-id="' + id + '"]');
            let trip_date = row.querySelector('.trip-date').innerText;
            let trip_driver_name = row.querySelector('.trip-driver-name').innerText;
            let trip_driver_mobile = row.querySelector('.trip-driver-mobile').innerText;
            let trip_vehicle_no = row.querySelector('.trip-vehicle-no').innerText;
            let trip_product_type = row.querySelector('.trip-product-type').innerText;
            let trip_product_qty = row.querySelector('.trip-product-qty').innerText;
            let trip_chalan = row.querySelector('.trip-chalan').innerText;
            let trip_note = row.querySelector('.trip-note').innerText;
            let trip_status = row.querySelector('.trip-status').innerText;

            // Set the values in the modal
            document.getElementById('modal-username').innerText = trip_date;
            document.getElementById('modal-mobile').innerText = trip_driver_name;
            document.getElementById('modal-email').innerText = trip_driver_mobile;
            document.getElementById('modal-rent-category').innerText = trip_vehicle_no;
            document.getElementById('modal-work-area').innerText = trip_product_type;
            document.getElementById('modal-total-vehicle').innerText = trip_product_qty;
            document.getElementById('modal-total-trip').innerText = trip_chalan;
            document.getElementById('modal-note').innerText = trip_note;
            document.getElementById('modal-join').innerText = trip_status;
        }
    </script>



<?php 
    include('include/footer.php');
?>
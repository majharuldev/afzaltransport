<?php 
    include('include/header.php');
?>

<?php
    $getOwnVehicleDriverList = $objOperationAdmin->getOwnVehicleDriverList();
?>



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
                            <h1>Own Vehicle Driver List</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="./">Home</a></li>
                                <li class="breadcrumb-item active">Driver List</li>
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
                                        <h3 class="card-title">All Driver Information </h3>
                                        <a href="add-vehicle-driver.php" style="margin-left: auto;">
                                            <button class="ml-auto btn bg-gradient-navy">Add<i class="nav-icon fa ion-plus" style="margin-left:5px"></i></button>
                                        </a>
                                    </div>
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body">
                                    <table id="example1" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th style="width:75px;">Name</th>
                                                <th>Mobile</th>
                                                <th style="width:90px;">Address</th>
                                                <th>Emergency</th>
                                                <th>Licence</th>
                                                <th> Expired</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                                <th hidden></th>
                                                <th hidden></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $rowNumber=1; while($driverData=mysqli_fetch_array($getOwnVehicleDriverList)){ ?>
                                            <tr data-id="<?php echo $driverData['driver_id']; ?>">
                                                
                                                 <td><?php echo $rowNumber++; ?></td>
                                                <td class="name"><?php echo $driverData['driver_name']; ?></td>
                                                <td class="mobile"><?php echo $driverData['driver_mobile'] ?></td>
                                                
                                                <td class="address"><?php echo $driverData['driver_address']; ?></td>
                                                <td class="emergency"><?php echo $driverData['emergency_contact']; ?></td>
                                                
                                                <td class="licence"><?php echo $driverData['driving_licence']; ?></td>
                                                <td class="licence_expire"><?php echo $driverData['licence_expire']; ?></td>
                                                <td class="status">
                                                    <?php if($driverData['status']=="0") { ?>
                                                    <span class="badge badge-warning">Disable</span>
                                                    <?php } else if($driverData['status']=="1"){ ?>
                                                    <span class="badge badge-success">Active</span>
                                                    <?php }  ?>
                                                </td>
                                                <td class="nid" hidden><?php echo $driverData['driver_nid_number']; ?></td>
                                                <td class="note" hidden>
                                                </td>
                                                
                                                <td>
                                                    <div class="btn-group">
                                                        <a href="update-vehicle-driver.php?driver_id=<?php echo $driverData['driver_id'] ?>"><button type="button" class="btn bg-gradient-success btn-sm">
                                                            <i class="fas fa-edit"></i>
                                                        </button></a>

                                                        <a class="ml-1"><button type="button" class="btn bg-gradient-info btn-sm" data-toggle="modal" data-target="#modal-default" onclick="sendStrings('<?php echo $driverData['driver_id']; ?>')">
                                                            <i class="fas fa-eye"></i>
                                                        </button></a>

                                                        <a class="ml-1"><button type="button" class="btn bg-gradient-danger  btn-sm" onclick="confirmDelete('<?php echo $driverData['driver_id']; ?>')">
                                                            <i class="fas fa-trash"></i>
                                                        </button></a>
                                                        
                                                       
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php } ?>
                                            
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
                                                                         window.location.href = "admin_action.php?driver_status=delete&&id=" + Id;
                                                                    }
                                                                });
                                                            }
                                                        </script>

                                                        <!-- Add the custom CSS -->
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
                                                        
                                </div>
                                <!-- /.card-body -->
                            </div>
                            
                        </div>
                    </div>
                </div>
                
                <!-----Dealer popup Model-Xl----->
                <div class="modal fade" id="modal-default">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Driver Information</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th style="width: 170px">Name</th>
                                            <td id="modal-name">username</td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Mobile</th>
                                            <td id="modal-mobile">mobile</td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Emergency Contact</th>
                                            <td id="modal-emergency">Emergency</td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Address</th>
                                            <td id="modal-address">Address</td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">NID</th>
                                            <td id="modal-nid">Size</td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Licence No.</th>
                                            <td id="modal-licence">Work Area</td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Licence Expire</th>
                                            <td id="modal-expire">0</td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Note</th>
                                            <td id="modal-note">0</td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Status</th>
                                            <td id="modal-status">Active</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn bg-gradient-navy" data-dismiss="modal">Close</button>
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

    <!-- Bootstrap Switch -->
    <script src="plugins/bootstrap-switch/js/bootstrap-switch.min.js"></script>
        <script>
            function sendStrings(id) {
                // Fetch data from the table row
                let row = document.querySelector('tr[data-id="' + id + '"]');
                
                let name = row.querySelector('.name').innerText;
                let mobile = row.querySelector('.mobile').innerText;
                let address = row.querySelector('.address').innerText;
                let emergency = row.querySelector('.emergency').innerText;
                let licence = row.querySelector('.licence').innerText;
                let licence_expire = row.querySelector('.licence_expire').innerText;
                let nid = row.querySelector('.nid').innerText;
                let note = row.querySelector('.note').innerText;
                let status = row.querySelector('.status').innerText;

                // Set the values in the modal
                document.getElementById('modal-name').innerText = name;
                document.getElementById('modal-mobile').innerText = mobile;
                document.getElementById('modal-emergency').innerText = emergency;
                document.getElementById('modal-address').innerText = address;
                document.getElementById('modal-nid').innerText = nid;
                document.getElementById('modal-licence').innerText = licence;
                document.getElementById('modal-expire').innerText = licence_expire;
                document.getElementById('modal-note').innerText = note;
                document.getElementById('modal-status').innerText = status;
            }
        </script>


<?php 
    include('include/footer.php');
?>
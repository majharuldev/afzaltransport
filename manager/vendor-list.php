<?php 
    include('include/header.php');
?>

<?php
    $getVendorList = $objOperationAdmin->getVendorList();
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

   
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Vendor List</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="./">Home</a></li>
                                <li class="breadcrumb-item active">Vendor List</li>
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
                                        <h3 class="card-title">All Vendor Information</h3>
                                        <a href="add-vendor.php" style="margin-left: auto;">
                                            <button class="btn btn-navy"><i class="nav-icon fa ion-person-add" style="margin-right:5px;"></i> Add Vendor</button>
                                        </a>
                                    </div>
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body">
                                    <table id="example1" class="table table-bordered table-striped">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Sl</th>
                                                <th>Name</th>
                                                <th>Mobile</th>
                                                <th>RentCate</th>
                                                <th>Vehicle</th>
                                                <th hidden>email</th>
                                                <th>Trip</th>
                                                <th>Joindate</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $rowCount= 1; while($userData=mysqli_fetch_array($getVendorList)){ ?>
                                            <tr data-id="<?php echo $userData['id']; ?>">
                                                <td><?php echo $rowCount ++; ?></td>
                                                <td class="vendor-name"><?php echo $userData['vendor_name']; ?></td>
                                                <td class="vendor-mobile"><?php echo $userData['vendor_mobile']; ?></td>
                                                <td class="vendor-email" hidden><?php echo $userData['vendor_email']; ?></td>
                                                <td class="vendor-rent-cate"><?php echo $userData['rent_cate']; ?></td>
                                                
                                                <td class="vendor-vehicle"><a href="vehicle-list.php?vendor_id=<?php echo $userData['id']; ?>"><?php echo $userData['no_vehicle']; ?></a></td>
                                                <td class="vendor-trip"><?php echo $userData['no_trip']; ?></td>
                                                <td class="vendor-join"><?php echo $userData['join_date']; ?></td>
                                                <td class="vendor-status">
                                                    <?php if($userData['status']=="0") { ?>
                                                    <span class="badge badge-warning">Disable</span>
                                                    <?php } else if($userData['status']=="1"){ ?>
                                                    <span class="badge badge-success">Active</span>
                                                    <?php }  ?>
                                                </td>

                                                <td>
                                                    <div class="btn-group">
                                                        <a class="ml-0" href="update-vendor.php?user_id=<?php echo $userData['id'] ?>"><button type="button" class="btn bg-gradient-success btn-sm">
                                                                <i class="fas fa-edit"></i>
                                                            </button></a>
                                                      
                                                        <a class="ml-1"><button type="button" class="btn bg-gradient-danger  btn-sm" onclick="confirmDelete('<?php echo $userData['id']; ?>')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </a>
                                  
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
                                                                         window.location.href = "admin_action.php?vendor_status=delete&&id=" + Id;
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
                            <!-- /.card -->
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- /.row -->
                </div>
                
                
                <!-----Popup Model------>
                <div class="modal fade" id="modal-default">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title ">Vendor Information</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close" class="">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th style="width: 170px">Name</th>
                                            <td id="modal-username"></td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Mobile</th>
                                            <td id="modal-mobile"></td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Email</th>
                                            <td id="modal-email"></td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Rent Category</th>
                                            <td id="modal-rent-category"></td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Work Area</th>
                                            <td id="modal-work-area"></td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Total Vehicle</th>
                                            <td id="modal-total-vehicle">0</td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Total Trip</th>
                                            <td id="modal-total-trip">0</td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Join</th>
                                            <td id="modal-join">0</td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Status</th>
                                            <td id="modal-status"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="modal-footer" style="margin-top:-15px;">
                                <button type="button" class="btn btn bg-gradient-navy" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                    <!-- /.modal-dialog -->
                </div>
                
                
            </section>
            <!-- /.content -->
        </div>


        <script>
            function sendStrings(id) {
                // Fetch data from the table row
                let row = document.querySelector('tr[data-id="' + id + '"]');
                let name = row.querySelector('.vendor-name').innerText;
                let mobile = row.querySelector('.vendor-mobile').innerText;
                let email = row.querySelector('.vendor-email').innerText;
                let rentCategory = row.querySelector('.vendor-rent-cate').innerText;
                let workArea = row.querySelector('.vendor-work-area').innerText;
                let totalVehicle = row.querySelector('.vendor-vehicle').innerText;
                let totalTrip = row.querySelector('.vendor-trip').innerText;
                let vendorJoin = row.querySelector('.vendor-join').innerText;
                let status = row.querySelector('.vendor-status').innerText;

                // Set the values in the modal
                document.getElementById('modal-username').innerText = name;
                document.getElementById('modal-mobile').innerText = mobile;
                document.getElementById('modal-email').innerText = email;
                document.getElementById('modal-rent-category').innerText = rentCategory;
                document.getElementById('modal-work-area').innerText = workArea;
                document.getElementById('modal-total-vehicle').innerText = totalVehicle;
                document.getElementById('modal-total-trip').innerText = totalTrip;
                document.getElementById('modal-join').innerText = vendorJoin;
                document.getElementById('modal-status').innerText = status;
            }
        </script>


<?php 
    include('include/footer.php');
?>
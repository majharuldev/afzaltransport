<?php 
    include('include/header.php');
?>

<?php
    $getUserList = $objOperationAdmin->getAllUserInfo();
?>
   
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Users</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="./">Home</a></li>
                                <li class="breadcrumb-item active">Users List</li>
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
                                        <h3 class="card-title">Users Information</h3>
                                        <a href="add-user.php" style="margin-left: auto;">
                                            <button class="ml-auto btn btn bg-gradient-navy"><i class="nav-icon fa ion-person-add" style="margin-right:5px;"></i> Add User</button>
                                        </a>
                                    </div>
                                </div>
                                
                                <!-- /.card-header -->
                                <div class="card-body">
                                    <table id="example1" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Username</th>
                                                <th>Full Name</th>
                                                <th>Mobile</th>
                                                <th>Email</th>
                                                <th>Type</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                                <th hidden></th>
                                                <th hidden></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $rowCount = 1; while($userData=mysqli_fetch_array($getUserList)){ 
                                                  
                                            ?>
                                            <tr data-id="<?php echo $userData['id']; ?>">
                                                <td><?php echo $rowCount; ?></td>
                                                <td class="user_name"><?php echo $userData['user_name']; ?></td>
                                                <td class="full_name"><?php echo $userData['full_name']; ?></td>
                                                <td class="phone"><?php echo $userData['phone']; ?></td>
                                                <td class="email"><?php echo $userData['email']; ?></td>
                                                <td class="type"><?php echo $userData['type']; ?></td>
                                                <td class="status"><?php echo $userData['status'] == 1 ? 'Active' : 'Inactive'; ?></td>
                                             
                                                <td class="created" hidden><?php echo $userData['created_at']; ?></td>
                                                <td class="updated" hidden><?php echo $userData['updated_at']; ?></td>
                                                
                                                <td>
                                                    <div class="btn-group">
                                                        <a class="ml-0" href="update-user.php?user_id=<?php echo $userData['id'] ?>"><button type="button" class="btn bg-gradient-success btn-sm">
                                                                <i class="fas fa-edit"></i>
                                                            </button></a>
                                                        <a class="ml-1">
                                                            <button type="button" class="btn bg-gradient-info btn-sm" data-toggle="modal" data-target="#modal-default" onclick="sendStrings('<?php echo $userData['id']; ?>')">
                                                                <i class="fas fa-eye"></i>
                                                            </button>
                                                        </a>

                                                        <?php if($userData['type'] !="admin"){
                                                                if($userData['status']==0) { ?>
                                                                <a href="admin_action.php?user_account=unlock&&id=<?php echo $userData['id']; ?>" class="ml-1">
                                                                    <button type="button" class="btn bg-gradient-secondary  btn-sm">
                                                                        <i class="fas ion-locked"></i>
                                                                    </button>
                                                                </a>

                                                        <?php } else{ ?> 
                                                                <a href="admin_action.php?user_account=lock&&id=<?php echo $userData['id']; ?>" href="" class="ml-1">
                                                                    <button type="button" class="btn bg-gradient-success  btn-sm">
                                                                        <i class="fas ion-unlocked"></i>
                                                                    </button>
                                                                </a>
                                                        <?php }  ?>
                                                        <a class="ml-1"><button type="button" class="btn bg-gradient-danger  btn-sm" onclick="confirmDelete('<?php echo $userData['id']; ?>', '<?php echo $rowCount; ?>')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </a>
                                                        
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
                                                                         window.location.href = "admin_action.php?user_account=delete&id=" + Id;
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
                                                        
                                                        <?php } ?>

                                                    </div>
                                                </td>
                                            </tr>
                                            <?php $rowCount++;  } ?>
                                            
                                        </tbody>
                                    </table>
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
                                <h4 class="modal-title">User Information</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th style="width: 170px">Username</th>
                                            <td id="modal-username"></td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Name</th>
                                            <td id="modal-fullname"></td>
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
                                            <th style="width: 170px">User Type</th>
                                            <td id="modal-user-type"></td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Join</th>
                                            <td id="modal-join"></td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Last Login</th>
                                            <td id="modal-last-login"></td>
                                        </tr>
                                        <tr>
                                            <th style="width: 170px">Status</th>
                                            <td id="modal-status"></td>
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


        <script>
            function sendStrings(id) {
                // Fetch data from the table row
                let row = document.querySelector('tr[data-id="' + id + '"]');
                let full_name = row.querySelector('.full_name').innerText;
                let user_name = row.querySelector('.user_name').innerText;
                let phone = row.querySelector('.phone').innerText;
                let email = row.querySelector('.email').innerText;
                let type = row.querySelector('.type').innerText;
                let status = row.querySelector('.status').innerText;
                let created_at = row.querySelector('.created').innerText;
                let updated_at = row.querySelector('.updated').innerText;

                // Set the values in the modal
                document.getElementById('modal-username').innerText = user_name;
                document.getElementById('modal-fullname').innerText = full_name;
                document.getElementById('modal-mobile').innerText = phone;
                document.getElementById('modal-email').innerText = email;
                document.getElementById('modal-user-type').innerText = type;
                document.getElementById('modal-join').innerText = created_at;
                document.getElementById('modal-last-login').innerText = updated_at;
                document.getElementById('modal-status').innerText = status;
            }
        </script>


<?php 
    include('include/footer.php');
?>
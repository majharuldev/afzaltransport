<?php 
    include('include/header.php');
?>



<?php
$d_id = "";
$status = "";

// Fetch all parts
$getAllReport = $objOperationAdmin->getParts();

// Handle form submission for saving an item
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['updateRegi'])) {
    $item_name = trim(strip_tags($_POST['item_name'])); // Sanitize input
    $result = "";
    $msg = "";

    // Validate input
    if (!empty($item_name)) {
        $saveitem = $objOperationAdmin->saveItem($_POST);

        if ($saveitem) {
            $result = "yes";
            $msg = "Item saved successfully!";
        } else {
            $result = "no";
            $msg = "Failed to save item. Please try again.";
        }
    } else {
        $msg = "Item name cannot be empty.";
    }
}

// Fetch item data for update
if (isset($_GET['user_id'])) {
    $user_id = intval($_GET['user_id']); // Sanitize input
    $getItem = $objOperationAdmin->getItemById($user_id);

    if ($getItem && mysqli_num_rows($getItem) > 0) {
        $getItemInfo = mysqli_fetch_assoc($getItem); // Use associative array
    } else {
        $getItemInfo = []; // Prevent errors
        $msg = "Item not found."; // Provide feedback to the user
    }
}

// Handle form submission for updating an item
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['updateItem'])) {
    $user_id = intval($_POST['user_id']); // Ensure user_id is set
    $item_name = trim(strip_tags($_POST['item_name'])); // Sanitize input

    // Validate input
    if (!empty($item_name)) {
        $saveitem = $objOperationAdmin->updateItem($_POST, $user_id);

        if ($saveitem) {
          $result="y";
        } else {
            $msg = "Failed to update item. Please try again.";
        }
    } else {
        $msg = "Item name cannot be empty.";
    }
}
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
                        <h1> Vehicle requisition purpose lists</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="./">Home</a></li>
                            <li class="breadcrumb-item active">Vehicle requisition purpose lists</li>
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

                        
                        <script>
                            <?php if ($result == "y") { ?>
                            Swal.fire({
                                text: '  Item Update!',
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = 'item-list.php'; // Redirect to success page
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

                               <div class="d-flex justify-content-end">
                                   <button type="button" class="btn btn-navy" data-toggle="modal" data-target="#modal-add">
                                       <i class="nav-icon fa ion-plus"></i> Add
                                   </button>
                               </div>

                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">

                                <table id="example1" class="table table-bordered table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Sl No</th>
                                            <th> Name</th>
                                            <th> Description</th>
                                            <th> Status</th>
                                            <th> Created</th>
                                            <th> Updated</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $rowNumber = 1; while($tripData=mysqli_fetch_array($getAllReport)){ ?>
                                        <tr data-id="<?php echo $tripData['id']; ?>">
                                            <td><?php echo $tripData['id']; ?></td>


                                            <td class="itemName"><?php echo $tripData['item_name'] ?></td>
                                            <td class="itemName"><?php echo $tripData['item_name'] ?></td>
                                            <td class="itemName"><?php echo $tripData['item_name'] ?></td>
                                            <td class="itemName"><?php echo $tripData['item_name'] ?></td>
                                            <td class="itemName"><?php echo $tripData['item_name'] ?></td>


                                            <td>

                                                <div class="btn-group">

                                                    <a><button type="button"  data-toggle="modal" data-target="#modal-update" onclick="sendStringsUpdate('<?php echo $tripData['id']; ?>')"class="btn navy btn-sm">
                                                            <i class="fas fa-edit"></i>

                                                        </button>
                                                    </a>


                                                    <button type="button" class="btn danger btn-sm" onclick="confirmDelete('<?php echo $tripData['id']; ?>')">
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
                                            window.location.href = "admin_action.php?item=delete&&id=" + Id;
                                        }
                                    });
                                }
                            </script>
            
                <!-----ADD Model------>
                   
               <div class="modal fade" id="modal-add">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form  method="post" action="">
                                <div class="modal-header">
                                    <h4 class="modal-title">Add Item</h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                
                                <div class="modal-body">
                                   
                                    <div class="form-group">
                                        <label for="full_name">Item Name *</label>
                                        <input type="text" name="item_name" class="form-control"  placeholder="item_name " required>
                                    </div>

                                </div>
                                <div class="modal-footer justify-content-between">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    <button type="submit" id="submitUpdate" name="updateRegi" class="btn btn-primary">Save </button>
                                </div>
                            </form>
                                        
                                        
                        </div>
                    </div>
                </div>
            
            
            
            <!-- update modal-->
            
            <div class="modal fade" id="modal-update">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form method="post" action="">
                            <div class="modal-header">
                                <h4 class="modal-title">Update Item</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>

                            <div class="modal-body">
                                <input type="text" name="user_id" class="form-control" id="user-id" hidden>
                                <div class="form-group">
                                    <label for="item-name">Item Name *</label>
                                    <input type="text" id="item-name" name="item_name" value="<?= isset($getItemInfo['item_name']) ? htmlspecialchars($getItemInfo['item_name']) : ''; ?>" class="form-control" placeholder="Enter item name" required>
                                </div>
                            </div>

                            <div class="modal-footer justify-content-between">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="submit" id="submitUpdate" name="updateItem" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

    <script>
        function sendStringsUpdate(id) {
            let row = document.querySelector('tr[data-id="' + id + '"]');

            if (!row) {
                console.error("Row not found for ID:", id);
                return;
            }

            let itemName = row.querySelector('.itemName').innerText;

            document.getElementById("user-id").value = id;
            document.getElementById("item-name").value = itemName;
        }
    </script>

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
<?php 

    include('include/header.php');

?>

<?php

  $getAllReport = $objOperationAdmin->getAllReq(); 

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

 
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['updateItem'])) {
    if (isset($_POST['user_id']) && isset($_POST['status'])) {
        $user_id = intval($_POST['user_id']);
        $status = trim(strip_tags($_POST['status']));
        $remarks = trim(strip_tags($_POST['remarks']));

        $saveitem = $objOperationAdmin->update_req($_POST,$user_id);

        if ($saveitem) {
            $result = "y";
        } else {
            $msg = "Failed to update item. Please try again.";
        }
    } else {
        $msg = "Invalid data provided.";
    }
}


?>


<style>
    thead th {
        background-color: #11375b;
        /* Blue */
        color: white;
        text-align: center;
    }

    .btn-navy {
        background-color: #11375b;
        /* Custom Navy Color */
        color: white;
        border: none;
    }

    .btn-navy:hover {
        background-color: #003366;
        /* Darker shade for hover effect */
    }
</style>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1> Requirements List
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="./">Home</a></li>
                        <li class="breadcrumb-item active">Requirements</li>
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
                        <?php if ($result == "y") { ?>
                        Swal.fire({
                            text: '  Item Update!',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = 'manage-requi.php'; // Redirect to success page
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

                        <!-- /.card-header -->
                        <div class="card-body">

                            <table id="example1" class="table table-bordered table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Sl</th>
                                        <th>ReqDate </th>
                                        <th>C.Name </th>
                                        <th>Vehicle</th>
                                        <th>From </th>
                                        <th>To</th>
                                        <th>Ship_Date</th>
                                        <th>Qty</th>
                                        <th>Remarks</th>
                                        <th>C.Note</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $rowNumber = 1; while($tripData=mysqli_fetch_array($getAllReport)){ ?>
                                    <tr data-id="<?php echo $tripData['id']; ?>">
                                        <td><?php echo $rowNumber; ?></td>
                                        <td class="trip-date"><?php echo $tripData['req_date']; ?></td>
                                        <td class="trip-date">
                                            
                                          <?php echo $tripData['customer']; ?>
                                        

                                        </td>

                                        <td class="trip-driver-name"><?php echo $tripData['vehicle_category'] ?></td>
                                        <td class="trip-driver-mobile"><?php echo $tripData['load_point'] ?></td>
                                        <td class="trip-vehicle-no"><?php echo $tripData['unload_point']; ?></td>
                                        <td class="trip-product-type"><?php echo $tripData['sh_date']; ?></td>
                                        <td class="trip-product-type"><?php echo $tripData['vehicle_qty']; ?></td>
                                        <td class="trip-product-qty"><?php echo $tripData['remarks']; ?></td>
                                        <td class="trip-product-qty"><?php echo $tripData['note']; ?></td>
                                        <td class="trip-product-qty 
                                            <?php 
                                                if ($tripData['status'] == 'pending') {
                                                    echo 'text-info';
                                                } elseif ($tripData['status'] == 'success') {
                                                    echo 'text-success';
                                                } elseif ($tripData['status'] == 'cancel') {
                                                    echo 'text-danger';
                                                }
                                            ?>">
                                            <?php echo $tripData['status']; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group">

                                                <a><button type="button" data-toggle="modal" data-target="#modal-update" onclick="sendStringsUpdate('<?php echo $tripData['id']; ?>')" class="btn bg-gradient-navy btn-sm">
                                                        <i class="fas fa-edit"></i>

                                                    </button>
                                                </a>
                                                <button type="button" class="btn bg-gradient-danger btn-sm" onclick="confirmDelete('<?php echo $tripData['id']; ?>')" hidden>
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


        <!-- update modal-->

        <div class="modal fade" id="modal-update">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="post" action="">
                        <div class="modal-header">
                            <h4 class="modal-title">Update Requirements</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <!-- Hidden input field for user_id -->
                            <input type="hidden" name="user_id" id="user-id">

                            <div class="form-group">
                                <label for="status">Status *</label>
                                <select id="status" class="select1 form-control" name="status">
                                    <option value="pending">Pending</option>
                                    <option value="success">Success</option>
                                    <option value="cancel">Cancel</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="remarks">Remarks *</label>
                                <input type="text" class="form-control" name="remarks" placeholder="remarks" required />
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

                // Set user ID in the hidden input field
                document.getElementById("user-id").value = id;

                // Show the modal
                $('#modal-update').modal('show');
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
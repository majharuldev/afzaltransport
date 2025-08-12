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


    $getAllReport = $objOperationAdmin->getMaintaince(); 


    if (isset($_GET['filter'])) {
            $start_date = $_GET['start_date'];
            $end_date = $_GET['end_date'];

         $getAllReport = $objOperationAdmin->getMaintainFilter($start_date, $end_date);
        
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
    
    .customf{
            
/*         // font-family: 'Baloo Da 2', cursive;*/

           font-family: 'Noto Sans Bengali', sans-serif;
          font-size: 15px;

            
        }
    
    
    
</style>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <section class="content-header customf">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>  মেইনটেনেন্স </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="./"> হোম </a></li>
                        <li class="breadcrumb-item active"> মেইনটেনেন্স </li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content customf">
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

                            <form method="GET" action="" hidden>

                                <div class="row p-3 ">
                                    <div class="col-md-5 col-sm-6 d-flex align-items-center">
                                        <label for="start_date" class="mr-2 mb-0" style="white-space: nowrap;">From </label>
                                        <div class="input-group date" id="start_date_picker" data-target-input="nearest" style="flex: 1;">
                                            <input type="text" name="start_date" id="start_date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#start_date_picker" placeholder="example: 15-07-2024" required>
                                            <div class="input-group-append" data-target="#start_date_picker" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-5 col-sm-6 d-flex align-items-center">
                                        <label for="end_date" class="mr-2 mb-0" style="white-space: nowrap;">To</label>
                                        <div class="input-group date" id="end_date_picker" data-target-input="nearest" style="flex: 1;">
                                            <input type="text" name="end_date" id="end_date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#end_date_picker" placeholder="example: 15-07-2024" required>
                                            <div class="input-group-append" data-target="#end_date_picker" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-sm-6 d-flex ">

                                        <button class="btn bg-gradient-navy" type="submit" name="filter"> Filter </button>

                                    </div>
                                </div>

                            </form>


                            <div class="d-flex justify-content-end">
                                <a href="maintaince-input.php">
                                    <button class="btn bg-gradient-navy"> <i class="nav-icon fa ion-plus"></i></button>
                                </a>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>নং</th>
                                        <th>  গাড়ি নং </th>
                                        <th >মেইনটেনে ন্স ধরণ</th>
                                        <th>স্পেয়ারপার্টস</th>
                                        <th>মেইনটেনেন্স তারিখ</th>
                                        <th>অগ্রাধিকার</th>
                                        <th>মোট খরচ</th>
                                        <th>তৈরিকারী   </th>
                                        <th> অ্যাকশন  </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                $rowNumber = 1;
                                while ($tripData = mysqli_fetch_array($getAllReport)) {
                                ?>
                                    <tr>
                                        <td><?php echo $rowNumber++; ?></td>
                                        <td><?php echo $tripData['vehicle_no']; ?></td>
                                        <td><?php echo $tripData['maintaince_type']; ?></td>
                                        <td><?php echo $tripData['service_name']; ?></td>
                                        <td><?php echo $tripData['date']; ?></td>
                                        <td><?php echo $tripData['priority']; ?></td>
                                        <td class="total-cost"><?php echo $tripData['total_cost']; ?></td>
                                        <td class="total-cost"><?php echo $tripData['created_by']; ?></td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="edit-maintaince.php?user_id=<?php echo $tripData['id']; ?>">
                                                    <button type="button" class="btn bg-gradient-info btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                </a>
                                                <button type="button" class="btn bg-gradient-danger btn-sm" onclick="confirmDelete('<?php echo $tripData['id']; ?>')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="6" style="text-align: right;">Total:</th>
                                        <th id="totalCost">0</th>
                                          <th></th>
                                          <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <!-- JS script to calculate total cost -->
                        <script>
                            document.addEventListener("DOMContentLoaded", function() {
                                let total = 0;
                                document.querySelectorAll(".total-cost").forEach(function(cell) {
                                    let value = parseFloat(cell.textContent) || 0;
                                    total += value;
                                });
                                document.getElementById("totalCost").textContent = total.toFixed(2);
                            });
                        </script>


                    </div>

                </div>

            </div>

        </div>

        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>


        <script>
            $(document).ready(function() {
                $('#example').DataTable(); // Initialize DataTables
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
                        window.location.href = "admin_action.php?maintaince=delete&&id=" + Id;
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
                                <tr hidden>
                                    <!---Next update Chalan Image Show---->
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


<script>
    $(document).ready(function() {
        $('#start_date_picker').datetimepicker({
            format: 'DD-MM-YYYY'
        });

        $('#end_date_picker').datetimepicker({
            format: 'DD-MM-YYYY',
            useCurrent: false // Prevents default date
        });

        // Set end date picker to only show dates after the start date
        $('#start_date_picker').on("change.datetimepicker", function(e) {
            $('#end_date_picker').datetimepicker('minDate', e.date);
        });

        $('#end_date_picker').on("change.datetimepicker", function(e) {
            $('#start_date_picker').datetimepicker('maxDate', e.date);
        });
    });
</script>

<?php 
    include('include/footer.php');
?>
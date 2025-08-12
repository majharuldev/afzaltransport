<?php 
    include('include/header.php');
?>

<?php
    $getALLIncome = $objOperationAdmin->getAllLoan();
?>


<?php
 
    $result = "";
    $msg = "";

    if(isset($_POST['updateAdmin'])){
           
          $daily_report_id =  $getAllReport['daily_report_id'];
          $statement = $_POST['statement'];

            $sendresult = $objOperationAdmin->updateDailyReport($daily_report_id);
        
        
            if ($sendresult) {
              $result = "yes";
            } 
            else {
              $result = "no";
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
                            <h1>Loan List</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="./">Home</a></li>
                                <li class="breadcrumb-item active">Loan List</li>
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
                                <div class="card">
                                    <div class="card-header">
                                        <div class="row align-items-center" style="display: flex; width: 100%;">
                                        <h3 class="card-title">All  Information</h3>
                                        <a href="loan-input.php" style="margin-left: auto;">
                                            <button class="ml-auto btn btn-navy">Add<i class="nav-icon fa ion-plus" style="margin-left:5px;"></i></button>
                                        </a>
                                    </div>
                                    </div>
                                    <div class="card-body">
                                        <!-- Add responsive wrapper -->
                                        <div class="table-responsive">
                                            <table id="example11" class="table table-bordered table-striped">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th>ID</th>
                                                        <th style="width:70px;"> BuyingDate</th>
                                                        <th>vehicle no</th>
                                                        <th>vehiName</th>
                                                        <th>CompanyName</th>
                                                        <th>DownPayment</th>
                                                        <th>Price</th>
                                                        <th>MonthlyInstall</th>
                                                      
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php while($userData = mysqli_fetch_array($getALLIncome)) { ?>
                                                    <tr>
                                                        <td><?php echo $userData['id']; ?></td>
                                                        <td><?php echo $userData['date']; ?></td>
                                                        <td><?php echo $userData['vehicle_no']; ?></td>
                                                        <td><?php echo $userData['vehi_name']; ?></td>
                                                        <td><?php echo $userData['company_name']; ?></td>
                                                        <td><?php echo $userData['downpayemnt']; ?></td>
                                                        <td><?php echo $userData['price']; ?></td>
                                                        <td><?php echo $userData['monthly_install']; ?></td>
                                                     
                                                          
                                                            <td>
                                                                <div class="btn-group">   <a href="update-single-req.php?user_id=<?php echo $userData['id']; ?>" class="ml-0">
                                                                    <button type="button" class="btn bg-gradient-success btn-sm">
                                                                        <i class="fas fa-edit"></i>
                                                                    </button>
                                                                </a>
                                                                <button type="button" class="btn bg-gradient-danger btn-sm" onclick="confirmDelete('<?php echo $userData['id']; ?>')">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Include necessary scripts -->
                          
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
                                            window.location.href = "admin_action.php?single_trip_status=delete&&id=" + Id;
                                        }
                                    });
                                }
                            </script>

                        <!-- /.col -->
                    </div>
                    <!-- /.row -->
                </div>
                <!-- /.container-fluid -->


                <!-- /.modal -->
                <div class="modal fade" id="modal-sm">
                    <div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            
                            <form id="modal-form" method="post" action="mis-list.php">
                                
                                
                                <div class="modal-header">
                                    <h4 class="modal-title">Daily Report Statement</h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                
                                <div class="modal-body">
                                    <input type="text" name="daily_report_id" class="form-control" id="daily_report_id" hidden>
                                    <div class="form-group">
                                        <label>Statement update</label>
                                        <select class="form-control select2" name="statement" id="statement" style="width: 100%;">
                                            <option value="Pending">Pending</option>
                                            <option value="Process">Process</option>
                                            <option value="Done">Done</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="modal-footer justify-content-between">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    <button type="submit" name="updateAdmin"  class="btn btn-primary">Save changes</button>
                                </div>
                            </form>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                    <!-- /.modal-dialog -->
                </div>
                <!-- /.modal -->
                
            </section>
            <!-- /.content -->
            </div>
        <!-- /.content-wrapper -->

<script>
    function sendStrings(id, status) {
        document.getElementById("daily_report_id").value = id;
        document.getElementById("statement").value = status;

        // Update the select2 plugin to display the correct value
        let selectElement = document.getElementById("type");
        for (let i = 0; i < selectElement.options.length; i++) {
            if (selectElement.options[i].value === status) {
                selectElement.selectedIndex = i;
                break;
            }
        }

        // If using Select2 plugin, trigger change event to update display
        $('.select2').val(status).trigger('change');
    }
</script>



<?php 
    include('include/footer.php');
?>
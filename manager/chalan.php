<?php 
    include('include/header.php');
?>




   
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">

        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Create Chalan</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="./">Home</a></li>
                            <li class="breadcrumb-item active">Chalan</li>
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
                                       
                                        <a href="#" style="margin-left: auto;">
                                            <button class="ml-auto btn bg-gradient-navy">Add<i class="nav-icon fa ion-plus" style="margin-left:5px;"></i>  </button>
                                        </a>
                                    </div>
                               
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">

                               <h1>কাস্টমারদের চাহিদা অনুযায়ী পেজ ডিজাইন হবে</h1>
                            </div>

                        </div>

                    </div>

                </div>

            </div>
            
           
            
                <!-----Popup Model------>
             
        </section>

    </div>

   


<?php 
    include('include/footer.php');
?>
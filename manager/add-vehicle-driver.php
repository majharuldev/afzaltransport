<?php
    include('include/header.php');
?>

<?php
    $getUserList = $objOperationAdmin->getVendorList();

    $result= "";
 

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submitDriver"])) {

    // Directory where images will be uploaded
    $target_dir = "upload/driver/";

    // Ensure the directory exists
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0775, true);
    }

    // Initialize result variable
    $result = "no";

    // Handle file upload
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $filename = $_FILES["image"]["name"];
        $file_tmp = $_FILES["image"]["tmp_name"];
        $file_extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        // Allowed file extensions
        $allowed_extensions = ["jpg", "jpeg", "png", "gif", "webp"];

        if (in_array($file_extension, $allowed_extensions)) {
            // Create a unique filename
            $new_filename = date("d-m-Y_H-i-s") . "_" . uniqid() . "." . $file_extension;
            $target_path = $target_dir . $new_filename;

            if (move_uploaded_file($file_tmp, $target_path)) {
                
                 $setVehicle = $objOperationAdmin->save_new_own_vehicle_driver($_POST, $new_filename);
                
                if($setVehicle){
                    
                 $result = "yes"; // Success
                }
                
                
               
            }
        }
    }

    // Redirect back to the form page with success or error
    echo "<script>
            window.location.href = 'add-vehicle-driver.php?upload=$result';
          </script>";
}
?>





<style>
    .border-sty {
        border: 1px solid green;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 10px
    }

    .center-label {
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 20px;
        margin-bottom: 15px;
    }
</style>

<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Add Own Vehicle Driver</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Own Vehicle Driver</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <div class="card card-solid">
            <div>
                
                <div class="row">
                    <!-- left column -->
                    <div class="col-md-12">
                        <!-- jquery validation -->
                        <div class="card-navy">
                            <div class="card-header">
                                <h3 class="card-title">Add Own Vehicle Driver Information </h3>
                            </div>
                            <!-- /.card-header -->
                            
                            <?php
                        if (isset($_GET["upload"])) {
                            $uploadStatus = $_GET["upload"];
                            echo "<script>
                                Swal.fire({
                                    title: '". ($uploadStatus == "yes" ? "Success" : "Error") ."',
                                    text: '". ($uploadStatus == "yes" ? "Driver Added Successfully!" : "Something Went Wrong!") ."',
                                    icon: '". ($uploadStatus == "yes" ? "success" : "error") ."',
                                    confirmButtonText: 'OK'
                                });
                            </script>";
                                }
                                ?>

                            
                            <!-- form start -->
                            <form id="newsAndMediaForm" method="post" enctype="multipart/form-data">
                              
                                <div class="card-body">
                                    
                                    <div class="row">
                                        <div class="form-group col-6">
                                            <label for="driver_name">Driver name *</label>
                                            <input id="driver_name" type="text" name="driver_name" class="form-control" placeholder="exam: Rofikul Islam" required>
                                        </div>

                                        <div class="form-group col-6">
                                            <label for="driver_mobile">Driver Mobile *</label>
                                            <input id="driver_mobile" type="text" name="driver_mobile" class="form-control" placeholder="exam: 017xxxxx" required>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        
                                        <div class="form-group col-6">
                                            <label for="driver_nid_number">NID Number *</label>
                                            <input id="driver_nid_number" type="text" name="driver_nid_number" class="form-control" placeholder="exam: 2451365421" required>
                                        </div>

                                        <div class="form-group col-6">
                                            <label for="emergency_contact">Emergency Contact</label>
                                            <input id="emergency_contact" type="text" name="emergency_contact" class="form-control" placeholder="exam: 017xxxxx">
                                        </div>
                                        
                                    </div>
                                    
                                    <div class="row">
                                        
                                        <div class="form-group col-6">
                                            <label for="driver_address">Address *</label>
                                            <input id="driver_address" type="text" name="driver_address" class="form-control" placeholder="exam: 017xxxxx" required>
                                        </div>

                                        <div class="form-group col-6">
                                            <label for="note">Note</label>
                                            <input id="note" type="text" name="note" class="form-control" placeholder="Note">
                                        </div>
                                        
                                    </div>
                                    
                                    <div class=" border-sty">

                                        <label class="center-label"> Driving Licence Information</label>
                                        <div class="row">
                                            <div class="form-group col-6">
                                                <label for="driving_licence">Licence No *</label>
                                                <input id="driving_licence" type="text" name="driving_licence" class="form-control" placeholder="exam: D455465" required>
                                            </div>
                                            
                                            <div class="form-group col-6">
                                                <label for="reservationeventdatetime">Expired Date *</label>
                                                <div class="input-group date" id="reservationeventdatetime" data-target-input="nearest">
                                                    <input type="text" name="licence_expire" id="join_date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#join_date" placeholder="Join Date" required>

                                                    <div class="input-group-append" data-target="#reservationeventdatetime" data-toggle="datetimepicker">
                                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                       <div class="form-group">
                                        <label>Licence Image* </label>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" accept="image/*" name="image" id="customImage" onchange="displayThumbnail()" required>
                                            <label class="custom-file-label" for="customImage">Choose file</label>
                                        </div>
                                    </div>
                                    <div id="thumbnailContainer"></div>

                                        
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="status">Status *</label>
                                        <select id="status" class="select3 form-control" name="status" required>
                                            <option value=""></option>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>

                                </div>
                                <!-- /.card-body -->
                                <div class="card-footer">
                                    <button type="submit" name="submitDriver" class="btn btn-block bg-gradient-navy btn-lg">Submit</button>
                                </div>
                            </form>
                        </div>
                        <!-- /.card -->
                    </div>

                </div>
            </div>

        </div>
        <!-- /.card -->

    </section>
    <!-- /.content -->
  </div>

<script>
    document.getElementById('vehicle_number').addEventListener('input', function (e) {
        let value = e.target.value;

        // Allow only digits and hyphen
        value = value.replace(/[^\d-]/g, '');

        // Enforce the pattern "45-5465"
        if (value.length > 0 && value.length <= 2) {
            // First part (2 digits)
            value = value.replace(/(\d{2})/, '$1');
        } else if (value.length > 2) {
            // Second part (hyphen + 4 digits)
            value = value.replace(/(\d{2})(-?)(\d{0,4})/, '$1-$3');
        }

        // Limit the length to 7 characters
        if (value.length > 7) {
            value = value.substring(0, 7);
        }

        // Update the input value
        e.target.value = value;
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var today = new Date();
        var day = String(today.getDate()).padStart(2, '0');
        var month = String(today.getMonth() + 1).padStart(2, '0'); // Months are zero-based
        var year = today.getFullYear();
        var formattedDate = day + '-' + month + '-' + year;
        document.getElementById('join_date').value = formattedDate;
    });
</script>


<script>
    function displayThumbnail() {
        const fileInput = document.getElementById('customImage');
        const files = fileInput.files;
        const thumbnailContainer = document.getElementById('thumbnailContainer');
        thumbnailContainer.innerHTML = '';

        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            const thumbnailDiv = document.createElement('div');
            thumbnailDiv.classList.add('thumbnail-container');
            const thumbnail = document.createElement('img');
            const fileDetails = document.createElement('div');
            fileDetails.classList.add('thumbnail-details');
            thumbnail.classList.add('thumbnail');
            thumbnail.src = URL.createObjectURL(file);
            fileDetails.innerHTML = `<div class="thumbnail-name">${file.name}<button class="clear-button btn btn-danger" onclick="clearFileInput()"><i class="fas fa-times"></i> Clear</button></div>
            <p class="thumbnail-size">${formatBytes(file.size)}</p>`;
            thumbnailDiv.appendChild(thumbnail);
            thumbnailDiv.appendChild(fileDetails);
            thumbnailContainer.appendChild(thumbnailDiv);
        }

        // Show the clear button when a file is selected
        const clearButton = document.querySelector('.clear-button');
        clearButton.style.display = 'block';
    }

    function formatBytes(bytes, decimals = 2) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    }

    function clearFileInput() {
        const fileInput = document.getElementById('customImage');
        fileInput.value = ''; // Clear the file input
        const thumbnailContainer = document.getElementById('thumbnailContainer');
        thumbnailContainer.innerHTML = ''; // Clear the thumbnail container

        // Clear the label title
        const label = document.querySelector('.custom-file-label');
        label.innerText = 'Choose file';

        // Hide the clear button after clearing the file input
        const clearButton = document.querySelector('.clear-button');
        clearButton.style.display = 'none';
    }
</script>

<?php 
    include('include/footer.php');
?>
<?php
    include('include/header.php');
?>

<?php

    $driver_id = "";

    if(isset($_GET['driver_id'])){
        $driver_id = $_GET['driver_id'];
        $getOwnDriverInfo = $objOperationAdmin->getOwnVehicleDriverInfoById($driver_id);
        $getDriverInfo=mysqli_fetch_array($getOwnDriverInfo);
    }
    else{
        //vehicle-driver-list.php
    }
    
    

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["updateDriver"])) {

  
    $target_dir = "upload/driver/";

  
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0775, true);
    }

 
    $result = "no";

    // Handle file upload
  if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["updateDriver"])) {

    $target_dir = "upload/driver/";

    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0775, true);
    }

    $result = "no";

    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {

        $filename = $_FILES["image"]["name"];
        $file_tmp = $_FILES["image"]["tmp_name"];
        $file_extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        $allowed_extensions = ["jpg", "jpeg", "png", "gif", "webp"];

        if (in_array($file_extension, $allowed_extensions)) {

            $new_filename = date("d-m-Y_H-i-s") . "_" . uniqid() . "." . $file_extension;
            $target_path = $target_dir . $new_filename;

            if (move_uploaded_file($file_tmp, $target_path)) {

                // Debug before calling DB function
                if (!isset($driver_id)) {
                    die("Driver ID not set");
                }

                $setVehicle = $objOperationAdmin->update_own_vehi_driver_info($_POST, $new_filename, $driver_id);

                if ($setVehicle) {
                    $result = "yes";
                } else {
                    die("Database update failed");
                }
            } else {
                die("File move failed");
            }
        } else {
            die("Invalid file extension: " . $file_extension);
        }
    } else {
        die("No file selected or upload error");
    }

    echo "<script> window.location.href = 'add-vehicle-driver.php?upload=$result'; </script>";
}

}



?>

<style>
    .border-sty {
        border: 1px solid navy;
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
                            <!-- form start -->
                            <form id="newsAndMediaForm" method="post" enctype="multipart/form-data">
                                <script>
                                    <?php if ($result == "yes") { ?>
                                        Swal.fire({
                                             //   title: 'Success',
                                                text: 'Update Own Vehicle Driver!',
                                                icon: 'success',
                                                confirmButtonText: 'OK',
                                                customClass: {
                                                    popup: 'swal2-popup'
                                                }
                                            })
                                            .then((result) => {
                                                if (result.isConfirmed) {
                                                    window.location.href = 'vehicle-driver-list.php'; // Change to your success page
                                                }
                                            });

                                        <?php } else if ($result == "no") { ?> Swal.fire({
                                            title: 'Error',
                                            text: 'Something Went wrong!',
                                            icon: 'error',
                                            confirmButtonText: 'OK',
                                            customClass: {
                                                popup: 'swal2-popup'
                                            }
                                        });
                                    <?php } ?>
                                </script>
                                <div class="card-body">
                                    
                                    <div class="row">
                                        <div class="form-group col-6">
                                            <label for="driver_name">Driver name *</label>
                                            <input id="driver_name" type="text" name="driver_name" class="form-control" placeholder="exam: Rofikul Islam" value="<?php echo $getDriverInfo['driver_name']; ?>" required>
                                        </div>

                                        <div class="form-group col-6">
                                            <label for="driver_mobile">Driver Mobile *</label>
                                            <input id="driver_mobile" type="text" name="driver_mobile" class="form-control" placeholder="exam: 017xxxxx" value="<?php echo $getDriverInfo['driver_mobile']; ?>" required>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        
                                        <div class="form-group col-6">
                                            <label for="driver_nid_number">NID Number *</label>
                                            <input id="driver_nid_number" type="text" name="driver_nid_number" class="form-control" placeholder="exam: 2451365421" value="<?php echo $getDriverInfo['driver_nid_number']; ?>" required>
                                        </div>

                                        <div class="form-group col-6">
                                            <label for="emergency_contact">Emergency Contact</label>
                                            <input id="emergency_contact" type="text" name="emergency_contact" class="form-control" placeholder="exam: 017xxxxx" value="<?php echo $getDriverInfo['emergency_contact']; ?>">
                                        </div>
                                        
                                    </div>
                                    
                                    <div class="row">
                                        
                                        <div class="form-group col-6">
                                            <label for="driver_address">Address *</label>
                                            <input id="driver_address" type="text" name="driver_address" class="form-control" placeholder="exam: 017xxxxx" value="<?php echo $getDriverInfo['driver_address']; ?>" required>
                                        </div>

                                        <div class="form-group col-6">
                                            <label for="note">Note</label>
                                            <input id="note" type="text" name="note" class="form-control" placeholder="Note" value="<?php echo $getDriverInfo['note']; ?>">
                                        </div>
                                        
                                    </div>
                                    
                                     <div class=" border-sty">

                                        <label class="center-label"> Driving Licence Information</label>
                                        <div class="row">
                                            <div class="form-group col-6">
                                                <label for="driving_licence">Licence No *</label>
                                                <input id="driving_licence" type="text" name="driving_licence" class="form-control" value="<?php echo $getDriverInfo['driving_licence']; ?>" required>
                                            </div>
                                            
                                            <div class="form-group col-6">
                                                <label for="reservationeventdatetime">Expired Date *</label>
                                                <div class="input-group date" id="reservationeventdatetime" data-target-input="nearest">
                                                    <input type="text" name="licence_expire" id="join_date" class="form-control datetimepicker-input" data-toggle="datetimepicker" data-target="#join_date"  required value="<?php echo $getDriverInfo['licence_expire']; ?>">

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
                                         
                                      <?php if($getDriverInfo['image'] != null){  ?>
                                        <img id="existingImage" style="width: 150px; height:150px" src="upload/driver/<?php echo $getDriverInfo['image']; ?>">
                                    <?php } else {  ?>
                                        <img id="existingImage" style="width: 350px; height:200px" src="dist/img/default.png">
                                    <?php } ?>


                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="status">Status *</label>
                                        <select id="status" class="select3 form-control" name="status" required>
                                            <option value=""></option>
                                            <option value="1" <?php if (isset($getDriverInfo['status']) && $getDriverInfo['status'] == '1') echo 'selected'; ?>>Active</option>
                                                <option value="0" <?php if (isset($getDriverInfo['status']) && $getDriverInfo['status'] == '0') echo 'selected'; ?>>Disable</option>
                                        </select>
                                    </div>

                                </div>
                                <!-- /.card-body -->
                                <div class="card-footer">
                                    <button type="submit" name="updateDriver" class="btn  bg-gradient-navy btn-lg">Update</button>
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

<script>
function displayThumbnail() {
    const input = document.getElementById('customImage');
    const previewContainer = document.getElementById('thumbnailContainer');
    const existingImage = document.getElementById('existingImage');

    // Hide existing image if it's there
    if (existingImage) {
        existingImage.style.display = 'none';
    }

    // Clear previous preview
    previewContainer.innerHTML = '';

    // Show new image thumbnail
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.style.width = '150px';
            img.style.height = '150px';
            previewContainer.appendChild(img);
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>






<?php 
    include('include/footer.php');
?>
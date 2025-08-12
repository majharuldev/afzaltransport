<?php
    include('include/header.php');
?>

   
<?php
    $result = "";
    $msg = "";
    $dealer_id = $_GET['dealer_id'];
    $trip_id = $_GET['trip_id'];
    $chn = $_GET['chn'];
    

     if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])){
        
        if (isset($_FILES['chalan_image'])) {
            
            $target_dir = "upload/chalan/";
            
            // Get current date and month
            $current_date = date("d-m-Y_H-i");
            
            $filename = basename($_FILES['chalan_image']["name"] );

            // Get the file extension
            $file_extension = pathinfo( $filename, PATHINFO_EXTENSION );
            // New filename
            $new_filename = 'DealerId-'.$dealer_id . '-' . $current_date . '.' . $file_extension;
            // Set the target path for the initial upload
            $target_path = $target_dir . $new_filename;
            
            // Check if file is an image
            $check = getimagesize($_FILES['chalan_image']["tmp_name"] );
            
            if ($check !== false ) {
                if (move_uploaded_file($_FILES['chalan_image']["tmp_name"], $target_path)) {
                    // Load original image
                    $image = imagecreatefromstring(file_get_contents($target_path));

                    // Create a big image (max width: 850px, max height: 1080px)
                    $product_image = imagescale($image, 850, 1080);
                    // Save the big image
                    imagejpeg($product_image, $target_path);
                    imagedestroy($product_image);
                    // Free up memory
                    imagedestroy($image);
                    
                    if (file_exists($target_path)) {
                        echo "HELLO WOrld";
                        // Check if the image has been moved successfully
                        $updatebill = $objOperationAdmin->update_dealer_chalan($trip_id, $_POST,$new_filename);
                        if($updatebill){
                            $result = "yes";
                        }
                        else{
                           $result = "no"; 
                        }
                        
                    }
                }
            }
            else{
               $result = "no"; 
            }
            
            
            /*$updatebill = $objOperationDealer->update_chalan($_POST);
            if($updatebill){
                $result = "yes";
            }*/

        }
        else {
            $result = "no";
        }
    }
?>


<style>
   
     .row{
         
         margin-top: 10px;
         
     }
    
        .swal2-popup {
        width: 330px; /* Adjust the width as needed */
        height: 350px; /* This will adjust the height based on the content */
        max-width: 80%; /* Optional: To make it responsive */
        padding: 15px; /* Optional: Adjust padding if needed */
    }
    
    
    .custom-file-preview {
        display: none;
        max-width: 100%;
        height: auto;
    }
    .thumbnail-container {
        display: flex;
        align-items: center;
    }
    .thumbnail {
        width: 160px;
        height: auto;
        margin-right: 10px;
    }
    .thumbnail-details {
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .thumbnail-name,
    .thumbnail-size {
        margin: 0;
    }
    .thumbnail-name {
        font-weight: bold;
        margin: 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .thumbnail-size {
        color: #666;
    }
    .clear-button {
        display: none; /* Hide the clear button initially */
        margin-top: 10px;
    }
</style>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Chalan Submit</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Chalan Submit</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <div class="card-solid">
                
                <div class="row">
                    <!-- left column -->
                    <div class="col-md-12">
                        <!-- jquery validation -->
                        <div class="card card-navy">
                            <div class="card-header">
                                <h3 class="card-title">Chalan No: <?php echo $chn; ?></h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            
                            <form id="newEventForm" enctype="multipart/form-data" method="post">
                                
                                  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                 <script>
                                     <?php if ($result == "yes") { ?>
                                     Swal.fire({
                                         title: 'Success',
                                         text: 'Sms Sent Success!',
                                         icon: 'success',
                                         confirmButtonText: 'OK',
                                         customClass: {
                                             popup: 'swal2-popup'
                                         }
                                     }).then((result) => {
                                                 if (result.isConfirmed) {
                                                     window.location.href = 'trip-list.php?dealer_id=<?php echo $dealer_id; ?>'; 
                                                 }
                                     });

                                     <?php } else if ($result == "no") { ?> Swal.fire({
                                         title: 'Error',
                                         text: 'Something Went wrong.',
                                         icon: 'error',
                                         confirmButtonText: 'OK',
                                         customClass: {
                                             popup: 'swal2-popup'
                                         }
                                     });
                                     <?php } ?>
                                 </script>
                                
                                <div class="card-body">
                                       <div class="form-group">
                                           <label>Remarks </label>
                                           <input type="text" placeholder="Remarks" name="note" class="form-control" />
                                       </div>

                                    <div class="form-group">
                                        <label>Chalan Image* </label>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" accept="image/*" name="chalan_image" id="customImage" onchange="displayThumbnail()" required>
                                            <label class="custom-file-label" for="customImage">Choose file</label>
                                        </div>
                                    </div>
                                    <div id="thumbnailContainer"></div>

                                </div>
                                <!-- /.card-body -->
                                <div class="card-footer">
                                    <div class="align-items-center" style="display: flex; width: 100%;">
                                        <button type="submit" name="submit" class="btn  bg-gradient-navy btn-lg" > Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- /.card -->
                    </div>

                </div>

        </div>
        <!-- /.card -->

    </section>
    <!-- /.content -->
</div>


<!--Custom image select and view-->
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
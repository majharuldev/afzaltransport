<?php
    include('include/header.php');
?>

<?php

    $user_id = "";
    if(isset($_GET['user_id'])){
        $_SESSION['id'] = $_GET['user_id'];
        $user_id = $_GET['user_id'];
    }
    else if(isset($_SESSION['id'])){
        $user_id = $_SESSION['id'];
    }

    $getUser = $objOperationAdmin->getUserInfoById($user_id);
    $getUserInfo =mysqli_fetch_array($getUser);


    $result= "";

    if (isset($_POST['submitUpdate'])) {
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirmPassword'];

        // Check if password and confirmPassword match
        if ($password === $confirmPassword) {
            // Proceed with updating user information
            $updateUsers = $objOperationAdmin->updateAdminUserInfo($_POST, $user_id);

            if ($updateUsers) {
                $result = "yes";
            } else {
                $result = "no";
            }
        } else {
            // Passwords do not match
            $result = "no";
        }
    }

?>


<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <section class="content-header">
          <div class="container-fluid">
              <div class="row mb-2">
                  <div class="col-sm-6">
                      <h1>Update User</h1>
                  </div>
                  <div class="col-sm-6">
                      <ol class="breadcrumb float-sm-right">
                          <li class="breadcrumb-item"><a href="#">Home</a></li>
                          <li class="breadcrumb-item active">Update User</li>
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
                                  <h3 class="card-title">Update User Form</h3>
                              </div>
                              <!-- /.card-header -->
                              <!-- form start -->
                              <form id="" method="post">
                                  
                                <script>
                                    <?php if ($result == "yes") { ?>
                                    Swal.fire({
                                        // title: 'Success',
                                        text: 'Update User Successful!',
                                        icon: 'success',
                                        confirmButtonText: 'OK',
                                        customClass: {
                                            popup: 'swal2-popup'
                                        }
                                    })
                                    .then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href = 'users.php'; // Change to your success page
                                        }
                                    });

                                        <?php } else if ($result == "no") { ?> 
                                        Swal.fire({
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

                                      <div class="form-group">
                                          <label for="full_name">Full Name *</label>
                                          <input type="text" name="full_name" class="form-control" id="full_name" placeholder="Full Name" value="<?php echo $getUserInfo['full_name'] ?>" required>
                                      </div>

                                      <div class="row">
                                          <div class="form-group col-6">
                                              <label for="phone">Mobile *</label>
                                              <input type="text" name="phone" class="form-control" id="phone" placeholder="Enter mobile" value="<?php echo $getUserInfo['phone'] ?>" required>
                                          </div>

                                          <div class="form-group col-6">
                                              <label for="email">Email </label>
                                              <input type="email" name="email" class="form-control" id="email" value="<?php echo $getUserInfo['email'] ?>" placeholder="Enter email">
                                          </div>
                                      </div>
                                      
                                      <div class="row">
                                          <div class="form-group col-6">
                                              <label for="password">Password *</label>
                                              <input type="password" name="password" class="form-control" id="password" placeholder="Password">
                                          </div>

                                          <div class="form-group col-6">
                                              <label for="confirmPassword">Confirm Password *</label>
                                              <input type="password" name="confirmPassword" class="form-control" id="confirmPassword" placeholder="Confirm Password">
                                              <small id="passwordMatchError" style="color: red; display: none;">Passwords do not match!</small>
                                          </div>
                                      </div>
                                      
                                      <div class="row">
                                          <div class="form-group col-6">
                                              <label for="type">User Type *</label>
                                              <select id="type" class="select10 form-control" name="type" required>
                                                  <option value="" selected></option>
                                               <option value="manager">Manager</option>
                                                  <option value="customer">customer</option>
                                              </select>
                                          </div>

                                          <div class="form-group col-6">
                                              <label for="status">Status *</label>
                                              <select id="status" class="select3 form-control" name="status" required>
                                                  <option value="1" <?php if (isset($getUserInfo['status']) && $getUserInfo['status'] == '1') echo 'selected'; ?>>Active</option>
                                                  <option value="0" <?php if (isset($getUserInfo['status']) && $getUserInfo['status'] == '0') echo 'selected'; ?>>Disable</option>
                                              </select>
                                          </div>
                                      </div>

                                  </div>
                                  <!-- /.card-body -->
                                  <div class="card-footer">
                                      <button type="submit" id="submitUpdate" name="submitUpdate" class="btn  bg-gradient-navy">Update</button>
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

<!---Password match Check--->
<script>
    // Get the form elements
    const passwordField = document.getElementById('password');
    const confirmPasswordField = document.getElementById('confirmPassword');
    const passwordMatchError = document.getElementById('passwordMatchError');
    const submitButton = document.getElementById('submitUpdate');

    // Function to check if passwords match
    function checkPasswordMatch() {
        if (passwordField.value !== confirmPasswordField.value) {
            passwordMatchError.style.display = 'block'; // Show error message
            submitButton.disabled = true; // Disable submit button
        } else {
            passwordMatchError.style.display = 'none'; // Hide error message
            submitButton.disabled = false; // Enable submit button
        }
    }

    // Event listeners to check password match in real-time
    passwordField.addEventListener('input', checkPasswordMatch);
    confirmPasswordField.addEventListener('input', checkPasswordMatch);
</script>


<!-----Current date get----->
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

<?php 
    include('include/footer.php');
?>
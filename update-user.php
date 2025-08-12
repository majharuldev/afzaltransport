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
                      <h1>আপডেট </h1>
                  </div>
                  <div class="col-sm-6">
                      <ol class="breadcrumb float-sm-right">
                          <li class="breadcrumb-item"><a href="#"> Home </a></li>
                          <li class="breadcrumb-item active">আপডেট</li>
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
    <!-- বাম কলাম -->

    <div class="col-md-12">
        <!-- জে কুয়েরি ভ্যালিডেশন -->
        <div class="card-navy">
            <div class="card-header">
                <h3 class="card-title">ইউজার তথ্য আপডেট ফর্ম</h3>
            </div>

            <!-- ফর্ম শুরু -->
            <form method="post">

                <script>
                    <?php if ($result == "yes") { ?>
                        Swal.fire({
                            text: 'ইউজারের তথ্য সফলভাবে আপডেট হয়েছে!',
                            icon: 'success',
                            confirmButtonText: 'ঠিক আছে',
                            customClass: {
                                popup: 'swal2-popup'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = 'users.php';
                            }
                        });
                    <?php } else if ($result == "no") { ?> 
                        Swal.fire({
                            title: 'ভুল',
                            text: 'কিছু একটা সমস্যা হয়েছে!',
                            icon: 'error',
                            confirmButtonText: 'ঠিক আছে',
                            customClass: {
                                popup: 'swal2-popup'
                            }
                        });
                    <?php } ?>
                </script>

                <div class="card-body">

                    <div class="form-group">
                        <label for="full_name">পূর্ণ নাম *</label>
                        <input type="text" name="full_name" class="form-control" id="full_name" placeholder="পূর্ণ নাম লিখুন" value="<?php echo $getUserInfo['full_name'] ?>" required>
                    </div>

                    <div class="row">
                        <div class="form-group col-6">
                            <label for="phone">মোবাইল নম্বর *</label>
                            <input type="text" name="phone" class="form-control" id="phone" placeholder="মোবাইল নম্বর লিখুন" value="<?php echo $getUserInfo['phone'] ?>" required>
                        </div>

                        <div class="form-group col-6">
                            <label for="email">ইমেইল</label>
                            <input type="email" name="email" class="form-control" id="email" placeholder="ইমেইল লিখুন" value="<?php echo $getUserInfo['email'] ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-6">
                            <label for="password">পাসওয়ার্ড *</label>
                            <input type="password" name="password" class="form-control" id="password" placeholder="পাসওয়ার্ড লিখুন">
                        </div>

                        <div class="form-group col-6">
                            <label for="confirmPassword">পাসওয়ার্ড নিশ্চিত করুন *</label>
                            <input type="password" name="confirmPassword" class="form-control" id="confirmPassword" placeholder="পুনরায় পাসওয়ার্ড দিন">
                            <small id="passwordMatchError" style="color: red; display: none;">পাসওয়ার্ড মিলছে না!</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-6">
                            <label for="type">ইউজারের ধরন *</label>
                            <select id="type" class="select10 form-control" name="type" required>
                                <option value="" selected>একটি নির্বাচন করুন</option>
                                <option value="manager">ম্যানেজার</option>
                                <option value="admin">    অ্যাডমিন     </option>
                            </select>
                        </div>

                        <div class="form-group col-6">
                            <label for="status">স্ট্যাটাস *</label>
                            <select id="status" class="select3 form-control" name="status" required>
                                <option value="1" <?php if (isset($getUserInfo['status']) && $getUserInfo['status'] == '1') echo 'selected'; ?>>সক্রিয়</option>
                                <option value="0" <?php if (isset($getUserInfo['status']) && $getUserInfo['status'] == '0') echo 'selected'; ?>>নিষ্ক্রিয়</option>
                            </select>
                        </div>
                    </div>

                </div>
                <!-- /.কার্ড বডি -->
                <div class="card-footer">
                    <button type="submit" id="submitUpdate" name="submitUpdate" class="btn bg-gradient-navy">আপডেট করুন</button>
                </div>
            </form>
        </div>
        <!-- /.কার্ড -->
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
<?php 
    include('header.php');
?>
<?php
    
    // Check if session 'is_loged' is not set, and if not, set session from cookies
    if (!isset($_SESSION['is_loged'])) {
        // Check if cookies exist and set session from cookie values
        if (isset($_COOKIE['id'])) {
            $_SESSION['id'] = $_COOKIE['id'];
        }

        if (isset($_COOKIE['user_name'])) {
            $_SESSION['user_name'] = $_COOKIE['user_name'];
        }

        if (isset($_COOKIE['full_name'])) {
            $_SESSION['full_name'] = $_COOKIE['full_name'];
        }

        if (isset($_COOKIE['profile_pic'])) {
            $_SESSION['profile_pic'] = $_COOKIE['profile_pic'];
        }

        if (isset($_COOKIE['type'])) {
            $_SESSION['type'] = $_COOKIE['type'];
        }

        if (isset($_COOKIE['is_loged'])) {
            $_SESSION['is_loged'] = $_COOKIE['is_loged'];
        }
    }


    if(isset($_SESSION['is_loged'])){
        header("location:../index.php");
    }
    
    if(isset($_POST['submitLogin'])){
        
        $adminInfo = $objSuperAdmin->get_admin_info($_POST['email'],$_POST['password']);
        //echo $adminInfo;
        if($adminInfo==="1"){
            $message = $objSuperAdmin->admin_login_check($_POST);

            echo $_SESSION['message'];
            unset($_SESSION['message']);
        }
        else if($adminInfo==="2"){
            echo "Account Disable !";
        }
        else if($adminInfo==="3"){
            echo "Invalid password !";
        }
        else{
            echo "Invalid Email / Mobile !";
        }
        
    }
?>
<!--login-box -->
<div class="login-box">
    <!-- /.login-logo -->
    <div class="card card-outline card-primary">
        <div class="card-header text-center">
            <a href="../index.php" class="h1"><b>Admin </b>TMS</a>
        </div>
        <div class="card-body">
            <p class="login-box-msg">Sign in to start your session</p>

            <form method="post" enctype="multipart/form-data">
                <div class="input-group mb-3">
                    <input type="text" name="email" class="form-control" placeholder="Email / Mobile" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-envelope"></span>
                        </div>
                    </div>
                </div>
                <div class="input-group mb-3">
                    <input type="password" class="form-control" placeholder="Password" name="password" id="passwordField" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock" id="togglePassword"></span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-8" >
                    </div>
                    <!-- /.col -->
                    <div class="col-4">
                        <button type="submit" name="submitLogin" class="btn btn-primary btn-block">Sign In</button>
                    </div>
                    <!-- /.col -->
                </div>
            </form>


            <p class="mb-1">
                <a href="forgot-password.php">I forgot my password</a>
            </p>
            <p class="mb-0" hidden>
                <a href="register.php" class="text-center">Register a new membership</a>
            </p>
        </div>
        <!-- /.card-body -->
    </div>
    <!-- /.card -->
</div>
<!--login-box -->

<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordField = document.getElementById('passwordField');

    togglePassword.addEventListener('click', function () {
        const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordField.setAttribute('type', type);
        this.classList.toggle('fa-lock');
        this.classList.toggle('fa-lock-open');
    });
</script>

<?php
    include('footer.php');
?>

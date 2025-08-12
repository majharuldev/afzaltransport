<?php
include('db_connection.php');
include('./PHPMailer/PHPMailerAutoload.php');

class operation_admin extends database_connection
{
	
	public function __construct(){
		parent:: __construct();
	}  
    
    
    //User Registration Only One Time
    public function admin_registration_submit($data){
        //get the value
        $full_name = strip_tags($data['full_name']);
        $email = strip_tags($data['email']);
        $phone = strip_tags($data['phone']);
        $password = strip_tags($data['password']);
        $type = strip_tags($data['type']);
        
        // Remove leading/trailing whitespace and convert to lowercase
        $full_name_lower = strtolower(trim($full_name));

        // Split the full name into parts
        $name_parts = explode(' ', $full_name_lower);

        // Initialize username with the first letter of the first part
        $username = substr($name_parts[0], 0, 1);

        // Append the first letter of subsequent parts to the username
        for ($i = 1; $i < count($name_parts); $i++) {
            $username .= substr($name_parts[$i], 0, 1);
        }
        
        $randomNumber = sprintf("%02d", mt_rand(0, 99));
        // Get the current date with month
        $currentDate = date("my");
        // Combine the short names, current date, and random number to create a unique ID
        $new_username = strtoupper($username. $currentDate . $randomNumber);

        // Function to generate random 6-digit number
        function generateRandomNumber() {
            return sprintf("%02d", mt_rand(0, 99));
        }

        // Query to check if username exists
        $sql = "SELECT * FROM tms_admin WHERE user_name = '$new_username'";
        $result =mysqli_query($this->connect,$sql);

        // If username doesn't exist, use the generated username
        if ($result->num_rows === 0) {
            $unique_username = $new_username;
        } 
        else {
            // Generate a unique username
            do {
                $unique_username = $username. $currentDate . generateRandomNumber();
                // Query to check if new username exists
                $sql = "SELECT * FROM tms_admin WHERE user_name = '$unique_username'";
                $result =mysqli_query($this->connect,$sql);

            } while ($result->num_rows > 0);
        }

        // Now $unique_username contains a unique 6-digit username
        $msg_query = "INSERT INTO tms_admin
						SET 
                        user_name = '$unique_username',
						full_name = '$full_name',
						email = '$email', 
						phone = '$phone', 
						password = '$password', 
						type = '$type'";
        
        $result=mysqli_query($this->connect,$msg_query);
     
        if($result){
            //$msg="Account Create succesfully";
            $last_id = mysqli_insert_id($this->connect);
            return $last_id;    
        }
        else{   
            $check=0;
            $msg = 'Message send Failed';
        }

        
    }
    
    
    /*----Update Admin Password*/
    public function updateAdminPassword($id,$data){
        $newPassword = strip_tags($data['newPassword']);
        
        $sql="UPDATE `tscs_admin` SET password ='$newPassword' WHERE `id`='$id' "; 
        
        $result=mysqli_query($this->connect,$sql);
        if($result){
            return $result;
        }
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
    }
    
    /*----Get All User Info----*/
    public function getAllUserInfo(){
		$sql="SELECT * FROM `tms_admin`";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    /*----Get User Info By ID----*/
    public function getUserInfoById($condition){
		$sql="SELECT * FROM `tms_admin` WHERE `id`= '$condition'";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    
    /*----Get User Info By ID----*/
    public function getGetUsernameById($condition){
		$sql="SELECT * FROM `tms_admin` WHERE `id`= '$condition'";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
            $row = mysqli_fetch_assoc($query_result);
            if($row>0){
                return $row;
            }
            else{
                return "";
            }
			
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}

    
    
    /*-----Update User Account Info By ID----*/
    public function updateAdminUserInfo($data, $id) {
        $full_name = strip_tags($data['full_name']);
        $email = strip_tags($data['email']);
        $phone = strip_tags($data['phone']);
        $password = strip_tags($data['password']);
        $type = strip_tags($data['type']);

    
        // Start building the SQL query
        $msg_query = "UPDATE `tms_admin`
                      SET 
                      full_name = '$full_name',
                      email = '$email', 
                      type = '$type', 
                      phone = '$phone'";

        // If password is not null or empty, include it in the query
        if (!empty($password)) {
            /*$password = password_hash($password, PASSWORD_BCRYPT);*/ // Use hashing for security
            $msg_query .= ", password = '$password'";
        }

        // Complete the query with the condition
        $msg_query .= " WHERE `id` = '$id'";

        $result = mysqli_query($this->connect, $msg_query);

        if ($result) {
            return $result;
        } else {
            return false;
        }
    }

    
    
    /*-----Update User Account Info By ID----*/
    public function updateDealerUserInfo($data, $id) {
        $full_name = strip_tags($data['full_name']);
        $email = strip_tags($data['email']);
        $phone = strip_tags($data['phone']);
        $password = strip_tags($data['password']);

    
        // Start building the SQL query
        $msg_query = "UPDATE `tms_admin`
                      SET 
                      full_name = '$full_name',
                      email = '$email', 
                      phone = '$phone'";

        // If password is not null or empty, include it in the query
        if (!empty($password)) {
            /*$password = password_hash($password, PASSWORD_BCRYPT);*/ // Use hashing for security
            $msg_query .= ", password = '$password'";
        }

        // Complete the query with the condition
        $msg_query .= " WHERE `id` = '$id'";

        $result = mysqli_query($this->connect, $msg_query);

        if ($result) {
            return $result;
        } else {
            return false;
        }
    }

    /*----Update User Account Status By User ID-----*/
    public function updateUserAccountStatusById($id, $status){
        $sql="UPDATE `tms_admin` SET status ='$status' WHERE `id`='$id'"; 
        
        $result=mysqli_query($this->connect,$sql);
        if($result){
            header('location:users.php');
        }
        else{
            die('Something wrong'.mysqli_error($this->connect));
        }
        
	}
    
    /*------User Account Delete------*/
    public function delete_user_account($user_id){
        $sql = "DELETE FROM `tms_admin` WHERE id = '$user_id'";

        $result = mysqli_query($this->connect, $sql);
        if($result){
            header('location:users.php');
        }
        else{
            die("Something Went Wrong: " . mysqli_error($this->connect));
        }
    }
    
    
     /*------Update User Info------*/
    public function updateUserInfoById($user_id,$data){
        $full_name = strip_tags($data['full_name']);
        $email = strip_tags($data['email']);
        $phone = strip_tags($data['phone']);
        $address = strip_tags($data['address']);
        $gender =strip_tags($data['gender']);
        $profession = strip_tags($data['profession']);
        $organization = strip_tags($data['organization']);
        $designation = strip_tags($data['designation']);
        $qualification = strip_tags($data['qualification']);
        $birth_day = strip_tags($data['birth_day']);
        $membership = strip_tags($data['membership']);
        $status = strip_tags($data['status']);
        
        $sql="UPDATE `tms_admin` SET `full_name`='$full_name',`email`='$email',`phone`='$phone',`address`='$address',`gender`='$gender',`profession`='$profession',`organization`='$organization',`designation`='$designation',`qualification`='$qualification',`birth_day`='$birth_day',`membership`='$membership',`status`='$status' WHERE `id`='$user_id'";
        
		$result=mysqli_query($this->connect,$sql);
        if($result){
            echo "Update successfull";
            header("location:user-profile.php");
        }
    }
    
    
    
    
    /*----Get Active User Info By ID----*/
    public function getActiveUserInfo(){
		$sql="SELECT * FROM `tscs_user` WHERE `status`= '1'";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    
     /*----get All Maintaince Data----*/
    public function getAllReq(){
        
        
    	$sql="SELECT * FROM `requisition`";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
        
    }
    
    
    
     /*----Get  maintaince  Info By ID----*/
    public function getMaintainceById($user_id){
        
         
    	$sql="SELECT * FROM `maintaince` where id='$user_id'";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
        
    }
    
     
        
        
   /* --- save fuel hyistory ---*/
    
  public function saveFuel($data) {
    $date = strip_tags($data['date']);
    $driver_name = strip_tags($data['driver_name']);
    $vehicle_no = strip_tags($data['vehicle_no']);
    $fuel_type = strip_tags($data['fuel_type']);
    $liters_of_fuel = strip_tags($data['liters_of_fuel']);
    $cost_per_liter = strip_tags($data['cost_per_liter']);
    $total_cost = strip_tags($data['total_cost']);
    $odometer_reading = strip_tags($data['odometer_reading']);
    $notes = strip_tags($data['notes']);
    $created_by = strip_tags($data['created_by']);

    $sql = "INSERT INTO `fuel_histroy`(`date`, `driver_name`, `vehicle_no`, `fuel_type`, `liters_of_fuel`, `cost_per_liter`,  `total_cost`, `odometer_reading`, `notes`,`created_by`)
            VALUES ('$date', '$driver_name', '$vehicle_no', '$fuel_type', '$liters_of_fuel', '$cost_per_liter', '$total_cost', '$odometer_reading', '$notes','$created_by')";

    $result = mysqli_query($this->connect, $sql);

    if ($result) {
        return $result;
    } else {
        die("SQL Error: " . mysqli_error($this->connect));
    }
}

        
    
   /* get all fuel histroy*/
    public function getFuelHistroy(){
        
       $sql="SELECT * FROM `fuel_histroy`";

          $result=mysqli_query($this->connect,$sql);

          if($result){
              
              return $result;
          }else{
              
              die("SQL Error: " . mysqli_error($this->connect));
              
          }

    }
    
   /* get all parts &spares*/
    public function getParts(){
        
       $sql="SELECT * FROM `parts_item`";

          $result=mysqli_query($this->connect,$sql);

          if($result){
              
              return $result;
          }else{
              
              die("SQL Error: " . mysqli_error($this->connect));
              
          }

    }
    
    
    /* get all parts &spares*/
    public function getAllIncome(){
        
       $sql="SELECT * FROM `daily_income`";

          $result=mysqli_query($this->connect,$sql);

          if($result){
              
              return $result;
          }else{
              
              die("SQL Error: " . mysqli_error($this->connect));
              
          }

    } 
    
    /* get all parts &spares*/
    public function getAllExpense(){
        
       $sql="SELECT * FROM `daily_expense`";

          $result=mysqli_query($this->connect,$sql);

          if($result){
              
              return $result;
          }else{
              
              die("SQL Error: " . mysqli_error($this->connect));
              
          }

    }
     /* get all parts &spares*/
    public function getAllLoan(){
        
       $sql="SELECT * FROM `loan`";

          $result=mysqli_query($this->connect,$sql);

          if($result){
              
              return $result;
          }else{
              
              die("SQL Error: " . mysqli_error($this->connect));
              
          }

    } 
    
    public function getTotalIncome() {
        // SQL query to get the total rent amount from all records
        $sql = "SELECT SUM(`rent`) AS total_rent_amount
                FROM `daily_income`";

        $query_result = mysqli_query($this->connect, $sql);

        if ($query_result) {
            $row = mysqli_fetch_assoc($query_result);

            // Check if the query returned a valid result
            if ($row && $row['total_rent_amount'] !== null) {
                // Format the total rent amount according to the Indian numbering system
                return $this->formatBDTNumber($row['total_rent_amount']);
            } 
            else {
                return 0; // no rows found or sum is NULL, return 0
            }
        } else {
            die('Query failed: ' . mysqli_error($this->connect));
        }
    }
    
  public function getTotalExpense() {
    // Get today's date in d-m-Y format (since your DB stores dates this way)
    $today = date('d-m-Y');

    // Corrected SQL query to filter today's expenses
    $sql = "SELECT
        SUM(fuel_cost) AS total_fuel_cost,
        SUM(service_cost) AS total_service_cost,
        SUM(driver_salary) AS total_driver_salary,
        SUM(driver_komision) AS total_driver_komision,
        SUM(toll) AS total_toll,
        SUM(others) AS total_others,
        SUM(fuel_cost + service_cost + driver_salary + driver_komision + toll + others) AS total_expense
    FROM daily_expense
    WHERE date = '$today'"; // Corrected WHERE clause

    $query_result = mysqli_query($this->connect, $sql);

    if ($query_result) {
        $row = mysqli_fetch_assoc($query_result);

        // Check if the query returned a valid result
        if ($row && $row['total_expense'] !== null) {
            // Format the total expense amount according to the Bangladeshi numbering system
            return $this->formatBDTNumber($row['total_expense']);
        } else {
            return 0; // No rows found or sum is NULL, return 0
        }
    } else {
        die('Query failed: ' . mysqli_error($this->connect));
    }
}


    
    
  
    
    /* Save parts &spares*/
    public function saveItem($data){
        
         $item_name = strip_tags($data['item_name']);
         $sql="INSERT INTO `parts_item`(`item_name`) VALUES ('$item_name')";

          $result=mysqli_query($this->connect,$sql);

          if($result){
              
              return $result;
          }else{
              
              die("SQL Error: " . mysqli_error($this->connect));
              
          }
        
    }
    
    
    /* get Single parts &spares*/
    
    public function getItemById($user_id){
        
          $item_name = strip_tags($data['item_name']);
        
       $sql = "SELECT * FROM `parts_item` WHERE id = $user_id";

          $result=mysqli_query($this->connect,$sql);

          if($result){
              
              return $result;
          }else{
              
              die("SQL Error: " . mysqli_error($this->connect));
              
          }
        
        
    }
    
    
     /*----Delete Spare&Parts-----*/
    public function deletemItemById($id){
       $sql="DELETE FROM parts_item WHERE id='$id'";
		$result=mysqli_query($this->connect,$sql);
		if($result){
			   header('location:item-list.php');
		}
		else{
			die("Something Went Wrong".mysqli_error($this->connect));
		}
    }

    
    /* Update parts &spares*/
      public function updateItem($data, $user_id) {
        $item_name = strip_tags($data['item_name']);

        $sql = "UPDATE `parts_item`
                SET item_name = '$item_name'
                WHERE id = $user_id";

        $result = mysqli_query($this->connect, $sql);

        if ($result) {
            return $result;
        } else {
            die("SQL Error: " . mysqli_error($this->connect));
        }
    }
    
    

    
    
    
  /*--------  get fuel info by id------*/
        
    public function getFuelById($user_id){
        
         $sql="SELECT * FROM `fuel_histroy` where id='$user_id'";
          $result=mysqli_query($this->connect,$sql);
        if($result){
            
            return $result;
            
        }else{
            
              die("SQL Error: " . mysqli_error($this->connect));
        }
        
    }
    
    
    
    
   /*-----update fuel data-----*/
    
    public function updateFuel($data,$user_id){
        
            $date = strip_tags($data['date']);
            $driver_name = strip_tags($data['driver_name']);
            $vehicle_no = strip_tags($data['vehicle_no']);
            $fuel_type = strip_tags($data['fuel_type']);
            $liters_of_fuel = strip_tags($data['liters_of_fuel']);
            $cost_per_liter = strip_tags($data['cost_per_liter']);
            $total_cost = strip_tags($data['total_cost']);
            $odometer_reading = strip_tags($data['odometer_reading']);
            $notes = strip_tags($data['notes']);
            $created_by = strip_tags($data['created_by']);

        
        $sql = "UPDATE `fuel_histroy`
        SET `date` = '$date',
        `driver_name` = '$driver_name',
        `vehicle_no` = '$vehicle_no',
        `fuel_type` = '$fuel_type',
        `liters_of_fuel` = '$liters_of_fuel',
        `cost_per_liter` = '$cost_per_liter',
        `total_cost` = '$total_cost',
        `odometer_reading` = '$odometer_reading',
        `notes` = '$notes' ,
        `created_by` = '$created_by'
        WHERE `id` = '$user_id'";
        
        
        $result = mysqli_query($this->connect, $sql);

        if ($result) {
           
            return $result;
            
        } else {
            die("SQL Error: " . mysqli_error($this->connect));
        }   
        
        
    }
    
    
    
    
     /*----save maintaince data----*/
    
    public function saveMainTaince($data) {
        // Extract and sanitize inputs
        $date = strip_tags($data['date']);
        $service_type = strip_tags($data['service_type']);
        $service_name = implode(', ', array_map('strip_tags', $data['service_name']));
        $maintaince_type = strip_tags($data['maintaince_type']);
        $cost = strip_tags($data['cost']);
        $vehicle_no = strip_tags($data['vehicle_no']);
        $charge = strip_tags($data['charge']);
        $total_cost = strip_tags($data['total_cost']);
        $priority = strip_tags($data['priority']);
        $service_for = strip_tags($data['service_for']);
        $notes = strip_tags($data['notes']);
        $created_by = strip_tags($data['created_by']);

        // Build the SQL query
        $sql = "INSERT INTO `maintaince`(`date`, `service_type`, `service_name`, `maintaince_type`, `cost`, `vehicle_no`, `charge`, `total_cost`, `priority`, `service_for`, `notes`,`created_by`)
        VALUES ('$date', '$service_type', '$service_name', '$maintaince_type', '$cost', '$vehicle_no', '$charge', '$total_cost', '$priority', '$service_for', '$notes','$created_by')";


        $result=mysqli_query($this->connect,$sql);


        if ($result){
            return $result;
        } 
        else {
            die("SQL Error: " . mysqli_error($this->connect));
        }
    }

      /*-----Update Income Trip-----*/
    public function Update_trip_income($data,$id){


        $demurrage_time = strip_tags($data['demurrage_time']);
        $demurrage_rate = strip_tags($data['demurrage_rate']);
        $demurrage_charge = strip_tags($data['demurrage_charge']);
        $rent = strip_tags($data['rent']);
      


                $sql = "UPDATE `own_trip`
                            SET
                            `demurrage_time` = '$demurrage_time',
                            `demurrage_rate` = '$demurrage_rate',
                            `demurrage_charge` = '$demurrage_charge',
                            `rent` = '$rent'
                            WHERE `id` = $id"; // Replace `id` with the primary key or unique identifier

        $query_result = mysqli_query($this->connect, $sql);

        if($query_result){
            return $query_result;
        } 
        else {
            // Handle error, including the query in the error message for debugging
            die('Something went wrong: ' . mysqli_error($this->connect) . '. SQL: ' . $sql);
        }


    }
    
    /*-----Update Expense Trip-----*/
    public function Update_trip_expense($data,$id){

       
        $run_other_cost = strip_tags($data['run_other_cost']);
        $run_total = strip_tags($data['run_total']);
        $trip_cost = strip_tags($data['trip_cost']);


        $sql = "UPDATE `own_trip`
                            SET
                           
                            `run_other_cost` = '$run_other_cost',
                            `run_total` = '$run_total',
                            `trip_cost` = '$trip_cost'
                            WHERE `id` = $id"; // Replace `id` with the primary key or unique identifier

        $query_result = mysqli_query($this->connect, $sql);

        if($query_result){
            return $query_result;
        } 
        else {
            // Handle error, including the query in the error message for debugging
            die('Something went wrong: ' . mysqli_error($this->connect) . '. SQL: ' . $sql);
        }


    }
    
    
    
    // update maintaince info by id
    //    
    public function updateMaintaince($data,$user_id){
        
        
         $date = strip_tags($data['date']);
    $service_type = strip_tags($data['service_type']);
    $service_name = implode(', ', array_map('strip_tags', $data['service_name']));

    $maintaince_type = strip_tags($data['maintaince_type']);
    $cost = strip_tags($data['cost']);
    $vehicle_no = strip_tags($data['vehicle_no']);
    $charge = strip_tags($data['charge']);
    $total_cost = strip_tags($data['total_cost']);
    $priority = strip_tags($data['priority']);
    $service_for = strip_tags($data['service_for']);
    $notes = strip_tags($data['notes']);
        
        
        
        $sql = "UPDATE `maintaince` 
        SET 
            `date` = '$date', 
            `service_type` = '$service_type', 
            `service_name` = '$service_name', 
            `maintaince_type` = '$maintaince_type', 
            `cost` = '$cost', 
            `vehicle_no` = '$vehicle_no', 
            `charge` = '$charge', 
            `total_cost` = '$total_cost', 
            `priority` = '$priority', 
            `service_for` = '$service_for', 
            `notes` = '$notes' 
        WHERE `id` = '$user_id'";

         $result=mysqli_query($this->connect,$sql);


    if ($result){

    return $result;

    } else {
    die("SQL Error: " . mysqli_error($this->connect));
    }
    }
        
    
    
    
    
    /*----Get Pending User Info By ID----*/
    public function getInactiveUserInfo(){
		$sql="SELECT * FROM `tscs_user` WHERE `status`= '0'";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}

   
    
    
    /*get dealer info*/
    
    public function getDealerInfo($dealerName) {

            $sql = "SELECT * FROM dealer WHERE dealer_name='$dealerName'";

            $query_result = mysqli_query($this->connect, $sql);

            if ($query_result) {
                return $query_result;
                
            } else {
                die('Something went wrong: ' . mysqli_error($this->connect)); // Handle errors
            }
    }
    
    /*----Get All Daily report----*/
    public function getAllReport(){
		$sql="SELECT * FROM `daily_report`";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}

     /*----Mis Daily Report Found Or Create----*/
    public function checkMisReportFoundOrCreate($data,$date){
        $total_req = "";
        $confirm_req = "";
        $portal_entry = "";
        
        $requirment_qty = strip_tags($data['trans_qty']);
        $app_post = strip_tags($data['app_post_done']);
        $sms_sent = strip_tags($data['sms_sent_done']);
        
        if($app_post==="1"){
            $app_post = $requirment_qty;
        }
        
        if($sms_sent==="1"){
            $sms_sent = $requirment_qty;
        }
        
        $sql="SELECT * FROM `daily_report` WHERE `date`= '$date'";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
             // Fetch the row from the result set
            $row = mysqli_fetch_assoc($query_result);

            // Check if a row was found
            if ($row) {
                $daily_report_id = $row['daily_report_id'];

                $total_req = $row['total_req'] + $requirment_qty;
                $confirm_req = $row['confirm_req'] + $requirment_qty;
                $portal_entry = $row['portal_entry'] + $requirment_qty;
                
                $app_post_total = $row['app_post'] + $app_post;
                $sms_sent_total = $row['sms_sent'] + $sms_sent;

                $sql_update = "UPDATE `daily_report` SET 
                                   total_req = '$total_req', 
                                   app_post = '$app_post_total', 
                                   confirm_req = '$confirm_req', 
                                   sms_sent = '$sms_sent_total', 
                                   portal_entry = '$portal_entry' 
                               WHERE `daily_report_id` = '$daily_report_id'";

                $resultSi = mysqli_query($this->connect, $sql_update);

                if ($resultSi) {
                    // Echo the ID
                    return $daily_report_id;
                }
            }
            else {
                $total_req = $requirment_qty;
                $confirm_req = $requirment_qty;
                $portal_entry = $requirment_qty;
                $statement = "Pending";
                
                $sql = "INSERT INTO `daily_report` (`date`, `total_req`, `app_post`, `confirm_req`, `sms_sent`, `portal_entry`, `statement`)
                VALUES ('$date', '$total_req', '$app_post', '$confirm_req', '$sms_sent', '$portal_entry', '$statement')";


                $result = mysqli_query($this->connect, $sql);
                if ($result) {
                    $last_id = mysqli_insert_id($this->connect);
                    return $last_id;
                } 
            }
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
    }
    
   
    /*----mis report save ----*/
    public function save_mis_report($data,$daily_report_id) {
     
        $date = strip_tags($data['date']);
        $load_point = strip_tags($data['load_point']);
        $unload_point = strip_tags($data['unload_point']);
    
        $client_name = strip_tags($data['client_name']);
        $client_type = strip_tags($data['client_type']);
        $req_type = strip_tags($data['req_type']);
        
        $trans_cate = strip_tags($data['trans_cate']);
        $trans_qty = strip_tags($data['trans_qty']);

        $trans_rate = strip_tags($data['trans_rate']);
        $trans_d_rate = strip_tags($data['trans_d_rate']);
        $trans_d_qty = strip_tags($data['trans_d_qty']);
        $trans_cost = strip_tags($data['trans_cost']);

        $labor_qty = strip_tags($data['labor_qty']);
        $labor_rate = strip_tags($data['labor_rate']);
        $labor_over_qty = strip_tags($data['labor_over_qty']);
        $labor_over_rate = strip_tags($data['labor_over_rate']);
        $labor_cost = strip_tags($data['labor_cost']);

        $eq_qty = strip_tags($data['eq_qty']);
        $eq_name = strip_tags($data['eq_name']);
        $eq_rate = strip_tags($data['eq_rate']);
        $eq_d_qty = strip_tags($data['eq_d_qty']);
        $eq_d_rate = strip_tags($data['eq_d_rate']);
        $e_total = strip_tags($data['e_total']);

        $trans_vat = strip_tags($data['trans_vat']);
        $equip_vat = strip_tags($data['equip_vat']);
        $labor_vat = strip_tags($data['labor_vat']);
        $revenue = strip_tags($data['revenue']);

        $app_post_done = strip_tags($data['app_post_done']);
        $sms_sent_done = strip_tags($data['sms_sent_done']);
        
        $bill_status="Not Submited";
        
                 

        $sql = "INSERT INTO `single_requirment`(`daily_report_id`,`date`, `load_point`, `unload_point`, `req_type`, `client_name`, `client_type`, `trans_cate`, `trans_qty`, `trans_rate`, `trans_d_rate`, `trans_d_qty`, `trans_cost`, `labor_qty`, `labor_rate`, `labor_over_qty`, `labor_over_rate`, `labor_cost`,`eq_name`, `eq_qty`, `eq_rate`, `eq_d_qty`, `eq_d_rate`, `e_total`, `trans_vat`, `equip_vat`, `labor_vat`, `revenue`, `app_post_done`, `sms_sent_done`,`bill_status`) VALUES ('$daily_report_id','$date', '$load_point', '$unload_point', '$req_type', '$client_name', '$client_type', '$trans_cate', '$trans_qty', '$trans_rate', '$trans_d_rate', '$trans_d_qty', '$trans_cost', '$labor_qty', '$labor_rate', '$labor_over_qty', '$labor_over_rate', '$labor_cost','$eq_name', '$eq_qty', '$eq_rate', '$eq_d_qty', '$eq_d_rate', '$e_total', '$trans_vat', '$equip_vat', '$labor_vat', '$revenue', '$app_post_done', '$sms_sent_done','$bill_status')";


        $result = mysqli_query($this->connect, $sql);
        if ($result) {
            return $result;
        } else {
            // Log error or handle it as needed
            return false;
        }

    }
    
    
    /*----Get single req Info By ID----*/
    public function getMisReport($condition){

        $condition = mysqli_real_escape_string($this->connect, $condition);
        $sql = "SELECT * FROM `daily_report` WHERE `daily_report_id` = '$condition'";

        $query_result = mysqli_query($this->connect, $sql);

        if($query_result){
            return $query_result;
        } else {
            // Handle error, including the query in the error message for debugging
            die('Something went wrong: ' . mysqli_error($this->connect) . '. SQL: ' . $sql);
        }
    }


    public function updateSingleReport($data, $user_id) {
        // Sanitize the input data
        $date = mysqli_real_escape_string($this->connect, $data['date']);
        $load_point = mysqli_real_escape_string($this->connect, $data['load_point']);
        $unload_point = mysqli_real_escape_string($this->connect, $data['unload_point']);
        $client_name = mysqli_real_escape_string($this->connect, $data['client_name']);
        $client_type = mysqli_real_escape_string($this->connect, $data['client_type']);
        $req_type = mysqli_real_escape_string($this->connect, $data['req_type']);
        $trans_cate = mysqli_real_escape_string($this->connect, $data['trans_cate']);
        $trans_qty = mysqli_real_escape_string($this->connect, $data['trans_qty']);
        $trans_rate = mysqli_real_escape_string($this->connect, $data['trans_rate']);
        $trans_d_rate = mysqli_real_escape_string($this->connect, $data['trans_d_rate']);
        $trans_d_qty = mysqli_real_escape_string($this->connect, $data['trans_d_qty']);
        $trans_cost = mysqli_real_escape_string($this->connect, $data['trans_cost']);
        $labor_qty = mysqli_real_escape_string($this->connect, $data['labor_qty']);
        $labor_rate = mysqli_real_escape_string($this->connect, $data['labor_rate']);
        $labor_over_qty = mysqli_real_escape_string($this->connect, $data['labor_over_qty']);
        $labor_over_rate = mysqli_real_escape_string($this->connect, $data['labor_over_rate']);
        $labor_cost = mysqli_real_escape_string($this->connect, $data['labor_cost']);
        $labor_vat = mysqli_real_escape_string($this->connect, $data['labor_vat']);
        $eq_qty = mysqli_real_escape_string($this->connect, $data['eq_qty']);
        $eq_name = mysqli_real_escape_string($this->connect, $data['eq_name']);
        $eq_rate = mysqli_real_escape_string($this->connect, $data['eq_rate']);
        $eq_d_qty = mysqli_real_escape_string($this->connect, $data['eq_d_qty']);
        $eq_d_rate = mysqli_real_escape_string($this->connect, $data['eq_d_rate']);
        $e_total = mysqli_real_escape_string($this->connect, $data['e_total']);
        $trans_vat = mysqli_real_escape_string($this->connect, $data['trans_vat']);
        $equip_vat = mysqli_real_escape_string($this->connect, $data['equip_vat']);
        $revenue = mysqli_real_escape_string($this->connect, $data['revenue']);
        $app_post_done = mysqli_real_escape_string($this->connect, $data['app_post_done']);
        $sms_sent_done = mysqli_real_escape_string($this->connect, $data['sms_sent_done']);

        // SQL query
        $sql = "UPDATE `single_requirment` 
                SET 
                    `date` = '$date',
                    `load_point` = '$load_point',
                    `unload_point` = '$unload_point',
                    `req_type` = '$req_type',
                    `client_name` = '$client_name',
                    `client_type` = '$client_type',
                    `trans_cate` = '$trans_cate',
                    `trans_qty` = '$trans_qty', 
                    `trans_rate` = '$trans_rate',
                    `trans_d_rate` = '$trans_d_rate',
                    `trans_d_qty` = '$trans_d_qty',
                    `trans_cost` = '$trans_cost',
                    `labor_qty` = '$labor_qty',
                    `labor_rate` = '$labor_rate',
                    `labor_over_qty` = '$labor_over_qty',
                    `labor_over_rate` = '$labor_over_rate',
                    `labor_cost` = '$labor_cost',
                    `labor_vat` = '$labor_vat',
                    `eq_name` = '$eq_name',
                    `eq_qty` = '$eq_qty',
                    `eq_rate` = '$eq_rate',
                    `eq_d_qty` = '$eq_d_qty',
                    `eq_d_rate` = '$eq_d_rate',
                    `e_total` = '$e_total',
                    `equip_vat` = '$equip_vat',
                    `revenue` = '$revenue',
                    `app_post_done` = '$app_post_done',
                    `sms_sent_done` = '$sms_sent_done'
                WHERE `id` = '$user_id'";

        // Execute query
        $result = mysqli_query($this->connect, $sql);

        if ($result) {
            return true;
        } else {
            // Log error or handle it as needed
            error_log("Failed to update single requirement: " . mysqli_error($this->connect));
            return false;
        }
    }

    
     /*------Update single Report------*/
    public function update_single_report($user_id){
      
        $sms_sent_done = "1";

        $sql = "UPDATE `single_trip` SET  `sms_sent`='$sms_sent_done' WHERE `id`='$user_id'";

        $result = mysqli_query($this->connect, $sql);
        if ($result) {
            return $result;
            /*echo "Update successful";
            header("Location: index.php");
            exit;*/ // Make sure to exit after header redirection
        } else {
            echo "Error updating record: " . mysqli_error($this->connect);
        }
    }  

    
    /*----getAllSaleAmount-----*/
    public function getAllSaleAndRevenueAmount($id, $data){
        $sql = "SELECT * FROM `single_requirment` WHERE `daily_report_id`= '$id'";
        $query_result = mysqli_query($this->connect, $sql);
        if ($query_result) {
            $total_amount = 0; // Initialize the total sale to zero
            // Fetch the rows from the result set
            while ($userData = mysqli_fetch_array($query_result)) {
                $amount = $userData[$data];
                $total_amount += $amount; // Sum up the prices
            }
        } else {
            die('Something wrong: ' . mysqli_error($this->connect));
        }
        return $total_amount; // Return the total sale amount
    }

    /*----getDailyReport-----*/
    public function getDailyReport(){
        $sql = "SELECT * FROM `single_requirment`";
        $query_result = mysqli_query($this->connect, $sql);
        if ($query_result) {
            return $query_result;
        } else {
            die('Something wrong: ' . mysqli_error($this->connect));
        }
        return $total_amount; // Return the total sale amount
    }
    
    /*----Bil report save ----*/
    public function save_bil_report($data,$date_formatted) {
        $date = $date_formatted;

        $client_name = strip_tags($data['client_name']);
        $destination = strip_tags($data['destination']);
        $trans_cate = strip_tags($data['trans_cate']);
        $transport_qty = strip_tags($data['transport_qty']);
        $labour_qty = strip_tags($data['labour_qty']);
        $transport_rate = strip_tags($data['transport_rate']);
        $labour_rate = strip_tags($data['labour_rate']);
        $demarage_rate = strip_tags($data['demarage_rate']);
        $transport_amount_vout = strip_tags($data['transport_amount_vout']);
        $labour_v_out = strip_tags($data['labour_v_out']);
        $equipment = strip_tags($data['equipment']);
        $trans_vat = strip_tags($data['trans_vat']);
        $labour_vat = strip_tags($data['labour_vat']);
        $trans_with_vat = strip_tags($data['trans_with_vat']);
        $labour_with_vat = strip_tags($data['labour_with_vat']);


        $sql = "INSERT INTO `bill_report` (`date`, `client_name`, `destination`, `trans_cate`, `transport_qty`, `labour_qty`, `transport_rate`, `labour_rate`, `demarage_rate`, `transport_amount_vout`, `labour_v_out`, `equipment`, `trans_vat`, `labour_vat`, `trans_with_vat`, `labour_with_vat`) VALUES ('$date', '$client_name', '$destination', '$trans_cate', '$transport_qty', '$labour_qty', '$transport_rate', '$labour_rate', '$demarage_rate', '$transport_amount_vout', '$labour_v_out', '$equipment', '$trans_vat', '$labour_vat', '$trans_with_vat', '$labour_with_vat')";

        $result = mysqli_query($this->connect, $sql);
        if ($result) {    
            return $result;
                
        } 
        else {
            // Log error or handle it as needed
            return false;
        }
   }
    
    
    
    
    
    /*-------get vendor trip by id--------*/
    
   public function getSingleTrip($user_id){
    
 $sql = "SELECT * FROM single_trip WHERE id = $user_id";

    
    $query_result = mysqli_query($this->connect, $sql);
    if ($query_result) {
        return $query_result;
    } else {
        die('Something wrong: ' . mysqli_error($this->connect));
    }
} 
    
    public function getvendorInc($user_id){
         $user_id = intval($user_id); // Always sanitize inputs

     $sql = "SELECT * FROM single_trip WHERE id = $user_id";


        $query_result = mysqli_query($this->connect, $sql);
        if ($query_result) {
            return $query_result;
        } else {
            die('Something wrong: ' . mysqli_error($this->connect));
        }
    }
    
    
    
    
    
    
    /*------getMonthly  Expense----------*/
 public function getCurrentMonthRunTotal() {
    $year = date('Y');
    $month = date('m');

    // Convert string date (e.g., 23-04-2025) to real date for filtering
    $sql = "SELECT SUM(run_total) AS total_run FROM `own_trip` 
            WHERE YEAR(STR_TO_DATE(`date`, '%d-%m-%Y')) = '$year' 
              AND MONTH(STR_TO_DATE(`date`, '%d-%m-%Y')) = '$month'";

    $query_result = mysqli_query($this->connect, $sql);

    if ($query_result) {
        $row = mysqli_fetch_assoc($query_result);

        if ($row && $row['total_run'] !== null) {
            return $row['total_run']; // ✅ Final total
        } else {
            return 0; // No matching rows
        }
    } else {
        die('Query failed: ' . mysqli_error($this->connect));
    }
}


   
    /*========monthly expense========*/
    public function getCurrentMonthRentTotal() {
    $year = date('Y');
    $month = date('m');

    // Use STR_TO_DATE to convert '23-04-2025' to proper DATE
    $sql = "SELECT SUM(rent) AS total_rent FROM `own_trip` 
            WHERE YEAR(STR_TO_DATE(`date`, '%d-%m-%Y')) = '$year' 
              AND MONTH(STR_TO_DATE(`date`, '%d-%m-%Y')) = '$month'";

    $query_result = mysqli_query($this->connect, $sql);

    if ($query_result) {
        $row = mysqli_fetch_assoc($query_result);

        if ($row && $row['total_rent'] !== null) {
            return $row['total_rent'];
        } else {
            return 0;
        }
    } else {
        die('Query failed: ' . mysqli_error($this->connect));
    }
}


    
    
    


    
    
      
    /*------Save Single Trip--------*/
    public function save_trip($data){

        $date = strip_tags($data['date']);
        $dealer_name = strip_tags($data['dealer_name']);
        $vendor_id = strip_tags($data['vendor_id']);
        $vehicle_id = strip_tags($data['vehicle_id']);
        $load_point = strip_tags($data['load_point']);
        $unload_point = strip_tags($data['unload_point']);
        $rent_amount = strip_tags($data['rent_amount']);
        $vendor_rent = strip_tags($data['vendor_rent']);
        $vehicle_no = strip_tags($data['vehicle_no']);
        $driver_name = strip_tags($data['driver_name']);
        $driver_mobile = strip_tags($data['driver_mobile']);
        $chalan_no = strip_tags($data['chalan_no']);
        $sms_sent = strip_tags($data['sms_sent']);
        
        $demurrage_time = strip_tags($data['demurrage_time']);
        $demurrage_rate = strip_tags($data['demurrage_rate']);
        $demurrage_charge = strip_tags($data['demurrage_charge']);

        $status="done";
        $bill_rec="pending";


        $sql = "INSERT INTO `single_trip`
        (`date`, `dealer_name`,  `vendor_id`, `vehicle_id`, `load_point`, `unload_point`, `rent_amount`, `vehicle_no`, `driver_name`, `driver_mobile`, `vendor_rent`,`demurrage_time`,`demurrage_rate`,`demurrage_charge`,  `chalan_no`, `sms_sent`, `status`,`bill_rec`)
        VALUES
        ('$date', '$dealer_name', '$vendor_id', '$vehicle_id', '$load_point', '$unload_point', '$rent_amount', '$vehicle_no', '$driver_name', '$driver_mobile', '$vendor_rent','$demurrage_time','$demurrage_rate','$demurrage_charge', '$chalan_no', '$sms_sent', '$status','$bill_rec')";


        $query_result = mysqli_query($this->connect, $sql);

        if($query_result){
            return $query_result;
        } else {
            // Handle error, including the query in the error message for debugging
            die('Something went wrong: ' . mysqli_error($this->connect) . '. SQL: ' . $sql);
        }

    }
    
    /*-----Update Single Trip-----*/
    public function Update_trip($data,$user_id){
        
        $date = strip_tags($data['date']);
        $dealer_name = strip_tags($data['dealer_name']);
        $dealer_id = strip_tags($data['dealer_id']);
        $vendor_id = strip_tags($data['vendor_id']);
        $vehicle_id = strip_tags($data['vehicle_id']);
        $load_point = strip_tags($data['load_point']);
        $unload_point = strip_tags($data['unload_point']);
        $rent_amount = strip_tags($data['rent_amount']);
        $vendor_rent = strip_tags($data['vendor_rent']);
        $vehicle_no = strip_tags($data['vehicle_no']);
        $driver_name = strip_tags($data['driver_name']);
        $driver_mobile = strip_tags($data['driver_mobile']);
        $chalan_no = strip_tags($data['chalan_no']);
        $sms_sent = strip_tags($data['sms_sent']);
   $demurrage_time = strip_tags($data['demurrage_time']);
        $demurrage_rate = strip_tags($data['demurrage_rate']);
        $demurrage_charge = strip_tags($data['demurrage_charge']);

        $status="done";
        
        
        $sql = "UPDATE `single_trip` 
        SET 
            `date` = '$date', 
            `dealer_name` = '$dealer_name', 
            `dealer_id` = '$dealer_id', 
            `vendor_id` = '$vendor_id', 
            `vehicle_id` = '$vehicle_id', 
            `load_point` = '$load_point', 
            `unload_point` = '$unload_point', 
            `rent_amount` = '$rent_amount', 
            `vendor_rent` = '$vendor_rent', 
            `vehicle_no` = '$vehicle_no', 
            `driver_name` = '$driver_name', 
            `driver_mobile` = '$driver_mobile', 
            `chalan_no` = '$chalan_no', 
            `sms_sent` = '$sms_sent', 
            `demurrage_time` = '$demurrage_time', 
            `demurrage_rate` = '$demurrage_rate', 
            `demurrage_charge` = '$demurrage_charge', 
            `status` = '$status'
        WHERE `id` = $user_id"; // Replace `id` with the primary key or unique identifier

        
        
         $query_result = mysqli_query($this->connect, $sql);

        if($query_result){
            return $query_result;
        } else {
            // Handle error, including the query in the error message for debugging
            die('Something went wrong: ' . mysqli_error($this->connect) . '. SQL: ' . $sql);
        }
        
  
    }
    
    
    /*----Delete Single Trip Info By ID-----*/
    public function deleteSingleTripById($id){
        
		$sql="DELETE FROM single_trip WHERE id='$id'";
		$result=mysqli_query($this->connect,$sql);
		if($result){
			$_SESSION['message']="Sucessfully Deleted";
			header('Location:vendor-trip-list.php');
		}
		else{
			die("Something Went Wrong".mysqli_error($this->connect));
		}
	}
      /*----Delete own Trip Info By ID-----*/
    public function deleteOwnTripById($id){
        
		  $sql = "DELETE FROM `own_trip` WHERE id ='$id'";
          $result = mysqli_query($this->connect, $sql);

        if ($result) {
            $_SESSION['message'] = "Successfully deleted!";
            $_SESSION['message_type'] = "success";
            header('Location: own-trip-list.php');
            exit;
    } else {
        $_SESSION['message'] = "Something went wrong: " . mysqli_error($this->connect);
        $_SESSION['message_type'] = "error";
        header('Location: own-trip-list.php');
        exit;
     }
        
	}
    
    
    
    
/*update vehicle requi by Id*/
 public function update_req($data, $user_id) {
    $status = strip_tags($data['status']);
    $remarks = strip_tags($data['remarks']);

    $sql = "UPDATE `requisition` 
            SET status = '$status',
             remarks = '$remarks'
            WHERE id = $user_id"; // Removed quotes from $user_id

    $query_result = mysqli_query($this->connect, $sql);

    if ($query_result) {
        return $query_result;
    } else {
        error_log('SQL Error: ' . mysqli_error($this->connect)); // Logs error instead of exposing it
        die('Something went wrong. Please try again.');
    }
}


    
    /*------bill_update--------*/
    public function updateBillInfo($id) {

        $bill_rec = "Approved";
        $status = "done";
            $sql = "UPDATE `single_trip`
            SET
            bill_rec = '$bill_rec',
            status = '$status'
            WHERE id = $id";
        $query_result = mysqli_query($this->connect, $sql);
        if ($query_result) {
           header("Location: bill-list.php");
            exit;
        } else {

            die('Something went wrong: ' . mysqli_error($this->connect) . '. SQL: ' . $sql);
        }
    }

    
    /*======dailey expense=======*/
   public function dialyCompanyExpense($data) {
    $date = strip_tags($data['date']);
    $paid_to = strip_tags($data['paid_to']);
    $remarks = strip_tags($data['remarks']);
    $amount = strip_tags($data['amount']);
    $status = "1";

    $sql = "INSERT INTO expense (
        date,
        paid_to,
        remarks,
        amount,
        status
    ) VALUES (
        '$date',
        '$paid_to',
        '$remarks',
        '$amount',
        '$status'
    )";

    $query_result = mysqli_query($this->connect, $sql);

    if ($query_result) {
        return $query_result;
    } else {
        die('Something went wrong: ' . mysqli_error($this->connect));
    }
}
    
    
    
    
    /*====update expense===========*/
    
    public function updateDailyExpense($data,$user_id){
        
     $date = strip_tags($data['date']);
    $paid_to = strip_tags($data['paid_to']);
    $remarks = strip_tags($data['remarks']);
    $amount = strip_tags($data['amount']);
    $status = "1";
        
     $sql = "UPDATE expense SET
    date = '$date',
    paid_to = '$paid_to',
    remarks = '$remarks',
    amount = '$amount',
    status = '$status'
    WHERE id = '$user_id'";

        $query_result = mysqli_query($this->connect, $sql);

    if ($query_result) {
        return $query_result;
    } else {
        die('Something went wrong: ' . mysqli_error($this->connect));
    }
        
    }
                                                        

    
    /*=====get daily iexpense list=======*/
    public function AllDailyExpense(){
        
        $sql="SELECT * FROM `expense`";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
        
    } 
    
    /*=====get daily iexpense list=======*/
    public function getDailyExpenByID($user_id){
        
        $sql="SELECT * FROM `expense` WHERE `id`= '$user_id'";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
        
    }
    
    
     public function deletemExpenseById($id){
       $sql="DELETE FROM expense WHERE id='$id'";
		$result=mysqli_query($this->connect,$sql);
		if($result){
			   header('location:daily-expense-list.php');
		}
		else{
			die("Something Went Wrong".mysqli_error($this->connect));
		}
    }
        
        
    /*------Save OWN Trip--------*/
    public function save_OwnTrip($data) {
        $date = strip_tags($data['date']);
        $trip_time = strip_tags($data['trip_time']);
        $load_point = strip_tags($data['load_point']);
        $unload_point = strip_tags($data['unload_point']);
        $driver_name = strip_tags($data['driver_name']);
        $driver_mobile = strip_tags($data['driver_mobile']);
        $fuel_cost = strip_tags($data['fuel_cost']);
        $toll = strip_tags($data['toll']);
        $police= strip_tags($data['police']);
        $trip_com = strip_tags($data['trip_com']);
        $vehicle_no = strip_tags($data['vehicle_no']);
        $demurrage_charge = strip_tags($data['demurrage_charge']);
        $demurrage_time = strip_tags($data['demurrage_time']);
        $demurrage_rate = strip_tags($data['demurrage_rate']);
        $run_other_cost = strip_tags($data['run_other_cost']); // Fixed key
        $run_total = strip_tags($data['run_total']);
        $trip_cost = strip_tags($data['trip_cost']);
        $customer_name = strip_tags($data['customer_name']);
        $rent = strip_tags($data['rent']);
        $created_by = strip_tags($data['created_by']);
        $fooding = strip_tags($data['fooding']);
    
        
        $advance_pay = strip_tags($data['advance_pay']);
        $status = "unpaid";


       $sql = "INSERT INTO own_trip (
                    date,
                    trip_time,
                    load_point,
                    unload_point,
                    driver_name,
                    driver_mobile,
                    fuel_cost,
                    toll,
                    police,
                    trip_com,
                    vehicle_no,
                    run_other_cost,
                    run_total,
                    trip_cost,
                    demurrage_charge,
                    demurrage_time,
                    demurrage_rate,
                    customer_name,
                    rent,
                    advance_pay, 
                    created_by,
                    fooding,
                    status
                ) VALUES (
                    '$date',
                    '$trip_time',
                    '$load_point',
                    '$unload_point',
                    '$driver_name',
                    '$driver_mobile',
                    '$fuel_cost',
                    '$toll',
                    '$police',
                    '$trip_com',
                    '$vehicle_no',
                    '$run_other_cost',
                    '$run_total',
                    '$trip_cost',
                    '$demurrage_charge',
                    '$demurrage_time',
                    '$demurrage_rate',
                    '$customer_name',
                    '$rent',
                    '$advance_pay', 
                    '$created_by', 
                    '$fooding',
                    '$status'
                )";



        $query_result = mysqli_query($this->connect, $sql);

        if ($query_result) {
        return $query_result;
        } else {
        die('Something went wrong: ' . mysqli_error($this->connect));
        }
        }                                                           


        /*----Get All Daily report----*/ 
    public function getExRentTrip(){
		$sql="SELECT * FROM `single_trip`";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	} public function getInRentTrip(){
		$sql="SELECT * FROM `single_trip`";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    /*----Get single Vehicle Trip Info By ID----*/
    public function getInfoSingleVehicleTripById($condition){
        $sql="SELECT * FROM `single_trip` WHERE `vehicle_id`= '$condition'";
        $query_result=mysqli_query($this->connect,$sql);
        if($query_result){
            return $query_result;
        }
        else{
            die('Something wrong'.mysqli_error($this->connect));
        }

    }
    
    /*----Get single req Info By ID----*/
    public function getInfoSingleById($condition){
        $sql="SELECT * FROM `single_trip` WHERE `id`= '$condition'";
        $query_result=mysqli_query($this->connect,$sql);
        if($query_result){
            return $query_result;
        }
        else{
            die('Something wrong'.mysqli_error($this->connect));
        }

    } 
    
    /*----get All Trip----*/
    public function getAllRentTrip(){
        $sql="SELECT * FROM `single_trip`";
        $query_result=mysqli_query($this->connect,$sql);
        if($query_result){
            return $query_result;
        }
        else{
            die('Something wrong'.mysqli_error($this->connect));
        }

    } 
    
    /*----Get single req Info By ID----*/
    public function getOwnTripById($condition){
        $sql="SELECT * FROM `own_trip` WHERE `id`= '$condition'";
        $query_result=mysqli_query($this->connect,$sql);
        if($query_result){
            return $query_result;
        }
        else{
            die('Something wrong'.mysqli_error($this->connect));
        }

    }
    
    
    //get Recent Supply list
    /*----Get All single report by dealer ----*/
    public function getReportByStatus($status){
        $sql="";
        if($status=="LAST"){
            $sql = "SELECT * FROM single_trip ORDER BY id DESC LIMIT 5";
        }
        else {
            $sql = "SELECT * FROM single_trip WHERE status = '$status'";
        }
        /*else if($status=="LAST"){
            $sql = "SELECT * FROM single_trip WHERE dealer_id = '$dealer_id' ORDER BY id DESC LIMIT 6";
        }*/
        $query_result=mysqli_query($this->connect,$sql);
        if($query_result){
            return $query_result;
        }
        else{
            die('Something wrong'.mysqli_error($this->connect));
        }
	} 
    
    
    //BDT Amount is Formate this pattern "1,05,000"
    public function formatBDTNumber($num) {
        // Convert number to string for manipulation
        $num = (string)$num;

        // Extract the last 3 digits and store in a variable
        $lastThree = substr($num, -3);

        // Remove the last 3 digits and store the remaining part in a variable
        $rest = substr($num, 0, -3);

        // Format the remaining part in pairs of 2 digits
        if (strlen($rest) > 0) {
            $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
            return $rest . ',' . $lastThree;
        } else {
            return $lastThree;
        }
    }
    
    
    
    //Get Total Trip Count
    public function getTotalTripCount() {
        // SQL query to count the total number of rows in the single_trip table
        $sql = "SELECT COUNT(*) AS total_rows FROM `own_trip`";

        $query_result = mysqli_query($this->connect, $sql);

        if ($query_result) {
            $row = mysqli_fetch_assoc($query_result);

            // Check if the query returned a valid result
            if ($row && $row['total_rows'] !== null) {
                return $row['total_rows']; // return the total count
            } else {
                return 0; // no rows found, return 0
            }
        } else {
            die('Query failed: ' . mysqli_error($this->connect));
        }
    }
    
    //Get Total Vehicle Count
    public function getTotalVehicleCount() {
        // SQL query to count the total number of rows
        $sql = "SELECT COUNT(*) AS total_rows FROM `vehicle`";

        $query_result = mysqli_query($this->connect, $sql);

        if ($query_result) {
            $row = mysqli_fetch_assoc($query_result);

            // Check if the query returned a valid result
            if ($row && $row['total_rows'] !== null) {
                return $row['total_rows']; // return the total count
            } else {
                return 0; // no rows found, return 0
            }
        } else {
            die('Query failed: ' . mysqli_error($this->connect));
        }
    }
    
    //Get Total Vendor Count
   public function getTodayTripCount() {
    // Get current date in d-m-Y format to match your stored format
    $today = date('d-m-Y');

    // Convert string date to real date using STR_TO_DATE for comparison
    $sql = "SELECT COUNT(*) AS total_rows FROM `own_trip` 
            WHERE STR_TO_DATE(`date`, '%d-%m-%Y') = STR_TO_DATE('$today', '%d-%m-%Y')";

    $query_result = mysqli_query($this->connect, $sql);

    if ($query_result) {
        $row = mysqli_fetch_assoc($query_result);

        if ($row && $row['total_rows'] !== null) {
            return $row['total_rows'];
        } else {
            return 0;
        }
    } else {
        die('Query failed: ' . mysqli_error($this->connect));
    }
}

    
    //Get Total Dealer Count
       //Get Total Dealer Count
   public function getTotalDealerCount() {
    // SQL query to count unique customer names
    $sql = "SELECT COUNT(DISTINCT customer_name) AS total_customers FROM own_trip";

    $query_result = mysqli_query($this->connect, $sql);

    if ($query_result) {
        $row = mysqli_fetch_assoc($query_result);

        // Corrected field name from total_rows → total_customers
        if ($row && $row['total_customers'] !== null) {
            return $row['total_customers'];
        } else {
            return 0;
        }
    } else {
        die('Query failed: ' . mysqli_error($this->connect));
    }
}


    
    
    //Current Day Total Amount Count
    public function getTodayTotalAmountReport(){
        // If date is stored as VARCHAR in format 'DD-MM-YYYY', use this
        $sql = "SELECT SUM(`rent_amount`) AS total_rent_amount
                FROM `single_trip`
                WHERE `date` = DATE_FORMAT(CURDATE(), '%d-%m-%Y')";

        $query_result = mysqli_query($this->connect, $sql);

        if ($query_result) {
            $row = mysqli_fetch_assoc($query_result);

            // Check if the query returned a valid result
            if ($row && $row['total_rent_amount'] !== null) {
                return $this->formatBDTNumber($row['total_rent_amount']);  // return the total rent amount
            } else {
                return 0; // no rows found or sum is NULL, return 0
            }
        } else {
            die('Query failed: '.mysqli_error($this->connect));
        }
    }
    
    //Current Month Total Amount Count
    public function getCurrentMonthTotalAmountReport() {
        // SQL query to get total rent amount for the current month
        $sql = "SELECT SUM(`rent_amount`) AS total_rent_amount
                FROM `single_trip`
                WHERE DATE_FORMAT(STR_TO_DATE(`date`, '%d-%m-%Y'), '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')";

        $query_result = mysqli_query($this->connect, $sql);

        if ($query_result) {
            $row = mysqli_fetch_assoc($query_result);

            // Check if the query returned a valid result
            if ($row && $row['total_rent_amount'] !== null) {
                // Format the total rent amount according to the Indian numbering system
                return $this->formatBDTNumber($row['total_rent_amount']);
            } 
            else {
                return 0; // no rows found or sum is NULL, return 0
            }
        } else {
            die('Query failed: ' . mysqli_error($this->connect));
        }
    }
    
    //==========Current Year Total Amount Count
    public function getCurrentYearTotalAmountReport() {
        // SQL query to get total rent amount for the current year
        $sql = "SELECT SUM(`rent_amount`) AS total_rent_amount
                FROM `single_trip`
                WHERE DATE_FORMAT(STR_TO_DATE(`date`, '%d-%m-%Y'), '%Y') = DATE_FORMAT(CURDATE(), '%Y')";

        $query_result = mysqli_query($this->connect, $sql);

        if ($query_result) {
            $row = mysqli_fetch_assoc($query_result);

            // Check if the query returned a valid result
            if ($row && $row['total_rent_amount'] !== null) {
                // Format the total rent amount according to the Indian numbering system
                return $this->formatBDTNumber($row['total_rent_amount']);
            } 
            else {
                return 0; // no rows found or sum is NULL, return 0
            }
        } else {
            die('Query failed: ' . mysqli_error($this->connect));
        }
    }
    
    //=========Current Year Total Amount Count========
    public function getTotalRentAmount() {
        // SQL query to get the total rent amount from all records
        $sql = "SELECT SUM(`rent_amount`) AS total_rent_amount
                FROM `single_trip`";

        $query_result = mysqli_query($this->connect, $sql);

        if ($query_result) {
            $row = mysqli_fetch_assoc($query_result);

            // Check if the query returned a valid result
            if ($row && $row['total_rent_amount'] !== null) {
                // Format the total rent amount according to the Indian numbering system
                return $this->formatBDTNumber($row['total_rent_amount']);
            } 
            else {
                return 0; // no rows found or sum is NULL, return 0
            }
        } else {
            die('Query failed: ' . mysqli_error($this->connect));
        }
    }
    
    
    
    /*======get monthly hisab=======*/
    public function getMonthlyStatement() {
    $sql = "
        SELECT 
            months.month,
            IFNULL(trip.total_income, 0) AS total_income,
            IFNULL(trip.total_expense, 0) AS trip_expense,
            IFNULL(main.total_maintain, 0) AS maintain_expense,
            IFNULL(extra.total_expense, 0) AS extra_expense,
            (
                IFNULL(trip.total_expense, 0) +
                IFNULL(main.total_maintain, 0) +
                IFNULL(extra.total_expense, 0)
            ) AS total_expense
        FROM (
            SELECT DATE_FORMAT(STR_TO_DATE(date, '%d-%m-%Y'), '%Y-%m') AS month
            FROM own_trip
            UNION
            SELECT DATE_FORMAT(STR_TO_DATE(date, '%d-%m-%Y'), '%Y-%m') AS month
            FROM maintaince
            UNION
            SELECT DATE_FORMAT(STR_TO_DATE(date, '%d-%m-%Y'), '%Y-%m') AS month
            FROM expense
        ) AS months

        LEFT JOIN (
            SELECT 
                DATE_FORMAT(STR_TO_DATE(date, '%d-%m-%Y'), '%Y-%m') AS month,
                SUM(rent) AS total_income,
                SUM(run_total) AS total_expense
            FROM own_trip
            GROUP BY month
        ) AS trip ON trip.month = months.month

        LEFT JOIN (
            SELECT 
                DATE_FORMAT(STR_TO_DATE(date, '%d-%m-%Y'), '%Y-%m') AS month,
                SUM(total_cost) AS total_maintain
            FROM maintaince
            GROUP BY month
        ) AS main ON main.month = months.month

        LEFT JOIN (
            SELECT 
                DATE_FORMAT(STR_TO_DATE(date, '%d-%m-%Y'), '%Y-%m') AS month,
                SUM(amount) AS total_expense
            FROM expense
            GROUP BY month
        ) AS extra ON extra.month = months.month

        GROUP BY months.month
        ORDER BY months.month DESC
    ";

    $query_result = mysqli_query($this->connect, $sql);

    if ($query_result) {
        return $query_result;
    } else {
        echo "Query Error: " . mysqli_error($this->connect);
        return null;
    }
}



    
    
    
    /*----Get All single report by dealer ----*/
    public function getReportByDealerID($dealer_id, $status){
        $sql="";
        if($status=="pending"){
            $sql = "SELECT * FROM single_trip WHERE dealer_id = '$dealer_id' AND status = '$status'";
        }
        else if($status=="cancel"){
            $sql = "SELECT * FROM single_trip WHERE dealer_id = '$dealer_id' AND status = '$status'";
        }
        else if($status=="done"){
            $sql = "SELECT * FROM single_trip WHERE dealer_id = '$dealer_id' AND status = '$status'";
        }
        else if($status=="All"){
            $sql = "SELECT * FROM single_trip WHERE dealer_id = '$dealer_id'";
        }
        else if($status=="LAST"){
            $sql = "SELECT * FROM single_trip WHERE dealer_id = '$dealer_id' ORDER BY id DESC LIMIT 6";
        }
        $query_result=mysqli_query($this->connect,$sql);
        if($query_result){
            return $query_result;
        }
        else{
            die('Something wrong'.mysqli_error($this->connect));
        }
	} 
    
    /*----Get Supply Info Count By Delear ID----*/
    public function getSupplyCountInfoByDelearId($dealer_id, $status){
		$sql="";
        if($status=="pending"){
            $sql = "SELECT * FROM single_trip WHERE dealer_id = '$dealer_id' AND status = '$status'";
        }
        else if($status=="cancel"){
            $sql = "SELECT * FROM single_trip WHERE dealer_id = '$dealer_id' AND status = '$status'";
        }
        else if($status=="done"){
            $sql = "SELECT * FROM single_trip WHERE dealer_id = '$dealer_id' AND status = '$status'";
        }
        else if($status=="All"){
            $sql = "SELECT * FROM single_trip WHERE dealer_id = '$dealer_id'";
        }
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    
    /*----Get All single report by dealer ----*/
    public function update_dealer_chalan($id, $data, $new_filename){
        
        $note = strip_tags($data['note']);
        // $id = strip_tags($data['id']);
        //$chalan_image = $file_name;

        $sql = "UPDATE `single_trip` SET `note`='$note',`chalan_image`='$new_filename',`status`='done' WHERE `id`='$id'";


        $result = mysqli_query($this->connect, $sql);
        if ($result) {
            return $result;

        } else {
            echo "Error updating record: " . mysqli_error($this->connect);
        }

	}
    

    
    
    
    /*----Get Own Vehicle All Trip Info----*/
  public function getOwnAllTripReport(){
    $sql = "SELECT * FROM `own_trip` ORDER BY STR_TO_DATE(date, '%d-%m-%Y') DESC";
    $query_result = mysqli_query($this->connect, $sql);
    if($query_result){
        return $query_result;
    } else {
        die('Something wrong'.mysqli_error($this->connect));
    }
}

    
    
    
    
    /*update own trip by id*/
    
    public function update_OwnTrip($data,$req_id){
        
        $date = strip_tags($data['date']);
        $trip_time = strip_tags($data['trip_time']);
        $load_point = strip_tags($data['load_point']);
        $unload_point = strip_tags($data['unload_point']);
        $driver_name = strip_tags($data['driver_name']);
        $driver_mobile = strip_tags($data['driver_mobile']);
        
        $fuel_cost = strip_tags($data['fuel_cost']);
        $toll = strip_tags($data['toll']);
        $police= strip_tags($data['police']);
        $trip_com = strip_tags($data['trip_com']);
        

        $vehicle_no = strip_tags($data['vehicle_no']);
        $demurrage_charge = strip_tags($data['demurrage_charge']);
        $demurrage_time = strip_tags($data['demurrage_time']);
        $demurrage_rate = strip_tags($data['demurrage_rate']);
        $run_other_cost = strip_tags($data['run_other_cost']); // Fixed key
        $run_total = strip_tags($data['run_total']);
      //  $trip_cost = strip_tags($data['trip_cost']);
        $customer_name = strip_tags($data['customer_name']);
        $rent = strip_tags($data['rent']);
        $created_by = strip_tags($data['created_by']);
      //  $fooding = strip_tags($data['fooding']);
        $fooding = isset($data['fooding']) ;
        $trip_cost = isset($data['trip_cost']);

        
        $advance_pay = strip_tags($data['advance_pay']);
        $status = strip_tags($data['status']);
               $sql = "UPDATE own_trip SET
                date = '$date',
                trip_time = '$trip_time',
                load_point = '$load_point',
                unload_point = '$unload_point',
                driver_name = '$driver_name',
                driver_mobile = '$driver_mobile',
                fuel_cost = '$fuel_cost',
                toll = '$toll',
                police = '$police',
                trip_com = '$trip_com',
                vehicle_no = '$vehicle_no',
                run_other_cost = '$run_other_cost',
                run_total = '$run_total',
                trip_cost = '$trip_cost',
                demurrage_time = '$demurrage_time',
                demurrage_rate = '$demurrage_rate',
                demurrage_charge = '$demurrage_charge',
                customer_name = '$customer_name',
                rent = '$rent',
                advance_pay = '$advance_pay',
                created_by = '$created_by', 
                fooding = '$fooding',
                status = '$status'
            WHERE id = '$req_id'";


          $query_result = mysqli_query($this->connect, $sql);

        if ($query_result) {
            return $query_result;
        } else {
            die('Something went wrong: ' . mysqli_error($this->connect));
        }
        
        

        
    }
    
    
    
    /*----Save New vendor----*/
    public function save_new_vendor($data) {
    
        $vendor_name = strip_tags($data['vendor_name']);
        $vendor_mobile = strip_tags($data['vendor_mobile']);
        $vendor_email = strip_tags($data['vendor_email']);
        $join_date = strip_tags($data['join_date']);
        $rent_cate = strip_tags($data['rent_cate']);
        $work_area = strip_tags($data['work_area']);
        $status = strip_tags($data['status']);


        $sql = "INSERT INTO `vendor` (`vendor_name`, `vendor_mobile`, `vendor_email`, `rent_cate`, `work_area`, `status`, `join_date`) VALUES ('$vendor_name', '$vendor_mobile', '$vendor_email', '$rent_cate', '$work_area', '$status', '$join_date')";

        $result = mysqli_query($this->connect, $sql);
        if ($result) {    
            return $result;  
        } 
        else {
            // Log error or handle it as needed
            die('Something wrong'.mysqli_error($this->connect));
        }
   }
    
    
    /*----Get All Vendor List----*/
    public function getVendorList(){
		$sql="SELECT * FROM `vendor`";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    
    /*----Get Vendor Info By ID----*/
    public function getVendorInfoById($condition){
		$sql="SELECT * FROM `vendor` WHERE `id`= '$condition'";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    /*=====vehcile expire date==========*/
    
    public function getVehicleExpiryReminder() {
 $sql = "SELECT vehicle_zone, vehicle_serial, vehicle_number, tax_date, route_permit_date, fitnes_date, reg_date
        FROM vehicle
        WHERE
            STR_TO_DATE(tax_date, '%d-%m-%Y') BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
            OR STR_TO_DATE(route_permit_date, '%d-%m-%Y') BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
            OR STR_TO_DATE(fitnes_date, '%d-%m-%Y') BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
            OR STR_TO_DATE(reg_date, '%d-%m-%Y') BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)";

    
    $query_result = mysqli_query($this->connect, $sql);

    if ($query_result) {
        return $query_result;
    } else {
        die('Something went wrong: ' . mysqli_error($this->connect));
    }
}

    
    
    
    
    
    
    /*----Update Vendor Info By ID----*/
    public function UpdateVendorInfo($data,$user_id){
        $vendor_name = mysqli_real_escape_string($this->connect, $data['vendor_name']);
        $vendor_mobile = mysqli_real_escape_string($this->connect, $data['vendor_mobile']);
        $vendor_email = mysqli_real_escape_string($this->connect, $data['vendor_email']);
        $rent_cate = mysqli_real_escape_string($this->connect, $data['rent_cate']);
        $work_area = mysqli_real_escape_string($this->connect, $data['work_area']);

        $join_date=mysqli_real_escape_string($this->connect,$data['join_date']);
        $status = mysqli_real_escape_string($this->connect, $data['status']);

            
        $sql = "UPDATE `vendor` SET 
        `vendor_name` = '$vendor_name',
        `vendor_mobile` = '$vendor_mobile',
        `vendor_email` = '$vendor_email',
        `rent_cate` = '$rent_cate',
        `work_area` = '$work_area',
        `status` = '$status',
        `join_date` = '$join_date'
        WHERE `id` = '$user_id'";
    


	
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return true;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    /*----Get Vendor Info By ID----*/
    public function getVendorNameById($condition){
		$sql="SELECT * FROM `vendor` WHERE `id`= '$condition'";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
            $row = mysqli_fetch_assoc($query_result);
            if($row>0){
                return $row['vendor_name'];
            }
            else{
                return "Own Transport";
            }
			
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    
    /*----Delete Vendor Info By ID-----*/
    public function deleteVendorById($id){
        
		$sql="DELETE FROM vendor WHERE id='$id'";
		$result=mysqli_query($this->connect,$sql);
		if($result){
			$_SESSION['message']="Sucessfully Deleted";
			header('Location:vendor-list.php');
		}
		else{
			die("Something Went Wrong".mysqli_error($this->connect));
		}
	}
    
    
    
    /*-----Save New Vehicle-----*/
   public function save_new_vehicle($data) {
    $vendor_id = "0";
    $vehicle_name = strip_tags($data['vehicle_name']);
    $vehicle_category = strip_tags($data['vehicle_category']);
    $vehicle_size = strip_tags($data['vehicle_size']);
    $vehicle_zone = strip_tags($data['vehicle_zone']);
    $vehicle_serial = strip_tags($data['vehicle_serial']);
    $vehicle_number = strip_tags($data['vehicle_number']);
    $driver_name = strip_tags($data['driver_name']);
    $vehicle_status = strip_tags($data['vehicle_status']);
    $tax_date = strip_tags($data['tax_date']);
    $route_permit_date = strip_tags($data['route_permit_date']);
    $fitnes_date = strip_tags($data['fitnes_date']);
    $reg_date = strip_tags($data['reg_date']); // ✅ Fixed reference
    $start_service = NULL; // Default NULL or set a value

    // Ensure NULL for missing values
    $last_trip = NULL;
    $no_trip = 0; // New vehicle starts with 0 trips

    $sql = "INSERT INTO `vehicle`
        (`vendor_id`, `vehicle_name`, `vehicle_category`, `vehicle_size`, `vehicle_zone`,
         `vehicle_serial`, `vehicle_number`, `start_service`, `vehicle_status`,
         `tax_date`, `route_permit_date`,`driver_name`, `fitnes_date`, `reg_date`, `last_trip`, `no_trip`, `created_at`, `updated_at`)
        VALUES
        ('$vendor_id', '$vehicle_name', '$vehicle_category', '$vehicle_size', '$vehicle_zone',
         '$vehicle_serial', '$vehicle_number', '$start_service', '$vehicle_status',
         '$tax_date', '$route_permit_date','$driver_name', '$fitnes_date', '$reg_date', NULL, 0, NOW(), NOW())";

    $result = mysqli_query($this->connect, $sql);

    if ($result) {
        // ✅ Vendor vehicle count update
        if ($vendor_id > 0) {
            $sql = "SELECT `no_vehicle` FROM `vendor` WHERE `id`='$vendor_id'";
            $query_result = mysqli_query($this->connect, $sql);

            if ($query_result) {
                $row = mysqli_fetch_assoc($query_result);
                if ($row) {
                    $vehicle_count = (int) $row['no_vehicle'] + 1;

                    // ✅ Ensure vendor update query executes successfully
                    $update_sql = "UPDATE `vendor` SET `no_vehicle` = '$vehicle_count' WHERE `id` = '$vendor_id'";
                    $update_result = mysqli_query($this->connect, $update_sql);

                    if (!$update_result) {
                        die('Error updating vendor count: ' . mysqli_error($this->connect));
                    }
                }
            }
        }

        return true; // ✅ Insert & update success
    } else {
        die('Something went wrong: ' . mysqli_error($this->connect));
    }
}
    
    
    
    
    
        /*-----Save Rent Vehicle-----*/
   public function rentVehicle($data) {
    $vendor_id = strip_tags($data['vendor_id']);
    $vehicle_name = strip_tags($data['vehicle_name']);
    $vehicle_category = strip_tags($data['vehicle_category']);
    $vehicle_size = strip_tags($data['vehicle_size']);
    $vehicle_zone = strip_tags($data['vehicle_zone']);
    $vehicle_serial = strip_tags($data['vehicle_serial']);
    $vehicle_number = strip_tags($data['vehicle_number']);
    $vehicle_status = strip_tags($data['vehicle_status']);
    $tax_date = strip_tags($data['tax_date']);
 
    $start_service = NULL; // Default NULL or set a value

    // Ensure NULL for missing values
    $last_trip = NULL;
    $no_trip = 0; // New vehicle starts with 0 trips

    $sql = "INSERT INTO `vehicle`
        (`vendor_id`, `vehicle_name`, `vehicle_category`, `vehicle_size`, `vehicle_zone`,
         `vehicle_serial`, `vehicle_number`, `start_service`, `vehicle_status`,
         `tax_date`,   `last_trip`, `no_trip`, `created_at`, `updated_at`)
        VALUES
        ('$vendor_id', '$vehicle_name', '$vehicle_category', '$vehicle_size', '$vehicle_zone',
         '$vehicle_serial', '$vehicle_number', '$start_service', '$vehicle_status',
         '$tax_date', NULL, 0, NOW(), NOW())";

    $result = mysqli_query($this->connect, $sql);

    if ($result) {
        // ✅ Vendor vehicle count update
        if ($vendor_id > 0) {
            $sql = "SELECT `no_vehicle` FROM `vendor` WHERE `id`='$vendor_id'";
            $query_result = mysqli_query($this->connect, $sql);

            if ($query_result) {
                $row = mysqli_fetch_assoc($query_result);
                if ($row) {
                    $vehicle_count = (int) $row['no_vehicle'] + 1;

                    // ✅ Ensure vendor update query executes successfully
                    $update_sql = "UPDATE `vendor` SET `no_vehicle` = '$vehicle_count' WHERE `id` = '$vendor_id'";
                    $update_result = mysqli_query($this->connect, $update_sql);

                    if (!$update_result) {
                        die('Error updating vendor count: ' . mysqli_error($this->connect));
                    }
                }
            }
        }

        return true; // ✅ Insert & update success
    } else {
        die('Something went wrong: ' . mysqli_error($this->connect));
    }
}
    

    

    /*-----Update Vehicle-----*/
    public function update_vehi($data, $user_id) {
        // Sanitize input
        $vendor_id = mysqli_real_escape_string($this->connect, strip_tags($data['vendor_id']));
        $vehicle_name = mysqli_real_escape_string($this->connect, strip_tags($data['vehicle_name']));
        $vehicle_category = mysqli_real_escape_string($this->connect, strip_tags($data['vehicle_category']));
        $vehicle_size = mysqli_real_escape_string($this->connect, strip_tags($data['vehicle_size']));
        $vehicle_zone = mysqli_real_escape_string($this->connect, strip_tags($data['vehicle_zone']));
        $vehicle_serial = mysqli_real_escape_string($this->connect, strip_tags($data['vehicle_serial']));
        $vehicle_number = mysqli_real_escape_string($this->connect, strip_tags($data['vehicle_number']));
        $vehicle_status = mysqli_real_escape_string($this->connect, strip_tags($data['vehicle_status']));
        $reg_date = mysqli_real_escape_string($this->connect, strip_tags($data['reg_date']));
         $driver_name = strip_tags($data['driver_name']);
        $tax_date = mysqli_real_escape_string($this->connect, strip_tags($data['tax_date']));
        $route_permit_date = mysqli_real_escape_string($this->connect, strip_tags($data['route_permit_date']));
        $fitnes_date = mysqli_real_escape_string($this->connect, strip_tags($data['fitnes_date']));

        // Corrected SQL query
        $sql = "UPDATE `vehicle` SET
            `vendor_id` = '$vendor_id',
            `vehicle_name` = '$vehicle_name',
            `vehicle_category` = '$vehicle_category',
            `vehicle_size` = '$vehicle_size',
            `vehicle_zone` = '$vehicle_zone',
            `vehicle_serial` = '$vehicle_serial',
            `vehicle_number` = '$vehicle_number',
            `vehicle_status` = '$vehicle_status', 
            `driver_name` = '$driver_name', 
            `reg_date` = '$reg_date',
            `tax_date` = '$tax_date',
            `route_permit_date` = '$route_permit_date',
            `fitnes_date` = '$fitnes_date'
        
            
            WHERE `id` = '$user_id'"; // Removed the extra comma

        // Execute the query
        $result = mysqli_query($this->connect, $sql);

        // Check if the update was successful
        if ($result) {
            return $result;
        } else {
            die('Something went wrong: ' . mysqli_error($this->connect));
        }
    }
    
    
    
    
    
    /*update rentt vehicle*/
     public function update_Rentvehi($data, $user_id) {
        // Sanitize input
        $vendor_id = mysqli_real_escape_string($this->connect, strip_tags($data['vendor_id']));
        $vehicle_name = mysqli_real_escape_string($this->connect, strip_tags($data['vehicle_name']));
        $vehicle_category = mysqli_real_escape_string($this->connect, strip_tags($data['vehicle_category']));
        $vehicle_size = mysqli_real_escape_string($this->connect, strip_tags($data['vehicle_size']));
        $vehicle_zone = mysqli_real_escape_string($this->connect, strip_tags($data['vehicle_zone']));
        $vehicle_serial = mysqli_real_escape_string($this->connect, strip_tags($data['vehicle_serial']));
        $vehicle_number = mysqli_real_escape_string($this->connect, strip_tags($data['vehicle_number']));
        $vehicle_status = mysqli_real_escape_string($this->connect, strip_tags($data['vehicle_status']));
        $reg_date = mysqli_real_escape_string($this->connect, strip_tags($data['reg_date']));
        $tax_date = mysqli_real_escape_string($this->connect, strip_tags($data['tax_date']));
      
        // Corrected SQL query
        $sql = "UPDATE `vehicle` SET
            `vendor_id` = '$vendor_id',
            `vehicle_name` = '$vehicle_name',
            `vehicle_category` = '$vehicle_category',
            `vehicle_size` = '$vehicle_size',
            `vehicle_zone` = '$vehicle_zone',
            `vehicle_serial` = '$vehicle_serial',
            `vehicle_number` = '$vehicle_number',
            `vehicle_status` = '$vehicle_status', 
            `reg_date` = '$reg_date',
            `tax_date` = '$tax_date'
         
          
        
            
            WHERE `id` = '$user_id'"; // Removed the extra comma

        // Execute the query
        $result = mysqli_query($this->connect, $sql);

        // Check if the update was successful
        if ($result) {
            return $result;
        } else {
            die('Something went wrong: ' . mysqli_error($this->connect));
        }
    }
    
    
    

    
    /*----Get All Vehicle List----*/
    public function getVehicleList(){
		$sql = "SELECT * FROM `vehicle` WHERE `vendor_id` = '0'";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	} 
    
    /*----Get All Vehicle List----*/
    public function getvendorVehicle(){
		$sql = "SELECT * FROM `vehicle` WHERE `vendor_id` != '0'";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    /*----Get Individual Vendor All Vehicle List By Vendor ID----*/
    public function getVendorVehicleList($vendor_id){
		$sql="SELECT * FROM `vehicle` WHERE `vendor_id` = '$vendor_id'";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
     /*----Get Individual  All Vehicle List By Vendor ID----*/
    public function getOwnVehicleList(){
		$sql="SELECT * FROM `vehicle` WHERE `vendor_id` = 0";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	} 
    
/*----Get Vehicle by Driver Name----*/
public function getOwnVehiclDriverByName() {
    $sql = "SELECT 
                vehicle.*, 
                own_vehicle_driver.driver_mobile 
            FROM 
                vehicle 
            LEFT JOIN 
                own_vehicle_driver 
            ON vehicle.driver_name = own_vehicle_driver.driver_name";

    $query_result = mysqli_query($this->connect, $sql);

    if ($query_result) {
        return $query_result;
    } else {
        die('Something wrong: ' . mysqli_error($this->connect));
    }
}


    
    /*----Get Vehicle Info By ID----*/
    public function getvehicleInfoById($id){
		$sql="SELECT * FROM `vehicle` WHERE `id`= '$id'";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    /*----Delete own Vehicle Info By ID-----*/
    public function deleteVehicleById($id){
        $sql = "DELETE FROM `vehicle` WHERE id ='$id'";
        $result = mysqli_query($this->connect, $sql);

        if ($result) {
            $_SESSION['message'] = "Successfully deleted!";
            $_SESSION['message_type'] = "success";
            header('Location: own-vehicle-list.php');
            exit;
        } else {
            $_SESSION['message'] = "Something went wrong: " . mysqli_error($this->connect);
            $_SESSION['message_type'] = "error";
            header('Location: own-vehicle-list.php');
            exit;
            }
        }
    
    /*----Delete rent Vehicle Info By ID-----*/
    public function deleteRentVehicleById($id){
        $sql = "DELETE FROM `vehicle` WHERE id ='$id'";
        $result = mysqli_query($this->connect, $sql);

        if ($result) {
            $_SESSION['message'] = "Successfully deleted!";
            $_SESSION['message_type'] = "success";
            header('Location: vehicle-list.php');
            exit;
        } else {
            $_SESSION['message'] = "Something went wrong: " . mysqli_error($this->connect);
            $_SESSION['message_type'] = "error";
            header('Location: vehicle-list.php');
            exit;
            }
        }
 /*----Delete rent Vehicle Info By ID-----*/
    public function deleteVehicleDriverByIdById($id){
        $sql = "DELETE FROM `own_vehicle_driver` WHERE driver_id  ='$id'";
        $result = mysqli_query($this->connect, $sql);

        if ($result) {
            $_SESSION['message'] = "Successfully deleted!";
            $_SESSION['message_type'] = "success";
            header('Location: vehicle-driver-list.php');
            exit;
        } else {
            $_SESSION['message'] = "Something went wrong: " . mysqli_error($this->connect);
            $_SESSION['message_type'] = "error";
            header('Location: vehicle-driver-list.php');
            exit;
            }
        }

    
    
    
    
    /*-----Save New Own Vehicle Driver-----*/
    public function save_new_own_vehicle_driver($data,$new_filename) {
    
      
        $driver_name = strip_tags($data['driver_name']);
        $driver_mobile = strip_tags($data['driver_mobile']);
        $driver_address = strip_tags($data['driver_address']);
        $driver_nid_number = strip_tags($data['driver_nid_number']);
        $emergency_contact = strip_tags($data['emergency_contact']);
        $driving_licence = strip_tags($data['driving_licence']);
        $licence_expire = strip_tags($data['licence_expire']);
        $note = strip_tags($data['note']);
        $status = strip_tags($data['status']);
        $driver_ref = strip_tags($data['driver_ref']);
        $image = $new_filename;
        
        
        $sql = "INSERT INTO `own_vehicle_driver` (`driver_name`, `driver_mobile`, `driver_address`, `driver_nid_number`, `emergency_contact`, `driving_licence`,  `licence_expire`,`note`, `status`,`driver_ref`, `image`) VALUES ('$driver_name', '$driver_mobile', '$driver_address', '$driver_nid_number', '$emergency_contact', '$driving_licence', '$licence_expire', '$note', '$status','$driver_ref','$image')";

        $result = mysqli_query($this->connect, $sql);
        if ($result) { 
            return $result;  
        } 
        else {
            // Log error or handle it as needed
            die('Something wrong'.mysqli_error($this->connect));
        }
        
    }
    
    
    /*----Get Own Vehicle Driver List----*/
    public function getOwnVehicleDriverList(){
		$sql="SELECT * FROM `own_vehicle_driver`";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
   
    
    
    /*----Get Own Vehicle Driver Info By ID----*/
    public function getOwnVehicleDriverInfoById($id){
		$sql="SELECT * FROM `own_vehicle_driver` WHERE `driver_id`= '$id'";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    /*-----Update Own Vehicle Driver Info-----*/
    public function update_own_vehi_driver_info($data,$new_filename,$driver_id,) {
        // Sanitize input
        $driver_name = strip_tags($data['driver_name']);
        $driver_mobile = strip_tags($data['driver_mobile']);
        $driver_address = strip_tags($data['driver_address']);
        $driver_nid_number = strip_tags($data['driver_nid_number']);
        $emergency_contact = strip_tags($data['emergency_contact']);
        $driving_licence = strip_tags($data['driving_licence']);
        $licence_expire = strip_tags($data['licence_expire']);
        $note = strip_tags($data['note']);
        $status = strip_tags($data['status']);
        $image = $new_filename;
        $driver_ref = strip_tags($data['driver_ref']);

        // Corrected SQL query
        $sql = "UPDATE `own_vehicle_driver` SET
            `driver_name` = '$driver_name',
            `driver_mobile` = '$driver_mobile',
            `driver_address` = '$driver_address',
            `driver_nid_number` = '$driver_nid_number',
            `emergency_contact` = '$emergency_contact',
            `driving_licence` = '$driving_licence',
            `licence_expire` = '$licence_expire',
            `note` = '$note',
            `status` = '$status',  
            `driver_ref` = '$driver_ref',
            `image` = '$image'
            WHERE `driver_id` = '$driver_id'"; // Removed the extra comma

        // Execute the query
        $result = mysqli_query($this->connect, $sql);

        // Check if the update was successful
        if ($result) {
            return $result;
        } else {
            die('Something went wrong: ' . mysqli_error($this->connect));
        }
    }
    

    /*----Update Own Vehicle Status By ID-----*/
    public function updateVehicleDriverStatusById($id, $status){
        $sql="UPDATE `own_vehicle_driver` SET status ='$status' WHERE `id`='$id' "; 
        
        $result=mysqli_query($this->connect,$sql);
        if($result){
            header('location:vehicle-driver-list.php');
        }
        else{
            die('Something wrong'.mysqli_error($this->connect));
        }
        
	}
    
    
    /*----Delete Own Vehicle Info By ID-----*/
    public function deleteVehicleDriverById($id){
        
		$sql="DELETE FROM own_vehicle_driver WHERE id='$id'";
		$result=mysqli_query($this->connect,$sql);
		if($result){
			header('Location:vehicle-driver-list.php');
		}
		else{
			die("Something Went Wrong".mysqli_error($this->connect));
		}
	}
    
    
    
    /*-----Save New Dealer-----*/
    public function save_new_dealer($data) {
    
        $dealer_name = strip_tags($data['dealer_name']);
        $dealer_mobile = strip_tags($data['dealer_mobile']);
        $dealer_email = strip_tags($data['dealer_email']);
        $dealer_nid = strip_tags($data['dealer_nid']);
        $emergency_contact = strip_tags($data['emergency_contact']);
        $business_name = strip_tags($data['business_name']);
        $business_type = strip_tags($data['business_type']);
        $address = strip_tags($data['address']);
        $district = strip_tags($data['district']);
        $join_date = strip_tags($data['join_date']);
        $status = strip_tags($data['status']);
        
        
        $sql = "INSERT INTO `dealer` (`dealer_name`, `dealer_mobile`, `dealer_email`, `dealer_nid`, `emergency_contact`, `business_name`,  `business_type`,`district`, `address`, `join_date`, `status`) VALUES ('$dealer_name', '$dealer_mobile', '$dealer_email', '$dealer_nid', '$emergency_contact', '$business_name', '$business_type', '$district','$address','$join_date', '$status')";

        $result = mysqli_query($this->connect, $sql);
        if ($result) {    
            return $result;  
        } 
        else {
            // Log error or handle it as needed
            die('Something wrong'.mysqli_error($this->connect));
        }
   }
    
   
    /*----Get All Dealer List----*/
    public function getDealerList(){
		$sql="SELECT * FROM `dealer`";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    
    /*----Delete Dealer Info By ID-----*/
    public function deleteDealerById($id){
        
		$sql="DELETE FROM dealer WHERE id='$id'";
		$result=mysqli_query($this->connect,$sql);
		if($result){
			$_SESSION['message']="Sucessfully Deleted";
			header('Location:dealer-list.php');
		}
		else{
			die("Something Went Wrong".mysqli_error($this->connect));
		}
	}
    
    /*---- Dealer Info By ID-----*/
    public function getDealerById($user_id){
        
		$sql="SELECT * FROM `dealer` WHERE id='$user_id'";
		$result=mysqli_query($this->connect,$sql);
		if($result){
            return $result;
			//header('Location:dealer-list.php');
		}
		else{
			die("Something Went Wrong".mysqli_error($this->connect));
		}
	}
    
    
    /*---- Update Dealer Info By ID -----*/
    public function updateDealerById($data, $user_id) {
        // Sanitize the input data
        $dealer_name = mysqli_real_escape_string($this->connect, $data['dealer_name']);
        $dealer_mobile = mysqli_real_escape_string($this->connect, $data['dealer_mobile']);
        $dealer_email = mysqli_real_escape_string($this->connect, $data['dealer_email']);
        $dealer_nid = mysqli_real_escape_string($this->connect, $data['dealer_nid']);
        $emergency_contact = mysqli_real_escape_string($this->connect, $data['emergency_contact']);
        $business_name = mysqli_real_escape_string($this->connect, $data['business_name']);
        $business_type = mysqli_real_escape_string($this->connect, $data['business_type']);
        $address = mysqli_real_escape_string($this->connect, $data['address']);
        $district = mysqli_real_escape_string($this->connect, $data['district']);
        $join_date = mysqli_real_escape_string($this->connect, $data['join_date']);
        $status = mysqli_real_escape_string($this->connect, $data['status']);

        // Prepare the SQL update query
        $sql = "UPDATE `dealer` SET 
                    `dealer_name` = '$dealer_name',
                    `dealer_mobile` = '$dealer_mobile',
                    `dealer_email` = '$dealer_email',
                    `dealer_nid` = '$dealer_nid',
                    `emergency_contact` = '$emergency_contact',
                    `business_name` = '$business_name',
                    `business_type` = '$business_type',
                    `address` = '$address',
                    `district` = '$district',
                    `join_date` = '$join_date',
                    `status` = '$status'
                WHERE `id` = '$user_id'";

        // Execute the query
        $result = mysqli_query($this->connect, $sql);

        if ($result) {
            return true; // Return true if the update was successful
        } else {
            // Improved error handling
            throw new Exception("Something Went Wrong: " . mysqli_error($this->connect));
        }
    }


    /*----Delete Dealer Account User Id By Dealer ID-----*/
    public function deleteDealerAccountById($id){
        $sql="SELECT * FROM `dealer` WHERE `id` = '$id'"; 
        
        $result = mysqli_query($this->connect, $sql);

        if($result && mysqli_num_rows($result) > 0){
            $row = mysqli_fetch_assoc($result);
            $ac_id = $row['user_account'];
            
            $sql="DELETE FROM tms_admin WHERE id='$ac_id'";
            $resultAc=mysqli_query($this->connect,$sql);
            if($resultAc){
                header('location:dealers.php');
            }
        } 
        else {
            die('Account not found or something went wrong: ' . mysqli_error($this->connect));
        }
    }
    
    
   /*----Maintaice data-----*/
    public function deletemMaintainceById($id){
       $sql="DELETE FROM maintaince WHERE id='$id'";
		$result=mysqli_query($this->connect,$sql);
		if($result){
			   header('location:maintaince.php');
		}
		else{
			die("Something Went Wrong".mysqli_error($this->connect));
		}
    }
    
    
    /*----Fuel History data-----*/
    public function deletemFuelById($id){
       $sql="DELETE FROM fuel_histroy WHERE id='$id'";
		$result=mysqli_query($this->connect,$sql);
		if($result){
			   header('location:fuel-list.php');
		}
		else{
			die("Something Went Wrong".mysqli_error($this->connect));
		}
    }


    /*----Update Dealer Account User Status Id By Dealer ID-----*/
    public function updateDealerAccountStatusById($id, $status){
        $sql="UPDATE `tms_admin` SET status ='$status' WHERE `id`='$id' "; 
        
        $result=mysqli_query($this->connect,$sql);
        if($result){
            header('location:dealers.php');
        }
        else{
            die('Something wrong'.mysqli_error($this->connect));
        }
        
	}




    /*----Update Dealer Account User Id By Dealer ID-----*/
    public function updateDealerUserIdByDealerId($id, $user_id){
        $sql="UPDATE `dealer` SET user_account ='$user_id' WHERE `id`='$id' "; 
        
        $result=mysqli_query($this->connect,$sql);
        if($result){
            header('location:dealers.php');
        }
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
	}


    /*----Update Dealer Account Email By Dealer ID-----*/
    public function updateDealerEmailByDealerId($id, $data){
        $full_name = $data['full_name'];
        $dealer_email = $data['email'];
        
        $sql="UPDATE `dealer` SET dealer_name ='$full_name', dealer_email ='$dealer_email' WHERE `id`='$id' "; 
        
        $result=mysqli_query($this->connect,$sql);
        if($result){
            return $result;
        }
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
	}

    
      /*----Get All single report by dealer ----*/
    public function getReportByDealer($username){

        $status="pending";
        $sql = "SELECT * FROM single_trip WHERE dealer_name = '$username' AND status = 'pending'";

        $query_result=mysqli_query($this->connect,$sql);
        if($query_result){
            return $query_result;
        }
        else{
            die('Something wrong'.mysqli_error($this->connect));
        }

	} 
    
    /*----Get All Bill report by status ----*/
    public function getBillInfo(){
     $sql = "SELECT * FROM single_trip WHERE status = 'done' AND bill_rec = 'pending'";


        $query_result=mysqli_query($this->connect,$sql);
        if($query_result){
        return $query_result;
        }
        else{
        die('Something wrong'.mysqli_error($this->connect));
        } 
    }
    
    /*----Get single Vendor report by vendor_id ----*/
    public function getBillSingleVendorBillInfo($vendor_id){
     $sql = "SELECT * FROM single_trip WHERE vendor_id = '$vendor_id'  ";


        $query_result=mysqli_query($this->connect,$sql);
        if($query_result){
        return $query_result;
        }
        else{
        die('Something wrong'.mysqli_error($this->connect));
        } 
    }
    
    
      /*----Get All single report by by status ----*/
    public function getApprovedBill(){
     $sql = "SELECT * FROM single_trip WHERE status = 'done' AND bill_rec = 'Approved'";


        $query_result=mysqli_query($this->connect,$sql);
        if($query_result){
        return $query_result;
        }
        else{
        die('Something wrong'.mysqli_error($this->connect));
        } 
    }
    
    
    
    
    /*---------bill filter by date range*/
    public function getRangeBillReport($start_date, $end_date){
        
        $start_date_obj = DateTime::createFromFormat('d-m-Y', $start_date);
        $end_date_obj = DateTime::createFromFormat('d-m-Y', $end_date);

        // Check if date parsing succeeded
        if ($start_date_obj === false || $end_date_obj === false) {
            echo "Error: Date parsing failed. Please check the date format.";
            return;
        }
        
        $sql = "SELECT * FROM `single_trip` WHERE `status` = 'done' AND `bill_rec` = 'pending' AND STR_TO_DATE(`date`, '%d-%m-%Y') BETWEEN STR_TO_DATE('$start_date', '%d-%m-%Y') AND STR_TO_DATE('$end_date', '%d-%m-%Y') ORDER BY STR_TO_DATE(`date`, '%d-%m-%Y') ASC";

        $result = mysqli_query($this->connect, $sql);

        if ($result) {
            return $result; // Return the result set
        } else {

            echo "Error: " . mysqli_error($this->connect);
        }

	} 
    
    /*------------own trip list filterby date range---------------*/
    public function getTripListFilter($start_date, $end_date){
        
        $start_date_obj = DateTime::createFromFormat('d-m-Y', $start_date);
        $end_date_obj = DateTime::createFromFormat('d-m-Y', $end_date);

        // Check if date parsing succeeded
        if ($start_date_obj === false || $end_date_obj === false) {
            echo "Error: Date parsing failed. Please check the date format.";
            return;
        }
        
        $sql = "SELECT * FROM `own_trip` 
        WHERE STR_TO_DATE(`date`, '%d-%m-%Y') 
        BETWEEN STR_TO_DATE('$start_date', '%d-%m-%Y') 
        AND STR_TO_DATE('$end_date', '%d-%m-%Y') 
        ORDER BY STR_TO_DATE(`date`, '%d-%m-%Y') ASC";

        $result = mysqli_query($this->connect, $sql);

        if ($result) {
            return $result; // Return the result set
            
          
             // header("Location: own-trip-list.php");
        } else {

            echo "Error: " . mysqli_error($this->connect);
        }

	} 
    
    /*------------own Expense list filterby date range---------------*/
 public function getTripExpenseFilter($start_date, $end_date){
    $start_date_obj = DateTime::createFromFormat('d-m-Y', $start_date);
    $end_date_obj = DateTime::createFromFormat('d-m-Y', $end_date);

    if ($start_date_obj === false || $end_date_obj === false) {
        echo "Error: Date parsing failed. Please check the date format.";
        return ['result' => [], 'total_run' => 0];
    }

    $sql = "SELECT * FROM `own_trip` 
            WHERE STR_TO_DATE(`date`, '%d-%m-%Y') 
            BETWEEN STR_TO_DATE('$start_date', '%d-%m-%Y') 
            AND STR_TO_DATE('$end_date', '%d-%m-%Y') 
            ORDER BY STR_TO_DATE(`date`, '%d-%m-%Y') ASC";

    $result = mysqli_query($this->connect, $sql);

    $data = [];
    $total_run = 0;

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
            $total_run += floatval($row['run_total']);
        }
        return ['result' => $data, 'total_run' => $total_run];
    } else {
        echo "Error: " . mysqli_error($this->connect);
        return ['result' => [], 'total_run' => 0];
    }
}


    
    
    
    /*-----own Income filter by Date ------------*/
    
public function getIncomeFilter($start_date, $end_date){
    $start_date_obj = DateTime::createFromFormat('d-m-Y', $start_date);
    $end_date_obj = DateTime::createFromFormat('d-m-Y', $end_date);

    if ($start_date_obj === false || $end_date_obj === false) {
        echo "Error: Date parsing failed. Please check the date format.";
        return ['result' => [], 'rent' => 0];
    }

    $sql = "SELECT * FROM `own_trip` 
            WHERE STR_TO_DATE(`date`, '%d-%m-%Y') 
            BETWEEN STR_TO_DATE('$start_date', '%d-%m-%Y') 
            AND STR_TO_DATE('$end_date', '%d-%m-%Y') 
            ORDER BY STR_TO_DATE(`date`, '%d-%m-%Y') ASC";

    $result = mysqli_query($this->connect, $sql);

    $data = [];
    $rent = 0;

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
            $rent += floatval($row['rent']); // ✅ ঠিক এই লাইনে ঠিক করতে হবে
        }
        return ['result' => $data, 'rent' => $rent];
    } else {
        echo "Error: " . mysqli_error($this->connect);
        return ['result' => [], 'rent' => 0];
    }
}


    
    

    
    /*----------miantaince filter by date date range-------*/
    public function getMaintainFilter($start_date, $end_date){
        
        $start_date_obj = DateTime::createFromFormat('d-m-Y', $start_date);
        $end_date_obj = DateTime::createFromFormat('d-m-Y', $end_date);

        // Check if date parsing succeeded
        if ($start_date_obj === false || $end_date_obj === false) {
            echo "Error: Date parsing failed. Please check the date format.";
            return;
        }
        
        $sql = "SELECT * FROM `maintaince` 
        WHERE STR_TO_DATE(`date`, '%d-%m-%Y') 
        BETWEEN STR_TO_DATE('$start_date', '%d-%m-%Y') 
        AND STR_TO_DATE('$end_date', '%d-%m-%Y') 
        ORDER BY STR_TO_DATE(`date`, '%d-%m-%Y') ASC";

        $result = mysqli_query($this->connect, $sql);

        if ($result) {
          
            
              return $result;
        } else {

            echo "Error: " . mysqli_error($this->connect);
        }

	}
    
     /*----------vendor income filter by date date range-------*/
   public function getVendorIncomeFilter($start_date, $end_date) {
    $start_date_obj = DateTime::createFromFormat('d-m-Y', $start_date);
    $end_date_obj = DateTime::createFromFormat('d-m-Y', $end_date);

    if ($start_date_obj === false || $end_date_obj === false) {
        echo "Error: Date parsing failed. Please check the date format.";
        return ['result' => [], 'total_rent_amount' => 0];
    }

    $sql = "SELECT * FROM `single_trip` 
            WHERE STR_TO_DATE(`date`, '%d-%m-%Y') 
            BETWEEN STR_TO_DATE('$start_date', '%d-%m-%Y') 
            AND STR_TO_DATE('$end_date', '%d-%m-%Y') 
            ORDER BY STR_TO_DATE(`date`, '%d-%m-%Y') ASC";

    $result = mysqli_query($this->connect, $sql);

     $result = mysqli_query($this->connect, $sql);

        if ($result) {
          
            
              return $result;
        } else {

            echo "Error: " . mysqli_error($this->connect);
        }
}

    
    
    
    /*-----get vendor Expense Filter-------------*/
    public function getVendorExpenseFilter(){
        
        
        
        
    }
     
    
    
    /*----Get All single report by dealer ----*/
    public function update_chalan($data,$username){
        
        $note = strip_tags($data['note']);
       // $chalan_image = $file_name;

        $sql = "UPDATE `single_trip` SET `note`='$note',`status`='done' WHERE `dealer_name`='$username'";


        $result = mysqli_query($this->connect, $sql);
        if ($result) {
            return $result;

        } else {
            echo "Error updating record: " . mysqli_error($this->connect);
            }

	}
    
    
    
    /*----Get All Bill Info----*/
    public function getAllBillInfo(){
		$sql="SELECT * FROM `bill_report`";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    /*----Get All team member Info----*/
    public function getAllTeamInfo(){
        $sql="SELECT * FROM `tscs_meet_the_team`";
        $query_result=mysqli_query($this->connect,$sql);
        if($query_result){
            return $query_result;
        }
        else{
            die('Something wrong'.mysqli_error($this->connect));
        }

    }

    
    
    
    
    
    /*----Get Last News ID----*/
    public function getLastNewsIdInfo(){
		$sql="SELECT id FROM tscs_news_and_media ORDER BY id DESC LIMIT 1";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
            // Fetch the row from the result set
            $row = mysqli_fetch_assoc($query_result);

            // Check if a row was found
            if ($row) {
                // Echo the ID
                return $row['id'];
            } else {
                return "0";
            }
			
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    
    /*----Save News & Media ----*/
    public function save_news_and_media($news_image, $data){
        $news_title = mysqli_real_escape_string($this->connect, $data['news_title']);
        $news_link = mysqli_real_escape_string($this->connect, $data['news_link']);
        $news_partner = strip_tags($data['news_partner']);
        $news_date = strip_tags($data['news_date']);
        $status = 1;

        $sql = "INSERT INTO `tscs_news_and_media`(news_title, news_image, news_link, news_partner, news_date, status) VALUES ('$news_title', '$news_image', '$news_link', '$news_partner', '$news_date', '$status')";

        $result = mysqli_query($this->connect, $sql);
        if($result){
            return $result;
        }
    }
    
    /*----Update News & Media By Id----*/
    public function updateNewsById($id,$data){
        $news_title = mysqli_real_escape_string($this->connect, $data['news_title']);
        $news_link = mysqli_real_escape_string($this->connect, $data['news_link']);
        $news_partner = strip_tags($data['news_partner']);
        $news_date = strip_tags($data['news_date']);
        
		$sql="UPDATE `tscs_news_and_media` SET `news_title`='$news_title',`news_link`='$news_link',`news_partner`='$news_partner',`news_date`='$news_date' WHERE `id`='$id'";
		$result=mysqli_query($this->connect,$sql);
		if($result){
			return $result;
		}
		else{
			die("Something Went Wrong".mysqli_error($this->connect));
		}
	}
      
    /*----Update News & Media With Image By Id----*/
    public function updateNewsWithImageById($id,$news_image,$data){
        $news_title = mysqli_real_escape_string($this->connect, $data['news_title']);
        $news_link = mysqli_real_escape_string($this->connect, $data['news_link']);
        $news_partner = strip_tags($data['news_partner']);
        $news_date = strip_tags($data['news_date']);
        
		$sql="UPDATE `tscs_news_and_media` SET `news_title`='$news_title',`news_image`='$news_image',`news_link`='$news_link',`news_partner`='$news_partner',`news_date`='$news_date' WHERE `id`='$id'";
		$result=mysqli_query($this->connect,$sql);
		if($result){
			return $result;
		}
		else{
			die("Something Went Wrong".mysqli_error($this->connect));
		}
	}

    /*----Get News & Media Info By ID----*/
    public function getNewsInfoById($condition){
		$sql="SELECT * FROM `tscs_news_and_media` WHERE `id`= '$condition'";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    /*----Update News & Media Status By ID-----*/
    public function updateNewsStatusById($id, $status){
        $sql="UPDATE `tscs_news_and_media` SET status ='$status' WHERE `id`='$id' "; 
        
        $result=mysqli_query($this->connect,$sql);
        if($result){
            header('location:news-and-media.php');
        }
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
	}
    
    /*----Delete News & Media By ID-----*/
    public function deleteNewsById($id){
        $sqlDelete="SELECT * FROM `tscs_news_and_media` WHERE id= '$id'";
		$query_delete=mysqli_query($this->connect,$sqlDelete);
        $row = mysqli_fetch_assoc($query_delete);
        unlink("../assets/img/news/".$row['news_image']);
        
		$sql="DELETE FROM tscs_news_and_media WHERE id='$id'";
		$result=mysqli_query($this->connect,$sql);
		if($result){
			$_SESSION['message']="Sucessfully Deleted";
			header('Location:news-and-media.php');
		}
		else{
			die("Something Went Wrong".mysqli_error($this->connect));
		}
	}
     
    /*----Save Slide Image Upload ----*/
    public function save_slide_image_upload($slide_image, $data){
        $slide_title = mysqli_real_escape_string($this->connect, $data['slide_title']);
        $slide_link = mysqli_real_escape_string($this->connect, $data['slide_link']);
        $status = 1;
        
        $sql = "SELECT * FROM `tscs_slide_image` ORDER BY CAST(slide_priority AS UNSIGNED) DESC LIMIT 1";
        $query_result = mysqli_query($this->connect, $sql);

        if ($query_result) {
            $row = mysqli_fetch_assoc($query_result);
            $max_id = $row['slide_priority'];
            $row_count = $max_id+1;
            
            $sql = "INSERT INTO `tscs_slide_image`(slide_priority, slide_title, slide_link, slide_image, status) VALUES ('$row_count','$slide_title', '$slide_link', '$slide_image', '$status')";

            $result = mysqli_query($this->connect, $sql);
            if($result){
                return $result;
            }
        }

        
    }
    
    
     /*-----Get All Slide Image -----*/
    public function getAllSlideImage(){
        $sql = "SELECT * FROM `tscs_slide_image` ORDER BY CAST(priority_id AS UNSIGNED) ASC";

		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
    }
    
    
    /*----Update Slide Image Status By ID-----*/
    public function updateSlideImageStatusById($id, $status){
        $sql="UPDATE `tscs_slide_image` SET status ='$status' WHERE `id`='$id' "; 
        
        $result=mysqli_query($this->connect,$sql);
        if($result){
            header('location:web-control.php');
        }
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
	}
    
    /*----Delete Slide Image By ID-----*/
    public function deleteSlideImageById($id){
        $sqlDelete="SELECT * FROM `tscs_slide_image` WHERE id= '$id'";
		$query_delete=mysqli_query($this->connect,$sqlDelete);
        $row = mysqli_fetch_assoc($query_delete);
        unlink("../assets/img/dashboard/slide/".$row['slide_image']);
        
		$sql="DELETE FROM tscs_slide_image WHERE id='$id'";
		$result=mysqli_query($this->connect,$sql);
		if($result){
			$_SESSION['message']="Sucessfully Deleted";
			header('Location:web-control.php');
		}
		else{
			die("Something Went Wrong".mysqli_error($this->connect));
		}
	}
    
    /*----Update Position Move Up Slide Image -----*/
    public function updateSlidePositionMoveUpById($id, $priority){
        $priorityMin = $priority-1;
        while ($priorityMin > 0) {
            // Query to check if records exist with the current priority_id
            $sql = "SELECT `id`, `priority_id`
                    FROM `tscs_slide_image`
                    WHERE `priority_id` = $priorityMin";

            $result=mysqli_query($this->connect,$sql);
            if ($result->num_rows > 0) {
                // Records found, display them
                while ($row = $result->fetch_assoc()) {
                    
                    //set Priority id
                    $lessId = $row["id"];
                    $lessPriority = $row["priority_id"];
                    // Display other fields as needed
                    
                    $sql_first="UPDATE `tscs_slide_image` SET priority_id ='$lessPriority' WHERE `id`='$id' "; 
                    $sql_sec="UPDATE `tscs_slide_image` SET priority_id ='$priority' WHERE `id`='$lessId' "; 
        
                    $result=mysqli_query($this->connect,$sql_first);
                    if($result){
                        $result_sec = mysqli_query($this->connect,$sql_sec);
                        if($result_sec){
                            return "Position: " . $priority . " Move- up: " . $lessPriority ;
                        }
                        
                    }
                }
                break; // Exit the loop since records are found
            } else {
                // Records not found, decrement priority_id and continue the loop
                $priorityMin--;
            }
        }
        

	}
    
    /*----Update Position Move Down Slide Image -----*/
    public function updateSlidePositionMoveDownById($id, $priority){
        $sql = "SELECT * FROM `tscs_slide_image` ORDER BY CAST(priority_id AS UNSIGNED) DESC LIMIT 1";
        $query_result = mysqli_query($this->connect, $sql);

        if ($query_result) {
            $row = mysqli_fetch_assoc($query_result);
            $max_id = $row['priority_id'];
            
            $priorityPlus = $priority+1;
            while ($priorityPlus <= $max_id) {
                // Query to check if records exist with the current priority_id
                $sql = "SELECT `id`, `priority_id`
                        FROM `tscs_slide_image`
                        WHERE `priority_id` = $priorityPlus";

                $result=mysqli_query($this->connect,$sql);
                if ($result->num_rows > 0) {
                    // Records found, display them
                    while ($row = $result->fetch_assoc()) {
                        
                        //set Priority id
                        $upId = $row["id"];
                        $upPriority = $row["priority_id"];
                        // Display other fields as needed

                        $sql_first="UPDATE `tscs_slide_image` SET priority_id ='$upPriority' WHERE `id`='$id' "; 
                        $sql_sec="UPDATE `tscs_slide_image` SET priority_id ='$priority' WHERE `id`='$upId' "; 

                        $result=mysqli_query($this->connect,$sql_first);
                        if($result){
                            $result_sec = mysqli_query($this->connect,$sql_sec);
                            if($result_sec){
                                return "Position: " . $priority . " Move- Down: " . $upPriority ;
                            }

                        }
                    }
                    break; // Exit the loop since records are found
                } else {
                    // Records not found, decrement priority_id and continue the loop
                    $priorityPlus++;
                }
            }
        }
        
        
       /* $sql="UPDATE `tscs_slide_image` SET status ='$status' WHERE `id`='$id' "; 
        
        $result=mysqli_query($this->connect,$sql);
        if($result){
            header('location:web-control.php');
        }
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }*/
	}
    
    
   /*----Save Create Gallery ----*/
    public function save_create_gallery($data){
        $img_category = mysqli_real_escape_string($this->connect, $data['img_category']);
        $img_title = mysqli_real_escape_string($this->connect, $data['img_title']);
        $img_event_date = strip_tags($data['img_event_date']);
        $status = 1;

        $sql = "INSERT INTO `tscs_photo_gallery`(img_category, img_title, img_event_date, status) VALUES ('$img_category', '$img_title', '$img_event_date', '$status')";

        $result = mysqli_query($this->connect, $sql);
        if($result){
            return $result;
        }
    }
     
    /*----Get Gallery Info----*/
    public function getAllGalleryInfo(){
		$sql="SELECT * FROM `tscs_photo_gallery` ORDER BY id ASC";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    /*----Get Gallery Info By ID----*/
    public function getGalleryInfoById($condition){
		$sql="SELECT * FROM `tscs_photo_gallery` WHERE `id`= '$condition'";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    /*----Update Gallery Info By Id----*/
    public function updateGalleryInfoById($id,$data){
        $img_category = mysqli_real_escape_string($this->connect, $data['img_category']);
        $img_title = mysqli_real_escape_string($this->connect, $data['img_title']);
        $img_event_date = strip_tags($data['img_event_date']);
       
        
		$sql="UPDATE `tscs_photo_gallery` SET `img_category`='$img_category',`img_title`='$img_title',`img_event_date`='$img_event_date' WHERE `id`='$id'";
		$result=mysqli_query($this->connect,$sql);
		if($result){
			header('location:gallery-event-list.php');
		}
		else{
			die("Something Went Wrong".mysqli_error($this->connect));
		}
	}
    
    /*----Update Gallery Info Status By ID-----*/
    public function updateGalleryStatusById($id, $status){
        $sql="UPDATE `tscs_photo_gallery` SET status ='$status' WHERE `id`='$id' "; 
        
        $result=mysqli_query($this->connect,$sql);
        if($result){
            header('location:gallery-event-list.php');
        }
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
	}
    
    /*----Delete Gallery Info By ID-----*/
    public function deleteGalleryById($id){
        
		$sql="DELETE FROM tscs_photo_gallery WHERE id='$id'";
		$result=mysqli_query($this->connect,$sql);
		if($result){
			$_SESSION['message']="Sucessfully Deleted";
			header('Location:gallery-event-list.php');
		}
		else{
			die("Something Went Wrong".mysqli_error($this->connect));
		}
	}
    
   /*----Save Gallery ----*/
    public function save_gallery_photo($gallery_id,$new_filename,$file_extension){
        $status = 1;
        
        
        $sql = "INSERT INTO `tscs_upload_file`(gallery_id, file_link, file_type, file_status) VALUES ('$gallery_id', '$new_filename', '$file_extension', '$status')";

        $result = mysqli_query($this->connect, $sql);
        if($result){
            return $result;
        }
    }
    
    /*----Get Gallery Photo Info----*/
    public function getAllGalleryPhotoInfo(){
		$sql="SELECT * FROM `tscs_upload_file` ORDER BY id DESC";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    /*----Update Slide Image Status By ID-----*/
    public function updateGalleryPhotoStatusById($id, $status){
        $sql="UPDATE `tscs_upload_file` SET file_status ='$status' WHERE `id`='$id' "; 
        
        $result=mysqli_query($this->connect,$sql);
        if($result){
            header('location:gallery-photo.php');
        }
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
	}
      
    /*----Delete Slide Image By ID-----*/
    public function deleteGalleryPhotoById($id){
        $sqlDelete="SELECT * FROM `tscs_upload_file` WHERE id= '$id'";
		$query_delete=mysqli_query($this->connect,$sqlDelete);
        $row = mysqli_fetch_assoc($query_delete);
        unlink("../assets/img/gallery/big/".$row['file_link']);
        unlink("../assets/img/gallery/small/".$row['file_link']);
        
		$sql="DELETE FROM tscs_upload_file WHERE id='$id'";
		$result=mysqli_query($this->connect,$sql);
		if($result){
			$_SESSION['message']="Sucessfully Deleted";
			header('Location:gallery-photo.php');
		}
		else{
			die("Something Went Wrong".mysqli_error($this->connect));
		}
	}
    
   /*----Save Gallery Video----*/
    public function save_gallery_video($new_filename,$data){
        $video_link = mysqli_real_escape_string($this->connect, $data['video_link']);
        $video_type = mysqli_real_escape_string($this->connect, $data['video_type']);
        $status = 1;
        
        
        $sql = "INSERT INTO `tscs_video_gallery`(video_thum, video_link, video_type, status) VALUES ('$new_filename', '$video_link', '$video_type', '$status')";

        $result = mysqli_query($this->connect, $sql);
        if($result){
            header('location:gallery-video.php');
        }
    }
    
    /*----Get Gallery Video Info----*/
    public function getAllGalleryVideoInfo(){
		$sql="SELECT * FROM `tscs_video_gallery` ORDER BY id DESC";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    /*----Get Gallery Video Info By ID----*/
    public function getGalleryVideoInfoById($condition){
		$sql="SELECT * FROM `tscs_video_gallery` WHERE `id`= '$condition'";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    /*----Update Gallery Video Info With out Thum By Id----*/
    public function updateGalleryVideoInfoById($id,$data){
        $video_link = mysqli_real_escape_string($this->connect, $data['video_link']);
        $video_type = mysqli_real_escape_string($this->connect, $data['video_type']);
       
        
		$sql="UPDATE `tscs_video_gallery` SET `video_link`='$video_link',`video_type`='$video_type' WHERE `id`='$id'";
		$result=mysqli_query($this->connect,$sql);
		if($result){
			header('location:gallery-video.php');
		}
		else{
			die("Something Went Wrong".mysqli_error($this->connect));
		}
	}
    
    /*----Update Gallery Video Info With thum By Id----*/
    public function updateGalleryVideoInfoWithImageById($id,$new_filename,$data){
        $video_link = mysqli_real_escape_string($this->connect, $data['video_link']);
        $video_type = mysqli_real_escape_string($this->connect, $data['video_type']);
        
        $sqlDelete="SELECT * FROM `tscs_video_gallery` WHERE id= '$id'";
		$query_delete=mysqli_query($this->connect,$sqlDelete);
        $row = mysqli_fetch_assoc($query_delete);
        unlink("../assets/img/gallery/thum/".$row['video_thum']);
       
        
		$sql="UPDATE `tscs_video_gallery` SET `video_thum`='$new_filename',`video_link`='$video_link',`video_type`='$video_type' WHERE `id`='$id'";
		$result=mysqli_query($this->connect,$sql);
		if($result){
			header('location:gallery-video.php');
		}
		else{
			die("Something Went Wrong".mysqli_error($this->connect));
		}
	}
    
    
    /*----Update Gallery Video Status By ID-----*/
    public function updateGalleryVideoStatusById($id, $status){
        $sql="UPDATE `tscs_video_gallery` SET status ='$status' WHERE `id`='$id' "; 
        
        $result=mysqli_query($this->connect,$sql);
        if($result){
            header('location:gallery-video.php');
        }
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
	}
    
    /*----Delete Gallery Video By ID-----*/
    public function deleteGalleryVideoById($id){
        $sqlDelete="SELECT * FROM `tscs_video_gallery` WHERE id= '$id'";
		$query_delete=mysqli_query($this->connect,$sqlDelete);
        $row = mysqli_fetch_assoc($query_delete);
        unlink("../assets/img/gallery/thum/".$row['video_thum']);
        
		$sql="DELETE FROM tscs_video_gallery WHERE id='$id'";
		$result=mysqli_query($this->connect,$sql);
		if($result){
			$_SESSION['message']="Sucessfully Deleted";
			header('Location:gallery-video.php');
		}
		else{
			die("Something Went Wrong".mysqli_error($this->connect));
		}
	}
    
   /*----Save New Event----*/
    public function save_new_event($date, $month, $year,$day,$new_filename,$data){
       
        
        $event_name = mysqli_real_escape_string($this->connect, $data['event_name']);
        $event_type = mysqli_real_escape_string($this->connect, $data['event_type']);
        $event_category = mysqli_real_escape_string($this->connect, $data['event_category']);
        $event_status = mysqli_real_escape_string($this->connect, $data['event_status']);
        $event_link = mysqli_real_escape_string($this->connect, $data['event_link']);
        $event_location = mysqli_real_escape_string($this->connect, $data['event_location']);
        
        $startTime = mysqli_real_escape_string($this->connect, $data['startTime']);
        $endTime = mysqli_real_escape_string($this->connect, $data['endTime']);
        $event_reqiure_time= $startTime." - ".$endTime;
        $publish = 1;
        
        
        $sql = "INSERT INTO `tscs_event_list`(event_name, event_type, event_category, event_status, event_image, event_link, event_location, event_date, event_month, event_year, event_require_day, event_reqiure_time, publish) VALUES ('$event_name', '$event_type', '$event_category', '$event_status', '$new_filename', '$event_link', '$event_location', '$date', '$month', '$year', '$day', '$event_reqiure_time', '$publish')";

        $result = mysqli_query($this->connect, $sql);
        if($result){
            return $result;
            //header('location:gallery-video.php');
        }
    }
    

    /*----Get All Event Info----*/
    public function getAllEventInfo(){
		$sql="SELECT * FROM `tscs_event_list`";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    /*----Update Event Status By ID-----*/
    public function updateEventStatusById($id, $status){
        $sql="UPDATE `tscs_event_list` SET publish ='$status' WHERE `id`='$id' "; 
        
        $result=mysqli_query($this->connect,$sql);
        if($result){
            header('location:event-list.php');
        }
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
	}
    
    /*-----Update with category Image By ID-----*/
    public function update_catagory_with_image($data,$id){
        //$directroy = 'preview/rent-category/';
		$directroy_move = '../assets/images/service/rent-category/';
		//$target_file = $directroy.$_FILES['category_image']['name'];
		$imgname = $_FILES['category_image']['name'];
		$imgext = pathinfo($imgname,PATHINFO_EXTENSION);
        
        $rename = 'DS-'.'RCP-'.$data['category_name_en'];
        $newname = $rename.'.'.$imgext;
		
        $target_file = $newname;
		$move_file = $directroy_move.$newname;
		
		$file_type = pathinfo($target_file,PATHINFO_EXTENSION);
		$file_size = $_FILES['category_image']['size'];
		$image = getimagesize($_FILES['category_image']['tmp_name']);
        
		if($image){
		    if(file_exists($target_file)){
		        echo 'This image is already exist';
		        exit();
		    }else{
		        if($file_size>=5242880){
		            echo 'File size is too large. Please Select a file within 5MB';
		            exit();
		        }else{
		            if($file_type != 'webp' && $file_type != 'jpg' && $file_type != 'jpeg' && $file_type != 'png'){
		                die('File type is not valid');
		            }else{
		                move_uploaded_file($_FILES['category_image']['tmp_name'], $move_file);
                        
                        $category_name_bn = htmlentities($data['category_name']);
                        $category_name_en = htmlentities($data['category_name_en']);
                        $category_detail_bn = htmlentities($data['category_detail']);
                        $category_detail_en = htmlentities($data['category_detail_en']);

                        $sql="UPDATE `ds_category` SET `category_image`='$target_file',`category_name`='$category_name_bn',`category_name_en`='$category_name_en',`category_detail`='$category_detail_bn',`category_detail_en`='$category_detail_en',`category_type`='$data[category_type]',`category_link`='$data[category_link]',`publish`='$data[publish]' WHERE `id`='$id'";
                        $result=mysqli_query($this->connect,$sql);
                        if($result){
                            $_SESSION['message']="Catagory Sucessfully Upadated";
                            header('Location:category.php');
                        }
                        else{
                            die("Something Went Wrong".mysqli_error($this->connect));
                        }
		                
		               
		            }
		        }
		    }
		}
        else{
		    echo 'This is not an Image';
		    exit();
		}
        
	}

    
     /*----Get All User payment  Info----*/
    public function getAllUserPayInfo(){
		$sql="SELECT * FROM `ib_payment_info`";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    

    /*----Get All Blog  Info----*/
    public function getAllBlogInfo(){
        $sql="SELECT * FROM ` tscs_blog`";
        $query_result=mysqli_query($this->connect,$sql);
        if($query_result){
            return $query_result;
        }
        else{
            die('Something wrong'.mysqli_error($this->connect));
        }

    }

 
    /*----Save Send SMS In Database ----*/
    public function save_send_message($request_id,$category,$status,$tracking_link ,$data){
        $loading_point = mysqli_real_escape_string($this->connect, $data['loading_point']);
        $unloading_point = mysqli_real_escape_string($this->connect, $data['unloading_point']);
        $name = strip_tags($data['name']);
        $phone = strip_tags($data['phone']);
        $date = strip_tags($data['date']);
        $time = strip_tags($data['time']);
        $vehi_name = strip_tags($data['vehi_name']);
        $driver_name = strip_tags($data['driver_name']);
        $driver_mobile = strip_tags($data['driver_mobile']);
        //$status = strip_tags($data['status']);
        
        $phoneNumbers = explode(',', $phone);
        $phoneNumber = implode(",\n", $phoneNumbers);

        $sql = "INSERT INTO `sms_history`(`request_id`,`name`, `phone`, `loading_point`, `unloading_point`, `date`, `time`, `category`, `status`, `vehi_name`, `driver_name`, `driver_mobile`, `tracking_link`, `created_at`, `updated_at`) 
            VALUES ('$request_id','$name', '$phoneNumber', '$loading_point', '$unloading_point', '$date', '$time', '$category', '$status',  '$vehi_name','$driver_name','$driver_mobile','$tracking_link',  NOW(), NOW())";

        $result = mysqli_query($this->connect, $sql);
        if($result){
            return $result;
            header('location:loading.php');
        }
    }
   

    /*----get sms history by id-----*/
    public function getHistoryByCategory() {

         $sql="SELECT * FROM `single_trip` WHERE `sms_sent`='0'";
        $result = mysqli_query($this->connect, $sql);

        if ($result) {
            return $result;
        } else {

            die('Something wrong: ' . mysqli_error($this->connect));
        }
    }


    /*----Get sms Info By ID----*/
    public function getSmsInfoById($condition){
        $sql="SELECT * FROM `sms_history` WHERE `id`= '$condition'";
        $query_result=mysqli_query($this->connect,$sql);
        if($query_result){
            return $query_result;
        }
        else{
            die('Something wrong'.mysqli_error($this->connect));
        }

    }


    /*------Update Uploading Info------*/
    public function updateUnloadingInfoById($user_id, $data){
        $date = strip_tags($data['date']);
        $time = strip_tags($data['time']);
        $category = "Delivery";

        $sql = "UPDATE `sms_history` SET `date`='$date', `time`='$time', `category`='$category' WHERE `id`='$user_id'";

        $result = mysqli_query($this->connect, $sql);
        if ($result) {
            return $result;
            /*echo "Update successful";
            header("Location: load-list.php");
            exit;*/ // Make sure to exit after header redirection
        } else {
            echo "Error updating record: " . mysqli_error($this->connect);
        }
    }

    /*------Update sms Info------*/
    public function updatedSmsHistory($user_id, $data){
        $date = strip_tags($data['date']);
        $time = strip_tags($data['time']);
        $category = "Cancel";

        $sql = "UPDATE `sms_history` SET `date`='$date', `time`='$time', `category`='$category' WHERE `id`='$user_id'";

        $result = mysqli_query($this->connect, $sql);
        if ($result) {
            return $result;
            /*echo "Update successful";
            header("Location: index.php");
            exit;*/ // Make sure to exit after header redirection
        } else {
            echo "Error updating record: " . mysqli_error($this->connect);
        }
    }
    

    /*-----Upload Image in Admin------*/
    public function getuploadImageinDb($file_name, $file_link, $file_type){
        $file_status = "1";
        
		$sql="INSERT INTO ib_upload_file
						SET  
                        file_name='$file_name',
                        file_link='$file_link',
                        file_type='$file_type',
                        file_status='$file_status'";
        
		$result=mysqli_query($this->connect,$sql);
		if($result){
            //return $result;
            $last_inserted_id = mysqli_insert_id($this->connect);
            
            $sql_si="INSERT INTO ib_slide_image SET image_link ='$last_inserted_id',status='0' "; 
            $resultSi=mysqli_query($this->connect,$sql_si);
            if($resultSi){
                return $result; 
            }
        }
        else{
            die("Something Went Wrong".mysqli_error($this->connect));
        }
    } 
    
    
    /*-----Get Active Slide Image -----*/
    public function getSlideImage(){
        $sql="SELECT * FROM `ib_slide_image` WHERE status='1'";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
    }
    
    /*----Get Image By ID-----*/
    public function getImageById($data){
        $sql="SELECT * FROM `ib_upload_file` WHERE `id`= '$data'";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
	}
    
    /*----Update Image Status By ID-----*/
    public function updateImageStatusById($id, $status){
       
        $sql_si="UPDATE `ib_slide_image` SET status ='$status' WHERE `id`='$id' "; 
        
        $resultSi=mysqli_query($this->connect,$sql_si);
        if($resultSi){
            header('location:web-control.php');
        }
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
	}
    
    /*----Update Image Title By ID-----*/
    public function updateImageTitleById($id, $title){ 
        $sql_si="UPDATE `ib_slide_image` SET image_title ='$title' WHERE `id`='$id' "; 
        $resultSi=mysqli_query($this->connect,$sql_si);
        if($resultSi){
            header('location:web-control.php');
        }
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
	}
    
    /*----Delete Slide Image By ID-----*/
    public function deleteSlide2ImageById($id){
        $sql="SELECT * FROM `ib_slide_image` WHERE id='$id'";
        $query_result=mysqli_query($this->connect,$sql);
        $row = mysqli_fetch_assoc($query_result);
        
        $data= $row['image_link'];
        $sql_data="SELECT * FROM `ib_upload_file` WHERE `id`= '$data'";
		$query_data=mysqli_query($this->connect,$sql_data);
        $row_data = mysqli_fetch_assoc($query_data);
        
        $target_dir = "../";
        
        unlink($target_dir.$row_data['file_link']);
        
        $sql="DELETE FROM ib_upload_file WHERE `id`= '$data'";
		$result=mysqli_query($this->connect,$sql);
		if($result){
			$sql="DELETE FROM ib_slide_image WHERE id='$id'";
            $result=mysqli_query($this->connect,$sql);
            if($result){
                header('Location:web-control.php');
            }
		}
		else{
			die("Something Went Wrong".mysqli_error($this->connect));
		}
	}
    

    /*-----Get Social Media Link -----*/
    public function getSocialMediaLink(){
        $sql="SELECT * FROM `tscs_social_link`";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
    }
    
    /*----Update Social Media Link By ID-----*/
    public function updateSocialmediaLink($id, $link){ 
        $sql="UPDATE `tscs_social_link` SET link ='$link', update_at= CURRENT_TIMESTAMP WHERE `id`='$id' "; 
        $result=mysqli_query($this->connect,$sql);
        if($result){
            return $result;
            //header('location:web-control.php');
        }
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
	}
    
    
    /*----Update footer title Text-----*/
    public function updateFooterTitle($text){ 
          $sql="UPDATE `tscs_footer` SET text ='$text', update_at= CURRENT_TIMESTAMP WHERE `id`='1' "; 
          $result=mysqli_query($this->connect,$sql);
          if($result){
              return $result;
              //header('location:web-control.php');
          }
          else{
              die('Something wrong'.mysqli_error($this->connect));
          }
      }
    
    
    /*----Get footer title Text-----*/
    public function getFooterText(){
        $sql="SELECT * FROM `tms_footer` WHERE `id`= '1'";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
	}
    
    
    /*----Get All Contact US Message Info----*/
    public function getAllContactMessageInfo(){
		$sql="SELECT * FROM `ib_contact_information` ORDER BY id DESC";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    
    /*----Get Contact Message By ID-----*/
    public function getContactMessageById($data){
        $sql="SELECT * FROM `ib_contact_information` WHERE `id`= '$data'";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
	}
    
    
    /*----Update Contact Message By ID-----*/
    public function updateContactMessageById($id, $title){ 
        $sql="UPDATE `ib_contact_information` SET action ='$title' WHERE `id`='$id' "; 
        $result=mysqli_query($this->connect,$sql);
        if($result){
            return $result;
            //header('location:web-control.php');
        }
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
	}
    
    
    /*------Contact Message Delete------*/
    public function deleteContactMessageById($id){
        $sql = "DELETE FROM `ib_contact_information` WHERE id = '$id'";

        $result = mysqli_query($this->connect, $sql);
        if($result){
            //return $result;
            header('Location:mailbox.php');
        }
        else{
            die("Something Went Wrong: " . mysqli_error($this->connect));
        }
    }
    
    /*----Save News & Media ----*/
    /*----Get Last 3 Contact US Message Info----*/
    public function getLastContactMessageInfo(){
		$sql="SELECT * FROM `ib_contact_information` ORDER BY id DESC LIMIT 3";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }

	}
    
    
    /*-----Send Contact Mail-----*/
    public function sendMailWithContactMessage($data){
        //get the value
        $email = strip_tags($_POST['email']);
        $subject = strip_tags($_POST['subject']);
        $message = strip_tags($_POST['message']);
        
        $name = strip_tags($_POST['user_name']);
        
        
        //Mail Part
                $mail = new PHPMailer(); 
                $mail->IsSMTP(); 
                $mail->SMTPAuth = true; 
                $mail->SMTPSecure = 'tls'; 
                /*/$mail->Host = "smtp.gmail.com";/*/
                $mail->Host = "mail.dropshep.com";
                $mail->Port = 587; 
                $mail->IsHTML(true);
                $mail->CharSet = 'UTF-8';
                //$mail->SMTPDebug = 2; 
                /*$mail->Username = "ashadujjaman.bms@gmail.com";
                $mail->Password = "cyaqppwnziaznjkd";*/
                $mail->Username = "it.support@dropshep.com";
                $mail->Password = "dropshep@B1m4s7";
                $mail->SetFrom('it.support@dropshep.com', 'IdealBengali Contact Message');

                $body = "$message<br>";

                // For the first recipient "Customer"
                $mail->Subject = "$subject";
                $mail->Body = $body;
                $mail->AddAddress($email, $name);

                $mail->SMTPOptions=array('ssl'=>array(
                            'verify_peer'=>false,
                            'verify_peer_name'=>false,
                            'allow_self_signed'=>false
                ));

                if(!$mail->Send()){
                    $check =0;
                    $msg= $mail->ErrorInfo;
                    $_SESSION['msg'] = $msg;
                }
                else{
                    $check=1;
                    $msg = 'Message sent successfully';
                    $_SESSION['msg'] = $msg;
                    unset($name, $email, $message);
                    //echo "<script>location='contact.php'</script>";
                }
    }


    /*-----update Email contact us -----*/
    public function updateContactEmail($id, $primary_email,$sec_email,$phone){ 
        $sql="UPDATE `tscs_contact_us` SET `primary_email`='$primary_email',`sec_email`='$sec_email',`phone`='$phone',`update_at`=CURRENT_TIMESTAMP WHERE `id`='$id' "; 
        $result=mysqli_query($this->connect,$sql);
        if($result){
            return $result;
            //header('location:web-control.php');
        }
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
	}

    /*-----Get contact us email -----*/
    public function getContactUs(){
        $sql="SELECT * FROM `tscs_contact_us`";
        $query_result=mysqli_query($this->connect,$sql);
        if($query_result){
            return $query_result;
        }
        else{
            die('Something wrong'.mysqli_error($this->connect));
        }
    }


    /*----Get All Partner Info----*/
    public function getAllPartnerInfo(){
        $sql="SELECT * FROM `tscs_partners_logo`";
        $query_result=mysqli_query($this->connect,$sql);
        if($query_result){
            return $query_result;
        }
        else{
            die('Something wrong'.mysqli_error($this->connect));
        }

    }


    /*----Get Partner Info By ID----*/
    public function getPartnerInfoById($condition){
        $sql="SELECT * FROM `tscs_partners_logo` WHERE `id`= '$condition'";
        $query_result=mysqli_query($this->connect,$sql);
        if($query_result){
            return $query_result;
        }
        else{
            die('Something wrong'.mysqli_error($this->connect));
        }

    }


    /*------Update Partner Info------*/
    public function updatePartnerInfoById($user_id,$data){
        $full_name = strip_tags($data['full_name']);
        $email = strip_tags($data['email']);
        $phone = strip_tags($data['phone']);
        $address = strip_tags($data['address']);
        $gender =strip_tags($data['gender']);
        $profession = strip_tags($data['profession']);
        $organization = strip_tags($data['organization']);
        $designation = strip_tags($data['designation']);
        $qualification = strip_tags($data['qualification']);
        $birth_day = strip_tags($data['birth_day']);
        $membership = strip_tags($data['membership']);
        $status = strip_tags($data['status']);

        $sql="UPDATE `tscs_user` SET `full_name`='$full_name',`email`='$email',`phone`='$phone',`address`='$address',`gender`='$gender',`profession`='$profession',`organization`='$organization',`designation`='$designation',`qualification`='$qualification',`birth_day`='$birth_day',`membership`='$membership',`status`='$status' WHERE `id`='$user_id'";

        $result=mysqli_query($this->connect,$sql);
        if($result){
            echo "Update successfull";
            header("location:user-profile.php");
        }
    }


    /*----Get All Product Info----*/
    public function getShopItem(){
        $sql="SELECT * FROM `tscs_shop_item_list`";
        $query_result=mysqli_query($this->connect,$sql);
        if($query_result){
            return $query_result;
        }
        else{
            die('Something wrong'.mysqli_error($this->connect));
        }

    }


    /*----Get Product Info By ID----*/
    public function getProductInfo($condition){
        $sql="SELECT * FROM `tscs_shop_item_list` WHERE `id`= '$condition'";
        $query_result=mysqli_query($this->connect,$sql);
        if($query_result){
            return $query_result;
        }
        else{
            die('Something wrong'.mysqli_error($this->connect));
        }

    }

    /*----Get All membership Info----*/
    public function getMemberShipInfo(){
        $sql="SELECT * FROM `tscs_subcription_plan`";
        $query_result=mysqli_query($this->connect,$sql);
        if($query_result){
            return $query_result;
        }
        else{
            die('Something wrong'.mysqli_error($this->connect));
        }

    }

   
  
    /*index page report*/
    
    
    
    
    
    
    /*----Get  maintaince  Info  ID----*/
    public function getMaintaince(){
        
         
    	$sql="SELECT * FROM `maintaince`";
		$query_result=mysqli_query($this->connect,$sql);
		if($query_result){
			return $query_result;
		}
		else{
			die('Something wrong'.mysqli_error($this->connect));
        }
        
    }
      
    
    /*----total maintaince cost------*/
        public function getTotamMaintaince() {
            $sql = "SELECT COALESCE(SUM(total_cost), 0) AS total_cost FROM `maintaince`";
            $query_result = mysqli_query($this->connect, $sql);

            if ($query_result) {
                $row = mysqli_fetch_assoc($query_result);
                return $row['total_cost']; // মোট খরচ রিটার্ন করবে
            } else {
                die('Something went wrong: ' . mysqli_error($this->connect));
            }
        }

    
    /*---today mainataiince cost----------*/
    public function getTodayMaintainceCost() {
    date_default_timezone_set('Asia/Dhaka');
    $today = date('d-m-Y'); // আপনার ডেটার ফরম্যাট অনুযায়ী
    $sql = "SELECT COALESCE(SUM(total_cost), 0) AS total_cost FROM `maintaince` WHERE `date` = '$today'";
    
    $query_result = mysqli_query($this->connect, $sql);
    
    if ($query_result) {
        $row = mysqli_fetch_assoc($query_result);
        return $row['total_cost'];
    } else {
        die('Something went wrong: ' . mysqli_error($this->connect));
    }
        }

    
    
    
    

    /*------->monthly maintaince cost--------------*/
    
  public function getMonthMaintainceCost() {
    date_default_timezone_set('Asia/Dhaka');
    $currentMonth = date('m'); // মাস
    $currentYear = date('Y');  // বছর

    $sql = "SELECT SUM(total_cost) AS total_cost FROM `maintaince` 
            WHERE RIGHT(`date`, 4) = '$currentYear' 
            AND MID(`date`, 4, 2) = '$currentMonth'";

    $query_result = mysqli_query($this->connect, $sql);
    
    if ($query_result) {
        $row = mysqli_fetch_assoc($query_result);
        return $row['total_cost'] ?? 0;
    } else {
        die('Something went wrong: ' . mysqli_error($this->connect));
    }
}

    /*-------yearly maintaince cost--------*/
    public function getYearlyMaintainceCost($year = null) {
    $year = $year ?? date('Y');
    $monthlyData = [];

    for ($m = 1; $m <= 12; $m++) {
        $month = str_pad($m, 2, '0', STR_PAD_LEFT); // format like 01, 02, ...
        $sql = "SELECT COALESCE(SUM(total_cost), 0) AS total_cost 
                FROM `maintaince` 
                WHERE RIGHT(`date`, 4) = '$year' AND MID(`date`, 4, 2) = '$month'";
        
        $query_result = mysqli_query($this->connect, $sql);

        if ($query_result) {
            $row = mysqli_fetch_assoc($query_result);
            $monthlyData[$month] = $row['total_cost'];
        } else {
            $monthlyData[$month] = 0;
        }
    }

    return $monthlyData; // ['01' => 1200, '02' => 800, ..., '12' => 450]
}


    /*-------oday own income ---------*/
     
   public function getTodayIncome() {
    date_default_timezone_set('Asia/Dhaka');
    $today = date('d-m-Y'); // যদি আপনার date ফিল্ড 'd-m-Y' ফরম্যাটে থাকে
    $sql = "SELECT COALESCE(SUM(rent), 0) AS total_cost FROM `own_trip` WHERE `date` = '$today'";

    $query_result = mysqli_query($this->connect, $sql);

    if ($query_result) {
        $row = mysqli_fetch_assoc($query_result);
        return $row['total_cost'];
    } else {
        die('Something went wrong: ' . mysqli_error($this->connect));
    }
   }
    
  /*-------today own expense-----------*/  
 public function getTodayExpense() {
    date_default_timezone_set('Asia/Dhaka');
    $today = date('d-m-Y'); // যদি আপনার date ফিল্ড 'd-m-Y' ফরম্যাটে থাকে
    $sql = "SELECT COALESCE(SUM(run_total), 0) AS run_total FROM `own_trip` WHERE `date` = '$today'";

    $query_result = mysqli_query($this->connect, $sql);

    if ($query_result) {
        $row = mysqli_fetch_assoc($query_result);
        return $row['run_total'];
    } else {
        die('Something went wrong: ' . mysqli_error($this->connect));
    }
}
    
    /*----- today vendor income----*/
    public function getTodayVendorIncome() {
    date_default_timezone_set('Asia/Dhaka');
    $today = date('d-m-Y'); // যদি আপনার date ফিল্ড 'd-m-Y' ফরম্যাটে থাকে
    $sql = "SELECT COALESCE(SUM(rent_amount), 0) AS rent_amount FROM `single_trip` WHERE `date` = '$today'";

    $query_result = mysqli_query($this->connect, $sql);

    if ($query_result) {
        $row = mysqli_fetch_assoc($query_result);
        return $row['rent_amount'];
    } else {
        die('Something went wrong: ' . mysqli_error($this->connect));
    }
    } 
    
    /*----- today vendor income----*/
    public function getTodayVendorExpense() {
    date_default_timezone_set('Asia/Dhaka');
    $today = date('d-m-Y'); // যদি আপনার date ফিল্ড 'd-m-Y' ফরম্যাটে থাকে
    $sql = "SELECT COALESCE(SUM(vendor_rent), 0) AS vendor_rent FROM `single_trip` WHERE `date` = '$today'";

    $query_result = mysqli_query($this->connect, $sql);

    if ($query_result) {
        $row = mysqli_fetch_assoc($query_result);
        return $row['vendor_rent'];
    } else {
        die('Something went wrong: ' . mysqli_error($this->connect));
    }
}

    
    public function deleteReqById($id){
        
        $sql="DELETE FROM `requisition` WHERE id='$id'";
        
         $query_result = mysqli_query($this->connect, $sql);

      if ($query_result) {
            $_SESSION['message'] = "Successfully deleted!";
            $_SESSION['message_type'] = "success";
            header('Location: dealer/manage-requi.php');
            exit;
    } else {
        $_SESSION['message'] = "Something went wrong: " . mysqli_error($this->connect);
        $_SESSION['message_type'] = "error";
       header('Location: dealer/manage-requi.php');
        exit;
     }
    }
    
    /*------c*/
  public function getCustomerId($customer_id) {
    $sql = "SELECT * FROM `tms_admin` WHERE id='$customer_id'";  // You may want to consider using prepared statements here
    
    $query_result = mysqli_query($this->connect, $sql);
    
    if ($query_result) {
        return $query_result;
    } else {
        die('Something went wrong: ' . mysqli_error($this->connect));
    }
}

    
    
    
    
    
    
}


?>
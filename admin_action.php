<?php
    ob_start(); 
    session_start();
    include('classes/operation_admin.php');

    $objOperationAdmin=new operation_admin();

    //--- Vendor  ---//
	if(isset($_GET['single_trip_status'])){
			$id = $_GET['id'];
			if($_GET['single_trip_status'] == 'publish'){
				//$objOperationAdmin->updateNewsStatusById($id, "1");
			}
			else if($_GET['single_trip_status'] == 'unpublish'){
				//$objOperationAdmin->updateNewsStatusById($id,"0");
			}
			else if($_GET['single_trip_status'] == 'delete'){
				$objOperationAdmin->deleteSingleTripById ($id);
			}
            
	}

  /*own trip*/

	if(isset($_GET['trip_status'])){
			$id = $_GET['id'];
			if($_GET['trip_status'] == 'publish'){
				//$objOperationAdmin->updateNewsStatusById($id, "1");
			}
			else if($_GET['trip_status'] == 'unpublish'){
				//$objOperationAdmin->updateNewsStatusById($id,"0");
			}
			else if($_GET['trip_status'] == 'delete'){
				$objOperationAdmin->deleteOwnTripById ($id);
			}
            
	}

    //--- Vendor  ---//
	if(isset($_GET['vendor_status'])){
			$id = $_GET['id'];
			if($_GET['vendor_status'] == 'publish'){
				//$objOperationAdmin->updateNewsStatusById($id, "1");
			}
			else if($_GET['vendor_status'] == 'unpublish'){
				//$objOperationAdmin->updateNewsStatusById($id,"0");
			}
			else if($_GET['vendor_status'] == 'delete'){
				$objOperationAdmin->deleteVendorById($id);
			}
            
	}


    //--- Vehicle  ---//
	if(isset($_GET['vehicle_status'])){
			$id = $_GET['id'];
			if($_GET['vehicle_status'] == 'publish'){
				//$objOperationAdmin->updateNewsStatusById($id, "1");
			}
			else if($_GET['vehicle_status'] == 'unpublish'){
				//$objOperationAdmin->updateNewsStatusById($id,"0");
			}
			else if($_GET['vehicle_status'] == 'delete'){
				$objOperationAdmin->deleteVehicleById($id);
			}
            
	}


    if(isset($_GET['vehicle_rent'])){
			$id = $_GET['id'];
			if($_GET['vehicle_status'] == 'publish'){
				//$objOperationAdmin->updateNewsStatusById($id, "1");
			}
			else if($_GET['vehicle_status'] == 'unpublish'){
				//$objOperationAdmin->updateNewsStatusById($id,"0");
			}
			else if($_GET['vehicle_rent'] == 'delete'){
				$objOperationAdmin->deleteRentVehicleById($id);
			}
            
	}


    //--- Own Vehicle  Driver---//
	if(isset($_GET['driver_status'])){
			$id = $_GET['id'];
			if($_GET['driver_status'] == 'publish'){
				$objOperationAdmin->updateVehicleDriverStatusById($id, "1");
			}
			else if($_GET['driver_status'] == 'unpublish'){
				$objOperationAdmin->updateVehicleDriverStatusById($id,"0");
			}
			else if($_GET['driver_status'] == 'delete'){
				$objOperationAdmin->deleteVehicleDriverByIdById($id);
			}
            
	}


    //--- Dealer  ---//
	if(isset($_GET['dealer_status'])){
			$id = $_GET['id'];
			if($_GET['dealer_status'] == 'publish'){
				//$objOperationAdmin->updateNewsStatusById($id, "1");
			}
			else if($_GET['dealer_status'] == 'unpublish'){
				//$objOperationAdmin->updateNewsStatusById($id,"0");
			}
			else if($_GET['dealer_status'] == 'delete'){
				$objOperationAdmin->deleteDealerById($id);
			}
            
	}


    //--- Dealer Account ---//
	if(isset($_GET['dealer_account'])){
			$id = $_GET['id'];
			if($_GET['dealer_account'] == 'lock'){
				$objOperationAdmin->updateDealerAccountStatusById($id, "0");
			}
			else if($_GET['dealer_account'] == 'unlock'){
				$objOperationAdmin->updateDealerAccountStatusById($id,"1");
			}
			else if($_GET['dealer_account'] == 'delete'){
				$result = $objOperationAdmin->deleteDealerAccountById($id);
                echo $result;
			}
            
	}
  //--- Maintaince ---//
	if(isset($_GET['maintaince'])){
				$id = $_GET['id'];
			 if($_GET['maintaince'] == 'delete'){
				$result = $objOperationAdmin->deletemMaintainceById($id);
               
			}
            
	}

/*=====expense delete*/
	if(isset($_GET['expense'])){
				$id = $_GET['id'];
			 if($_GET['expense'] == 'delete'){
				$result = $objOperationAdmin->deletemExpenseById($id);
               
			}
            
	}

//--- fuel ---//
	if(isset($_GET['fuel'])){
				$id = $_GET['id'];
			 if($_GET['fuel'] == 'delete'){
				$result = $objOperationAdmin->deletemFuelById($id);
               
			}
            
	}
//--- item-list ---//
	if(isset($_GET['item'])){
				$id = $_GET['id'];
			 if($_GET['item'] == 'delete'){
				$result = $objOperationAdmin->deletemItemById($id);
               
			}
            
	}









    //--- User Account ---//
	if(isset($_GET['user_account'])){
			$id = $_GET['id'];
			if($_GET['user_account'] == 'lock'){
				$objOperationAdmin->updateUserAccountStatusById($id, "0");
			}
			else if($_GET['user_account'] == 'unlock'){
				$objOperationAdmin->updateUserAccountStatusById($id,"1");
			}
			else if($_GET['user_account'] == 'delete'){
				$result = $objOperationAdmin->delete_user_account($id);
                echo $result;
			}
            
	}


    //--- Category ---//
	if(isset($_GET['slide_status'])){
			$id = $_GET['id'];
			if($_GET['slide_status'] == 'publish'){
				$objOperationAdmin->updateSlideImageStatusById($id, "1");
			}
			else if($_GET['slide_status'] == 'unpublish'){
				$objOperationAdmin->updateSlideImageStatusById($id, "0");
			}
			else if($_GET['slide_status'] == 'delete'){
				$objOperationAdmin->deleteSlideImageById($id);
			}
			else if($_GET['slide_status'] == 'moveUp'){
				$objOperationAdmin->updateSlidePositionMoveUpById($id);
			}
            
	}


    if(isset($_GET['bill_status'])){
        $id = $_GET['id'];
        if($_GET['bill_status'] == 'verify'){
            $objOperationAdmin->updateBillInfo($id);
        }	
            
	}
 if(isset($_GET['require'])){
        $id = $_GET['id'];
        if($_GET['require'] == 'delete'){
            $objOperationAdmin->deleteReqById($id);
        }	
            
	}












    //-----User-Activity-Delete----//
    else if(isset($_GET['activity_delete'])){
        $id = $_GET['id'];
        if($_GET['activity_delete'] == 'delete'){    
            $objSuperAdmin->deleteUserActivityById($id);
        }
    }
   






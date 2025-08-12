<?php

 class database_connection
{
    
	// private $host='localhost';
	// private $user='tramessy_client';
	// private $password='F]oS6oHzPPc?';
	// private $db_name='tramessy_afzal';

	private $host='localhost';
	private $user='root';
	private $password='';
	private $db_name='afzal';
	protected $connect;

		public function __construct(){
			$this->connect=mysqli_connect($this->host,$this->user,$this->password,$this->db_name);
            $this->connect->set_charset("utf8");
			if(!$this->connect){
				die('Connection Error!!!!!!!'.mysqli_error($this->connect));
			}
            date_default_timezone_set("Asia/Dhaka");
		}
}

?>
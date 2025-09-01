<?php

/*
 * @description Speakse to currency table in the database.
*/

class One_table_model extends CI_Model {

	function __construct() {
		// Call the Model constructor
		parent::__construct();
	}
	
	
	function get($table_name,$select_str = null, $condition_arr = null, $ordercol = null, $orderoption = null, $limit = null, $start = null) 	{
		if ($select_str != null) {
			$this -> db -> select($select_str);
		}
		if ($condition_arr != null) {
			$this -> db -> where($condition_arr);
		}
		if($ordercol != null){
			$this -> db -> order_by($ordercol, $orderoption);
		}
		if ($limit != null) {
			$this -> db -> limit($limit, $start);
		}
		$query = $this -> db -> get($table_name);

		return $query -> result();
	}
	
	function get_arr($table_name,$select_str = null, $condition_arr = null, $ordercol = null, $orderoption = null, $limit = null, $start = null) {
		if ($select_str != null) {
			$this -> db -> select($select_str);
		}
		if ($condition_arr != null) {
			$this -> db -> where($condition_arr);
		}
		if($ordercol != null){
			$this -> db -> order_by($ordercol, $orderoption);
		}
		if ($limit != null) {
			$this -> db -> limit($limit, $start);
		}
		$query = $this -> db -> get($table_name);

		return $query -> result_array();
	}

	function insert($table_name,$User_arr) {
		 $this -> db -> insert($table_name, $User_arr);
		 $insert_id = $this->db->insert_id();
		 return $insert_id;

	}
	function update($table_name,$User_arr, $condition_arr) {
		return $this -> db -> update($table_name, $User_arr, $condition_arr);
	
	}
	function delete($table_name,$arr) {
		$this -> db -> where($arr) -> delete($table_name);
	
	}
	public function count($table_name,$condition = null) {

		if ($condition != null) {
			$this -> db -> where($condition);
			return $this -> db -> count_all_results($table_name);

		} else {
			return $this -> db -> count_all($table_name);
		}
	}
}
?>
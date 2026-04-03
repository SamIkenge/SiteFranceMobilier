<?php
	class Abonne
	{
		private $abo_id;
		private $abo_email;
		private $abo_date;
		private $abo_ok;
		public function __construct($id,$email,$date,$ok)
		{
			$this->abo_id=$id;
			$this->abo_email=$email;
			$this->abo_date=$date;
			$this->abo_ok=$ok;
		}
		public function GetId()
		{
			return $this->abo_id;
		}
		public function GetEmail()
		{
			return $this->abo_email;
		}
	}
?>
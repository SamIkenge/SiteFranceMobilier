<?php
	class Gamme
	{
		private $gamme_id;
		private $gamme_libelle;
		public function __construct($id,$libelle)
		{
			$this->gamme_id=$id;
			$this->gamme_libelle=$libelle;
		}
		public function GetId()
		{
			return $this->gamme_id;
		}
		public function GetLibelle()
		{
			return $this->gamme_libelle;
		}
	}
?>
<?php 
    class connectDB{
        public $con;
        function __construct()
        {
            $this->con=mysqli_connect('localhost','root','','quan_ly_thu_vien');
            mysqli_query($this->con,"SET NAMES 'utf8'");
        }
    }
?>
<?php

use Dom\Mysql;

class Tacgia_m extends connectDB
{
    function Tacgia_ins($mtg, $ht, $ngs, $gt, $dt, $mail, $dc)
    {
        $sql = "Insert into Tacgia values('$mtg','$ht','$ngs','$dt','$mail','$dc')";
        return mysqli_query($this->con, $sql);
    }
    function checktrungmtg($conn, $mtg)
    {
        $sql = "Select * from Tacgia Where Matacgia='$mtg'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) return true; //trùng mã tg
        else return false; //Không trùng mtg
    }
}
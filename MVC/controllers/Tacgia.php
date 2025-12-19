<?php
class Tacgia extends controller{
    private $tg;
    function __construct(){
        $this->tg=$this->model('Tacgia_m');
    }
    function Get_data(){
        $this->view('Masterlayout',[
            'page'=> 'Tacgia_v'
        ]);
    }
}
?>
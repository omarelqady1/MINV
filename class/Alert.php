<?php


namespace App;

class Alert{
    public static function printMessage($text ,$type){
        echo "<div style='margin:0'   class='alert alert-".$type." text-center' role='alert'>".$text."</div>";
    }
}
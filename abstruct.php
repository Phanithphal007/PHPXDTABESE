<?php
abstract class Animal{
    protected $name;
    protected $gender;
    public function __construct($name,$gender){
        $this->name=$name;
        $this->gender=$gender;
    }
    public static abstract function Action();
}
?>
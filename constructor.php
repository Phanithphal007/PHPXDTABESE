<?php
  class Demo2{
    private $test;
    public function __construct($test){
        $this->test= $test;
    }
    public function setTest($test){
        $this->test=$test ;
    }
    public function show(){
       echo  $this->test;
    }
  }
  $object= new Demo2('Hellow every one...');
  $object ->show();
  $object ->setTest('Hello ETEC');
  $object -> show();
?>
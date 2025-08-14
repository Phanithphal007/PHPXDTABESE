<?php
  class oop{
    public $text;
    public function show(){
        echo $this-> text;
    }
  }
  $test = new oop();
  $test-> text=("Hello OOP ");
  echo $test->show();
?>
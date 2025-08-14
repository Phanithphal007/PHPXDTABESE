<?php
 class Personal{
     protected $id;
     protected $name;
     protected $gender;
     protected $years;
  public function __construct($id,$name,$gender,$years){
    $this->id=$id;
    $this->name=$name;
    $this->gender=$gender;
    $this->years=$years;

  }
  public function display(){
    echo '<h1>'.$this->id.'</h1>';
    echo '<h1>'.$this->name.'</h1>';
    echo '<h1>'.$this->gender.'</h1>';
    echo '<h1>'.$this->years.'</h1>';
  }

  
 }
 class Student extends Personal{
    protected $score;
    protected $grade;
    public function __construct($id,$name,$gender,$years,$score,$grade){
    // $this->id=$id;
    // $this->name=$name;
    // $this->gender=$gender;
    // $this->years=$years;
    parent::__construct($id,$name,$gender,$years);
        $this->score=$score;
        $this->grade=$grade;
    
    }
    public function display() {
    // echo '<h1>'.$this->id.'</h1>';
    // echo '<h1>'.$this->name.'</h1>';
    // echo '<h1>'.$this->gender.'</h1>';
    // echo '<h1>'.$this->years.'</h1>';
    parent::__construct();
        echo '<h1>'.$this->score.'</h1>';
        echo '<h1>'.$this->grade.'</h1>';
    
    
    }
    
 }
 $student = new Student(2345,'PHEA','Msle',34,100,'A');
 $student->display();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../output.css">
</head>
<body class="w-full h-screen  flex justify-center">
    <div class="w-full h-screen block items-center">
      <form class="w-[400px] block  justify-between gap-[15px] p-[20px] border-1 rounded-2xl shadow-2xl " action="form.php" method="post">
      <div class=" w-[100%] font-bold text-[25px]  text-center">
         <h1>MY INFORMATION</h1>
      </div>
          <div class=" text-[20px] mt-[10px]">
            <label  for="">ID User</label>
            <input class=" bg-blue-400  hover:bg-blue-500 rounded-[7px] p-[5px] outline-none w-[100%]" type="number" name="id" placeholder="Your ID">
          </div>
           <div class=" text-[20px]  mt-[10px]">
            <label  for="">Username</label>
            <input class="w-[100%] bg-blue-400   hover:bg-blue-500 rounded-[7px] p-[5px] outline-none "  type="text" name="name" placeholder="Name">
          </div>
          <div class="text-[20px] mt-[10px]"><label   for="">User Gender</label></div>
           <div class=" w-[100%] h-[40px] text-[18px]  flex justify-around gap-[20px] items-center border-1 rounded-[7px]" >
              <div> <input  type="radio" name="gender" value="male" >Male</div>
              <div><input type="radio" name="gender" value="famale" >Famale</div>
              <div><input type="radio" name="gender" value="Orther" >Other</div>
          </div>
           <div  class=" text-[20px]  mt-[10px]">
            <label  for="">Grade</label>
            <input class="w-[100%] bg-blue-400   hover:bg-blue-500 rounded-[7px] p-[5px] outline-none " type="text" name="grade" placeholder="A,B....">
          </div>
          <div class="w-[100%] mt-[10px] flex justify-center text-amber-50"> 
            <button class=" w-[120px] h-[40px]  bg-green-600 rounded-[10px]" type="submit" name="btn">Register</button>
          </div>
      </form>
      <?php
      if(isset($_POST['btn'])){
        $id= $_POST['id'];
        $name=$_POST['name'];
        $gender=$_POST['gender'];
        $grade=$_POST['grade'];
        
        class Information{
           protected $id;
           protected $name;
           protected $gender;
           public function __construct($id,$name,$gender){
            $this->id=$id;
            $this->name=$name;
            $this->gender=$gender;
           }
           public function show(){
            echo '<h1 >'.$this->id. '</h1>';
            echo '<h1>'.$this->name. '</h1>';
            echo '<h1>'.$this->gender. '</h1>';
           }
        }
        class Mine extends Information{
          protected $grade;
          public function __construct($id,$name,$gender,$grade){
          parent::__construct($id,$name,$gender);
           $this->grade=$grade;
          }
          public function show(){
            parent::show();
             echo '<h1>'.$this->grade. '</h1>';

          }
          
        }
        $myinfor = new Mine($id,$name,$gender,$grade);
        $myinfor ->show();


      }
      ?>
    </div>
</body>
</html>
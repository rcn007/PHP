
<!-- Contructor -->
<?php
class animal{
    private $id;
    private $name;

    public function __construct(){
        $this->id=3;
        $this->name="bunny";
    }
    public function show(){
        echo $this->id . '<br>';
        echo $this->name . '<br>';
    }
}
$animal=new animal();
$animal->show();
?>


<?php
     class Persion{
        protected $id;
        protected $name;

        public function __construct($id,$name){
           $this->id=$id;
           $this->name=$name;
        }
        public function show(){
            echo $this->id . '<br>';
            echo $this->name .'<br>';
        }
     }    
     class Teacher extends Persion{
        private $gender;
        public function __construct($id, $name,$gender)
        {
            parent::__construct($id,$name);
            $this->gender=$gender;
        }
        public function show()
        {
           parent:: show();
           echo $this->gender;
        }
     }     
    $teacher = new Teacher(001,'RCN' ,'female');
    $teacher->show();

?>


<?php
abstract class Animal{
    protected $name;
    protected $gender;
    public function __construct($name,$gender)
    {
        $this->name=$name;
        $this->gender=$gender;
    }
    abstract public function show();

}
class Dog extends Animal{
    public function show()
    {
        echo $this->name;
        echo $this->gender;
    }
}
$dog =new Dog('ah jkea siem','spp');
$dog->show();
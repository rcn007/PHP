<!-- OOP -->

<?php
class persion{
    private $id;
    private $name;
    private $gender;
    public function data($id,$name,$gender){
        $this->id=$id;
        $this->name=$name;
        $this->gender=$gender;
    }
    public function show(){
        echo $this->id .'<br>';
        echo $this->name .'<br>';
        echo $this->gender .'<br>';
    }
    public function getid(){
        return $this->id;
    }

}
$persion=new persion();
$persion->data('001','RCN','female');
$persion->show();
echo $persion -> getid(); 

?> 
















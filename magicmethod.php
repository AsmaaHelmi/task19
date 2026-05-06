<?php
class Product{
    public string $name;
    public int $price;
    public Category $category;

  public function __set(string $property, string |int $value){
    if($property=="name"){
      if(strlen($value)<0){
        echo"enter name";
      }else{
        return $this->name=$value;
      }
    }
     if($property=="price"){
      if($value<0){
        echo "not valid price";
      }else{
        return $this->price=$value;
      }
    }}
  public function __get($property){
     if($property=="name"){
    return $this->property;


  }
     if($property=="price"){
    return $this->property;


  }
  else{return "not valid property";}
  }
  public function __call($name,$property){
    echo "That method ".$name." is not defined!";
  }
    public static function __callstatic($name,$property){
    echo "That static method ".$name." is not defined!";
  }
  
  public function __tostring(){
    return "This is a string";
  }
  
  
  
public function __clone()
    {
        $this->category = clone $this->category;
    }
}

class Category{
    public string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }
}
  $ob=new Product();
  $ob->name="phone";
  $ob->price=20000;
  echo $ob->name."<br>";
  echo $ob->price."<br>";
$ob->welcome("finalPrice","discount");
echo "<br>";
Product::welcome('in static context');
echo "<br>";
echo $ob."<br>";
$cat = new Category("elc");
$ob->category = $cat;


$pro2 = clone $ob;
$pro2->category->name = "hamada";


var_dump($ob);
var_dump($pro2);


    ?>
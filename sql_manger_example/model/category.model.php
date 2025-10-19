<?php
 class category{
    public $category_id;
    public $category_name;
    


    public function __construct($category_id,$category_name) {
        $this->category_id = $category_id;
        $this->category_name=$category_name;
      
    }
    public function setCategory_id($category_id){
        $this->category_id=$category_id;
    }
    public function getCategory_id(){
        return  $this->category_id;
    }
    public function setCategory_name($category_name){
        $this->category_name=$category_name;
    }
    public function getCategory_name(){
        return  $this->category_name;
    }
   

 }

?>
<?php
 class Product{
    public $product_id;
    public $product_name;
    public $category_name;
    public $price;


    public function __construct($product_id,$product_name,$category_name,$price) {
        $this->product_id = $product_id;
        $this->product_name=$product_name;
        $this->category_name=$category_name;
        $this->price=$price;
    }
    public function setProduct_id($product_id){
        $this->product_id=$product_id;
    }
    public function getProduct_id(){
        return  $this->product_id;
    }
    public function setProduct_name($product_name){
        $this->product_name=$product_name;
    }
    public function getProduct_name(){
        return  $this->product_name;
    }
    public function setCategory_name($category_name){
        $this->category_name=$category_name;
    }
    public function getCategory_name(){
        return  $this->category_name;
    }
    public function setPrice($price){
        $this->price=$price;
    }
    public function getPrice(){
        return  $this->price;
    }

 }

?>
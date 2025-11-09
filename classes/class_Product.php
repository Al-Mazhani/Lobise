<?php
 class cls_product {
    private $product_id;
    private $product_name;
    private $description;
    private $price;
    private $old_price;
    private $image;
    private $category;
    private $stock;
    private $size;
    private $created_at;
    private $udpated_at;
    // Function Const
    function __construct($DataProduct = []) {
    
        $this->product_id = $DataProduct['product_id'] ?? null;
        $this->product_name = $DataProduct['product_name'] ?? '';
        $this->description = $DataProduct['description'] ?? '';
        $this->price = $DataProduct['price'] ?? 0;
        $this->old_price = $DataProduct['old_price'] ?? 0;
        $this->image = $DataProduct['image'] ?? '';
        $this->category = $DataProduct['category'] ?? '';
        $this->size = $DataProduct['size'] ?? '';
        $this->stock = $DataProduct['stock'] ?? 0;
        $this->created_at = $DataProduct['created_at'] ?? '';
        $this->udpated_at = $DataProduct['udpated_at'] ?? '';
    }
    // Getters
    public function GetProduct_Id(){return $this->product_id;}
    public function GetProduct_name(){ return $this->product_name;}
    public function GetProduct_price(){return $this->price;}
    public function GetProduct_old_price(){return $this->old_price;}
    public function GetProduct_stock(){return $this->stock;}
    public function GetProduct_category(){return $this->category;}
    public function GetProduct_description(){return $this->description;}
    public function GetProduct_image(){return $this->image;}
    public function GetProduct_size(){return $this->size;}
    public function GetProduct_created_at(){return $this->created_at;}
    public function GetProduct_updated_at(){return $this->udpated_at;}

    // Setters
    public function SetName($Newname){
         if(!empty($Newname)){
        $this->product_name = $Newname;
    }
    }
    public function SetCategory($NewCategory){
         if(!empty($NewCategory)){
            if($NewCategory == 'L' || $NewCategory == 'X' || $NewCategory == 'XL' ){
                $this->category = $NewCategory;
            }
            else{
                return false;
            }
        } else {
            return "No Value";
        }
    }
    public function SetSize($newSize){
         if(!empty($newSize)){
        $this->size  = $newSize;
    }
    }
    public function SetDescription($NewDescription) {
        $this->description = $NewDescription;
    }
    public function SetPrice($price){
        if($price >= 0 ){
            $this->price = $price;
        }
    }
    public function SetStock($stock) {
        if($stock >= 0) {
            $this->stock = $stock;
        }
    }

    public function isInStock(){
    return $this->stock > 0;
    }
 }

?>
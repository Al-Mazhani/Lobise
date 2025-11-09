<?php 
  require 'conntectDB.php';
  require 'classes/class_Product.php';
  $conn = contentDB();
 class cls_ProductModel {
    private $conn ;
    function __construct($conn) {
     $this->conn = $conn;
    }
   //  Get All Products
    function GetAllProducts(){
     $QueryGetAllProducts = "SELECT * FROM products";
     $result = mysqli_query($this->conn ,$QueryGetAllProducts);
     $Products = [];
     while($row = mysqli_fetch_assoc($result)){
      $Products[] = new cls_product ($row);   
     }
     return $Products;
    }
   //  Get Product By ID
   function GetProductById($id){
      $stmt = mysqli_prepare($this->conn,"SELECT * FROM products WHERE product_id = ?");
      mysqli_stmt_bind_param($stmt,"i",$id);
      mysqli_stmt_execute($stmt);
      $result = mysqli_stmt_get_result($stmt);
      return new cls_product (mysqli_fetch_assoc($result));
   }
   
 }
$Product = new cls_ProductModel($conn);
$AllProducts = $Product->GetAllProducts();
$idProduct = isset($_GET['id']) ? intval($_GET['id']) : 0;

$GetProductById = $Product->GetProductById($idProduct);

?>
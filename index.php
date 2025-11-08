<?php 
  require 'conntectDB.php';
  $conn = contentDB();
 class cls_Product {
    private $conn ;
    function __construct($conn) {
     $this->conn = $conn;
    }
    function GetAllProducts(){
     $QueryGetAllProducts = "SELECT * FROM products";
     $result = mysqli_query($this->conn ,$QueryGetAllProducts);
     $Products = [];
     while($row = mysqli_fetch_assoc($result)){
      $Products[] = $row;   
     }
     return $Products;
    }
 }
?>
<?php include("header.php")?>

<div class="content-index">

</div>
    <div class="containr" >
        <h2 class="Title-fast-buys">المنتجات الأكثر مبيعاً</h2>
        <div class="content">
            
            <div class="product-box">
                <a href="product.php">
                    <img src="images/imageOne.jpg" alt="Product Name" title="See The Product">
                    <h3>اسم المنتج</h3>
                    <p class="description">وصف قصير للمنتج هنا.</p>
                    <p class="price">$25.00</p>
                    
                </a>
                <i onclick="addToHeart(this)" title="Like" class="bi bi-heart likeMe"></i>
                <i  onclick="addToCart(this)"title="Add To cart" class="bi bi-cart-plus addToCart"></i>
            </div>
        </div>
    <!-- </div> -->
    
    <h2 class="Title-fast-buys">  الخصومات</h2>
    <div class="content" id="product">

            <article class="product-box">
                   <a href="product.php">
                       <img src="images/imageOne.jpg" alt="Product Name" title="See The Product">
                       <h3>اسم المنتج</h3>
                       <p class="description">وصف قصير للمنتج هنا.</p>
                       <p class="price">$25.00 <span class="discount">خصم 20% </span> </p>

                   </a>
                <div class="product-actions">
                   <button onclick="addToHeart(this)" title="أعجبني" aria-label="إضافة للمفضلة">
                     <i class="bi bi-heart likeMe"></i>
                   </button>
                   <button onclick="addToCart(this)" title="أضف إلى السلة" aria-label="إضافة إلى السلة">
                     <i class="bi bi-cart-plus addToCart"></i>
                   </button>
                </div>
            </article>
      

 
        </div>
    </div>
    <script src="js/main.js"></script>
 <?php include("footer.php")?>
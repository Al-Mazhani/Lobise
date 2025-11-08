 <?php 
require 'index.php';
$Product = new cls_Product($conn);
$AllProducts = $Product->GetAllProducts();

?>
<?php include("header.php")?>

 
    <div class="containr" >
        <h2 class="Title-fast-buys">المنتجات  </h2>

         <div class="classification">
            <div class="collocationClassifincation">

                <div class="click-classification-Category" >
                    <h3 >تصنيف للمنتجات</h3>
                    <span onclick="ShowCategory()"><i class="bi bi-chevron-down"></i></span>

                </div>
                <ul   class="category">
                    <li data-value="man"  onclick="selectCategory(this)">رجالي</li>
                    <li data-value="kids" onclick="selectCategory(this)">اطفال</li>
                    <li data-value="women"onclick="selectCategory(this)">نساء</li>
                </ul>
            </div>
            <div class="collocationClassifincation">

                <div class="click-classification-Size" >
                    <h3 >تصنيف المقاس</h3>
                    <span onclick="ShowSize()"><i class="bi bi-chevron-down"></i></span>

                </div>
                <ul   class="categorySize">
                    <li data-value="S"  onclick="selectCategory(this)">S</li>
                    <li data-value="M" onclick="selectCategory(this)">M</li>
                    <li data-value="L"onclick="selectCategory(this)">L</li>
                    <li data-value="XL"onclick="selectCategory(this)">XL</li>
                </ul>
            </div>
         </div>
        <div class="content" id="product">
    <?php
    for($i = 0 ; $i < count($AllProducts); $i++){
    echo '    
        <div class="product-box">
        <a href="product.php?'.$AllProducts[$i]["product_id"].'">
        <img src="images/imageOne.jpg" alt="Product Name" title="See The Product">
        <h3>اسم المنتج</h3>
        <p class="description">وصف قصير للمنتج هنا.</p>
        <p class="price">$25.00</p>
        
        </a>
        <i onclick="addToHeart(this)" title="Like" class="bi bi-heart likeMe"></i>
        <i  onclick="addToCart(this)"title="Add To cart" class="bi bi-cart-plus addToCart"></i>
        </div>
        ';
    }  
    ?>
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
    </div>
    <script src="js/main.js"></script>
 <?php include("footer.php")?>
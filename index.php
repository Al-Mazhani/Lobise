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

                       <div class="product-box">
                   <a href="product.php">
                       <img src="images/imageOne.jpg" alt="Product Name" title="See The Product">
                       <h3>اسم المنتج</h3>
                       <p class="description">وصف قصير للمنتج هنا.</p>
                       <p class="price"><del>$25.00</del> <span class="discount">$20.00</span> </p>

                   </a>
                   <i onclick="addToHeart(this)" title="Like" class="bi bi-heart likeMe"></i>
                    <i  onclick="addToCart(this)"title="Add To cart" class="bi bi-cart-plus addToCart"></i>
            </div>
      

 
        </div>
    </div>
    <script src="js/main.js"></script>
 <?php include("footer.php")?>
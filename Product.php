 <?php 
require 'classes/ProductMangment.php';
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
for($i = 0; $i < count($AllProducts); $i++){
    echo '<div class="product-box">
        <a href="product-ditiles.php?id='.$AllProducts[$i]["product_id"].'">
            <img src="'.$AllProducts[$i]["image"].'" alt="'.$AllProducts[$i]["product_name"].'" title="See The Product">
            <h3>'.$AllProducts[$i]["product_name"].'</h3>
            <p class="description">'.$AllProducts[$i]["description"].'</p>
        </a>
        <div class="product-actions">
            <p class="price">
                $'.$AllProducts[$i]["price"].'
                '.($AllProducts[$i]["old_price"] ? '<span class="discount">'.$AllProducts[$i]["old_price"].'%</span>' : '').'
            </p>
            <button onclick="addToHeart('.$AllProducts[$i]["product_id"].')" title="أعجبني" aria-label="إضافة للمفضلة">
                <i class="bi bi-heart likeMe"></i>
            </button>
            <button onclick="addToCart('.$AllProducts[$i]["product_id"].')" title="أضف إلى السلة" aria-label="إضافة إلى السلة">
                <i class="bi bi-cart-plus addToCart"></i>
            </button>
        </div>
    </div>';
}
 ?>

        </div>
    </div>
    <script src="js/main.js"></script>
 <?php include("footer.php")?>
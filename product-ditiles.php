
<?php
require 'classes/ProductMangment.php';

$AllProducts = $Product->GetAllProducts();
?>

<?php include("header.php")?>
    <main>
        <div class="containr">
        
            <section class="product-info">
                <div class="description-product">
                    <h1><?=$GetProductById["product_name"]?></h1>
                    <p> الوصف :<?=$GetProductById["description"]?></p>
                    <p>السعر: <?=$GetProductById["price"]?>  ريال</p>
                    <?php
                    if($GetProductById["category"] == "Man") {
                        echo '<p> افئة: رجالي </p>';
                         
                        }else if($GetProductById["category"] == "Woman") {
                        echo' <p> افئة: نسائي </p>';
                    }
                    else {
                       echo ' <p> افئة: اطفال </p>';

                    }?> 
                    <p> المقاس  : <?=$GetProductById["size"]?></p>

                    <div class="chose-size">
                        <form action="" method="post">
                            <input type="number" name="" value="1" min="1" max="<?=$GetProductById["stock"]?>" id="">
                            <input type="submit" value="شراء" name="submit">
                        </form>
                    </div>
                </div>
                <div class="image-product">
                   <img src="<?= $GetProductById["image"]?>" alt="<?=$GetProductById["product_name"]?>">
                </div>
            </section>
        </div>
    </main>
<?php include("footer.php")?>
    

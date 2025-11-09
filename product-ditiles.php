
<?php
require 'classes/ProductManagement.php';

$AllProducts = $Product->GetAllProducts();
?>

<?php include("header.php")?>
    <main>
        <div class="containr">
        
            <section class="product-info">
                <div class="description-product">
                    <h1><?=$GetProductById->GetProduct_name()?></h1>
                    <p> الوصف :<?=$GetProductById->GetProduct_description()?></p>
                    <p>السعر: <?=$GetProductById->GetProduct_price()?>  ريال</p>
                    <?php
                    if($GetProductById->GetProduct_category() == "Man") {
                        echo '<p> افئة: رجالي </p>';
                         
                        }else if($GetProductById->GetProduct_category() == "Woman") {
                        echo' <p> افئة: نسائي </p>';
                    }
                    else {
                       echo ' <p> افئة: اطفال </p>';

                    }?> 
                    <p> المقاس  : <?=$GetProductById->GetProduct_size()?></p>

                    <div class="chose-size">
                        <form action="" method="post">
                            <input type="number" name="" value="1" min="1" max="<?=$GetProductById->GetProduct_stock()?>" id="">
                            <input type="submit" value="شراء" name="submit">
                        </form>
                    </div>
                </div>
                <div class="image-product">
                   <img src="<?= $GetProductById->GetProduct_image()?>" alt="<?=$GetProductById->GetProduct_name()?>">
                </div>
            </section>
        </div>
    </main>
<?php include("footer.php")?>
    

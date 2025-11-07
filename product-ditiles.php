


<?php include("header.php")?>
    <main>
        <div class="containr">
            <section class="product-info">
                <div class="description-product">
                    <h1>قميص قطن كلاسيكي</h1>
                    <p> الوصف :قميص قطن خفيف مخصص للاستخدام اليومي. يتميز بقماش مريح يسمح بمرور الهواء. يناسب الأجواء الدافئة والمناسبات البسيطة.</p>
                    <p>السعر: 20 ريال</p>
                    <p> افئة: رجالي </p>
                    <div class="chose-size">
                        <form action="" method="post">
                            <label for="Size"> المقاسات</label>
                            <select name="size" id="size" >
                                <option value="S">S</option>
                                <option value="M">M</option>
                                <option value="L">L</option>
                                <option value="XL">XL</option>
                            </select>
                            <label for="color">اللون</label>
                            <select name="color" id="color" label="اللون">
                                <option value="red">red</option>
                                <option value="black">black</option>
                                <option value="green">green</option>
                            </select>
                            <input type="submit" value="شراء" name="submit">
                        </form>
                    </div>
                </div>
                <div class="image-product">
                   <img src="images/imageOne.jpg" alt="">
                </div>
            </section>
        </div>
    </main>
<?php include("footer.php")?>
    

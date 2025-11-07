

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="images/BlackAndGreyFashionLogo.png" type="image/x-icon">
    <link rel="stylesheet" href="css/style.css">
    <title>Lobise Store</title>
</head>
<body dir="rtl">
     
    <header>
        <div class="containr">

            <nav>
                <ul>
                    <li><a href="index.php">الصفحة الرئسية</a></li>
                    
                </ul>
            </nav>

            <div class="logo">
                <img src="images/BlackAndGreyFashionLogo-removebg-preview (1).png" alt="">
            </div>
            
            
            </header>

    <main>
            <section class="containr">
                <h1 class="title-signup">انشاء حساب</h1>
                <div class="sign-up">
                    <form action="" method="post">
                       <label for="fullname">الاسم الكامل </label>
                       <input type="text" name="fullname" id="fullname" required placeholder="إدخل اسمك الكامل" tabindex="1">
                       <label for="email">البريد الالكتروني</label>
                       <input type="email" name="email" id="email" placeholder="your@gmail.com" required>
                       <label for="password">كلمة المرور</label>
                       <input type="password" name="password" id="password" required placeholder=" إدخل كلمة المرور">
                       <label for="ConfigPassword"> تحقق من كلمة المرور  </label>
                       <input type="password" name="ConfigPassword" id="ConfigPassword" required placeholder="   تحقق من كلمة المرور">
                       <label for="addrees">العنوان</label>
                       <input type="text" name="addrees" id="addrees" placeholder="إدخل عنوانك" required>
                       <label for="phone">الهاتف</label>
                       <input type="number" name="phone" id="phone" required placeholder="إدخل رقم هاتفك">
                       <input type="submit" value="انشاء حساب" name="submit">
                    </form> 
                </div>
            </section>
    </main>  

<?php include("footer.php")?>

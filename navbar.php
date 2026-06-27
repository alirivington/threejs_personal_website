<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles.css">
   
</head>
<body>
<nav class="navbar">
        <div class="navbar-center">
        <a href="index.php">
            <div class="navbar-left">
               <img src="images/logo2.png" style="border-radius:50%;" alt="Logo" class="logo">
                <span class="name">Muhammet Ali Demir</span>
            </div></a>
            <div class="navbar-right">
                
                <ul class="menu">
                    <li><a href="works.php">Works</a></li>
                    <li><a href="wallpaper.php">Wallpapers</a></li>
                    <li><a href="suggest.php">Suggest</a></li>
                    
                  
                </ul>
                
            </div>
            
        </div>
        
</nav>
<nav class="navbar-phone">
    <div class="navbar-center">
        <a href="index.php">
            <div class="navbar-left">
                <img src="images/logo2.png" style="border-radius:50%;" alt="Logo" class="logo">
                <span class="name">Muhammet Ali Demir</span>
            </div>
        </a>

        <!-- Menu toggle button -->
        <button id="menu-toggle" class="navbar-toggler">
            <i class="fa-solid fa-bars"></i>
        </button>
        
        <!-- Dropdown menu (hidden by default) -->
        <div class="navbar-phone-right" id="phone-menu">
            <ul class="phone-menu">
                <li><a href="works.php">Works</a></li>
                <li><a href="wallpaper.php">Wallpapers</a></li>
                <li><a href="suggest.php">Suggest</a></li>
            </ul>
        </div>
    </div>
</nav>

<script>
document.getElementById('menu-toggle').addEventListener('click', function() {
    var menu = document.getElementById('phone-menu');
    if (menu.classList.contains('show')) {
        menu.classList.remove('show');
    } else {
        menu.classList.add('show');
    }
});

</script>

</body>
</html>
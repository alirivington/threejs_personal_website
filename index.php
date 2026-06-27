<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katagiri - Homepage</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .model-container {
            width: 400px;  /* Container width */
            height: 400px; /* Container height */
            margin: 0 auto;
            background: #201f23; /* Dark background color */
            overflow: hidden; /* Hide any overflow */
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

<?php
include('navbar.php');
?>


<?php
include('script.php');
?>

    <div class="container">
    <div class="aa">Hello, I'm an indie developer based in Turkey!</div>
        <div class="me">
            <div class="my-name">
                <h2 style="margin-bottom:5px;">Muhammet Ali Demir</h2>

                <p>Full Stack Developer / Designer</p>
            </div>

            <div class="my-photo">
                <img src="images/file.jpg" alt="bla">
            </div>
        </div> 

        <br>
        

        <div class="work">
            <h3 class="title">Work</h3>
            <p>Muhammet Ali Demir is a software developer and <span class="work-color">full-stack developer</span> in Istanbul. He has a great passion for creating his own projects. He is competent at every stage, from planning products to designing and solving real-life problems with code. When he is offline, he enjoys spending time doing amateur Japanese translation. Currently, he produces content to promote his products and aims to exceed 1,000 subscribers on his YouTube channel called "<span  ><a href="https://www.youtube.com/@katagirii_" class="work-color">Katagiri</a></span>".</p>

            <center><div class="cv-box"><a href="works.php">My portfolio > </a></div></center>
        </div>
        <br><br><br>

        <div class="bio">
            <h3 class="title">Bio</h3>
            
           <table >
            <tr > 
                <td class="span">2005</td><td>Born in Kartal Istanbul, Türkiye.</td>
            </tr>
            <tr> 
                <td class="span">2022-2023</td><td>I worked as an intern at Pendik Municipality.</td>
            </tr>
            <tr> 
                <td class="span" >2024</td><td>I completed my University internship as a web designer at VDSofware Company in Kurtköy Technopark.</td>
            </tr>
            </table> 
           
        </div>
        <br><br>

        <div class="love">
            <h3 class="title"> I ♥</h3>
            <p>Music, Coding, Playing video games, Manga, Table Tennis, Photography</p>
        </div>

        <br><br>

        <div class="web">
            <h3 class="title">On the web</h3>
            <div class="me">
                <div class="one">
                    <ul class="test">
                    <a target="_blank" href="https://www.instagram.com/ali.rivington/">
                        <li style="list-style: none; display: flex; align-items: center;">
                            <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" aria-hidden="true" focusable="false" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="vertical-align: middle;">
                                <path d="M349.33 69.33a93.62 93.62 0 0193.34 93.34v186.66a93.62 93.62 0 01-93.34 93.34H162.67a93.62 93.62 0 01-93.34-93.34V162.67a93.62 93.62 0 0193.34-93.34h186.66m0-37.33H162.67C90.8 32 32 90.8 32 162.67v186.66C32 421.2 90.8 480 162.67 480h186.66C421.2 480 480 421.2 480 349.33V162.67C480 90.8 421.2 32 349.33 32z"></path>
                                <path d="M377.33 162.67a28 28 0 1128-28 27.94 27.94 0 01-28 28zM256 181.33A74.67 74.67 0 11181.33 256 74.75 74.75 0 01256 181.33m0-37.33a112 112 0 10112 112 112 112 0 00-112-112z"></path>
                            </svg>
                            &nbsp;@ali.rivington
                        </li>
                    </a>

                    <a target="blank" href="https://www.youtube.com/@altesse222">
                        <li style="list-style: none; display: flex; align-items: center;">
                            <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true" focusable="false" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="vertical-align: middle;">
                                <path d="M22.54 6.42a2.78 2.78 0 00-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 00-1.95 1.96A29.74 29.74 0 001 12a29.74 29.74 0 00.46 5.58 2.78 2.78 0 001.95 1.96C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 001.95-1.96A29.74 29.74 0 0023 12a29.74 29.74 0 00-.46-5.58zM9.75 15.02v-6.04L15.5 12l-5.75 3.02z"></path>
                            </svg>
                            &nbsp;@altesse222
                        </li>
                    </a>

                    </ul>
                </div>
            </div>
        </div>
        <br><br>
        <div class="news">
            <h3 class="title">Newsletter</h3>
            <p>Join me on a behind-the-scenes coding journey. Weekly updates on projects, tutorials, and videos</p>
        </div>
        <br><br>
        <div align="center" class="css-17cqjj4">© <!-- -->2024<!-- --> Muhammet Ali Demir. All Rights Reserved.</div>
        <br>
    </div>
</body>
</html>

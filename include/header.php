<header>
    <div class="logo" id="navbar"><a href="index.php"><img src="dist/img/logo.svg" alt="" title=""></a></div>
    <div class="menuBtn"></div>
</header>
<menu>
    <div class="content">
        <div class="closeRow">
            <div class="close">
                Close <div class="icon"><i class="bi bi-x-circle-fill"></i></div>
            </div>
        </div>
        <div class="list">
            <a href="about.php" class="aboutActive">
                <div class="chArt">關於葫蘆墩</div>
                <div class="enArt">ABOUT</div>
                <i class="bi bi-arrow-right-circle-fill"></i>
            </a>
            <a href="case.php" class="caseActive">
                <div class="chArt">建案列表</div>
                <div class="enArt">ACHIEVEMENTS</div>
                <i class="bi bi-arrow-right-circle-fill"></i>
            </a>
            <a href="news.php" class="newsActive">
                <div class="chArt">最新消息</div>
                <div class="enArt">NEWS</div>
                <i class="bi bi-arrow-right-circle-fill"></i>
            </a>
            <a href="progress.php" class="progressActive">
                <div class="chArt">工程進度</div>
                <div class="enArt">PROGRESS</div>
                <i class="bi bi-arrow-right-circle-fill"></i>
            </a>
            <a href="contact.php" class="contactActive">
                <div class="chArt">聯絡我們</div>
                <div class="enArt">CONTACT</div>
                <i class="bi bi-arrow-right-circle-fill"></i>
            </a>
        </div>
    </div>
</menu>
<div class="community">
    <div><a href="" title=""><i class="icon-fb"></i></a></div>
    <div><a href="" title=""><i class="icon-message"></i></a></div>
    <div><a href="" title=""><i class="icon-instagram"></i></a></div>
    <div><a href="" title=""><i class="icon-line"></i></a></div>
    <div><a href="" title=""><i class="icon-youtube"></i></a></div>
    <div><a href="" title=""><i class="icon-twitter"></i></a></div>
    <div><a href="" title=""><i class="icon-weixin"></i></a></div>
    <div><a href="" title=""><i class="icon-tiktok"></i></a></div>
</div>
<script>  
    $(document).ready(function () {
        const currentUrl = window.location.pathname;
        const fileName = currentUrl.substring(currentUrl.lastIndexOf('/') + 1);
        if(fileName == "about.php"){
            $(".bannerChArt").html("關於我們")
            $(".bannerEnArt").html("about us")
            $(".aboutActive").addClass("active");
        }else if(fileName == "case.php" || fileName == "case-item.php"){
            $(".bannerChArt").html("建案列表")
            $(".bannerEnArt").html("ACHIEVEMENTS")
            $(".caseActive").addClass("active")
        }else if(fileName == "news.php" || fileName == "news-item.php"){
            $(".bannerChArt").html("最新消息")
            $(".bannerEnArt").html("news")
            $(".newsActive").addClass("active")
        }else if(fileName == "progress.php" || fileName == "progress-item.php"){
            $(".bannerChArt").html("工程進度")
            $(".bannerEnArt").html("PROGRESS")
            $(".progressActive").addClass("active")
        }else if(fileName == "contact.php"){
            $(".contactActive").addClass("active")
            $(".bannerChArt").html("聯絡我們")
            $(".bannerEnArt").html("contact us")
        }else if(fileName == "execution.php" || fileName == "execution-item.php"){
            $(".executionActive").addClass("active")
        }    
    });
</script>
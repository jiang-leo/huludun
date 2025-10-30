<?php include "include/head.php";?>
<?php
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    // 設定對應關係
    $titles = [
        1 => '全部建案',
        2 => '獻上熱銷',
        3 => '欲推建案',
        4 => '經典實績',
    ];
    $title = isset($titles[$id]) ? $titles[$id] : '未指定公司名稱';
?>
<body>
    <?php include "include/header.php";?>      
    <div class="banner">
        <img src="dist/img/homeBannerPc.jpg" alt="" title="" class="pc">
        <img src="dist/img/homeBannerXl.jpg" alt="" title="" class="xl">
        <img src="dist/img/homeBannerXs.jpg" alt="" title="" class="xs">
         <div class="art">
            <div class="bannerChArt"></div>
            <div class="bannerEnArt"></div>
        </div>
    </div> 
    <div class="main">
        <div class="container">
            <div class="mobileHide"><span>全部建案</span> <i class="bi bi-caret-down-fill"></i></div>
            <nav>
                <?php foreach ($titles as $key => $name): ?>
                    <a href="case.php?id=<?php echo $key; ?>"
                        <?php if ($id === $key) echo 'class="active"'; ?>>
                        <?php echo htmlspecialchars($name); ?>
                    </a>
                <?php endforeach; ?>
            </nav>
            <div class="caseContent">
                <div class="row">
                    <?php for($i=0;$i<3;$i++){?>
                    <a href="case-item.php" class="col">
                        <figure class="zoomImg"><img src="dist/img/causeCol1.png" alt="" title=""></figure>
                        <article>
                            <div class="date">
                                <span>2025.08.04</span>
                                <span>獻上熱銷</span>
                            </div>
                            <div class="title">熱銷建案1</div>
                            <p>欲推建案欲推建案欲推建案欲推建案欲推建案欲推建案欲推建案欲推建案欲推建案欲推建案欲推建案欲推</p>
                        </article>
                    </a>
                    <a href="case-item.php" class="col">
                        <figure  class="zoomImg"><img src="dist/img/causeCol2.png" alt="" title=""></figure>
                        <article>
                            <div class="date">
                                <span>2025.08.04</span>
                                <span>獻上熱銷</span>
                            </div>
                            <div class="title">熱銷建案2</div>
                            <p>欲推建案欲推建案欲推建案欲推建案欲推建案欲推建案欲推建案欲推建案欲推建案欲推建案欲推建案欲推</p>
                        </article>
                    </a>
                    <a href="case-item.php" class="col">
                        <figure  class="zoomImg"><img src="dist/img/causeCol3.png" alt="" title=""></figure>
                        <article>
                            <div class="date">
                                <span>2025.08.04</span>
                                <span>獻上熱銷</span>
                            </div>
                            <div class="title">熱銷建案2</div>
                            <p>欲推建案欲推建案欲推建案欲推建案欲推建案欲推建案欲推建案欲推建案欲推建案欲推建案欲推建案欲推</p>
                        </article>
                    </a>
                    <?php };?>
                </div>
            </div>
            <div class="pageRow">
                <a href=""><i class="bi bi-arrow-left"></i></a>
                <span>1</span>
                <a href="" title="第2頁">2</a>
                <a href="" title="第3頁">3</a>
                <a href="" title="第4頁">4</a>
                <a href="" title="第5頁">5</a>
                <a href=""><i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    <?php include "include/copyright.php";?>    
</body>
</html>

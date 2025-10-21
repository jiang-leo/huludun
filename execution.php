<?php include "include/head.php";?>
<body>
    <?php include "include/header.php";?>      
    <div class="banner">
        <img src="dist/img/homeBannerPc.jpg" alt="" title="" class="pc">
        <img src="dist/img/homeBannerXl.jpg" alt="" title="" class="xl">
        <img src="dist/img/homeBannerXs.jpg" alt="" title="" class="xs">
    </div> 
    <div class="main">
        <div class="container">           
            <div class="caseContent">
                <div class="row">
                    <?php for($i=0;$i<3;$i++){?>
                    <a href="execution-item.php" class="col">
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
                    <a href="execution-item.php" class="col">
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
                    <a href="execution-item.php" class="col">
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
                <a href=""><img src="dist/img/pagePrev.svg" alt="" title=""></a>
                <span>1</span>
                <a href="" title="第2頁">2</a>
                <a href="" title="第3頁">3</a>
                <a href="" title="第4頁">4</a>
                <a href="" title="第5頁">5</a>
                <a href=""><img src="dist/img/pageNext.svg" alt="" title=""></a>
            </div>
        </div>
    </div>
    <?php include "include/copyright.php";?>    
</body>
</html>

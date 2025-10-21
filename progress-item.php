<?php include "include/head.php";?>
<link rel="stylesheet" href="dist/fancybox/jquery.fancybox.min.css">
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
            <div class="progress-item">
                <div class="title">瑞晟開發建設<p>工程進度</p></div>
                <div class="row">
                    <?php for($i=0;$i<3;$i++){?>
                    <div class="col">
                        <figure class="zoomImg"><a data-fancybox="group1" href="dist/img/causeCol3.png" data-album="群組1(封面)" title="群組1(封面)"><img  src="dist/img/causeCol3.png" alt="群組1(封面)"></a></figure>
                        <p>2025年5月</p>
                        <div class="hide">
                            <div><a data-fancybox="group1" href="dist/img/causeCol1.png" data-album="群組1-1" title="群組1-1"><img  src="dist/img/causeCol1.png" alt="群組1-1"></a></div>
                            <div><a data-fancybox="group1" href="dist/img/causeCol2.png" data-album="群組1-2" title="群組1-2"><img  src="dist/img/causeCol2.png" alt="群組1-2"></a></div>
                            <div><a data-fancybox="group1" href="dist/img/causeCol3.png" data-album="群組1-3" title="群組1-3"><img  src="dist/img/causeCol3.png" alt="群組1-3"></a></div>
                        </div>
                    </div>
                    <div class="col">
                        <figure class="zoomImg"><a data-fancybox="group2" href="dist/img/causeCol1.png" data-album="群組2(封面)" title="群組2(封面)"><img  src="dist/img/causeCol1.png" alt="群組2(封面)"></a></figure>
                        <p>2025年6月</p>
                        <div class="hide">
                            <div><a data-fancybox="group2" href="dist/img/causeCol4.png" data-album="群組2-1" title="群組2-1"><img  src="dist/img/causeCol4.png" alt="群組2-1"></a></div>
                            <div><a data-fancybox="group2" href="dist/img/causeCol3.png" data-album="群組2-2" title="群組2-2"><img  src="dist/img/causeCol3.png" alt="群組2-2"></a></div>
                            <div><a data-fancybox="group2" href="dist/img/causeCol2.png" data-album="群組2-3" title="群組2-3"><img  src="dist/img/causeCol2.png" alt="群組2-3"></a></div>
                            <div><a data-fancybox="group2" href="dist/img/causeCol1.png" data-album="群組2-4" title="群組2-4"><img  src="dist/img/causeCol1.png" alt="群組2-4"></a></div>
                        </div>
                    </div>
                    <div class="col">
                        <figure class="zoomImg"><a data-fancybox="group3" href="dist/img/causeCol4.png" data-album="群組3(封面)" title="群組3(封面)"><img  src="dist/img/causeCol4.png" alt="群組3(封面)"></a></figure>
                        <p>2025年7月</p>
                        <div class="hide">
                            <div><a data-fancybox="group3" href="dist/img/causeCol1.png" data-album="群組3-1" title="群組3-1"><img  src="dist/img/causeCol1.png" alt="群組3-1"></a></div>
                            <div><a data-fancybox="group3" href="dist/img/causeCol2.png" data-album="群組3-2" title="群組3-2"><img  src="dist/img/causeCol2.png" alt="群組3-2"></a></div>
                        </div>
                    </div>
                    <?php };?>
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
    </div>
    <?php include "include/copyright.php";?>
    <script src="dist/fancybox/jquery.fancybox.min.js"></script>   
    <script>
        $(document).ready(function () {
            $('[data-fancybox]').fancybox({
                buttons: [
                    'thumbs',
                    'close',
                ],
                thumbs: {
                    autoStart: true,
                    axis: 'x' 
                },
                afterLoad: function(instance, current) {
                    let head = current?.opts?.album + (current?.opts?.title != undefined ? ' - ' + current?.opts?.title : '')
                    current.$content.append('<div class="fancybox-title">' + head + '</div>');
                }
            });
        });
    </script>
</body>
</html>

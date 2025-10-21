<?php include "include/head.php";?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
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
            <div class="itemInfo">
                <div class="info">
                    <div class="figure"><img src="dist/img/causeCol1.png" alt="" title=""></div>
                    <div class="art">
                        <div class="title">
                            <span><b>瑞晟</b>建案
                            <strong>新竹市 竹北西區</strong>
                            <a href=""><i class="bi bi-link-45deg"></i></a>
                        </div>
                        <div class="add"><i class="bi bi-geo-alt-fill"></i>403台中市西區五街1號</div>
                        <div class="tel"><i class="bi bi-telephone-fill"></i>(04)11223344</div>
                        <p>
                            中科、透天、電梯別墅<br>
                            6米1面寬真的很寬<br>
                            停3台車沒問題<br>
                            正中部科學園區、日僑學校<br>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="showImg">
        <div class="container">
            <div class="row">
                <div class="col">
                    <a data-fancybox="gallery" href="dist/img/causeCol1.png" data-album="獻上熱銷=1" title="獻上熱銷1"><img class="p-experiencesAlbumPic" src="dist/img/causeCol1.png" alt="獻上熱銷1"></a>
                </div>
                <div class="col">
                    <a data-fancybox="gallery" href="dist/img/causeCol2.png" data-album="獻上熱銷=2" title="獻上熱銷2"><img class="p-experiencesAlbumPic" src="dist/img/causeCol2.png" alt="獻上熱銷2"></a>
                </div>
                <div class="col">
                    <a data-fancybox="gallery" href="dist/img/causeCol3.png" data-album="獻上熱銷=3" title="獻上熱銷3"><img class="p-experiencesAlbumPic" src="dist/img/causeCol3.png" alt="獻上熱銷3"></a>
                </div>
                <div class="col">
                    <a data-fancybox="gallery" href="dist/img/causeCol4.png" data-album="獻上熱銷=4" title="獻上熱銷4"><img class="p-experiencesAlbumPic" src="dist/img/causeCol4.png" alt="獻上熱銷4"></a>
                </div>
                <div class="col">
                    <a data-fancybox="gallery" href="dist/img/causeCol1.png" data-album="獻上熱銷=1" title="獻上熱銷1"><img class="p-experiencesAlbumPic" src="dist/img/causeCol1.png" alt="獻上熱銷1"></a>
                </div>
                <div class="col">
                    <a data-fancybox="gallery" href="dist/img/causeCol2.png" data-album="獻上熱銷=2" title="獻上熱銷2"><img class="p-experiencesAlbumPic" src="dist/img/causeCol2.png" alt="獻上熱銷2"></a>
                </div>
            </div>          
            <div class="homeMore">
                <a href="case.php">回上一頁 <div class="icon"><img src="dist/img/arrowRight.svg" alt="" title=""></div></a>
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

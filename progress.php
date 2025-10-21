<?php include "include/head.php";?>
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
           <div class="progress">
                <div class="row">
                    <div class="col">
                        <article>
                            <p>親愛的住戶您好：</p>
                            <p>請選擇建案並輸入密碼，即可登入瀏覽工程進度，</p>
                            <p><span>非該社區住戶無法瀏覽相關內容。</span></p>
                            <p>＊為必填欄位</p>
                        </article>
                    </div>
                    <div class="col">
                        <section>
                            <div class="inputRow">
                                <span>建案名稱*</span>
                                <select name="" id="">
                                    <option value="" style="display:none">請選擇建案</option>
                                    <option value="">瑞晟開發建設</option>
                                    <option value="">瑞晟不動產</option>
                                </select>
                            </div>
                            <div class="inputRow">
                                <span>密　碼*</span>
                                <input type="password">
                            </div>
                            <div class="inputRow">
                                <span>驗證碼*</span>
                                <input type="text">
                                <a href="javascript:;"><canvas class="show-captcha code_img" id="canvas" width="100" height="30"></canvas></a>
                            </div>                        
                            <div class="checkRow">
                                <p>若您同意我們收集以上您所填寫的內容，並進一步聯絡您，請打勾以下我同意欄位。</p>
                                <label for="check"><input type="checkbox" id="check" name="check">我同意收集我所填寫的資料並與我聯繫。</label>
                                <div class="sendRow"><a href="progress-item.php"><span>送出</span></a></div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include "include/copyright.php";?>    
    <script src="dist/js/code.js"></script>
</body>
</html>

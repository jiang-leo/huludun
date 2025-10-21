<?php include "include/head.php";?>
<?php
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    // 設定對應關係
    $titles = [
        1 => '瑞晟開發建設',
        2 => '瑞晟不動產',
        3 => '瑞晟廣告',
        4 => '以賽亞投資'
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
            <div class="bannerEnArt">about</div>
        </div>
    </div>   
    <div class="main" id="about">
        <div class="container">
            <!-- <nav>
                <?php foreach ($titles as $key => $name): ?>
                    <a href="about.php?id=<?php echo $key; ?>"
                        <?php if ($id === $key) echo 'class="active"'; ?>>
                        <?php echo htmlspecialchars($name); ?>
                    </a>
                <?php endforeach; ?>
            </nav> -->
            <div class="aboutContent">
                <div class="date">2025.07.24</div>
                <div class="title"><?php echo htmlspecialchars($title); ?></div>
                <div class="contentBuilder">編輯器內容</div>
            </div>
        </div>
    </div>
    <?php include "include/copyright.php";?>    
</body>
</html>

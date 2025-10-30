$(document).ready(function () {  
    $(".openMenu").click(function(e){
        e.stopPropagation();
        let $currentOl = $(this).find("ol");
        if ($currentOl.is(":visible")) {
            $currentOl.fadeOut();
        } else {
            $(".openMenu").find("ol").fadeOut();
            $currentOl.fadeIn();
        }
    });
    $(".openMenu ol").click(function(e){
        e.stopPropagation();
    });
    $(document).click(function(){
        $(".openMenu").find("ol").fadeOut();
    });
    
    $(".menuBtn").click(function(){
        $(this).hide();
        $("menu").fadeIn();
    });
    $(".close").click(function(){
        $(".menuBtn").show();
        $("menu").fadeOut();
    });
    $(".goTop").click(function(){
        $("html,body").animate({scrollTop:0},900);
        return false;
    }); 

    let lastScrollTop = 0;
    const navbar = document.getElementById('navbar');  
    window.addEventListener('scroll', () => {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;  
        if (scrollTop > lastScrollTop) {
            navbar.classList.add('hide');
        }else if(scrollTop == 0){
            navbar.classList.remove('navbarStyle');
        }else {
            navbar.classList.remove('hide');
            navbar.classList.add('navbarStyle');
        }  
        lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
    });

    // let lastScrollTop = 0;
    // const navbar = document.querySelector('.goTop');  
    // window.addEventListener('scroll', () => {
    // const scrollTop = window.pageYOffset || document.documentElement.scrollTop;  
    // if (scrollTop > lastScrollTop) {
    //         navbar.classList.add('hide');
    //   } else {
    //         navbar.classList.remove('hide');
    // }  
    // lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
    // });

    $(".mobileHide").click(function(){
        $(this).hide();
        $("nav").show();
    });
    const isCasePage = window.location.pathname.includes("case.php");
    const keyName = isCasePage ? "selectedCaseName" : "selectedNewsName";
    $("nav a").on("click", function() {
        const text = $(this).text();
        localStorage.setItem(keyName, text);
    });
    const savedText = localStorage.getItem(keyName);
    if (savedText) {
        $(".mobileHide span").text(savedText);
    } else {
        $(".mobileHide span").text(isCasePage ? "全部建案" : "全部新聞");
    }
});
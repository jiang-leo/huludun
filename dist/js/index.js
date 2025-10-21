$(document).ready(function () {    
   $(".causeCol").hover(function(){
        $(".causeCol").removeClass("causeColActive")
        $(this).addClass("causeColActive")
    },function(){

    });
    $('.developmentNav').slick({
        slidesToShow: 6,
        slidesToScroll: 1,
        asNavFor: '.developmentFor',     
        focusOnSelect: true,           
    });
    $('.developmentFor').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
        fade: true,
        asNavFor: '.developmentNav',
        arrows: true,
        prevArrow: '<button class="arrow prev"><img class="before" src="dist/img/prev.png" alt="" title="上一頁"><img  class="after" src="dist/img/prev.png" alt="" title="上一頁"></button>',
        nextArrow: '<button class="arrow next"><img class="before" src="dist/img/next.png" alt="" title="下一頁"><img  class="after" src="dist/img/next.png" alt="" title="下一頁"></button>',
        appendArrows: $('.arrow-wrap'),
    });    
    if($(window).width() < 1025){
        $(".causeCol").removeClass("causeColActive")
    }
});
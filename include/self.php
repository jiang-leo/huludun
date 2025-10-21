<?php
     $file_path = $_SERVER['PHP_SELF'];
     $file_name = basename($file_path,".php");  
     switch($file_name){
        case 'about':     
            $page_index = 1;
        break;  
        case 'news':   
        case 'news-item':    
            $page_index = 2;
        break;
        case 'qa':     
            $page_index = 3;
        break;
        case 'product':  
        case 'product-item':   
            $page_index = 4;
        break;
        case 'album':   
            $page_index = 5;
        break;
        case 'video':   
            $page_index = 6;
        break;
        case 'download':   
            $page_index = 7;
        break;
        case 'blog':   
            $page_index = 8;
        break;
        case 'contact':   
            $page_index = 9;
        break;
        case 'serve':   
            $page_index = 10;
        break;
        
        default:
            $page_index = 0 ;
        break;
     }
?>


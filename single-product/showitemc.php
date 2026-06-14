<?php

if(isset($slugterm1)){
    $name = wc_attribute_label('pa_'.$slugterm1);

    echo '<div class="wpchon">';
    echo "<span class='title-chon'>Chọn <span class='uppercase'>$name</span></span>";
    $arr = [];
    $y = 0;
    foreach ( $arrva as $item ) {
        if(!in_array($item[0]['mau'], $arr)){
            $thumb = $item[0]['hinh']!='' ? '<img src="'.$item[0]['hinh'].'" />' : '<span>'.$item[0]['tenmau'].'</span>';
            $arr[] = $item[0]['mau'];
            if(0==$y) $active = 'active'; else $active = '';
            echo '<span class="pamau itemc choosecolor '.$active.'" attr-input="attribute_pa_'.$slugterm1.'" attr-slug="'.$item[0]['mau'].'">'.$thumb.'</span>';
            $y++;
        }
    }
    echo '</div>';
}

$i=0;
$firstsize = '';

$size = wp_get_post_terms( $product->id, 'pa_'.$slugterm2);
// if(is_admin()){
//     print_r($size);
// }
// print_r($size);
// $size = wc_get_product_terms( $product->id, 'pa_'.$slugterm2,array( 'orderby' => 'term_order' ,'order' => 'ASC'));

if($slugterm2){
    $name = wc_attribute_label('pa_'.$slugterm2);
    
    echo '<div class="wpchon mb-10px">';
    echo '<span class="title-chon">CHỌN <span class="uppercase">'.$name.'</span> ';
    echo '</span>';
    $arr = [];
    $y = 0;
    $counts = count($size) - 1;
    
    if($arrva[0]['size'] != ''){
        $arr = [];
        $y = 0;
        foreach ( $arrva as $item ) {
            if(!in_array($item['size'], $arr)){
                $arr[] = $item['size'];
                if(0==$y){
                    $active = 'active';
                    $firstsize = $item['size'];
                }else $active = '';
                echo '<span class="pasize itemc mb-10px '.$active.'" attr-input="attribute_pa_'.$slugterm2.'" attr-slug="'.$item['size'].'"><span>'.$item['tensize'].'</span></span>';
                $y++;
            }
        }
    }else{
        // $counts = count($size) - 1;
        foreach ($size as $i => $item ) {
            if($i==0){
                $active = 'active';
                $firstsize = $item->slug;
            }else $active = '';
            echo '<span class="pasize itemc mb-10px '.$active.'" attr-input="attribute_pa_'.$slugterm2.'" attr-id="'.$item->term_id.'"  attr-slug="'.$item->slug.'"><span>'.$item->name.'</span></span>';
        }
    }
    echo '</div>';
}

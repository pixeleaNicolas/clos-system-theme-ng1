<?php
/*
Plugin Name: Custom menu builder
 * Created by PhpStorm.
 * User: pixelea
 * Date: 11/04/2017
 * Time: 16:02
 */
class WP_Node {
  public $post;
  public $successors;
  function __construct($wp_post) {
    $this->post=$wp_post;
    $this->successors=array();
  }

}

function build_tree_menu($name){
  $list=array();
  $re=array();
  foreach (wp_get_nav_menu_items($name) as $line){
    $actual=new WP_Node($line);
    $list[$line->db_id]=$actual;
    if($line->menu_item_parent==0){
      $re[$line->db_id]=$actual;
    }
    else{
     print_r($list);
      array_push($list[$line->menu_item_parent]->successors,$actual);
    }
  }
  return $re;
}

function generate_exemple($name){
  echo '<ul class="menu_builed level_0">';
  foreach (build_tree_menu($name) as $item){
    explore_example($item,1);
  }
  echo '</ul>';

}
function explore_example(WP_Node $item,$level){
  echo '<li class="id_post_'.$item->post->db_id.'">'.$item->post->title;
  if(count($item->successors)>0){
    echo '<ul class="menu_builded level_'.$level.'">';
    foreach ($item->successors as $successor)
      explore_example($successor,$level+1);
    echo '</ul>';
  }
  echo '</li>';

}
/* ------------------------------------------
   NICOLAS WP PAGE MENU
------------------------------------------ */


function wp_page_menu_no_ul($args)
  {
      $menu = wp_page_menu($args);
      echo preg_replace(array(
          '#^<ul[^>]*>#',
          '#</ul>$#'
      ), '', $menu);

  }

?>
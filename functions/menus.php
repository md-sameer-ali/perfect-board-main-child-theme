<?php

function register_my_menus() {
    register_nav_menus(
      array(
        'header' => 'Header Menu',
        'first_nav' => 'First Menu',
        'second_nav'  => 'Second Menu',
        'third_nav'   => 'Third Menu',
        'fourth_nav'  => 'Fourth Menu',
        'fifth_nav'   => 'Fifth Menu',
        'sixth_nav'   => 'Sixth Menu',
        'seventh_nav' => 'Seventh Menu',
      )
    );
  }

add_action( 'init', 'register_my_menus' );

function header_nav(){
    wp_nav_menu(array(
        'theme_location' => 'header',
        'container' => 'ul',
        'menu_class' => 'nav-ul',
    ));
}
function first_nav(){
    wp_nav_menu(array(
        'theme_location' => 'first_nav',
        'container'      => 'ul',
    ));
}

function footer_nav(){
    wp_nav_menu(array(
        'theme_location' => 'footer',
        'container' => 'ul',
    ));
}
function second_nav(){
    wp_nav_menu(array(
        'theme_location' => 'second_nav',
        'container' => 'ul',
    ));
}

function third_nav(){
    wp_nav_menu(array(
        'theme_location' => 'third_nav',
        'container' => 'ul',
    ));
}

function fourth_nav(){
    wp_nav_menu(array(
        'theme_location' => 'fourth_nav',
        'container' => 'ul',
    ));
}

function fifth_nav(){
    wp_nav_menu(array(
        'theme_location' => 'fifth_nav',
        'container' => 'ul',
    ));
}

function sixth_nav(){
    wp_nav_menu(array(
        'theme_location' => 'sixth_nav',
        'container' => 'ul',
    ));
}

function seventh_nav(){
    wp_nav_menu(array(
        'theme_location' => 'seventh_nav',
        'container' => 'ul',
    ));
}





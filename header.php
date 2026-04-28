<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0"/>
<title>
	<?php bloginfo('name'); // show the blog name, from settings ?> | 
	<?php is_front_page() ? bloginfo('description') : wp_title(''); // if we're on the home page, show the description, from the site's settings - otherwise, show the title of the post or page ?>
</title>
<link rel="profile" href="http://gmpg.org/xfn/11" />
<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>" />

<?php wp_head(); 

?>
</head>

<body <?php body_class(); ?>>
	    <!-- ================= HEADER AREA ============== -->
<?php 
	$directory = get_stylesheet_directory_uri();
?>
    <header class="header_wrapper">
        <div class="container2">
            <div class="header_area">
                <div class="main_logo_area">
                    <a href="index.html">
                        <img src="<?php echo $directory; ?>/img/logo.svg" alt="Logo">
                    </a>
                </div>
                <div class="profile_and_name_area">
                    <button class="profile_area">
                        <img src="<?php echo $directory; ?>/img/profile.png" alt="profile">
                        <span>John Doe</span>
                    </button>
                </div>
            </div>
        </div>
    </header>
    
<?php



add_post_type_support('page' , 'excerpt');






function all_css_js(){

	// loading css

	wp_enqueue_style('fontawesome' , 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css' );
	wp_enqueue_style('bootstrap.min.css' , 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css' );
    wp_enqueue_style('sm-swiper-css' , 'https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css' );
    wp_enqueue_style('select2-css-global' , 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css' );
    wp_enqueue_style('desktop-css', get_stylesheet_directory_uri().'/css/style.css' , [] , '1.0.1' ,'all' );

	// loading js
	wp_enqueue_script('bootstrap.min', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js' , ['jquery-core'] , false, true);
	wp_enqueue_script('select2-js-global', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', ['jquery'], false, true);
	wp_enqueue_script('matchheight-js', 'https://cdnjs.cloudflare.com/ajax/libs/jquery.matchHeight/0.7.2/jquery.matchHeight-min.js', ['jquery'], false, true);
	wp_enqueue_script('swiper.min', 'https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js' , ['jquery-core'] , false, true);
    // Highcharts core
	wp_enqueue_script('highcharts-js', 'https://cdn.jsdelivr.net/npm/highcharts/highcharts.src.js', ['jquery'], null, true);
	wp_enqueue_script('highcharts-accessibility-js', 'https://code.highcharts.com/modules/accessibility.js', ['jquery'], null, true);

	// Modules
	wp_enqueue_script('highcharts-more-js', 'https://cdn.jsdelivr.net/npm/highcharts/highcharts-more.js', ['highcharts-js'], null, true);
	wp_enqueue_script('highcharts-gauge-js', 'https://cdn.jsdelivr.net/npm/highcharts/modules/solid-gauge.js', ['highcharts-more-js'], null, true);
	// ✅ NEW JS
	wp_enqueue_script('spider-chart-js', get_stylesheet_directory_uri().'/js/spider-chart.js', ['highcharts-gauge-js'], null, true);
    wp_enqueue_script('score-js', get_stylesheet_directory_uri().'/js/score.js', ['highcharts-gauge-js'], null, true);
	wp_enqueue_script('multiform-js', get_stylesheet_directory_uri().'/js/script.js', ['highcharts-gauge-js'], null, true);
    // In functions.php — add inside your all_css_js() function
	wp_enqueue_script('result-js', get_stylesheet_directory_uri().'/js/result.js', ['highcharts-gauge-js'], null, true);

	// Add this right after the enqueue
	if (is_page('result') && isset($_GET['id'])) {
		$id   = intval($_GET['id']);
		$conn = new mysqli("127.0.0.1", "graylinexindia-pb", "jQfA1p4vKXTMyOJA1dBg", "graylinexindia-pb");
		$row  = $conn->query("SELECT * FROM board_profiles WHERE id = $id")->fetch_object();
		$conn->close();

		if ($row) {
			wp_localize_script('result-js', 'boardData', [
				'finalScore' => (int)$row->final_score,
				'spiderData' => [
					(int)$row->leadership_score,
					(int)$row->governance_score,
					(int)$row->network_score,
					(int)$row->industry_score,
					(int)$row->financial_score,
					(int)$row->strategy_score
				]
			]);
		}
	}

}



add_action('wp_enqueue_scripts' , 'all_css_js', 99999);






function remove_all_twentytwentyone_styles() {

    wp_dequeue_style('twenty-twenty-one-style');
    wp_deregister_style('twenty-twenty-one-style');

    wp_dequeue_style('twenty-twenty-one-print-style');
    wp_deregister_style('twenty-twenty-one-print-style');

}
add_action('wp_enqueue_scripts', 'remove_all_twentytwentyone_styles', 20);

add_filter('show_admin_bar', '__return_false');
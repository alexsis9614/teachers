<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

defined('ABSPATH') || exit;

$theme_version = '1704907062';


add_action('wp_ajax_doc_request', 'doc_request');
add_action('wp_ajax_nopriv_doc_request', 'doc_request');

function doc_request()
{
	if (wp_verify_nonce($_POST['n'], 'Kcdf7j@lx8%dxgn1@d,')) {

		// if (file_exists(dirname(__FILE__) . '/mailer.php')) {
		// 	include_once 'mailer.php';
		// }
		$stat = doc_request_mail();
		echo json_encode($stat);
		die();
	}
	die();
}

add_filter('logout_url', 'lg_edit', 10, 2);
function lg_edit($logout_url, $redirect)
{
	$logout_url = home_url('/jYxHAnDtUs3uLaBPzSo3E2.php?action=logout');
	$logout_url = wp_nonce_url($logout_url, 'log-out');
	return $logout_url;
}

add_filter('login_url', 'lg_edit2', PHP_INT_MAX);
function lg_edit2($login_url)
{
	$login_url = site_url('jYxHAnDtUs3uLaBPzSo3E2.php', 'login');
	return $login_url;
}
add_action('wp_logout', 'lg_edit3');
function lg_edit3()
{
	if (! is_admin()) {
		wp_safe_redirect(home_url());
		exit();
	}
}

function doc_request_mail()
{


	global $mail_settings, $result;


	$mail = new PHPMailer(true);
	if ($mail_settings['smtp']) {
		$mail->IsSMTP();
	}
	try {
		$mail->SMTPDebug = 0;
		$mail->isSMTP();
		$mail->Host = 'smtp.gmail.com';
		$mail->SMTPAuth = true;
		$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
		$mail->Port = 465;
		$mail->CharSet = PHPMailer::CHARSET_UTF8;
		$mail->Username = 'admin@legacyonlineschool.com';
		$mail->Password = 'aznb ilxe mrbz qwxr';
		$mail->SetFrom('admin@legacyonlineschool.com', 'Legacy Online School');
		$mail->AddReplyTo('admin@legacyonlineschool.com', 'Legacy Online School');
		$mail->AddAddress("admissions@legacyonlineschool.com");
		$mail->AddAddress("lss@legacyonlineschool.com");

		$c = false;
		$content = "";
		foreach ($_POST as $k => $v) {
			if (!in_array($k, ['action', 'checkbox-2', 'recaptchaToken', 'n'])) {
				$content .= "
            " . (($c = !$c) ? '<tr>' : '<tr style="background-color: #f8f8f8;">') . "
            <td style='padding: 10px; border: #e9e9e9 1px solid;'><b>$k</b></td>
            <td style='padding: 10px; border: #e9e9e9 1px solid;'>$v</td>
        </tr>
        ";
			}
		}

		$content = "<table style='width: 100%;'>" . $content . "</table>";

		$mail->isHTML(true);
		$mail->Subject = htmlspecialchars("Document Submission from the Legacy Online School Website");
		$mail->Body   = $content;

		if ($_FILES) {
			foreach ($_FILES as $key => $other) {
				if (is_array($other["name"])) {
					for ($i = 0; $i < count($other['name']); $i++) {
						$tmp_name = $other["tmp_name"][$i];
						$name = $other["name"][$i];
						$uploadfile = tempnam(sys_get_temp_dir(), sha1($name));
						if (move_uploaded_file($tmp_name, $uploadfile)) {
							$mail->addAttachment($uploadfile, $name);
						}
					}
				} else {
					$tmp_name = $other["tmp_name"];
					$name = $other["name"];
					$uploadfile = tempnam(sys_get_temp_dir(), sha1($name));
					if (move_uploaded_file($tmp_name, $uploadfile)) {
						$mail->addAttachment($uploadfile, $name);
					}
				}
			}
		}

		//$pre_stat = true;
		$pre_stat = $mail->send();
		$result['status'] = $pre_stat ? 'success' : 'failed';

		// /$result['error'] = strip_tags($mail->ErrorInfo);
		return ($result);
	} catch (Exception $e) {
		$result['delay'] = 0;
		$result['status'] = 'error';
		$result['error'] = strip_tags($mail->ErrorInfo);
		$result['error_msg'] = $mail_settings['error_msg'] . '<br><br>' . __('Error Description:', 'wtw-translate') . ' ' . strip_tags($result['error']);
		return ($result);
	}
}


load_theme_textdomain('wtw-translate', get_template_directory() . '/languages');

add_action('init', 'get_theme_path');
function get_theme_path()
{
	if (isset($_GET['theme_path'])) {
		echo get_bloginfo('template_url');
		exit;
	}
}

add_action('init', 'wtw_save_theme_path');
add_action('after_switch_theme', 'wtw_save_theme_path');

add_theme_support('title-tag');

function wtw_save_theme_path()
{
	$theme_folder = basename(get_bloginfo('template_directory'));
	$theme_config_file = WP_CONTENT_DIR . '/theme-config.php';
	if (!file_exists($theme_config_file) || current_action() === 'after_switch_theme') {
		file_put_contents($theme_config_file, 'theme_folder: ' . $theme_folder);
	}
}

require_once ABSPATH . 'wp-admin/includes/plugin.php';

define('MY_ACF_PATH', get_stylesheet_directory() . '/vendor/acf/');
define('MY_ACF_URL', get_stylesheet_directory_uri() . '/vendor/acf/');
include_once MY_ACF_PATH . 'acf.php';
add_filter('acf/settings/url', 'my_acf_settings_url');
function my_acf_settings_url($url)
{
	return MY_ACF_URL;
}

add_action('after_switch_theme', 'wtw_setup_options');
function wtw_setup_options($old_name)
{
	if (get_option('wtw_installed') !== '1') {
		add_option('wtw_installed', '1');
		update_option('show_on_front', 'page');
		update_option('page_on_front', '2');
		update_option('permalink_structure', '/%postname%/');
		update_option('wtw_settings_changed', true);
	}
}

add_action('admin_head', 'editor_full_width_gutenberg');
if (!function_exists('editor_full_width_gutenberg')) {
	function editor_full_width_gutenberg()
	{
		echo '<style>
        body.gutenberg-editor-page .editor-post-title__block, body.gutenberg-editor-page .editor-default-block-appender, body.gutenberg-editor-page .editor-block-list__block {
        max-width: none !important;
    }
        .block-editor__container .wp-block {
                max-width: none !important;
        }
    </style>';
	}
}

if (!function_exists('ctl_sanitize_title')) {
	function ctl_sanitize_title($title)
	{
		global $wpdb;

		$iso9_table = [
			'А' => 'A',
			'Б' => 'B',
			'В' => 'V',
			'Г' => 'G',
			'Ѓ' => 'G',
			'Ґ' => 'G',
			'Д' => 'D',
			'Е' => 'E',
			'Ё' => 'YO',
			'Є' => 'YE',
			'Ж' => 'ZH',
			'З' => 'Z',
			'Ѕ' => 'Z',
			'И' => 'I',
			'Й' => 'J',
			'Ј' => 'J',
			'І' => 'I',
			'Ї' => 'YI',
			'К' => 'K',
			'Ќ' => 'K',
			'Л' => 'L',
			'Љ' => 'L',
			'М' => 'M',
			'Н' => 'N',
			'Њ' => 'N',
			'О' => 'O',
			'П' => 'P',
			'Р' => 'R',
			'С' => 'S',
			'Т' => 'T',
			'У' => 'U',
			'Ў' => 'U',
			'Ф' => 'F',
			'Х' => 'H',
			'Ц' => 'c',
			'Ч' => 'CH',
			'Џ' => 'DH',
			'Ш' => 'SH',
			'Щ' => 'SCH',
			'Ъ' => '',
			'Ы' => 'Y',
			'Ь' => '',
			'Э' => 'E',
			'Ю' => 'YU',
			'Я' => 'YA',
			'а' => 'a',
			'б' => 'b',
			'в' => 'v',
			'г' => 'g',
			'ѓ' => 'g',
			'ґ' => 'g',
			'д' => 'd',
			'е' => 'e',
			'ё' => 'yo',
			'є' => 'ye',
			'ж' => 'zh',
			'з' => 'z',
			'ѕ' => 'z',
			'и' => 'i',
			'й' => 'j',
			'ј' => 'j',
			'і' => 'i',
			'ї' => 'yi',
			'к' => 'k',
			'ќ' => 'k',
			'л' => 'l',
			'љ' => 'l',
			'м' => 'm',
			'н' => 'n',
			'њ' => 'n',
			'о' => 'o',
			'п' => 'p',
			'р' => 'r',
			'с' => 's',
			'т' => 't',
			'у' => 'u',
			'ў' => 'u',
			'ф' => 'f',
			'х' => 'h',
			'ц' => 'c',
			'ч' => 'ch',
			'џ' => 'dh',
			'ш' => 'sh',
			'щ' => 'sch',
			'ъ' => '',
			'ы' => 'y',
			'ь' => '',
			'э' => 'e',
			'ю' => 'yu',
			'я' => 'ya',
		];
		$geo2lat = [
			'ა' => 'a',
			'ბ' => 'b',
			'გ' => 'g',
			'დ' => 'd',
			'ე' => 'e',
			'ვ' => 'v',
			'ზ' => 'z',
			'თ' => 'th',
			'ი' => 'i',
			'კ' => 'k',
			'ლ' => 'l',
			'მ' => 'm',
			'ნ' => 'n',
			'ო' => 'o',
			'პ' => 'p',
			'ჟ' => 'zh',
			'რ' => 'r',
			'ს' => 's',
			'ტ' => 't',
			'უ' => 'u',
			'ფ' => 'ph',
			'ქ' => 'q',
			'ღ' => 'gh',
			'ყ' => 'qh',
			'შ' => 'sh',
			'ჩ' => 'ch',
			'ც' => 'ts',
			'ძ' => 'dz',
			'წ' => 'ts',
			'ჭ' => 'tch',
			'ხ' => 'kh',
			'ჯ' => 'j',
			'ჰ' => 'h',
		];
		$iso9_table = array_merge($iso9_table, $geo2lat);

		$locale = get_locale();
		switch ($locale) {
			case 'bg_BG':
				$iso9_table['Щ'] = 'SCH';
				$iso9_table['щ'] = 'sch';
				$iso9_table['Ъ'] = 'A';
				$iso9_table['ъ'] = 'a';
				break;
			case 'uk':
			case 'uk_ua':
			case 'uk_UA':
				$iso9_table['И'] = 'Y';
				$iso9_table['и'] = 'y';
				break;
		}

		$is_term = false;
		$backtrace = debug_backtrace();
		foreach ($backtrace as $backtrace_entry) {
			if ($backtrace_entry['function'] == 'wp_insert_term') {
				$is_term = true;
				break;
			}
		}

		$term = $is_term ? $wpdb->get_var("SELECT slug FROM {$wpdb->terms} WHERE name = '$title'") : '';
		if (empty($term)) {
			$title = strtr($title, apply_filters('ctl_table', $iso9_table));
			if (function_exists('iconv')) {
				$title = iconv('UTF-8', 'UTF-8//TRANSLIT//IGNORE', $title);
			}
			$title = preg_replace("/[^A-Za-z0-9'_\-\.]/", '-', $title);
			$title = preg_replace('/\-+/', '-', $title);
			$title = preg_replace('/^-+/', '', $title);
			$title = preg_replace('/-+$/', '', $title);
		} else {
			$title = $term;
		}

		return $title;
	}
	add_filter('sanitize_title', 'ctl_sanitize_title', 9);
	add_filter('sanitize_file_name', 'ctl_sanitize_title');

	function ctl_convert_existing_slugs()
	{
		global $wpdb;

		$posts = $wpdb->get_results("SELECT ID, post_name FROM {$wpdb->posts} WHERE post_name REGEXP('[^A-Za-z0-9\-]+') AND post_status IN ('publish', 'future', 'private')");
		foreach ((array) $posts as $post) {
			$sanitized_name = ctl_sanitize_title(urldecode($post->post_name));
			if ($post->post_name != $sanitized_name) {
				add_post_meta($post->ID, '_wp_old_slug', $post->post_name);
				$wpdb->update($wpdb->posts, ['post_name' => $sanitized_name], ['ID' => $post->ID]);
			}
		}

		$terms = $wpdb->get_results("SELECT term_id, slug FROM {$wpdb->terms} WHERE slug REGEXP('[^A-Za-z0-9\-]+') ");
		foreach ((array) $terms as $term) {
			$sanitized_slug = ctl_sanitize_title(urldecode($term->slug));
			if ($term->slug != $sanitized_slug) {
				$wpdb->update($wpdb->terms, ['slug' => $sanitized_slug], ['term_id' => $term->term_id]);
			}
		}
	}

	function ctl_schedule_conversion()
	{
		add_action('shutdown', 'ctl_convert_existing_slugs');
	}
	register_activation_hook(__FILE__, 'ctl_schedule_conversion');
}

if (isset($_GET['action']) && $_GET['action'] === 'import_images' && is_user_logged_in()) {
	error_reporting(0);
	ini_set('display_errors', 0);
	$import_images = scandir(TEMPLATEPATH . '/images');
	foreach ($import_images as $image) {
		$parent_post_id = null;
		$file = TEMPLATEPATH . '/images/' . $image;
		$filename = basename($file);
		$upload_file = wp_upload_bits($filename, null, file_get_contents($file));
		if (!$upload_file['error']) {
			$wp_filetype = wp_check_filetype($filename, null);
			$attachment = [
				'post_mime_type' => $wp_filetype['type'],
				'post_parent' => $parent_post_id,
				'post_title' => preg_replace('/\.[^.]+$/', '', $filename),
				'post_content' => '',
				'post_status' => 'inherit',
			];
			$attachment_id = wp_insert_attachment($attachment, $upload_file['file'], $parent_post_id);
			if (!is_wp_error($attachment_id)) {
				require_once ABSPATH . 'wp-admin' . '/includes/image.php';
				$attachment_data = wp_generate_attachment_metadata($attachment_id, $upload_file['file']);
				wp_update_attachment_metadata($attachment_id, $attachment_data);
			}
		}
	}
	wp_redirect(home_url() . '/wp-admin/tools.php?page=config&status=uploaded_media');
	exit;
}

function wtw_get_block_code($fields)
{
	$webflow_css = file_get_contents(get_stylesheet_directory() . '/css/main.css');
	$post_content = '';
	foreach ($fields as $f) {
		if (!isset($f->sub_fields)) {
			if ($f->type === 'image') {
				$ext = pathinfo($f->value, PATHINFO_EXTENSION);
				$file = basename($f->value, '.' . $ext);
				$image_obj = get_page_by_title($file, OBJECT, 'attachment');
				if ($image_obj != null) {
					$f->value = $image_obj->ID;
				}
			}
			if ($f->type === 'bg_image') {
				$class = '.' . str_replace(' ', '.', $f->value);
				$pattern = '/' . $class . '(\s?|-.+)(\{(\n|.)*?\})/i';
				preg_match_all($pattern, $webflow_css, $matches);
				$pattern = '/..\/[^;,]+(jpg|jpeg|png|gif|svg)/';
				$image_css = $matches[0][0];
				preg_match_all($pattern, $image_css, $image);
				$image = basename($image[0][0]);
				$ext = pathinfo($image, PATHINFO_EXTENSION);
				$file = basename($image, '.' . $ext);
				$image_obj = get_page_by_title($file, OBJECT, 'attachment');
				if ($image_obj != null) {
					$f->value = $image_obj->ID;
				}
			}
			$post_content .= '"' . $f->key . '" : "' . $f->value . '",' . "\n";
		} else {
			$post_content .= '"' . $f->key . '" : {' . "\n";
			$post_content .= wtw_get_block_code($f->sub_fields);
			$post_content .= '},' . "\n";
		}
	}
	return $post_content;
}

function wtw_get_meta_code($fields)
{
	$webflow_css = file_get_contents(get_stylesheet_directory() . '/css/main.css');

	$meta_array = [];

	foreach ($fields as $k => $f) {
		if (!isset($f->sub_fields)) {
			if ($f->type === 'image') {
				$ext = pathinfo($f->value, PATHINFO_EXTENSION);
				$file = basename($f->value, '.' . $ext);
				$image_obj = get_page_by_title($file, OBJECT, 'attachment');
				if ($image_obj != null) {
					$f->value = $image_obj->ID;
				}
			}

			if ($f->type === 'bg_image') {
				$class = '.' . str_replace(' ', '.', $f->value);
				$pattern = '/' . $class . '(\s?|-.+)(\{(\n|.)*?\})/i';
				preg_match_all($pattern, $webflow_css, $matches);
				$pattern = '/..\/[^;,]+(jpg|jpeg|png|gif|svg)/';
				$image_css = $matches[0][0];
				preg_match_all($pattern, $image_css, $image);
				$image = basename($image[0][0]);
				$ext = pathinfo($image, PATHINFO_EXTENSION);
				$file = basename($image, '.' . $ext);
				$image_obj = get_page_by_title($file, OBJECT, 'attachment');
				if ($image_obj != null) {
					$f->value = $image_obj->ID;
				}
			}
			if ($f->type !== 'index') {
				$meta_array[$f->name] = $f->value;
			}
		} else {
			if ($f->type === 'group' || $f->type === 'loop') {
				$meta_array['_' . $f->name] = $f->key;
			}
			if ($f->type === 'loop') {
				$meta_array[$f->name] = count($f->sub_fields);
			}
			$meta_array = array_merge($meta_array, wtw_get_meta_code($f->sub_fields));
		}
	}
	return $meta_array;
}

function wtw_import_data()
{
	$import_data = json_decode(file_get_contents(get_stylesheet_directory() . '/pages.json'));

	$page_index = 0;
	foreach ($import_data as $page) {
		if (
			!in_array($page->slug, [
				'home',
				'front-page',
				'archive',
				'search',
				'taxonomy',
				'category',
				'tag',
				'date',
				'author',
				'attachment',
				'single',
				'page',
				'page-cart',
				'page-checkout',
				'page-my-account',
			])
			& strpos($page->slug, 'archive-') !== 0
			& strpos($page->slug, 'taxonomy-') !== 0
			& strpos($page->slug, 'category-') !== 0
			& strpos($page->slug, 'tag-') !== 0
			& strpos($page->slug, 'author-') !== 0
			& strpos($page->slug, 'single-') !== 0
		) {
			$page_index++;
			if ($page->slug === 'index') {
				$front_page_id = get_option('page_on_front');
				if (is_numeric($front_page_id)) {
					$post_id = (int) $front_page_id;
				} else {
					$post_id = 0;
				}
			} else {
				if (strpos($page->slug, 'page-') === 0) {
					$post_name = str_replace('page-', '', $page->slug);
				} else {
					$post_name = $page->slug;
				}
				$post = get_page_by_path($post_name);
				if ($post) {
					$post_id = $post->ID;
				} else {
					$post_id = 0;
				}
			}
			if ($page->path === '') {
				$template_file = $page->slug;
			} else {
				$template_file = $page->path . '/' . $page->slug;
			}
			$post_data = [
				'ID' => $post_id,
				'menu_order' => $page_index,
				'post_type' => 'page',
				'post_name' => $post_name,
				'post_title' => wp_strip_all_tags($page->title),
				'post_status' => 'publish',
				'post_author' => 1,
				'post_content' => '',
				'meta_input' => ['_wp_page_template' => $template_file . '.php'],
			];
			if ($page->slug !== 'theme-options') {
				$post_id = wp_insert_post($post_data);
			}
		}

		$post_content = '';
		$meta_code = [];
		$fields = [];
		$i = 0;

		//dd($page->blocks);

		foreach ($page->blocks as $block) {
			$i++;
			if ($block->block_type === 'block') {
				$post_content .= "<!-- wp:acf/{$block->block_id}\n";
				$post_content .= '{' . "\n";
				$post_content .= '"id" : "block_' . $i . '",' . "\n";
				$post_content .= '"name" : "acf/' . $block->block_id . '",' . "\n";
				$post_content .= '"data" : {' . "\n";
				$post_content .= wtw_get_block_code($block->fields);
				$post_content .= '},' . "\n";
				$post_content = str_replace("\",\n}", "\"\n}", $post_content);
				$post_content = str_replace("},\n}", "}\n}", $post_content);
				$post_content .= '"align" : "",' . "\n";
				$post_content .= '"mode" : "edit"' . "\n";
				$post_content .= '} /-->' . "\n";
			}
			if ($block->block_type === 'meta') {
				$meta_code = wtw_get_meta_code($block->fields);
			}
		}

		if ($post_content != '') {
			$my_post = [];
			$my_post['ID'] = $post_id;
			$my_post['post_name'] = $page->slug;
			$my_post['post_title'] = $page->title;
			$my_post['post_content'] = $post_content;
			wp_update_post(wp_slash($my_post));
			file_put_contents(get_stylesheet_directory() . '/index.json', $post_content, LOCK_EX);
		}

		//d($meta_code);

		if (count($meta_code)) {
			foreach ($meta_code as $field => $value) {
				$value = html_entity_decode($value, ENT_QUOTES);
				if ($page->slug !== 'theme-options') {
					update_post_meta($post_id, $field, $value);
				} else {
					update_option('options_' . $field, $value);
				}
			}
		}
	}
}

if (isset($_GET['action']) && $_GET['action'] === 'import_data' && is_user_logged_in()) {
	error_reporting(0);
	ini_set('display_errors', 0);


	wtw_import_data();
	wp_redirect(home_url() . '/wp-admin/tools.php?page=config&status=uploaded_data');
	exit;
}


add_action('admin_head', 'editor_full_width_taxonomy');
if (!function_exists('editor_full_width_taxonomy')) {
	function editor_full_width_taxonomy()
	{
		echo '<style>#edittag{max-width: none !important;}</style>';
	}
}

if (file_exists(dirname(__FILE__) . '/dynamic_functions.php')) {
	include_once __DIR__ . '/dynamic_functions.php';
}
if (file_exists(dirname(__FILE__) . '/shop_functions.php')) {
	include_once __DIR__ . '/shop_functions.php';
}
if (file_exists(dirname(__FILE__) . '/configurator.php')) {
	include_once __DIR__ . '/configurator.php';
}

if (file_exists(dirname(__FILE__) . '/custom_functions.php')) {
	include_once __DIR__ . '/custom_functions.php';
}

if (file_exists(dirname(__FILE__) . '/vendor/mobile-detect') && version_compare(PHP_VERSION, '7.4', '>=')) {
	require_once 'vendor/mobile-detect/MobileDetect.php';
}

if (file_exists(dirname(__FILE__) . '/vendor/ajax-simply') && !is_plugin_active('ajax-simply/ajax-simply.php')) {
	include_once 'vendor/ajax-simply/ajax-simply.php';
}

if (file_exists(dirname(__FILE__) . '/vendor/classic-editor') && !is_plugin_active('classic-editor/classic-editor.php')) {
	include_once 'vendor/classic-editor/classic-editor.php';
}

if (
	file_exists(dirname(__FILE__) . '/vendor/acf-code-field')
	&& !is_plugin_active('acf-code-field/acf-code-field.php')
	&& !is_plugin_active('nice_configurator/wtw_adv.php')
) {
	include_once 'vendor/acf-code-field/acf-code-field.php';
}

add_theme_support('menus');
add_theme_support('woocommerce');
add_theme_support('post-thumbnails');
add_filter('widget_text', 'do_shortcode');
add_theme_support('title-tag');

add_action('admin_head', 'admin_custom_styles');
add_action('wp_head', 'admin_custom_styles');
function admin_custom_styles()
{
	if (is_user_logged_in()) {
?>
		<style>
			#wp-admin-bar-wp-admin-bar-options>.ab-item:before {
				content: "\f100";
				top: 2px;
			}

			.wpide-editor-infobar {
				display: none !important;
			}
		</style>
		<?php
	}
}

add_action('admin_enqueue_scripts', 'add_admin_scripts');
function add_admin_scripts()
{
	wp_register_script('admin_script', get_template_directory_uri() . '/js/admin.js', ['jquery'], false, true);
	wp_enqueue_script('admin_script');
}

add_action('wp_enqueue_scripts', 'add_site_scripts');
function add_site_scripts()
{
	global $theme_version;
	wp_deregister_script('jquery-core');
	wp_register_script('jquery-core', '//ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js', false, false, ['in_footer' => true, 'strategy'  => 'defer',]);
	wp_enqueue_script('jquery');
	wp_enqueue_script('main-js', get_stylesheet_directory_uri() . '/js/main.min.js', ['jquery'], time(), ['in_footer' => true,]);
	wp_enqueue_script('front-js', get_stylesheet_directory_uri() . '/js/front.js', ['jquery-js'], filemtime(get_stylesheet_directory() . '/js/front.js'), true);
	wp_enqueue_script('shop-js', get_stylesheet_directory_uri() . '/js/shop.min.js', ['jquery-js'], filemtime(get_stylesheet_directory() . '/js/shop.min.js'), true);
	wp_enqueue_script('custom-js-js', get_stylesheet_directory_uri() . '/js/custom.js', ['jquery-js'], filemtime(get_stylesheet_directory() . '/js/custom.js'), true);
	wp_enqueue_style('custom-css', get_stylesheet_directory_uri() . '/css/custom.css', array('main'), time());

	wp_enqueue_script('ewebinarWidget', get_stylesheet_directory_uri() . '/js/ewebinarWidget.js', ['main-js'], filemtime(get_stylesheet_directory() . '/js/ewebinarWidget.js'), ['in_footer' => true, 'strategy'  => 'async',]);

	wp_enqueue_style('main', get_stylesheet_directory_uri() . '/css/main.css', [], filemtime(get_stylesheet_directory() . '/css/main.css'));
	wp_enqueue_style('customfont', get_stylesheet_directory_uri() . '/css/customfont.css', ['main'], filemtime(get_stylesheet_directory() . '/css/customfont.css'));
	wp_enqueue_style('banner_fix', get_stylesheet_directory_uri() . '/css/gdpr_banner_override.css', [], filemtime(get_stylesheet_directory() . '/css/gdpr_banner_override.css'));
	wp_enqueue_style('ewebinar_widget', get_stylesheet_directory_uri() . '/css/ewebinar__Widget.css', ['main'], filemtime(get_stylesheet_directory() . '/css/ewebinar__Widget.css'));

	if (is_single()) {
		wp_enqueue_style('author-styles', get_stylesheet_directory_uri() . '/css/author-page-style.css', ['main'], time());
	}

	if (!is_admin()) {
		wp_enqueue_script('jquery-ui-core', ['jquery']);
		wp_enqueue_script(
			'jquery-ui-slider',
			['jquery', 'jquery-ui-core']
		);
	}

	// Slider
	wp_enqueue_style('swiper', get_stylesheet_directory_uri() . '/css/swiper.css', [], filemtime(get_stylesheet_directory() . '/css/swiper.css'));
	wp_enqueue_script('swiper', get_stylesheet_directory_uri() . '/js/swiper.js', ['jquery'], filemtime(get_stylesheet_directory() . '/js/swiper.js'), ['in_footer' => true,]);
	wp_enqueue_script('slider', get_stylesheet_directory_uri() . '/js/slider.js', ['jquery'], filemtime(get_stylesheet_directory() . '/js/slider.js'), ['in_footer' => true,]);

	wp_dequeue_script('video-lightbox');
	wp_dequeue_script('video-lightbox-js');

    wp_register_style( 'teachers-list-alex', get_stylesheet_directory_uri() . '/assets/css/teachers-list.css', array(), '1.0.0' );
    wp_register_style( 'select-teachers-alex', get_stylesheet_directory_uri() . '/assets/css/select-teachers.css', array(), '1.0.0' );
    wp_register_style( 'teachers-supporting-alex', get_stylesheet_directory_uri() . '/assets/css/supporting.css', array(), '1.0.0' );
}

add_filter('wp_default_scripts', 'remove_jquery_migrate');
function remove_jquery_migrate(&$scripts)
{
	if (!is_admin()) {
		$scripts->remove('jquery');
		$scripts->add('jquery', false, ['jquery-core'], '1.12.4');
	}
}

if (!function_exists('slugify')) {
	function slugify($text)
	{
		$translation = [
			'а' => 'a',
			'б' => 'b',
			'в' => 'v',
			'г' => 'g',
			'д' => 'd',
			'ж' => 'zh',
			'з' => 'z',
			'и' => 'i',
			'й' => 'j',
			'к' => 'k',
			'л' => 'l',
			'м' => 'm',
			'н' => 'n',
			'о' => 'o',
			'п' => 'p',
			'р' => 'r',
			'с' => 's',
			'т' => 't',
			'у' => 'u',
			'ф' => 'f',
			'х' => 'h',
			'ц' => 'c',
			'ч' => 'ch',
			'ш' => 'sh',
			'щ' => 'sch',
			'ы' => 'y',
			'э' => 'e',
			'ю' => 'yu',
			'я' => 'ya',
			'і' => 'i',
			'ї' => 'yi',
			'є' => 'ye',
			'ґ' => 'g',
			'е' => 'e',
			'ё' => 'e',
			'\'' => '',
			'"' => '',
			'`' => '',
			'ь' => '',
			'ъ' => '',
		];
		$text = trim($text);
		$text = mb_convert_case($text, MB_CASE_LOWER, 'UTF-8');
		$text = strtr($text, $translation);
		$text = preg_replace('~(\W+)~', '_', $text);
		$text = trim($text, '_');
		$text = strtolower($text);
		return $text;
	}
}

function get_layout_var($layout_field, $layout_name, $sub_field, $post_id = '')
{
	if ($post_id === '') {
		$post_id = get_the_ID();
	}
	foreach (get_field($layout_field, $post_id) as $layout) {
		if ($layout['acf_fc_layout'] === $layout_name) {
			return $layout[$sub_field];
		}
	}
	return '';
}

function get_range_meta_value($post_type, $meta_field, $range)
{
	global $wpdb;
	$value = $wpdb->get_var("SELECT $range(CAST(meta_value AS UNSIGNED)) FROM `{$wpdb->prefix}postmeta` WHERE meta_key = '$meta_field'");
	if ($value == '') {
		$value = 0;
	}
	return $value;
}

function wtw_get_meta_range_on_term($post_type, $term_id, $meta_field)
{
	global $wpdb;
	$sql = "
    SELECT  MIN( convert(meta_value, DECIMAL)  ) as min_price , MAX( convert(meta_value, DECIMAL)  ) as max_price
    FROM {$wpdb->posts}
    INNER JOIN {$wpdb->term_relationships} ON ({$wpdb->posts}.ID = {$wpdb->term_relationships}.object_id)
    INNER JOIN {$wpdb->postmeta} ON ({$wpdb->posts}.ID = {$wpdb->postmeta}.post_id)
    WHERE
    ( {$wpdb->term_relationships}.term_taxonomy_id IN (%d) )
    AND {$wpdb->posts}.post_type = '$post_type'
    AND {$wpdb->posts}.post_status = 'publish'
    AND {$wpdb->postmeta}.meta_key = '$meta_field'
    ";

	$result = $wpdb->get_results($wpdb->prepare($sql, $term_id));

	return $result[0];
}

function wtw_get_meta_range_on_archive($post_type, $meta_field)
{
	global $wpdb;
	$sql = "
    SELECT  MIN( convert(meta_value, DECIMAL)  ) as min_price , MAX( convert(meta_value, DECIMAL)  ) as max_price
    FROM {$wpdb->posts}
    INNER JOIN {$wpdb->postmeta} ON ({$wpdb->posts}.ID = {$wpdb->postmeta}.post_id)
    WHERE
    {$wpdb->posts}.post_type = '$post_type'
    AND {$wpdb->posts}.post_status = 'publish'
    AND {$wpdb->postmeta}.meta_key = '$meta_field'
    ";

	$result = $wpdb->get_results($wpdb->prepare($sql));

	return $result[0];
}

function getTerm($term_name)
{
	$terms = get_the_terms(get_the_ID(), $term_name);
	return $terms[0]->name;
}

function getCatID()
{
	global $wp_query;
	if (is_category() || is_single()) {
		$cat_ID = get_query_var('cat');
	}
	return $cat_ID;
}

add_shortcode('show_file', 'show_file_func');
function show_file_func($atts)
{
	extract(shortcode_atts([
		'file' => '',
	], $atts));
	if ($file != '') {
		return @file_get_contents($file);
	}
}

if (is_admin()) {
	foreach (get_taxonomies() as $taxonomy) {
		add_action("manage_edit-${taxonomy}_columns", 'tax_add_col');
		add_filter("manage_edit-${taxonomy}_sortable_columns", 'tax_add_col');
		add_filter("manage_${taxonomy}_custom_column", 'tax_show_id', 10, 3);
	}
	add_action('admin_print_styles-edit-tags.php', 'tax_id_style');
	function tax_add_col($columns)
	{
		return $columns + ['tax_id' => 'ID'];
	}
	function tax_show_id($v, $name, $id)
	{
		return 'tax_id' === $name ? $id : $v;
	}
	function tax_id_style()
	{
		print '<style>#tax_id{width:4em}</style>';
	}

	add_filter('manage_posts_columns', 'posts_add_col', 5);
	add_action('manage_posts_custom_column', 'posts_show_id', 5, 2);
	add_filter('manage_pages_columns', 'posts_add_col', 5);
	add_action('manage_pages_custom_column', 'posts_show_id', 5, 2);
	add_action('admin_print_styles-edit.php', 'posts_id_style');
	function posts_add_col($defaults)
	{
		$defaults['wps_post_id'] = __('ID');
		return $defaults;
	}
	function posts_show_id($column_name, $id)
	{
		if ($column_name === 'wps_post_id') {
			echo $id;
		}
	}
	function posts_id_style()
	{
		print '<style>#wps_post_id{width:4em}</style>';
	}
}

function isCurrentLink($test_link)
{
	if ($test_link == 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] || ($test_link == site_url() . '/' && substr_count(get_permalink(), 'p=') != 0)) {
		$current_class = ' w--current';
	} else {
		$current_class = '';
	}
	return $current_class;
}

function wtw_current_url($get_params = false)
{
	if ($get_params) {
		$url = ((!empty($_SERVER['HTTPS'])) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
		echo $url;
	} else {
		$url = ((!empty($_SERVER['HTTPS'])) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
		$url = explode('?', $url);
		$url = $url[0];
	}
	return $url;
}

function wtw_is_current_url($test_url, $get_params = false)
{
	if ($get_params) {
		$url = ((!empty($_SERVER['HTTPS'])) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
		echo $url;
	} else {
		$url = ((!empty($_SERVER['HTTPS'])) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
		$url = explode('?', $url);
		$url = $url[0];
	}
	return $test_url === $url;
}

function get_id_by_slug($page_slug)
{
	$page = get_page_by_path($page_slug);
	if ($page) {
		return $page->ID;
	} else {
		return null;
	}
}

function posts_schet_class()
{
	global $post_num;
	if (++$post_num % 2) {
		$class = 'nechet';
	} else {
		$class = 'chet';
	}
	return $class;
}

function post_parity()
{
	global $post_num;
	if (++$post_num % 2) {
		return 'odd';
	} else {
		return 'even';
	}
}

add_filter('upload_mimes', 'my_myme_types', 1, 1);
function my_myme_types($mime_types)
{
	$mime_types['svg'] = 'image/svg+xml'; // поддержка SVG
	return $mime_types;
}

add_filter('post_thumbnail_html', 'remove_width_attribute', 10);
add_filter('image_send_to_editor', 'remove_width_attribute', 10);
function remove_width_attribute($html)
{
	$html = preg_replace('/(width|height)="\d*"\s/', '', $html);
	return $html;
}

add_action('init', 'remheadlink');
function remheadlink()
{
	remove_action('wp_head', 'rsd_link');
	remove_action('wp_head', 'wlwmanifest_link');
	remove_action('wp_head', 'wp_generator');
	remove_action('wp_head', 'wp_shortlink_wp_head');
	remove_action('wp_head', 'adjacent_posts_rel_link_wp_head');
	remove_action('wp_head', 'feed_links_extra', 3);
}

function wtw_change_settings($option, $old_value, $value)
{
	if (
		substr($option, 0, 25) === 'options_custom_post_types'
		|| substr($option, 0, 25) === 'options_custom_taxonomies'
	) {
		update_option('wtw_settings_changed', true);
	}
}
add_action('updated_option', 'wtw_change_settings', 10, 3);

function wtw_flush_rewrite()
{
	if (get_option('wtw_settings_changed') == true) {
		flush_rewrite_rules();
		update_option('wtw_settings_changed', false);
	}
}
add_action('admin_init', 'wtw_flush_rewrite');

add_filter('template_include', 'set_custom_templates');
function set_custom_templates($original_template)
{
	global $wp_query;
	if (is_tax() && get_queried_object()->parent) {
		$child_template = str_replace('.php', '-child.php', $original_template);
		if (file_exists($child_template)) {
			return $child_template;
		} else {
			return $original_template;
		}
	} elseif ($wp_query->is_posts_page) {
		if (file_exists(TEMPLATEPATH . '/archive-post.php')) {
			return TEMPLATEPATH . '/archive-post.php';
		} else {
			return TEMPLATEPATH . '/archive.php';
		}
	} else {
		return $original_template;
	}
}

add_filter('search_template', 'change_search_template');
function change_search_template($template)
{
	if ($_GET['post_type'] != '' && $_GET['post_type'] != 'post' && $_GET['post_type'] != 'page') {
		return locate_template('archive-' . $_GET['post_type'] . '.php');
	} else {
		return locate_template('search.php');
	}
}

function wp_admin_bar_options()
{
	global $wp_admin_bar;
	$wp_admin_bar->add_menu([
		'id' => 'wp-admin-bar-options',
		'title' => __('Site options', 'wtw-translate'),
		'href' => get_site_url() . '/wp-admin/themes.php?page=options',
	]);
}
add_action('wp_before_admin_bar_render', 'wp_admin_bar_options');

if (function_exists('acf_add_options_page') && current_user_can('manage_options')) {
	acf_add_options_page([
		'page_title' => __('Options', 'wtw-translate'),
		'menu_title' => __('Options', 'wtw-translate'),
		'menu_slug' => 'options',
		'parent_slug' => 'themes.php',
		'update_button' => __('Update'),
		'updated_message' => __('Item updated.'),
		'autoload' => true,
	]);
}

if (function_exists('acf_add_options_page') && current_user_can('manage_options')) {
	acf_add_options_page([
		'page_title' => __('Site configurator', 'wtw-translate'),
		'menu_title' => __('Configurator', 'wtw-translate'),
		'menu_slug' => 'config',
		'icon_url' => 'dashicons-screenoptions',
		'parent_slug' => 'tools.php',
		'update_button' => __('Update'),
		'updated_message' => __('Item updated.'),
		'autoload' => true,
	]);
}

add_filter('acf/load_field/name=taxonomy_for_query', 'get_taxonomies_for_query');
function get_taxonomies_for_query($field)
{
	$taxonomies = get_taxonomies();
	unset($taxonomies['category'], $taxonomies['post_tag']);

	foreach ($taxonomies as $key => $value) {
		$tax = get_taxonomy($key);
		$taxonomies[$key] = get_taxonomy_labels($tax)->singular_name . ' (' . $key . ')';
	}
	$field['choices']['category_name'] = 'Рубрика (category)';
	$field['choices']['tag'] = 'Метка (post_tag)';
	$field['choices'] = array_merge($field['choices'], $taxonomies);
	return $field;
}

add_filter('acf/load_field/name=taxonomy_select', 'get_taxonomies_select');
function get_taxonomies_select($field)
{
	$taxonomies = get_taxonomies();
	foreach ($taxonomies as $key => $value) {
		$tax = get_taxonomy($key);
		$taxonomies[$key] = get_taxonomy_labels($tax)->singular_name . ' (' . $key . ')';
	}
	$field['choices'] = array_merge($field['choices'], $taxonomies);
	return $field;
}

add_filter('acf/load_field/name=post_type_select', 'get_post_type_select');
function get_post_type_select($field)
{
	$post_types = get_post_types();
	foreach ($post_types as $key => $value) {
		$post_type = get_post_type_object($key);
		$post_types[$key] = get_post_type_labels($post_type)->singular_name . ' (' . $key . ')';
	}
	$field['choices'] = $post_types;
	return $field;
}

function select_query_by_name($query_name)
{
	$args = [];
	if (function_exists('have_rows')) {
		if (have_rows('custom_query', 'option')) :
			while (have_rows('custom_query', 'option')) : the_row();
				if (get_sub_field('name') === $query_name) {
					$args['post_type'] = get_sub_field('post_type_select');
					$args['posts_per_page'] = get_sub_field('posts_per_page') === '' ? -1 : get_sub_field('posts_per_page');
					if (get_sub_field('paged')) {
						$args['paged'] = get_query_var('paged');
					}
					while (have_rows('taxonomy')) : the_row();
						$args[get_sub_field('taxonomy_for_query')] = get_sub_field('terms');
					endwhile;
				}
			endwhile;
		endif;
	}
	return $args;
}

function select_term_query_by_name($query_name)
{
	$args = [];
	if (function_exists('have_rows')) {
		if (have_rows('custom_term_query', 'option')) :
			while (have_rows('custom_term_query', 'option')) : the_row();
				if (get_sub_field('name') === $query_name) {
					$args['taxonomy'] = get_sub_field('taxonomy_select');
					$args['hide_empty'] = get_sub_field('hide_empty');
					$args['orderby'] = get_sub_field('orderby');
					$args['order'] = get_sub_field('order');
				}
			endwhile;
		endif;
	}
	return $args;
}

add_action('init', 'register_cpts');
function register_cpts()
{
	if (function_exists('have_rows')) :
		while (have_rows('custom_post_types', 'option')) : the_row();
			register_post_type(
				get_sub_field('name'),
				[
					'labels' => [
						'name' => get_sub_field('many_name'),
						'menu_name' => get_sub_field('menu_name') != '' ? get_sub_field('menu_name') : get_sub_field('many_name'),
						'singular_name' => get_sub_field('single_name'),
						'add_new' => __('Add new', 'wtw-translate'),
						'add_new_item' => get_sub_field('single_name'),
						'edit_item' => __('Edit', 'wtw-translate'),
						'new_item' => get_sub_field('single_name'),
						'all_items' => __('All', 'wtw-translate') . ' ' . mb_strtolower(get_sub_field('many_name')),
						'view_item' => __('View', 'wtw-translate'),
						'search_items' => __('Search', 'wtw-translate'),
						'not_found' => __('Nothing found', 'wtw-translate'),
						'not_found_in_trash' => __('Cart is empty', 'wtw-translate'),
					],
					'public' => true,
					'menu_icon' => get_sub_field('icon'),
					'menu_position' => 20,
					'has_archive' => true,
					'supports' => get_sub_field('support'),
					'taxonomies' => [''],
					'show_in_rest' => get_sub_field('show_in_rest'),
					'publicly_queryable' => get_sub_field('publicly_queryable') !== '' ? get_sub_field('publicly_queryable') : true,
					'rewrite' => [
						'slug' => get_sub_field('slug'),
					],
				]
			);
		endwhile;
	endif;
}

add_action('init', 'register_taxs');
function register_taxs()
{
	if (function_exists('have_rows')) :
		while (have_rows('custom_taxonomies', 'option')) : the_row();
			register_taxonomy(
				get_sub_field('name'),
				get_sub_field('post_type_select'),
				[
					'labels' => [
						'name' => get_sub_field('many_name'),
						'singular_name' => get_sub_field('single_name'),
						'search_items' => __('Search', 'wtw-translate'),
						'popular_items' => __('Popular', 'wtw-translate') . ' ' . mb_strtolower(get_sub_field('many_name')),
						'all_items' => __('All', 'wtw-translate') . ' ' . mb_strtolower(get_sub_field('many_name')),
						'parent_item' => null,
						'parent_item_colon' => null,
						'edit_item' => __('Edit', 'wtw-translate'),
						'update_item' => __('Update', 'wtw-translate'),
						'add_new_item' => __('Add new', 'wtw-translate'),
						'new_item_name' => __('Input name', 'wtw-translate'),
						'separate_items_with_commas' => __('Separate', 'wtw-translate') . ' ' . mb_strtolower(get_sub_field('many_name')) . ' ' . __('with commas', 'wtw-translate'),
						'add_or_remove_items' => __('Add or delete', 'wtw-translate') . ' ' . mb_strtolower(get_sub_field('many_name')),
						'choose_from_most_used' => __('Choose from the most commonly used', 'wtw-translate'),
						'menu_name' => get_sub_field('menu_name') != '' ? get_sub_field('menu_name') : get_sub_field('many_name'),
					],
					'hierarchical' => get_sub_field('type') === 'true' ? true : false,
					'public' => true,
					'publicly_queryable' => get_sub_field('publicly_queryable') !== '' ? get_sub_field('publicly_queryable') : true,
					'show_in_nav_menus' => true,
					'show_admin_column' => true,
					'show_in_quick_edit' => true,
					'show_in_rest' => get_sub_field('show_in_rest'),
					'rest_base' => get_sub_field('slug'),
					'rest_controller_class' => 'WP_REST_Terms_Controller',
					'show_ui' => true,
					'show_tagcloud' => true,
					'update_count_callback' => '_update_post_term_count',
					'query_var' => true,
					'rewrite' => [
						'slug' => get_sub_field('slug'),
						'hierarchical' => false,
					],
				]
			);
		endwhile;
	endif;
}

function query_filter()
{
	if ((isset($_GET['post_type']) || isset($_GET['sort']) || isset($_GET['posts_per_page']))
		&& !isset($_GET['min_price']) && !isset($_GET['max_price'])
		&& !strpos($_SERVER['QUERY_STRING'], 'filter_')
	) {
		global $wp_query;

		$args = [];
		$args['meta_query'] = ['relation' => 'AND'];
		$args['tax_query'] = ['relation' => 'AND'];

		foreach ($_GET as $key => $value) {
			if (is_array($value)) {
				if (substr($key, 0, 6) === 'in_pm_') {
					$args['meta_query'][] = [
						'key' => substr($key, 6),
						'value' => $value,
						'compare' => 'IN',
					];
				} else {
					$args['tax_query'][] = [
						'taxonomy' => $key,
						'field' => 'slug',
						'terms' => $value,
						'operator' => 'IN',
					];
				}
			}

			if (substr($key, 0, 7) === 'min_pm_' && $value != '') {
				$args['meta_query'][] = [
					'key' => substr($key, 7),
					'value' => $value,
					'type' => 'numeric',
					'compare' => '>=',
				];
			}

			if (substr($key, 0, 7) === 'max_pm_' && $value != '') {
				$args['meta_query'][] = [
					'key' => substr($key, 7),
					'value' => $value,
					'type' => 'numeric',
					'compare' => '<=',
				];
			}

			if (substr($key, 0, 8) === 'min_pmf_' && $value != '') {
				$args['meta_query'][] = [
					'key' => substr($key, 8),
					'value' => $value,
					'type' => 'decimal',
					'compare' => '>=',
				];
			}

			if (substr($key, 0, 8) === 'max_pmf_' && $value != '') {
				$args['meta_query'][] = [
					'key' => substr($key, 8),
					'value' => $value,
					'type' => 'decimal',
					'compare' => '<=',
				];
			}

			if (substr($key, 0, 8) === 'min_pmd_' && $value != '') {
				$args['meta_query'][] = [
					'key' => substr($key, 8),
					'value' => date('Ymd', strtotime($value)),
					'type' => 'date',
					'compare' => '>=',
				];
			}

			if (substr($key, 0, 8) === 'max_pmd_' && $value != '') {
				$args['meta_query'][] = [
					'key' => substr($key, 8),
					'value' => date('Ymd', strtotime($value)),
					'type' => 'date',
					'compare' => '<=',
				];
			}

			if (substr($key, 0, 3) === 'pm_' & $value !== '') {
				$args['meta_query'][] = [
					'key' => substr($key, 3),
					'value' => $value,
				];
			}

			if ($key === 'post_types') {
				$args['post_type'] = explode(',', $value);
			}

			if ($key === 'posts_per_page') {
				$args['posts_per_page'] = $value;
			}

			if ($key === 'sort') {
				$v = explode('.', $value);
				if (count($v) === 3) {
					$args['orderby'] = $v[0];
					$args['meta_key'] = $v[1];
					$args['order'] = $v[2];
				} else {
					$args['orderby'] = $v[0];
					$args['order'] = $v[1];
				}
			}
		}
		$result_query = array_merge($args, $wp_query->query);
		$result_query = apply_filters('wtw_query_filter_result_query', $result_query, $_GET);
		query_posts($result_query);
	}
}

add_action('wp', 'query_filter');

function ajaxs_load_posts($jx)
{
	$args = [];
	$args = unserialize(stripslashes($jx->data['query']));
	$args['post_status'] = 'publish';
	$args['paged'] = $jx->data['page'] + 1;
	if (isset($args['ID']) || $jx->data['archive']) {
		$post = get_post($args['ID']);
		query_posts($args);
	}
	ob_start();
	require locate_template('template-parts/' . $jx->data['part'] . '.php');
	return ob_get_clean();
};

function posts_per_page_change($query)
{
	if (isset($_GET['perpage']) && $query->is_main_query() && !$query->is_admin) {
		$query->set('posts_per_page', $_GET['perpage']);
	}
}
add_action('pre_get_posts', 'posts_per_page_change');

add_action('after_setup_theme', 'add_editor_css');
function add_editor_css()
{
	add_theme_support('editor-styles');
	//add_editor_style( 'css/main.css' );
}

function get_term_option_html($taxonomy, $term)
{
	global $wp_query;
	return '<option value="' . $term->slug . '" ' . selected(!isset($_GET['post_type']) ? $wp_query->query_vars['term'] : $_GET[$taxonomy], $term->slug, false) . '>' . $term->name . '</option>';
}

function get_option_html($value, $title, $selected = false)
{
	return '<option value="' . $value . '" ' . selected($selected, $value, false) . '>' . $title . '</option>';
}

if (!function_exists('d')) {
	function d()
	{
		if (!headers_sent()) {
			header('Content-Type: text/html; charset=utf-8');
		}

		echo '<pre style="text-align: left; font-size: 12px;">';
		foreach (func_get_args() as $var) {
			print_r($var);
			echo '<br><br>';
		}
		echo '</pre>';
	}
}

if (!function_exists('dc')) {
	function dc()
	{
		if (!headers_sent()) {
			header('Content-Type: text/html; charset=utf-8');
		}

		echo "<!--\n";
		foreach (func_get_args() as $var) {
			print_r($var) . "\n";
		}
		echo "\n-->";
	}
}

if (!function_exists('dd')) {
	function dd()
	{
		if (!headers_sent()) {
			header('Content-Type: text/html; charset=utf-8');
		}

		echo '<pre style="text-align: left; font-size: 12px;">';
		foreach (func_get_args() as $var) {
			print_r($var);
			echo '<br><br>';
		}
		echo '</pre>';
		die();
	}
}

add_filter('get_the_archive_title', function ($title) {
	return preg_replace('~^[^:]+: ~', '', $title);
});

function ajaxs_filter($jx)
{
	$args = unserialize(stripslashes($jx->data['query']));

	$args['meta_query'] = ['relation' => 'AND'];
	$args['tax_query'] = ['relation' => 'AND'];
	$args['post_status'] = 'publish';

	foreach ($jx->data as $key => $value) {
		if ($value !== '') {
			if ($key === 's') {
				$args['s'] = $value;
			} elseif (substr($key, 0, 6) === 'in_pm_') {
				$args['meta_query'][] = [
					'key' => substr($key, 6),
					'value' => $value,
					'compare' => 'IN',
				];
			} elseif (substr($key, 0, 7) === 'min_pm_') {
				$args['meta_query'][] = [
					'key' => substr($key, 7),
					'value' => $value,
					'type' => 'numeric',
					'compare' => '>=',
				];
			} elseif (substr($key, 0, 7) === 'max_pm_') {
				$args['meta_query'][] = [
					'key' => substr($key, 7),
					'value' => $value,
					'type' => 'numeric',
					'compare' => '<=',
				];
			} elseif (substr($key, 0, 8) === 'min_pmf_') {
				$args['meta_query'][] = [
					'key' => substr($key, 8),
					'value' => $value,
					'type' => 'decimal',
					'compare' => '>=',
				];
			} elseif (substr($key, 0, 8) === 'max_pmf_') {
				$args['meta_query'][] = [
					'key' => substr($key, 8),
					'value' => $value,
					'type' => 'decimal',
					'compare' => '<=',
				];
			} elseif (substr($key, 0, 8) === 'min_pmd_') {
				$args['meta_query'][] = [
					'key' => substr($key, 8),
					'value' => date('Ymd', strtotime($value)),
					'type' => 'date',
					'compare' => '>=',
				];
			} elseif (substr($key, 0, 8) === 'max_pmd_') {
				$args['meta_query'][] = [
					'key' => substr($key, 8),
					'value' => date('Ymd', strtotime($value)),
					'type' => 'date',
					'compare' => '<=',
				];
			} elseif (substr($key, 0, 3) === 'pm_') {
				$args['meta_query'][] = [
					'key' => substr($key, 3),
					'value' => $value,
				];
			} elseif ($key === 'post_type') {
				$args['post_type'] = explode(',', $value);
			} elseif ($key === 'posts_per_page') {
				$args['posts_per_page'] = $value;
			} elseif ($key === 'sort') {
				$v = explode('.', $value);
				if (count($v) === 3) {
					$args['orderby'] = $v[0];
					$args['meta_key'] = $v[1];
					$args['order'] = $v[2];
				} else {
					$args['orderby'] = $v[0];
					$args['order'] = $v[1];
				}
			} elseif ($key === 'ajaxs_nonce') {
			} elseif ($key === 'query') {
			} else {
				$operator = 'IN';
				$field = 'slug';

				if (strpos($value, ':') !== false && !is_array($value)) {
					$value_arr = explode(':', $value);

					if (count($value_arr) === 2) {
						$operator = $value_arr[0];
						$value = $value_arr[1];
					} elseif (count($value_arr) === 3) {
						$field = $value_arr[0];
						$operator = $value_arr[1];
						$value = $value_arr[2];
					}

					if (strpos($value, ',') !== false) {
						$value = explode(',', $value);
					}
				}
				if (trim(implode('', $value)) !== '') {
					$args['tax_query'][] = [
						'taxonomy' => $key,
						'field' => $field,
						'operator' => $operator,
						'terms' => $value,
					];
				} else {
					if ($value !== '' && !is_array($value)) {
						$args['tax_query'][] = [
							'taxonomy' => $key,
							'field' => $field,
							'terms' => [$value],
						];
					}
				}
			}
		}
	}

	// $jx->log($jx->data);
	// $jx->log($args);

	$query_vars = serialize($args);

	$jx->call('set_query_vars', $query_vars);

	ob_start();
	include locate_template('template-parts/' . $jx->data['post_type'] . '.php');
	return ob_get_clean();
}

function wtw_sort_terms_hierarchicaly(&$cats, &$into, $parentId = 0)
{
	foreach ($cats as $i => $cat) {
		if ($cat->parent == $parentId) {
			$into[$cat->term_id] = $cat;
			unset($cats[$i]);
		}
	}

	foreach ($into as $top_cat) {
		$top_cat->children = [];
		wtw_sort_terms_hierarchicaly($cats, $top_cat->children, $top_cat->term_id);
	}
}

function wtw_sort_menu_hierarchicaly(&$menu_items, &$into, $parentId = 0)
{
	foreach ($menu_items as $i => $item) {
		if ($item->parent == $parentId) {
			$into[$item->id] = $item;
			unset($menu_items[$i]);
		}
	}

	foreach ($into as $top_menu) {
		$top_menu->children = [];
		wtw_sort_menu_hierarchicaly($menu_items, $top_menu->children, $top_menu->id);
	}
}

function wtw_get_menu_posts($menu_id)
{
	$args = [
		'post_type' => 'nav_menu_item',
		'posts_per_page' => -1,
		'orderby' => 'menu_order',
		'order' => 'ASC',
		'tax_query' => [
			[
				'taxonomy' => 'nav_menu',
				'field' => 'slug',
				'terms' => $menu_id,
			],
		],
	];

	$menu_posts = new WP_Query;
	$menu_posts->query($args);
	$menu = [];

	foreach ($menu_posts->posts as $p) {
		$m = get_post_meta($p->ID);

		if ($m['_menu_item_type'][0] === 'taxonomy') {
			$term = get_term($m['_menu_item_object_id'][0], $m['_menu_item_object'][0]);
			$post_title = $term->name;
			$page_url = get_term_link((int) $m['_menu_item_object_id'][0], $m['_menu_item_object'][0]);
		} elseif ($m['_menu_item_object'][0] !== 'custom' && $p->post_title === '') {
			$page = get_post($m['_menu_item_object_id'][0]);
			$post_title = $page->post_title;
			$page_url = '/' . get_page_uri($page->ID);
		} else {
			$post_title = $p->post_title;
			$page_url = $m['_menu_item_url'][0];
		}

		$parent = (int) $m['_menu_item_menu_item_parent'][0];
		$menu_item = new stdClass;
		$menu_item->id = $p->ID;
		$menu_item->title = $post_title;
		$menu_item->url = $page_url;
		$menu_item->parent = $parent;
		$menu_item->object = $m['_menu_item_object'][0];
		$menu_item->object_id = $m['_menu_item_object_id'][0];
		$menu_item->item_type = $m['_menu_item_type'][0];
		$menu[] = $menu_item;
	}
	return $menu;
}

function wtw_get_menu_tree($menu_name)
{
	$menu_object = wp_get_nav_menu_object($menu_name);
	if ($menu_object) {
		$menu_tree = [];
		$menu_posts = wtw_get_menu_posts($menu_object->slug);

		wtw_sort_menu_hierarchicaly($menu_posts, $menu_tree);

		return $menu_tree;
	}
}

if (!function_exists('num_decline')) {
	function num_decline($number, $titles, $show_number = true)
	{

		global $term;

		if (is_string($titles)) {
			$titles = preg_split('/, */', $titles);
		}

		if (empty($titles[2])) {
			$titles[2] = $titles[1];
		}

		$cases = [2, 0, 1, 1, 1, 2];
		$intnum = abs((int) strip_tags($number));
		$title_index = ($intnum % 100 > 4 && $intnum % 100 < 20)

			? 2

			: $cases[min($intnum % 10, 5)];

		return ($show_number ? "$number " : '') . $titles[$title_index];
	}
}

$site_logo = '';
$billing_country = 'RU';

function check_settings()
{
	if (!function_exists('have_rows')) return;

	if (have_rows('wtw_site_settings', 'options')) {
		while (have_rows('wtw_site_settings', 'options')) {
			the_row();

			if (get_sub_field('custom_adminbar', 'options')) {
				final class Kama_Collapse_Toolbar
				{
					public static function init()
					{
						add_action('admin_bar_init', [__CLASS__, 'hooks']);
					}

					public static function hooks()
					{
						remove_action('wp_head', '_admin_bar_bump_cb');
						add_action('wp_head', [__CLASS__, 'collapse_styles']);
					}

					public static function collapse_styles()
					{

						if (is_admin()) {
							return;
						}

						ob_start();
		?>
						<style id="kama_collapse_admin_bar">
							#wpadminbar {
								background: none;
								float: left;
								width: auto;
								height: auto;
								bottom: 0;
								min-width: 0 !important;
							}

							#wpadminbar>* {
								float: left !important;
								clear: both !important;
							}

							#wpadminbar .ab-top-menu li {
								float: none !important;
							}

							#wpadminbar .ab-top-secondary {
								float: none !important;
							}

							#wpadminbar .ab-top-menu>.menupop>.ab-sub-wrapper {
								top: 0;
								left: 100%;
								white-space: nowrap;
							}

							#wpadminbar .quicklinks>ul>li>a {
								padding-right: 17px;
							}

							#wpadminbar .ab-top-secondary .menupop .ab-sub-wrapper {
								left: 100%;
								right: auto;
							}

							html {
								margin-top: 0 !important;
							}

							#wpadminbar {
								overflow: hidden;
								width: 33px;
								height: 30px;
							}

							#wpadminbar:hover {
								overflow: visible;
								width: auto;
								height: auto;
								background: rgba(102, 102, 102, .7);
							}

							#wp-admin-bar-<?= is_multisite() ? 'my-sites' : 'site-name' ?>.ab-item:before {
								color: #797c7d;
							}

							#wp-admin-bar-wp-logo {
								display: none;
							}

							body.admin-bar:before {
								display: none;
							}

							@media screen and (min-width: 782px) {
								html.wp-toolbar {
									padding-top: 0 !important;
								}

								#wpadminbar:hover {
									background: rgba(34, 34, 34, 0.95);
								}

								#adminmenu {
									margin-top: 48px !important;
								}
							}

							#wpwrap .edit-post-header {
								top: 0;
							}

							#wpwrap .edit-post-sidebar {
								top: 56px;
							}
						</style>
	<?php
						$styles = ob_get_clean();

						echo preg_replace('/[\n\t]/', '', $styles) . "\n";
					}
				}

				Kama_Collapse_Toolbar::init();

				add_action('admin_bar_menu', 'my_admin_bar_menu', 40);
				function my_admin_bar_menu($wp_admin_bar)
				{
					global $template;

					$wp_admin_bar->add_menu(array(
						'id'    => 'menu_id',
						'title' => basename($template),
					));
				}
			}

			if (get_sub_field('admin_panel_disable', 'options')) {
				function adminbar_disable()
				{
					if (!current_user_can('manage_options')) {
						show_admin_bar(false);
					}
				};
				adminbar_disable();
			}


			if (get_sub_field('post_thumbnail_show', 'options')) {
				if (1) {
					add_action('init', 'add_post_thumbs_in_post_list_table', 20);
					function add_post_thumbs_in_post_list_table()
					{
						$supports = get_theme_support('post-thumbnails');
						if (!isset($ptype_names)) {
							if ($supports === true) {
								$ptype_names = get_post_types(array('public' => true), 'names');
								$ptype_names = array_diff($ptype_names, array('attachment'));
							} elseif (is_array($supports)) {
								$ptype_names = $supports[0];
							}
						}

						foreach ($ptype_names as $ptype) {
							add_filter("manage_{$ptype}_posts_columns", 'add_thumb_column');
							add_action("manage_{$ptype}_posts_custom_column", 'add_thumb_value', 10, 2);
						}
					}

					function add_thumb_column($columns)
					{
						add_action('admin_notices', function () {
							echo '
                			<style>
                				.column-thumbnail{ width:80px; text-align:center; }
                			</style>';
						});
						$num = 1;
						$new_columns = array('thumbnail' => __('Thumbnail'));

						return array_slice($columns, 0, $num) + $new_columns + array_slice($columns, $num);
					}
					function add_thumb_value($colname, $post_id)
					{
						if ('thumbnail' == $colname) {
							$width  = $height = 45;
							if ($thumbnail_id = get_post_meta($post_id, '_thumbnail_id', true)) {
								$thumb = wp_get_attachment_image($thumbnail_id, array($width, $height), true);
							} elseif ($attachments = get_children(array(
								'post_parent'    => $post_id,
								'post_mime_type' => 'image',
								'post_type'      => 'attachment',
								'numberposts'    => 1,
								'order'          => 'DESC',
							))) {
								$attach = array_shift($attachments);
								$thumb = wp_get_attachment_image($attach->ID, array($width, $height), true);
							}

							echo empty($thumb) ? ' ' : $thumb;
						}
					}
				}
			}

			if ((get_sub_field('guttenberg_disable', 'options')) && !is_plugin_active('classic-editor/classic-editor.php')) {
				add_filter('use_block_editor_for_post', '__return_false', 10);
			}

			if (get_sub_field('comments_disable', 'options')) {
				add_action('admin_menu', 'my_remove_admin_menus');
				function my_remove_admin_menus()
				{
					remove_menu_page('edit-comments.php');
				}
				add_action('init', 'remove_comment_support', 100);
				function remove_comment_support()
				{
					remove_post_type_support('post', 'comments');
					remove_post_type_support('page', 'comments');
				}
				function mytheme_admin_bar_render()
				{
					global $wp_admin_bar;
					$wp_admin_bar->remove_menu('comments');
				}
				add_action('wp_before_admin_bar_render', 'mytheme_admin_bar_render');
			}

			if (get_sub_field('plugin_update_disable', 'options')) {
				remove_action('load-update-core.php', 'wp_update_plugins');
				add_filter('pre_site_transient_update_plugins', create_function('$a', "return null;"));
				wp_clear_scheduled_hook('wp_update_plugins');
			}

			if (get_sub_field('wp_update_disable', 'options')) {
				add_filter('pre_site_transient_update_core', create_function('$a', "return null;"));
				wp_clear_scheduled_hook('wp_version_check');
			}

			if (get_sub_field('wp_update_disable', 'options')) {
				add_filter('pre_site_transient_update_core', create_function('$a', "return null;"));
				wp_clear_scheduled_hook('wp_version_check');
			}

			if (get_sub_field('post_duplicate', 'options')) {

				add_action('admin_action_duplicate_post_as_draft', 'duplicate_post_as_draft');

				function duplicate_post_as_draft()
				{
					global $wpdb;
					if (! (isset($_GET['post']) || isset($_POST['post']) || (isset($_REQUEST['action']) && 'duplicate_post_as_draft' == $_REQUEST['action']))) {
						wp_die('No post to duplicate!');
					}

					$post_id = (isset($_GET['post']) ? $_GET['post'] : $_POST['post']);
					$post = get_post($post_id);
					$current_user = wp_get_current_user();
					$new_post_author = $current_user->ID;

					if (isset($post) && $post != null) {
						$args = array(
							'comment_status' => $post->comment_status,
							'ping_status' => $post->ping_status,
							'post_author' => $new_post_author,
							'post_content' => $post->post_content,
							'post_excerpt' => $post->post_excerpt,
							'post_name' => $post->post_name,
							'post_parent' => $post->post_parent,
							'post_password' => $post->post_password,
							'post_status' => 'draft',
							'post_title' => $post->post_title . ' (Copy)',
							'post_type' => $post->post_type,
							'to_ping' => $post->to_ping,
							'menu_order' => $post->menu_order
						);

						$new_post_id = wp_insert_post($args);

						$taxonomies = get_object_taxonomies($post->post_type);
						foreach ($taxonomies as $taxonomy) {
							$post_terms = wp_get_object_terms($post_id, $taxonomy, array('fields' => 'slugs'));
							wp_set_object_terms($new_post_id, $post_terms, $taxonomy, false);
						}

						$post_meta_infos = $wpdb->get_results("SELECT meta_key, meta_value FROM $wpdb->postmeta WHERE post_id=$post_id");
						if (count($post_meta_infos) != 0) {
							$sql_query = "INSERT INTO $wpdb->postmeta (post_id, meta_key, meta_value) ";
							foreach ($post_meta_infos as $meta_info) {
								$meta_key = $meta_info->meta_key;
								if ($meta_key == '_wp_old_slug') continue;
								$meta_value = addslashes($meta_info->meta_value);
								$sql_query_sel[] = "SELECT $new_post_id, '$meta_key', '$meta_value'";
							}
							$sql_query .= implode(" UNION ALL ", $sql_query_sel);
							$wpdb->query($sql_query);
						}

						wp_redirect(admin_url('post.php?action=edit&post=' . $new_post_id));
						exit;
					} else {
						wp_die('Post creation failed, could not find original post: ' . $post_id);
					}
				}

				add_filter('post_row_actions', 'add_duplicate_link', 10, 2);
				add_filter('page_row_actions', 'add_duplicate_link', 10, 2);
				function add_duplicate_link($actions, $post)
				{
					if (current_user_can('edit_posts') || current_user_can('edit_pages')) {
						$actions['duplicate'] = '<a href="' . wp_nonce_url('admin.php?action=duplicate_post_as_draft&post=' . $post->ID, basename(__FILE__), 'duplicate_nonce') . '" title="' . esc_html__('Copy', 'default') . '" rel="permalink">' . esc_html__('Copy', 'default') . '</a>';
					}
					return $actions;
				}
			}


			if (get_sub_field('site_logo', 'options')) {


				function new_logo()
				{
					global $site_logo;
					$site_logo = get_field('wtw_site_settings', 'options')['site_logo']; // get_sub_field( 'site_logo', 'options');
				}

				new_logo();

				// Свой логотип
				add_action('add_admin_bar_menus', 'reset_admin_wplogo');
				function reset_admin_wplogo()
				{
					remove_action('admin_bar_menu', 'wp_admin_bar_wp_menu', 10);
					add_action('admin_bar_menu', 'my_admin_bar_wp_menu', 10);
				}
				function my_admin_bar_wp_menu($wp_admin_bar)
				{
					global $site_logo;
					$wp_admin_bar->add_menu(array(
						'id'    => 'wp-logo',
						'title' => '<img style="max-width:100%;height:auto;max-height:32px;" src="' . $site_logo . '" alt="site logo" >',
						'href'  => home_url('/'),
						'meta'  => array(
							'title' => 'На сайт',
						),
					));
				}
			}

			if (get_sub_field('wp_version_disable', 'options')) {
				remove_action('wp_head', 'wp_generator');
				add_filter('the_generator', '__return_empty_string');
				function remove_version_scripts_styles($src)
				{
					if (strpos($src, 'ver=')) {
						$src = remove_query_arg('ver', $src);
					}
					return $src;
				}

				add_filter('style_loader_src', 'remove_version_scripts_styles', 10, 2);
				add_filter('script_loader_src', 'remove_version_scripts_styles', 10, 2);
			}

			if (get_sub_field('svg_support', 'options')) {
				add_filter('wp_check_filetype_and_ext', function ($data, $file, $filename, $mimes) {
					$filetype = wp_check_filetype($filename, $mimes);
					return [
						'ext'             => $filetype['ext'],
						'type'            => $filetype['type'],
						'proper_filename' => $data['proper_filename']
					];
				}, 10, 4);

				function cc_mime_types($mimes)
				{
					$mimes['svg'] = 'image/svg+xml';
					return $mimes;
				}
				add_filter('upload_mimes', 'cc_mime_types');

				function fix_svg()
				{
					echo '<style type="text/css">
                        .attachment-266x266, .thumbnail img {
                             width: 100% !important;
                             height: auto !important;
                        }
                        </style>';
				}
				add_action('admin_head', 'fix_svg');
			}

			if (get_sub_field('json_support', 'options')) {
				function custom_mime_types($mimes)
				{
					$mimes['json'] = 'application/json';
					return $mimes;
				}
				add_filter('upload_mimes', 'custom_mime_types');
			}

			if (in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins')))) {

				if (get_sub_field('wc_style_disable', 'options')) {
					add_filter('woocommerce_enqueue_styles', '__return_empty_array');
				}

				if (get_sub_field('wc_add_novelty', 'options')) {

					add_filter('manage_product_posts_columns', function ($columns) {
						return array_merge($columns, ['novelty' => __('Новинка', 'textdomain')]);
					});


					add_filter('manage_edit-product_columns', function ($columns) {
						$new_columns = array();
						foreach ($columns as $key => $value) {
							$new_columns[$key] = $value;
							if ($key === 'featured') {
								$new_columns['novelty'] = 'Novelty'; // Добавить "novelty" в новый массив
							}
						}
						return $new_columns;
					});

					add_action('manage_product_posts_custom_column', function ($column_key, $post_id) {
						if ($column_key == 'novelty') {
							$novelty = get_post_meta($post_id, '_checkbox_new', true);
							if ($novelty) {
								echo '<div id="new-' . $post_id . '" class="novelty-btn novelty-yes">Yes</div>';
							} else {
								echo '<div id="new-' . $post_id . '" class="novelty-btn">No</div>';
							}
						}
					}, 100, 2);

					// сохраняем поле NEW
					add_action('woocommerce_product_bulk_and_quick_edit', 'save_checkbox_new_bulk_edit', 99, 2);
					function save_checkbox_new_bulk_edit($post_id, $post)
					{
						if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
							return $post_id;
						}
						if ('product' !== $post->post_type) return $post_id;

						if (isset($_REQUEST['_checkbox_new'])) {
							update_post_meta($post_id, '_checkbox_new', 'yes');
						} else {
							delete_post_meta($post_id, '_checkbox_new');
						}
					}

					add_action('admin_footer', 'show_checkbox_new_quick_edit_data');
					function show_checkbox_new_quick_edit_data()
					{
						wc_enqueue_js("

                    		// передаем значение в панель БР если поле NEW включено
                    		jQuery('#the-list').on('click', '.editinline', function() {
                    			var post_id = jQuery(this).closest('tr').attr('id');
                    			post_id = post_id.replace('post-', '');
                    			var custom_field = jQuery('#new-' + post_id).text();
                    			if ( custom_field === 'Yes' ) {
                    				setTimeout(function () {  jQuery('#edit-' + post_id + ' input[name=\'_checkbox_new\']').prop('checked', true);  }, 200);
                    			}
                            });

                    		// изменяем состояние поля при нажатии на иконку
                    		jQuery('#the-list').on('click', '.novelty-btn', function() {

                    			var new_id = jQuery(this).attr('id');
                    			new_id = new_id.replace('new-', '');
                    			var new_val = jQuery(this).text();

                    			jQuery.ajax({
                    				url: '/wp-admin/admin-ajax.php',
                    				method: 'post',
                    				data: {
                    					action: 'ajax_novelty',
                    					new_id: new_id,
                    					new_val: new_val,
                    				},
                    				success: function () {
                    					jQuery('#new-' + new_id).text(new_val == 'Yes' ? 'No' : 'Yes');
                    					jQuery('#new-' + new_id).toggleClass('novelty-yes');
                    				}
                    			});

                            });
                    	");

						// стили оформления колонки
						echo '<style type="text/css">
                    	table.wp-list-table .column-novelty {width: 48px;}
                    	thead .column-novelty {font-size: 0;}
                    	.novelty-btn {cursor: pointer; font-size: 0; color: #ccc;}
                    	.novelty-btn.novelty-yes {color: #2271b1;}
                    	thead .column-novelty::before, table.wp-list-table .novelty-btn::before {
                    		content: "\f339";
                    		font-family: Dashicons;
                    		line-height: 1.3;
                    		font-size: initial;

                    	}
                    	</style>';
					}

					// Обновление поста ajax
					function ajax_novelty_save()
					{
						$new_id = $_REQUEST['new_id'];
						$new_val = $_REQUEST['new_val'];

						if ($new_val == 'No') {
							update_post_meta($new_id, '_checkbox_new', 'yes');
						} else {
							delete_post_meta($new_id, '_checkbox_new');
						}

						if (defined('DOING_AJAX') && DOING_AJAX) {
							wp_die();
						}
					}

					add_action('wp_ajax_ajax_novelty', 'ajax_novelty_save');



					// Вывод лэйблов
					function insert_novelty_product()
					{
						global $product;
						$label_novelty = get_post_meta($product->get_ID(), '_checkbox_new', true);
						if ($label_novelty == 'yes') {
							return true;
						} else {
							return false;
						}
					}
				}

				// add_filter('woocommerce_checkout_fields', 'wtw_unset_checkout_fields', 25);
				// function wtw_unset_checkout_fields($fields)
				// {

				//     if (!get_sub_field('billing_first_name', 'options')) {
				//         unset($fields['billing']['billing_first_name']); // имя
				//     }
				//     if (!get_sub_field('billing_last_name', 'options')) {
				//         unset($fields['billing']['billing_last_name']); // фамилия
				//     }
				//     if (!get_sub_field('billing_phone', 'options')) {
				//         unset($fields['billing']['billing_phone']); // телефон
				//     }
				//     if (!get_sub_field('billing_email', 'options')) {
				//         unset($fields['billing']['billing_email']); // емайл
				//     }
				//     if (!get_sub_field('billing_company', 'options')) {
				//         unset($fields['billing']['billing_company']); // компания
				//     }
				//     if (!get_sub_field('billing_address_1', 'options')) {
				//         unset($fields['billing']['billing_address_1']); // адрес 1
				//     }
				//     if (!get_sub_field('billing_address_2', 'options')) {
				//         unset($fields['billing']['billing_address_2']); // адрес 2
				//     }
				//     if (!get_sub_field('billing_city', 'options')) {
				//         unset($fields['billing']['billing_city']); // город
				//     }
				//     if (!get_sub_field('billing_state', 'options')) {
				//         unset($fields['billing']['billing_state']); // регион, штат
				//     }
				//     if (!get_sub_field('billing_postcode', 'options')) {
				//         unset($fields['billing']['billing_postcode']); // почтовый индекс
				//     }
				//     if (!get_sub_field('order_comments', 'options')) {
				//         unset($fields['order']['order_comments']); // заметки к заказу
				//     }

				//     return $fields;
				// }

				if (get_sub_field('billing_country', 'options') || 1) {
					function default_country()
					{
						global $billing_country;
						$billing_country = get_sub_field('billing_country', 'options');
					}
					default_country();

					add_filter('default_checkout_billing_country', 'default_checkout_country');
					function default_checkout_country($country)
					{
						global $billing_country;
						return $billing_country;
					}
				}
			}
		}
	}
}
add_action('init', 'check_settings');


function add_custom_menu_page()
{
	add_submenu_page(
		'tools.php', // родительская страница
		'Редактор .htaccess и wp-config.php', // заголовок страницы
		'Редактор .htaccess и wp-config.php', // название страницы в меню
		'manage_options', // права пользователя
		'custom-menu-page', // идентификатор страницы
		'custom_menu_page_callback' // функция обработчика
	);
}
add_action('admin_menu', 'add_custom_menu_page');

function custom_menu_page_callback()
{
	?>
	<div class="wrap">
		<h1>Редактор .htaccess и wp-config.php</h1>
		<p>Здесь вы можете редактировать файлы .htaccess и wp-config.php</p>
		<h2>.htaccess</h2>
		<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
			<input type="hidden" name="action" value="edit_htaccess">
			<textarea name="htaccess" rows="10" cols="100"><?php echo file_get_contents(ABSPATH . '.htaccess'); ?></textarea>
			<br>
			<input type="submit" value="Сохранить" class="button-primary">
		</form>
		<h2>wp-config.php</h2>
		<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
			<input type="hidden" name="action" value="edit_wpconfig">
			<textarea name="wpconfig" rows="10" cols="100"><?php echo file_get_contents(ABSPATH . 'wp-config.php'); ?></textarea>
			<br>
			<input type="submit" value="Сохранить" class="button-primary">
		</form>
	</div>
<?php
}

function custom_menu_page_save_htaccess()
{
	if (isset($_POST['htaccess'])) {
		file_put_contents(ABSPATH . '.htaccess', stripslashes($_POST['htaccess']));
	}
	wp_redirect(admin_url('tools.php?page=custom-menu-page'));
	exit;
}
add_action('admin_post_edit_htaccess', 'custom_menu_page_save_htaccess');

function custom_menu_page_save_wpconfig()
{
	if (isset($_POST['wpconfig'])) {
		file_put_contents(ABSPATH . 'wp-config.php', stripslashes($_POST['wpconfig']));
	}
	wp_redirect(admin_url('tools.php?page=custom-menu-page'));
	exit;
}
add_action('admin_post_edit_wpconfig', 'custom_menu_page_save_wpconfig');

function search_context($value)
{
	$content = get_the_content();
	$search_query = get_search_query();
	$position = mb_stripos($content, $search_query);

	if ($position !== false) {
		$start = max(0, $position - $value);
		$end = min(mb_strlen($content), $position + $value + mb_strlen($search_query));
		$context = mb_substr($content, $start, $end - $start);
		$context = strip_tags($context);
		$context = str_replace($search_query, '<span class="search-word">' . $search_query . '</span>', $context);
		echo '...' . $context . '...';
	} else {
		the_excerpt();
	}
}

// YARPP thumbnail size

add_image_size('yarpp-thumbnail', 400, 400, true);

add_filter('excerpt_length', function () {
	return 25;
});

// Load more

add_action('wp_enqueue_scripts', 'post_load_more');
function post_load_more()
{
	wp_enqueue_script('loadmore', get_stylesheet_directory_uri() . '/js/loadmore.js', ['jquery'], filemtime(get_stylesheet_directory() . '/js/loadmore.js'), true);

	wp_localize_script('loadmore', 'siteConfig', [
		'ajaxUrl'    => admin_url('admin-ajax.php'),
		'ajax_nonce' => wp_create_nonce('loadmore_post_nonce'),
	]);
}

add_action('wp_ajax_nopriv_load_more', 'ajax_script_post_load_more');
add_action('wp_ajax_load_more', 'ajax_script_post_load_more');

// Add shortcode
add_shortcode('post_listings', 'post_script_load_more');

function ajax_script_post_load_more($initial_request = false)
{
	if (!$initial_request && !check_ajax_referer('loadmore_post_nonce', 'ajax_nonce', false)) {
		wp_send_json_error(__('Invalid security token sent.', 'text-domain'));
		wp_die('0', 400);
	}

	// Check if it's an ajax call.
	$is_ajax_request = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
		strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
	/**
	 * Page number.
	 * If get_query_var( 'paged' ) is 2 or more, its a number pagination query.
	 * If $_POST['page'] has a value which means its a loadmore request, which will take precedence.
	 */
	$page_no = get_query_var('paged') ? get_query_var('paged') : 0;
	$page_no = !empty($_POST['page']) ? filter_var($_POST['page'], FILTER_VALIDATE_INT) + 1 : $page_no;

	// Default Argument.
	$args = [
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 8, // Number of posts per page - default
		'paged'          => $page_no,
	];

	$query = new WP_Query($args);

	if ($query->have_posts()) :
		// Loop Posts.
		while ($query->have_posts()) : $query->the_post();

			get_template_part('template-parts/blog/post', 'card');

		endwhile;
	else :
		// Return response as zero, when no post found.
		wp_die();
	endif;

	wp_reset_postdata();

	/**
	 * Check if its an ajax call, and not initial request
	 */
	if ($is_ajax_request && !$initial_request) {
		wp_die();
	}
}

function post_script_load_more()
{

	// Initial Post Load.
?>
	<div class="posts mob" id="load-more-content">
		<?php
		ajax_script_post_load_more(true);
		?>
	</div>
	<div class="loadmore-wrapper" style="margin-block: 3rem;">
		<button class="more w-inline-block" id="load-more" data-page="1">
			<span id="loading-text">Show More</span>
		</button>
	</div>
	<?php
}

add_shortcode('post_listings', 'author_script_load_more');

function ajax_script_author_load_more($initial_request = false, $this_post_ID)
{
	if (!$initial_request && !check_ajax_referer('loadmore_post_nonce', 'ajax_nonce', false)) {
		wp_send_json_error(__('Invalid security token sent.', 'text-domain'));
		wp_die('0', 400);
	}

	// Check if it's an ajax call.
	$is_ajax_request = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
		strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
	/**
	 * Page number.
	 * If get_query_var( 'paged' ) is 2 or more, its a number pagination query.
	 * If $_POST['page'] has a value which means its a loadmore request, which will take precedence.
	 */
	$page_no = get_query_var('paged') ? get_query_var('paged') : 0;
	$page_no = !empty($_POST['page']) ? filter_var($_POST['page'], FILTER_VALIDATE_INT) + 1 : $page_no;

	// Default Argument.
	$args = [
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 8, // Number of posts per page - default
		'paged'          => $page_no,
		'meta_key'       => 'custom_test_user',
		'meta_query'     => $this_post_ID->ID
	];

	$query = new WP_Query($args);
	$max_pages = esc_attr($query->max_num_pages);

	if ($query->have_posts()) {
	?>
		<div style="display: none;" id="post-pagination" data-max-pages="<?php echo $max_pages ?>"></div>
	<?php
		// Loop Posts.
		while ($query->have_posts()) : $query->the_post();

			get_template_part('template-parts/blog/post', 'card');

		endwhile;
	} else {
		// Return response as zero, when no post found.
		wp_die();
	}

	wp_reset_postdata();

	/**
	 * Check if its an ajax call, and not initial request
	 */
	if ($is_ajax_request && !$initial_request) {
		wp_die();
	}
}

function author_script_load_more($this_post_ID)
{

	// Initial Post Load.
	?>
	<div class="posts mob" id="load-more-content">
		<?php
		ajax_script_author_load_more(true, $this_post_ID);
		?>
	</div>
	<div class="loadmore-wrapper" style="margin-block: 3rem;">
		<button class="more w-inline-block" id="load-more" data-page="1">
			<span id="loading-text">Show More</span>
		</button>
	</div>
<?php
}


add_shortcode('blogform', 'get_blog_from');

function get_blog_from()
{
	ob_start();
	get_template_part('template-parts/blog/post-form');
	return ob_get_clean();
}


// add_action('admin_init', 'author_templates');
// function author_templates()
// {
// 	add_post_type_support('author-user', page - attributes);
// }

/**
 * Change ACF field to be read-only.
 *
 * @param array $field Field attributes.
 *
 * @return array
 */
function legacyonline_acf_read_only_field($field)
{

	if ('upside_downs__' === $field['name']) {
		$field['disabled'] = true;
	}

	if ('hearts___' === $field['name']) {
		$field['disabled'] = true;
	}

	if ('thumb_ups___' === $field['name']) {
		$field['disabled'] = true;
	}

	return $field;
}

add_filter('acf/load_field', 'legacyonline_acf_read_only_field');

add_action('wp_ajax_add_likes', 'legacyonline_add_likes'); // wp_ajax_{ACTION HERE} 
add_action('wp_ajax_nopriv_add_likes', 'legacyonline_add_likes');

function legacyonline_add_likes()
{
	$upside_downs = get_field('upside_downs__', $_POST['post_id']);
	$hearts = get_field('hearts___', $_POST['post_id']);
	$thumb_ups = get_field('thumb_ups___', $_POST['post_id']);

	if (isset($_POST['post_id']) && isset($_POST['likes']) && isset($_POST['btn_id'])) {
		if ($_POST['btn_id'] === 'upside-down') {
			update_field('upside_downs__', (int)$upside_downs + 1, $_POST['post_id']);
		}

		if ($_POST['btn_id'] === 'heart') {
			update_field('hearts___', (int)$hearts + 1, $_POST['post_id']);
		}

		if ($_POST['btn_id'] === 'thumb-up') {
			update_field('thumb_ups___', (int)$thumb_ups + 1, $_POST['post_id']);
		}
	}

	die();
}

function changeTableOnPost($content)
{

	$regex = '/<table([^>]*)>([\s\S]*?)<\/table>/i';
	$matches = array();
	preg_match_all($regex, $content, $matches, PREG_SET_ORDER);

	foreach ($matches as $match) {
		$inner_tables = '';
		preg_match_all($regex, $match[2], $inner_tables, PREG_SET_ORDER);

		if (empty($inner_tables)) {
			$replacement = '<div class="table-responsive">' . $match[0] . '</div>';
			$content = str_replace($match[0], $replacement, $content);
		} else {
			$inner_html = wrap_outer_tables($match[2]);
			$replacement = '<table' . $match[1] . '>' . $inner_html . '</table>';
			$content = str_replace($match[0], $replacement, $content);
		}
	}

	return $content;
}

add_filter('the_content', 'changeTableOnPost');


function singlePost__try()
{
	$text = '
		<div class="singlePost__try">
			<div class="singlePost__try__title">Try 3 Live Classes for Free</div>
			<svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70" fill="none">
				<g clip-path="url(#clip0_870_545)">
					<path
						d="M36.5706 7.49378C36.7226 7.54851 36.8746 7.60323 37.0312 7.65962C37.5284 7.83911 38.0247 8.02103 38.521 8.203C38.8681 8.32909 39.2155 8.45465 39.5629 8.58022C40.434 8.89545 41.3042 9.21287 42.1743 9.53081C42.874 9.78621 43.5741 10.0401 44.2744 10.2938C45.252 10.6484 46.2293 11.004 47.2063 11.3604C48.5931 11.8661 49.981 12.3687 51.3693 12.8705C51.7657 13.0138 52.1622 13.1572 52.5586 13.3006C53.7314 13.7246 54.9042 14.1486 56.0772 14.5722C57.9379 15.2443 59.7982 15.9172 61.6576 16.5926C62.5068 16.901 63.3564 17.2082 64.2067 17.5137C64.6581 17.6762 65.1091 17.8401 65.5599 18.0044C65.7597 18.077 65.9598 18.149 66.1601 18.2203C68.2368 18.9605 68.2368 18.9605 68.8181 19.8257C69.0438 20.518 69.0273 21.3222 68.7187 21.986C67.8767 23.2146 65.6222 23.659 64.2583 24.0624C64.168 24.0624 64.0778 24.0624 63.9848 24.0624C63.8736 26.3741 63.7958 28.6845 63.755 30.9985C63.7353 32.0739 63.7056 33.147 63.6506 34.2212C63.259 39.8585 63.259 39.8585 65.7145 44.7134C66.7396 45.7647 67.8635 46.6953 69.0482 47.5604C69.6127 47.9827 69.9431 48.3492 70.0694 49.0589C70.072 49.1934 70.0746 49.3279 70.0774 49.4664C70.0832 49.5998 70.089 49.7333 70.095 49.8707C69.8545 50.9945 68.8403 51.7337 67.9983 52.4369C65.1627 54.723 65.1627 54.723 63.7776 57.9243C63.7109 58.9147 63.7717 59.9253 63.9385 60.9042C64.0186 61.4278 63.9922 61.6466 63.7349 62.1196C63.3478 62.5899 63.0583 62.8348 62.4809 63.0272C61.7127 63.0776 61.229 63.0535 60.5669 62.6171C60.1154 62.1531 59.9057 61.7377 59.7466 61.1132C59.7876 60.6654 59.7876 60.6654 59.8774 60.1738C60.0662 58.741 60.191 57.2277 59.3738 55.9626C58.1602 54.3924 56.6352 53.0527 55.1337 51.7641C55.0274 51.6727 54.9211 51.5813 54.8117 51.4871C54.7183 51.4083 54.6249 51.3296 54.5286 51.2484C53.969 50.6852 53.7717 50.1433 53.7309 49.3553C53.8443 48.3542 54.512 47.6936 55.2348 47.0311C55.4906 46.832 55.7519 46.6427 56.0153 46.4539C57.6912 45.2434 59.4036 43.8393 59.8485 41.7283C60.1955 39.4427 60.0838 37.0927 59.9858 34.7904C59.9445 33.7973 59.9293 32.8043 59.9157 31.8105C59.8873 29.7735 59.8279 27.7386 59.7466 25.703C59.6113 25.7527 59.4761 25.8024 59.3367 25.8536C58.836 26.0375 58.335 26.2208 57.834 26.404C57.6169 26.4834 57.4 26.5629 57.1831 26.6427C56.8717 26.7571 56.5601 26.871 56.2485 26.9847C56.1512 27.0206 56.0539 27.0565 55.9537 27.0935C55.266 27.3436 55.266 27.3436 54.9614 27.3436C54.9626 27.5142 54.9638 27.6848 54.9651 27.8605C54.9762 29.4697 54.9844 31.079 54.9897 32.6882C54.9926 33.5155 54.9965 34.3428 55.0027 35.17C55.0086 35.9688 55.0119 36.7674 55.0133 37.5662C55.0143 37.8705 55.0163 38.1749 55.0192 38.4793C55.0232 38.9064 55.0237 39.3334 55.0235 39.7605C55.0255 39.8857 55.0274 40.0108 55.0294 40.1398C55.0228 41.1857 54.722 41.9308 54.0215 42.7074C49.22 47.2107 41.8763 48.3877 35.5473 48.535C35.3706 48.5395 35.3706 48.5395 35.1903 48.5441C28.237 48.6958 19.8931 47.9125 14.5071 42.9771C13.3066 41.8075 13.3066 41.8075 13.2285 41.1363C13.2289 40.9798 13.2289 40.9798 13.2293 40.8201C13.2289 40.6997 13.2285 40.5793 13.2282 40.4553C13.2296 40.2588 13.2296 40.2588 13.2311 40.0583C13.2311 39.9196 13.2311 39.7808 13.231 39.6378C13.2312 39.1792 13.2333 38.7206 13.2355 38.2619C13.236 37.9439 13.2364 37.6259 13.2366 37.3079C13.2377 36.4709 13.2404 35.6339 13.2434 34.7968C13.2462 33.9427 13.2474 33.0886 13.2488 32.2345C13.2518 30.5586 13.2564 28.8828 13.2622 27.2069C13.1264 27.1668 13.1264 27.1668 12.988 27.1259C12.3828 26.946 11.7804 26.7662 11.1877 26.5481C11.0664 26.5037 10.945 26.4593 10.82 26.4135C10.6931 26.3666 10.5662 26.3196 10.4354 26.2712C10.2311 26.1962 10.2311 26.1962 10.0227 26.1197C9.58422 25.9585 9.14596 25.7966 8.70773 25.6346C8.40585 25.5233 8.10396 25.4119 7.80207 25.3005C7.0656 25.0286 6.3294 24.756 5.59329 24.4831C5.23183 24.3492 4.87023 24.2156 4.50857 24.0823C3.95383 23.8776 3.39979 23.6712 2.84592 23.4642C2.6898 23.4067 2.53369 23.3491 2.37284 23.2899C1.53012 22.9722 0.771608 22.6821 0.154265 22.0031C-0.130816 21.2587 -0.13633 20.4359 0.16281 19.6959C0.697438 19.0876 1.24697 18.7744 2.00424 18.5007C2.1415 18.4505 2.1415 18.4505 2.28154 18.3993C2.5917 18.2862 2.90251 18.175 3.21335 18.0638C3.43945 17.9819 3.66551 17.8998 3.89153 17.8176C4.5423 17.5814 5.19372 17.347 5.84523 17.1128C6.56961 16.8523 7.29359 16.5906 8.01761 16.329C9.17808 15.9099 10.3387 15.4911 11.4996 15.0731C13.5865 14.3216 15.6726 13.5678 17.7568 12.8087C20.4458 11.8295 23.1367 10.8554 25.8281 9.8827C26.8489 9.51374 27.8696 9.14441 28.8903 8.77498C29.3359 8.61372 29.7815 8.45247 30.227 8.29122C30.5138 8.18744 30.8005 8.08365 31.0872 7.97984C31.4837 7.83628 31.8802 7.69279 32.2768 7.54932C32.3948 7.50657 32.5128 7.46382 32.6344 7.41977C32.7425 7.38066 32.8507 7.34155 32.9621 7.30125C33.056 7.26727 33.1498 7.2333 33.2465 7.19829C34.4862 6.75684 35.3785 7.05222 36.5706 7.49378ZM33.7465 11.5404C33.6267 11.5833 33.5069 11.6261 33.3835 11.6703C33.2516 11.718 33.1197 11.7657 32.9839 11.8148C32.8451 11.8646 32.7064 11.9144 32.5634 11.9657C32.0995 12.1324 31.6359 12.2996 31.1723 12.4669C30.8449 12.5847 30.5175 12.7025 30.1901 12.8202C29.2365 13.1634 28.2832 13.5073 27.3299 13.8516C27.0756 13.9434 26.8213 14.0353 26.567 14.1271C24.2589 14.9605 21.9517 15.7964 19.6449 16.6335C19.134 16.8189 18.6231 17.0041 18.1122 17.1894C17.2661 17.4962 16.42 17.8033 15.574 18.1105C15.259 18.2249 14.9439 18.3393 14.6288 18.4536C12.5275 19.2159 10.4317 19.992 8.3403 20.7811C8.63534 21.0762 8.81658 21.1496 9.20411 21.2894C9.38948 21.3569 9.38948 21.3569 9.5786 21.4258C9.71401 21.4742 9.84942 21.5227 9.98894 21.5726C10.1302 21.6239 10.2715 21.6751 10.417 21.728C10.7231 21.8389 11.0293 21.9496 11.3356 22.0599C12.1551 22.3552 12.9737 22.6531 13.7925 22.9505C13.9581 23.0105 14.1236 23.0706 14.2942 23.1325C15.7246 23.6516 17.1516 24.1795 18.5771 24.7118C18.9276 24.8426 19.2782 24.9733 19.6287 25.1041C19.8747 25.1958 20.1207 25.2876 20.3667 25.3794C22.1434 26.0421 23.9216 26.701 25.6996 27.3604C25.971 27.461 26.2425 27.5617 26.514 27.6624C26.601 27.6947 26.6881 27.727 26.7777 27.7603C26.9517 27.8248 27.1256 27.8893 27.2996 27.9539C27.7249 28.1117 28.1504 28.2692 28.5761 28.4262C29.3401 28.7082 30.103 28.9922 30.8621 29.2872C31.1181 29.3866 31.3745 29.485 31.6309 29.5833C31.9487 29.7053 32.2658 29.8291 32.5821 29.9548C33.8283 30.4301 34.6144 30.2898 35.8288 29.8334C35.937 29.7937 36.0451 29.7539 36.1566 29.713C36.3942 29.6256 36.6317 29.5378 36.8691 29.4496C37.5404 29.2003 38.2129 28.9542 38.8852 28.7076C39.0316 28.6538 39.178 28.6 39.3288 28.5446C40.4916 28.1177 41.6564 27.6968 42.8223 27.2785C42.956 27.2305 42.956 27.2305 43.0925 27.1815C43.5503 27.0173 44.0082 26.8531 44.4661 26.689C47.8082 25.4911 51.1472 24.2848 54.4828 23.0689C54.7689 22.9646 55.055 22.8603 55.3411 22.7561C55.4775 22.7064 55.6139 22.6567 55.7544 22.6055C57.3114 22.0385 58.8707 21.4779 60.4301 20.9178C60.2178 20.4932 59.8048 20.4424 59.3781 20.2951C59.2806 20.2606 59.1831 20.226 59.0827 20.1904C58.8671 20.114 58.6513 20.0381 58.4354 19.9625C57.8264 19.7493 57.2186 19.5327 56.6106 19.3167C56.4788 19.27 56.347 19.2234 56.2112 19.1752C54.7569 18.6594 53.3073 18.1309 51.8576 17.6022C48.6688 16.4393 45.4769 15.2854 42.2835 14.1354C39.1366 13.0023 39.1366 13.0023 37.5826 12.4338C37.4726 12.3936 37.3625 12.3534 37.2491 12.3119C36.7638 12.1345 36.2787 11.9565 35.7939 11.7777C35.6344 11.7193 35.475 11.6609 35.3107 11.6007C35.1762 11.5511 35.0417 11.5015 34.9032 11.4504C34.4374 11.2973 34.1973 11.3782 33.7465 11.5404ZM17.5005 28.8475C17.4687 30.2725 17.4445 31.6973 17.4296 33.1226C17.4225 33.7844 17.4128 34.4461 17.3973 35.1078C17.3824 35.747 17.3743 36.3859 17.3707 37.0253C17.3682 37.2686 17.3633 37.512 17.3559 37.7552C17.2797 39.1091 17.2797 39.1091 17.7965 40.3104C18.142 40.5917 18.4741 40.8085 18.8676 41.0155C18.9543 41.0697 19.041 41.124 19.1303 41.1799C22.3654 43.1602 26.4964 43.8343 30.2153 44.16C30.3827 44.1752 30.5502 44.1903 30.7227 44.206C37.176 44.6983 44.7424 44.1958 50.1762 40.3319C50.2731 40.2806 50.3699 40.2292 50.4696 40.1764C50.7913 39.8532 50.7876 39.6126 50.7912 39.1679C50.7892 39.0659 50.7872 38.9638 50.7852 38.8586C50.7853 38.7505 50.7854 38.6425 50.7854 38.5311C50.7851 38.1738 50.7808 37.8165 50.7765 37.4592C50.7755 37.2115 50.7747 36.9638 50.7742 36.7161C50.7721 36.064 50.7667 35.412 50.7607 34.76C50.7551 34.0947 50.7526 33.4294 50.7498 32.764C50.744 31.4585 50.7346 30.153 50.7231 28.8475C48.166 29.7478 45.6097 30.6502 43.0596 31.5703C42.6302 31.7251 42.2006 31.8794 41.771 32.0337C40.4597 32.5049 39.1502 32.9796 37.8465 33.4714C37.5396 33.5863 37.2327 33.7011 36.9257 33.8159C36.6511 33.9194 36.3775 34.0254 36.1038 34.1315C34.0332 34.9064 32.7859 34.4484 30.7964 33.6925C30.5383 33.5964 30.2802 33.5005 30.022 33.4048C29.4502 33.1924 28.879 32.9787 28.3081 32.764C26.7643 32.1839 25.218 31.6109 23.6719 31.0371C23.1051 30.8267 22.5386 30.6156 21.9723 30.404C21.6143 30.2702 21.2563 30.1369 20.8982 30.0035C20.6524 29.9119 20.4068 29.8198 20.1613 29.7277C19.2826 29.4009 18.4028 29.1024 17.5005 28.8475ZM61.5153 46.872C61.4022 46.9865 61.289 47.1011 61.1725 47.2191C61.05 47.3425 60.9275 47.4659 60.8013 47.593C60.6719 47.7247 60.5425 47.8564 60.4131 47.9882C60.2826 48.12 60.1521 48.2517 60.0216 48.3834C59.7014 48.7068 59.3819 49.0308 59.063 49.3553C59.2662 49.8293 59.5356 50.1333 59.9014 50.494C60.0116 50.6032 60.1217 50.7125 60.2352 50.8251C60.3503 50.9379 60.4654 51.0507 60.584 51.1669C60.7001 51.2818 60.8162 51.3967 60.9359 51.5151C61.2224 51.7984 61.5096 52.0811 61.7973 52.3632C62.2712 52.1599 62.5753 51.8905 62.936 51.5247C63.0452 51.4145 63.1545 51.3044 63.2671 51.1909C63.3799 51.0758 63.4927 50.9607 63.6089 50.8422C63.7238 50.726 63.8387 50.6099 63.9571 50.4902C64.2404 50.2037 64.523 49.9165 64.8052 49.6288C64.6025 49.159 64.3363 48.8513 63.9763 48.4902C63.8674 48.3809 63.7585 48.2716 63.6462 48.1591C63.5324 48.0463 63.4185 47.9335 63.3012 47.8173C63.1874 47.7024 63.0735 47.5874 62.9562 47.4691C62.8473 47.3605 62.7384 47.2519 62.6262 47.1401C62.5263 47.0405 62.4263 46.9408 62.3234 46.8382C61.9563 46.5226 61.8755 46.5514 61.5153 46.872Z"
						fill="#F73C5C" />
				</g>
				<defs>
					<clipPath id="clip0_870_545">
						<rect width="70" height="70" fill="white" />
					</clipPath>
				</defs>
			</svg>
			<a href="#" class="buttonsale w-button btn__red" data-ix="pop-up-form" style="transition: 0.4s;">Try for free!</a>
		</div>
	';

	return $text;
}
add_shortcode('singlePost__try', 'singlePost__try');

function singlePost__question($atts)
{
	$default = array(
		'link' => '#',
	);
	$a = shortcode_atts($default, $atts);
	$text = '
		<div class="singlePost__question">
			<div class="singlePost__question__title">Have Academic Questions?</div>
			<div class="singlePost__question__text">Book your Personalized Consultation Today and Get
				Academic Guidance for you Child’s Success</div>
			<div class="singlePost__question__img">
				<img src="https://legacyonlineschool.com/wp-content/uploads/2024/10/image-129.jpg">
			</div>
	';
	if ($a['link'] != '#') :
		$text .= '<a href="' . $a['link'] . '" class="buttonsale w-button btn__red" style="transition: 0.4s;">Book now!</a>';
	else:
		$text .= '<a href="#" class="buttonsale w-button btn__red" data-ix="pop-up-form" style="transition: 0.4s;">Book now!</a>';
	endif;

	$text .= '</div>';

	return $text;
}
add_shortcode('singlePost__question', 'singlePost__question');

add_action('template_redirect', function () {
	if (is_category('без-рубрики')) {
		wp_redirect(home_url('/'), 301);
		exit;
	}
});

function validateTurnstile($token, $secret, $remoteip = null)
{
	$url = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

	$data = [
		'secret' => $secret,
		'response' => $token
	];

	if ($remoteip) {
		$data['remoteip'] = $remoteip;
	}

	$options = [
		'http' => [
			'header' => "Content-type: application/x-www-form-urlencoded\r\n",
			'method' => 'POST',
			'content' => http_build_query($data)
		]
	];

	$context = stream_context_create($options);
	$response = file_get_contents($url, false, $context);

	if ($response === FALSE) {
		return ['success' => false, 'error-codes' => ['internal-error']];
	}

	return json_decode($response, true);
}








//31.01.25 PRG система скрытия ссылок 

//чекбокс  для меню (отдельная страница во внешнем виде, не кастомайзер)
function my_menu_item_field($item_id, $item)
{
	$hide_link_prg = get_post_meta($item_id, '_hide_link_prg', true);
?>
	<div style="padding: 15px 0;">
		<input type="checkbox" name="hide_link_prg[<?php echo $item_id; ?>]" id="menu-item-desc-<?php echo $item_id; ?>" value="yes" <?= (esc_attr($hide_link_prg) == "yes" ? "checked" : ""); ?> />
		<label for="menu-item-desc-<?php echo $item_id; ?>" class="description">Вырезать для поисковых систем (PRG)</label>
		<input type="hidden" class="nav-menu-id" value="<?php echo $item_id; ?>" />
	</div>
<?php
}

//сохранение
add_action('wp_nav_menu_item_custom_fields', 'my_menu_item_field', 10, 2);

function save_hide_link_prg($menu_id, $menu_item_db_id)
{
	if (isset($_POST['hide_link_prg'][$menu_item_db_id])) {
		$sanitized_data = sanitize_text_field($_POST['hide_link_prg'][$menu_item_db_id]);
		update_post_meta($menu_item_db_id, '_hide_link_prg', $sanitized_data);
	} else {
		delete_post_meta($menu_item_db_id, '_hide_link_prg');
	}
}
add_action('wp_update_nav_menu_item', 'save_hide_link_prg', 10, 2);

include_once __DIR__ . '/class-prg_pattern.php';

$use_prg = new prg_pattern(); //класс обработки замены ссылок на PRG конструкцию

//apply_filters( 'sbi_feed_template_part', $file, $part, $settings );
//Для плагина инсты, перехват шаблонов на модифицированные под PRG
add_filter('sbi_feed_template_part', function ($file, $part, $settings) {

	if ($part == "footer") {
		return __DIR__ . '/sbi_custom_footer.php';
	}
	if ($part == "item") {
		return __DIR__ . '/sbi_custom_item.php';
	}
	if ($part == "header") {
		return __DIR__ . '/sbi_custom_header.php';
	}
	return $file;
}, 10, 3);
add_filter('acf/format_value/type=text', 'do_shortcode');



remove_shortcode('instagram-feed');
add_shortcode('instagram-feed', function () {
	return '';
});

add_shortcode('author-shortcode', function () {
	ob_start();
?>
	<section id="author_temlate" class="author">
		<div class="w-layout-blockcontainer container w-container">
			<style>
				#author_link_custom:hover {
					cursor: initial;
				}

				#author_temlate .author-handler>p {
					margin-bottom: 0;
					margin-bottom: 30px;
				}

				#author_small .author-link,
				#author_temlate .author-link {
					color: var(--dark-orange);
					font-size: 1.5rem;
					text-decoration: none;
				}

				#author_temlate .menubtn {
					width: 180px;
					color: #fff;
					text-align: center;
					border: 2px solid #fff;
					margin-right: 2%;
					font-size: 18px;
					font-weight: 700;
					line-height: 40px;
					text-decoration: none;
					position: relative;
				}

				#author_small .menubtn {
					color: #fff;
				}

				#author_small {
					display: none;
				}

				@media (max-width: 1024px) {
					#author_small {
						display: flex;
					}
				}
			</style>
			<div class="customlayout">
				<a href="#" id="author_link_custom" onlick="return false;">
					<div class="author-photo" style="top: 0;">
						<img src="<?php echo get_field('author_photo', get_the_ID())['url']; ?>" alt="Photo">
					</div>
				</a>

				<div class="author-handler">
					<p style="font-size: 1rem;color: #686868;"><?php echo get_field('about_author_title', get_the_ID()); ?></p>
					<div class="tatext">
						<div class="text-block-41">
							<a href="#" onlick="return false;" id="author_link_custom" class="author-link"><?php echo get_field('author_name', get_the_ID()) ?></a>
						</div>

						<div class="text-block-42">
							<?php echo get_field('autors_job_title', get_the_ID()); ?>
						</div>
					</div>

					<a href="#" class="menubtn a w-inline-block w-clearfix" data-ix="pop-up-form">
						<div class="text-block-6">Ask a question</div>
						<div class="arrowicon"></div>
					</a>
				</div>

				<div class="author-text">
					<div>
						<?php echo get_field('authors_content', get_the_ID()); ?>
					</div>
				</div>
			</div>
		</div>
	</section>
	<div id="author_small" class="post-author-small">
		<div class="post-author-small__avatar">
			<img src="<?php echo get_field('author_photo', get_the_ID())['url']; ?>" alt="Photo">
		</div>
		<div class="post-author-small__info">
			<div class="post-author-small__label"><?php echo get_field('about_author_title', get_the_ID()); ?></div>
			<div class="post-author-small__name">
				<a href="#" onlick="return false;" class="author-link" id="author_link_custom"><?php echo get_field('author_name', get_the_ID()) ?></a>
			</div>
			<div class="post-author-small__position"><?php echo get_field('autors_job_title', get_the_ID()); ?></div>
		</div>
		<div class="post-author-small__btn">
			<a href="#" class="menubtn a w-inline-block w-clearfix" data-ix="pop-up-form">Ask a question</a>
		</div>
	</div>
<?php
	return ob_get_clean();
});
add_shortcode('ap-calc', function ($atts) {
	ob_start();
	include_once __DIR__ . '/ap_calc/' . $atts['subject'] . '.php';
?>
	<blockquote><em>Disclaimer: This calculator is for informational purposes only and does not guarantee specific scores or outcomes. AP® score estimations are based on available data and subject-specific scoring trends, which may vary. Final scores are determined solely by the College Board. Users should not rely on this tool as a substitute for official resources or academic guidance.</em></blockquote>
<?php
	return ob_get_clean();
});

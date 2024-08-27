<?php
define( 'HOME_PAGE_ID', get_option( 'page_on_front' ) );
define( 'BLOG_ID', get_option( 'page_for_posts' ) );
define( 'POSTS_PER_PAGE', get_option( 'posts_per_page' ) );
/* INCLUD CUSTOM FUNCTIONS
   ========================================================================== */
// Recommended plugins installer
require_once 'include/plugins/init.php';
// Custom functionality
require_once 'include/core.php';
require_once 'include/acf/acf-settings.php';
require_once 'include/gutenberg.php';
//require_once 'include/woocommerce.php';
// require_once('include/cpt.php');
require_once('include/gutenberg.php');

//update image  size
// add_image_size( '2048x2048_cropped', '2048', '2048', true );

function set_default_image_sizes() {
	update_option( 'thumbnail_size_w', 400 );
	update_option( 'thumbnail_size_h', 400 );
	update_option( 'medium_size_w', 800 );
	update_option( 'medium_size_h', 800 );
	update_option( 'large_size_w', 2048 );
	update_option( 'large_size_h', 2048 );
}

add_action( 'after_switch_theme', 'set_default_image_sizes' );


/* REGISTER MENUS
   ========================================================================== */
register_nav_menus( array(
	'main_menu'   => 'Main navigation',
	'second_menu' => 'Second navigation',
	'foot_menu'   => 'Footer navigation'
) );

function wp_get_attachment( $attachment_id ) {

	$attachment = get_post( $attachment_id );
	return array(
		'alt' => get_post_meta( $attachment->ID, '_wp_attachment_image_alt', true ),
		'caption' => $attachment->post_excerpt,
		'description' => $attachment->post_content,
		'href' => get_permalink( $attachment->ID ),
		'src' => $attachment->guid,
		'title' => $attachment->post_title
	);
}


add_filter('wp_check_filetype_and_ext', 'ignore_upload_ext', 10, 4);
function ignore_upload_ext($checked, $file, $filename, $mimes)
{
    //we only need to worry if WP failed the first pass
    if (!$checked['type']) {
        //rebuild the type info
        $wp_filetype = wp_check_filetype($filename, $mimes);
        $ext = $wp_filetype['ext'];
        $type = $wp_filetype['type'];
        $proper_filename = $filename;
        //preserve failure for non-svg images
        if ($type && 0 === strpos($type, 'image/') && $ext !== 'svg') {
            $ext = $type = false;
        }
        //everything else gets an OK, so e.g. we've disabled the error-prone finfo-related checks WP just went through. whether or not the upload will be allowed depends on the <code>upload_mimes</code>, etc.
        $checked = compact('ext', 'type', 'proper_filename');
    }
    return $checked;
}

/**
 * Add file support for media
 *
 */
function svg_myme_types($mime_types)
{
    $mime_types['svg'] = 'image/svg+xml'; //Adding svg extension
    return $mime_types;
}

add_filter('upload_mimes', 'svg_myme_types', 1, 1);

//add_filter('acf/settings/show_admin', '__return_false');
function imgSvg($term_img)
{
    $url = $term_img;
    $arrContextOptions = array(
        "ssl" => array(
            "verify_peer" => false,
            "verify_peer_name" => false,
        ),
    );
    $response = file_get_contents($url, false, stream_context_create($arrContextOptions));
    echo $response;
}

function my_acf_admin_head() {
    ?>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            $('.layout').not('.clones .layout').addClass('-collapsed');
        });
    </script>
    <?php
}
add_action('acf/input/admin_head', 'my_acf_admin_head');

//validate input zip-code
function custom_validate_zipcode($result, $tag) {
    $tag = new WPCF7_FormTag($tag);

    if ($tag->name == 'your-zipcode') {
        $zipcode = $_POST[$tag->name];

        if (!preg_match('/^\d{5}(-\d{4})?$/', $zipcode)) {
            $result->invalidate($tag, "The zip code you entered was not recognized.");
        }
    }

    return $result;
}
add_filter('wpcf7_validate_text', 'custom_validate_zipcode', 10, 2);
add_filter('wpcf7_validate_text*', 'custom_validate_zipcode', 10, 2);

//reading_time
function reading_time() {
    global $post;
    $content = apply_filters('the_content', get_the_content());
    $content_clean = strip_tags($content);
    $word_count = str_word_count($content_clean);
    $readingtime = ceil($word_count / 180);
    $timer = " min read";
    $totalreadingtime = $readingtime . $timer;

    return $totalreadingtime;
}


//color category
function add_category_color_field($term) {
    $color = get_term_meta($term->term_id, 'category_color', true); ?>
    <tr class="form-field term-color-wrap">
        <th scope="row"><label for="category-color"><?php _e('Category Color', 'textdomain'); ?></label></th>
        <td>
            <input type="color" name="category_color" id="category-color" value="<?php echo esc_attr($color) ? esc_attr($color) : '#ffffff'; ?>">
        </td>
    </tr>
<?php }
add_action('category_edit_form_fields', 'add_category_color_field');

function save_category_color($term_id) {
    if (isset($_POST['category_color']) && $_POST['category_color'] !== '') {
        update_term_meta($term_id, 'category_color', sanitize_hex_color($_POST['category_color']));
    }
}
add_action('edited_category', 'save_category_color');


function custom_rewrite_rules()
{
    add_rewrite_rule(
        '^blog/category-([^/]+)/?$',
        'index.php?category_name=$matches[1]',
        'top'
    );
    add_rewrite_rule(
        '^blog/category-([^/]+)/page/([0-9]{1,})/?$',
        'index.php?category_name=$matches[1]&paged=$matches[2]',
        'top'
    );
    add_rewrite_rule(
        '^blog/category-([^/]+)/category-([^/]+)/?$',
        'index.php?category_name=$matches[2]',
        'top'
    );

}
add_action('init', 'custom_rewrite_rules', 10, 0);

function add_query_vars_filter($vars)
{
    $vars[] = "category";
    $vars[] = 'author_name';
    $vars[] = 'category_name';

    return $vars;
}

function custom_taxonomy_link($url, $term, $taxonomy)
{
    if ('category' === $taxonomy) {
        if ($term->parent) {
            $parent = get_term($term->parent, 'category');
            $url = str_replace('/category/' . $parent->slug . '/', '/blog/category-' . $parent->slug . '/category-', $url);
        } else {
            $url = str_replace('/category/', '/blog/category-', $url);
        }
    }
    return $url;
}

add_filter('term_link', 'custom_taxonomy_link', 10, 3);



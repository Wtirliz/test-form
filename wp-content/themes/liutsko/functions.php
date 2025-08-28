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
require_once('include/cpt.php');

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

add_filter('block_categories_all', function ($categories) {

    $my_category = array(
        array(
            'slug'  => 'tech-cargo',
            'title' => __('Tech Cargo Blocks', 'wpwp'),
            'icon'  => null,
        ),
    );

    // Об'єднання: спочатку твоя, потім інші
    return array_merge($my_category, $categories);
});

// check function exists
function wrap_default_blocks_with_container($content, $block) {
    if (is_singular('post')) {
        return $content;
    }
    $block_name = $block['blockName'];

    if (strpos($block_name, 'core/') === 0) {
        $exclude_blocks = array('core/list-item');
        if (!in_array($block_name, $exclude_blocks)) {
            $background_class = '';
            $background_style = '';

            if (preg_match('/class="[^"]*(has-[a-z0-9-]+-background-color)[^"]*"/i', $content, $matches)) {
                $background_class = ' ' . sanitize_html_class($matches[1]);
            }

            if (preg_match('/style="[^"]*background-color:([^;]+);?"/i', $content, $matches)) {
                $background_style = ' style="background-color:' . esc_attr(trim($matches[1])) . ';"';
            }

            $container_start = '<div class="default-container container-' . sanitize_html_class($block_name) . $background_class . '"' . $background_style . '><div class="row868">';
            $container_end = '</div></div>';
            $content = $container_start . $content . $container_end;
        }
    }

    return $content;
}

add_filter('render_block', 'wrap_default_blocks_with_container', 10, 2);

function with_fancybox($url, $target = '_self') {

    $is_modal = ($url === '#e-book-modal' || $url === '#sample-report-modal' || $url === '#contact-form-modal');

    if ($is_modal) {
        $href_attr = 'javascript:void(0)';
        $data_attrs = ' data-fancybox data-src="' . esc_attr($url) . '"';
    } else {
        $href_attr = esc_url($url);
        $data_attrs = '';
    }

    return 'href="' . $href_attr . '" target="' . esc_attr($target) . '"' . $data_attrs;
}
add_filter( 'wpcf7_special_mail_tags', function( $output, $name ) {
    $name = preg_replace( '/^_/', '', $name );

    if ( $name == 'current-date' ) {
        return date_i18n( 'Y-m-d' );
    }

    if ( $name == 'current-time' ) {
        return date_i18n( 'H:i' );
    }

    return $output;
}, 10, 2 );

// site-scroll.js вЂ“ РІР°С€ С„Р°Р№Р» СЃРѕ СЃРєСЂРёРїС‚РѕРј
add_filter('wpseo_breadcrumb_links', 'custom_author_breadcrumbs', 10, 2);
function custom_author_breadcrumbs($links) {
    if (is_author()) {

        array_pop($links);

        $blog_page_id = get_option('page_for_posts');
        if ($blog_page_id) {
            $links[] = array(
                'url' => get_permalink($blog_page_id),
                'text' => get_the_title($blog_page_id),
            );
        }

        $author_name = get_the_author();
        $links[] = array(
            'url' => '',
            'text' => $author_name,
        );
    }

    return $links;
}

require_once get_template_directory() . '/include/ajax-blog.php';

add_action('wp_ajax_load_more_posts', 'load_more_posts_ajax');
add_action('wp_ajax_nopriv_load_more_posts', 'load_more_posts_ajax');

function render_ajax_pagination($pagination_links_raw, $current_page) {
    if (empty($pagination_links_raw)) return '';

    return join('', array_map(function ($link) use ($current_page) {
        $label = trim(wp_strip_all_tags($link));
        $page_num = null;

        // Поточна сторінка <span aria-current="page" class="...">X</span>
        if (strpos($link, 'aria-current="page"') !== false && preg_match('/>(\d+)<\/span>/', $link, $m)) {
            $page_num = intval($m[1]);
        }

        elseif (preg_match('/href=[\'"][^\'"]*?[?&]paged=(\d+)/', $link, $m)) {
            $page_num = intval($m[1]);
        } elseif (preg_match('/href=[\'"][^\'"]*?\/page\/(\d+)/', $link, $m)) {
            $page_num = intval($m[1]);
        }

        // Якщо не знайдено – пропустити
        if (!$page_num) return '';

        // CSS класи
        $classes = ['ajax-page-link'];
        if (stripos($label, 'Previous') !== false) {
            $classes[] = 'prev-page-link';
        } elseif (stripos($label, 'Next') !== false) {
            $classes[] = 'next-page-link';
        } elseif ($page_num === $current_page) {
            $classes[] = 'current';
        }

        return '<a href="#" class="' . implode(' ', $classes) . '" data-page="' . $page_num . '">' . $label . '</a>';
    }, $pagination_links_raw));
}

add_filter('manage_edit-category_columns', function ($columns) {
    $columns['order'] = __('Order');
    return $columns;
});

add_filter('manage_category_custom_column', function ($content, $column_name, $term_id) {
    if ($column_name === 'order') {
        $order = get_field('order', 'category_' . $term_id);
        return esc_html($order);
    }
    return $content;
}, 10, 3);

function get_allowed_heading_tag( $tag, $default = 'h2' ) {

    $allowed_tags = ['h1','h2','h3','h4','h5','h6','p','div','span'];

    return in_array( $tag, $allowed_tags, true ) ? $tag : $default;
}

/* ========= A. CF7 + lead + Excerpt UTM ========= */



add_action('wpcf7_mail_sent', function ($contact_form) {
    $s = WPCF7_Submission::get_instance(); if(!$s) return;
    $p = $s->get_posted_data();            if(!$p) return;

    $get = function($k) use($p){ $v=$p[$k]??''; return is_array($v)?implode(', ', array_map('sanitize_text_field',$v)):sanitize_text_field($v); };

    // field form
    $name   = $get('your-name');
    $phone  = $get('user-phone');
    $e164   = $get('phone_e164');
    $email  = $get('your-email');
    $msg    = isset($p['your-message']) ? wp_kses_post($p['your-message']) : '';

    // UTM
    $utm = [
        'source'   => $get('utm_source'),
        'medium'   => $get('utm_medium'),
        'campaign' => $get('utm_campaign'),
        'term'     => $get('utm_term'),
        'content'  => $get('utm_content'),
        'referrer' => $get('utm_referrer'),
    ];

    $client_dt = $get('current_datetime');
    $server_dt = current_time('mysql');
    $form_title = $contact_form instanceof WPCF7_ContactForm ? $contact_form->title() : 'CF7';

    // title
    $post_title = sprintf('Лід: %s | %s | %s', $name ?: 'Без імені', ($e164 ?: $phone) ?: '—', $server_dt);

    // post CPT
    $lid_id = wp_insert_post([
        'post_type'   => 'lids',
        'post_status' => 'publish',
        'post_title'  => $post_title,
        'post_content'=> $msg,
    ], true);
    if (is_wp_error($lid_id)) { error_log('CF7→lids: '.$lid_id->get_error_message()); return; }

    // Excerpt: with UTM
    $excerpt = trim(sprintf(
        'UTM: src=%s | med=%s | camp=%s | term=%s | cont=%s | ref=%s',
        $utm['source'] ?: '-', $utm['medium'] ?: '-', $utm['campaign'] ?: '-',
        $utm['term'] ?: '-',   $utm['content'] ?: '-', $utm['referrer'] ?: '-'
    ));
    wp_update_post(['ID'=>$lid_id, 'post_excerpt'=>$excerpt]);

    // Мета
    update_post_meta($lid_id, 'lead_name',        $name);
    update_post_meta($lid_id, 'lead_phone',       $phone);
    update_post_meta($lid_id, 'lead_phone_e164',  $e164);
    update_post_meta($lid_id, 'lead_email',       $email);
    update_post_meta($lid_id, 'lead_message',     $msg);
    update_post_meta($lid_id, 'lead_form',        $form_title);
    update_post_meta($lid_id, 'lead_client_dt',   $client_dt);
    update_post_meta($lid_id, 'lead_server_dt',   $server_dt);
    update_post_meta($lid_id, 'lead_utm',         $utm);
});

/* ========= B. Meta-box ========= */
add_action('add_meta_boxes', function(){
    add_meta_box('lids_details', 'Дані ліда', function($post){
        $getm = fn($k)=>get_post_meta($post->ID,$k,true);
        $utm  = get_post_meta($post->ID,'lead_utm',true);
        ?>
        <table class="widefat striped">
            <tr><th>Ім’я</th><td><?php echo esc_html($getm('lead_name')); ?></td></tr>
            <tr><th>Телефон</th><td><?php echo esc_html($getm('lead_phone')); ?></td></tr>
            <tr><th>Телефон (E.164)</th><td><?php echo esc_html($getm('lead_phone_e164')); ?></td></tr>
            <tr><th>Email</th><td><?php echo esc_html($getm('lead_email')); ?></td></tr>
            <tr><th>Клієнтський час</th><td><?php echo esc_html($getm('lead_client_dt')); ?></td></tr>
            <tr><th>Час сервера</th><td><?php echo esc_html($getm('lead_server_dt')); ?></td></tr>
            <tr><th>Форма</th><td><?php echo esc_html($getm('lead_form')); ?></td></tr>
        </table>
        <?php if (is_array($utm)): ?>
            <h4 style="margin-top:1em">UTM</h4>
            <table class="widefat striped">
                <?php foreach($utm as $k=>$v): ?>
                    <tr><th><?php echo esc_html($k); ?></th><td><?php echo esc_html($v); ?></td></tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
        <?php
    }, 'lids', 'normal', 'high');
});

/* ========= C. Columns CPT 'lids' ========= */
add_filter('manage_edit-lids_columns', function($cols){
    $new = [];
    $new['cb']    = $cols['cb'];
    $new['title'] = __('Заголовок');
    $new['lead_phone_e164'] = 'Номер телефону';
    $new['lead_email']      = 'Email';
    $new['lead_client_dt']  = 'Дата (клієнт)';
    $new['utm_source']      = 'UTM source';
    $new['date'] = $cols['date'];
    return $new;
});

add_action('manage_lids_posts_custom_column', function($col, $post_id){
    if ($col === 'lead_phone_e164') {
        echo esc_html( get_post_meta($post_id,'lead_phone_e164',true) ?: get_post_meta($post_id,'lead_phone',true) );
    } elseif ($col === 'lead_email') {
        echo esc_html( get_post_meta($post_id,'lead_email',true) );
    } elseif ($col === 'lead_client_dt') {
        echo esc_html( get_post_meta($post_id,'lead_client_dt',true) );
    } elseif ($col === 'utm_source') {
        $utm = get_post_meta($post_id,'lead_utm',true);
        echo esc_html( is_array($utm) ? ($utm['source'] ?? '') : '' );
    }
}, 10, 2);

add_filter('manage_edit-lids_sortable_columns', function($cols){
    $cols['lead_phone_e164'] = 'lead_phone_e164';
    $cols['lead_email']      = 'lead_email';
    return $cols;
});
add_action('pre_get_posts', function($q){
    if (!is_admin() || !$q->is_main_query()) return;
    $orderby = $q->get('orderby');
    if ($orderby === 'lead_phone_e164') {
        $q->set('meta_key','lead_phone_e164'); $q->set('orderby','meta_value');
    } elseif ($orderby === 'lead_email') {
        $q->set('meta_key','lead_email'); $q->set('orderby','meta_value');
    }
});

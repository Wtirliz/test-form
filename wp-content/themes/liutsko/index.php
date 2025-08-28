<?php get_header();

$blog_page_id = get_option('page_for_posts');
$blog_page = get_post($blog_page_id);

if (is_home()) {
    get_template_part('/template-parts/blog/blog-page');
} else {
    get_template_part('/template-parts/blog/blog-category-page');
} ?>

<?php if ($blog_page) { ?>
    <div class="blog-page-content">
        <?php echo apply_filters('the_content', $blog_page->post_content); ?>
    </div>
<?php } ?>

<?php get_footer(); ?>
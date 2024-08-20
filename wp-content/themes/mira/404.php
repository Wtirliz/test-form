<?php get_header(); ?>
<div id="content" class="error-page">
    <main>
        <article>
            <h1><?php echo __("Oops! Something went wrong.", "mira") ?></h1>
            <p><?php echo __("Let’s go back and try again by following the link.", "mira") ?></p>
            <a href="/">
                <?php echo __("Go Back", "mira") ?>
            </a>
        </article>
    </main>
</div>
<?php get_footer(); ?>

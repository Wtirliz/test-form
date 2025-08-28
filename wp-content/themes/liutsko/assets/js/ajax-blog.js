jQuery(function ($) {
    function showLoader() {
        document.querySelector('.ajax-loader').style.display = 'flex';
    }

    function hideLoader() {
        document.querySelector('.ajax-loader').style.display = 'none';
    }
    $(document).on('click', '.ajax-posts-pagination a', function (e) {
        e.preventDefault();
        const page = $(this).data('page');
        const $wrap = $('.ajax-post-list-wrap');
        const author_id = $wrap.data('author-id');
        const term_id = $wrap.data('term-id');
        const taxonomy = $wrap.data('taxonomy');
        const bannerPostId = $wrap.data('banner-post');
        if (!page) {
            console.warn('No data-page attribute found');
            return;
        }
        $.ajax({
            url: ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: term_id ? 'load_category_posts' : (author_id ? 'load_author_posts' : 'load_more_posts'),
                page: page,
                term_id: term_id,
                taxonomy: taxonomy,
                banner_post: bannerPostId,
                author_id: author_id
            },
            beforeSend: function () {
                showLoader();
            },
            success: function (res) {
                hideLoader();
                if (res.success) {
                    $wrap.find('.ajax-posts-list').html(res.data.posts);
                    $wrap.find('.ajax-posts-pagination').html(res.data.pagination);

                    let path = window.location.pathname;

                    if (page === 1) {
                        path = path.replace(/\/page\/\d+\/?$/, '');
                    } else {
                        if (/\/page\/\d+/.test(path)) {
                            path = path.replace(/\/page\/\d+/, '/page/' + page);
                        } else {
                            path = path.replace(/\/$/, '') + '/page/' + page;
                        }
                    }

                    const newUrl = path + window.location.search + window.location.hash;
                    history.pushState(null, '', newUrl);

                    if (typeof wpcf7 !== 'undefined' && typeof wpcf7.init === 'function') {
                        document.querySelectorAll('.wpcf7 form').forEach(function(form) {
                            wpcf7.init(form);
                        });
                    }
                    $('html, body').animate({ scrollTop: $wrap.offset().top - 100 }, 400);

                }
            }
        });
    });
    let timeout;

    $('#search-input').on('input', function () {
        clearTimeout(timeout);
        const query = $(this).val();
        const $results = $('#search-results');

        if (query.length < 2) {
            $results.empty();
            return;
        }
        $results.html('<div class="results-load">Loading…<div>');

        timeout = setTimeout(function () {
            $.ajax({
                url: ajax_object.ajax_url,
                method: 'GET',
                data: {
                    action: 'blog_search',
                    s: query
                },
                success: function (results) {
                    if (Array.isArray(results) && results.length > 0) {
                        const items = results.map(post => `<li><a href="${post.url}">${post.title}</a></li>`).join('');
                        $results.html(`<ul class="results-list">${items}</ul>`);
                    } else {
                        $results.html('<div class="results-not-found">No results found.<div>');
                    }
                },
                error: function () {
                    $results.html('<div class="results-error">Error occurred while searching.<div>');
                }
            });
        }, 300);
    });

    $('.sts-search').on('submit', function(e) {
        e.preventDefault();
    });
});


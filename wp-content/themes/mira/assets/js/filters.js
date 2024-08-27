(function ($) {
    $(document).ready(function() {
        $(document).on('click', '.pagination a, .filter-wrapper-category a, .wrapper-child-list-category a', handleLinkClick);
        $(document).on('click', '.wp-pagenavi .load-more', handleLoadMoreClick);
    });

    function handleLinkClick(e) {
        e.preventDefault();
        fetchData($(this).attr('href'), function(newDoc) {
            replaceContent(newDoc);
            scrollToContentTop();
        });
    }

    function handleLoadMoreClick(e) {
        e.preventDefault();
        const lastPostBeforeLoadMore = $('.filter-wrapper .item-post').last();
        fetchData($(this).attr('href'), function(newDoc) {
            appendContent(newDoc);
            scrollToPost(lastPostBeforeLoadMore);
        });
    }


    function scrollToContentTop() {
        $('html, body').animate({
            scrollTop: $('.filter-wrapper').offset().top - 450
        }, 400);
    }

    function scrollToPost(postElement) {

        if ($('body').hasClass('post-type-archive-doctors')) {
            $('html, body').animate({
                scrollTop: postElement.offset().top - 40
            }, 400);
        } else {
            $('html, body').animate({
                scrollTop: postElement.offset().top + postElement.outerHeight() - 200
            }, 400);
        }
    }
    function updateBreadcrumbs(newDoc) {
        const newBreadcrumbs = newDoc.find('.breadcrumbs').html();
        if (newBreadcrumbs) {
            $('.breadcrumbs').html(newBreadcrumbs);
        }
    }
    function fetchData(url, contentHandler) {
        $.get(url, function(data) {
            const newDoc = $('<div>').append($.parseHTML(data));
            contentHandler(newDoc);
            updatePagination(newDoc);
            updateUrlAndTitle(url, newDoc);
            updateBreadcrumbs(newDoc);
            updateCategories(newDoc);
            updateSubCategories(newDoc);
            updateTestimonialCount(newDoc);
        }).fail();
    }

    function replaceOrAppendContent(newDoc, mode) {
        const target = $('.post-list.filter-wrapper');
        const newContent = newDoc.find('.post-list.filter-wrapper').html();
        if (mode === 'replace') {
            target.html(newContent);
        } else {
            target.append(newContent);
        }

        const loadMoreLink = newDoc.find('.load-more').attr('href');
        if (loadMoreLink) {
            if (!$('.load-more').length) {
                $('.right-load-more').append('<a href="' + loadMoreLink + '" class="load-more btn-alternate white-bg gradient-revers btn"><span>Load More</span></a>');
            }
            $('.load-more').attr('href', loadMoreLink);
        } else {
            $('.load-more').remove();
        }
    }

    function replaceContent(newDoc) {
        replaceOrAppendContent(newDoc, 'replace');
    }

    // function appendContent(newDoc) {
    //     replaceOrAppendContent(newDoc, 'append');
    // }
    function appendContent(newDoc) {
        const currentPosts = $('.post-list.filter-wrapper .item-post');

        replaceOrAppendContent(newDoc, 'append');

        const newPosts = $('.post-list.filter-wrapper .item-post').not(currentPosts);

        newPosts.addClass('post-more');

        const wrapper = $('<div>', { class: 'wrapper-posts-load-more' });
        const heading = $('<h3>').text('More articles');

        newPosts.wrapAll(wrapper);


        const bottomWrapper = $('<div>', { class: 'bottom-posts-load-more' });

        bottomWrapper.append(heading).append($('.wrapper-posts-load-more'));

        $('.post-list.filter-wrapper').append(bottomWrapper);

        $( ".bottom-posts-load-more" ).each(function( index ) {

            if ($(this).find('.wrapper-posts-load-more').length) {

            } else {
                $(this).remove();
            }
        });
    }




    function updatePagination(newDoc) {
        $('.pagenavi-wrapper').html(newDoc.find('.pagenavi-wrapper').html());
    }

    function updateUrlAndTitle(url, newDoc) {
        history.pushState({}, '', url);
        document.title = newDoc.find('title').text();
    }


    function getUrlParameter(name, url) {
        const results = /\/page\/(\d+)/.exec(url);
        return results === null ? '' : decodeURIComponent(results[1]);
    }

    function updateCategories(newDoc) {
        const newContent = newDoc.find('.filter-wrapper-category').html();
        const target = $('.filter-wrapper-category');
        target.html(newContent);
    }

    function updateSubCategories(newDoc) {
        const newContent = newDoc.find('.wrapper-child-list-category').html();
        const target = $('.wrapper-child-list-category');
        target.html(newContent);
    }
    function updateTestimonialCount(newDoc) {
        const newCount = newDoc.find('.count-testimonials').text();
        if (newCount) {
            $('.count-testimonials').text(newCount);
        }
    }

}(jQuery));

<?php
/**
 * Block Name: Map
 *
 * This is the template that displays Map.
 */
$mapText = get_field('text_map', 'options');
$locations = get_field('locations', 'options');
$text_modal = get_field( 'text_modal', 'options' );
$logo_modal = get_field( 'logo_modal', 'options' );
?>
<script src="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.js"></script>
<link href="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css" rel="stylesheet" />

<div class="map-wrapper">
    <div id="map"></div>
    <div class="row1670">
        <div class="map-controls">
            <button id="zoom-in" class="zoom-button">
                <svg width="20" height="21" viewBox="0 0 20 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9.99723 0.524414V20.5244M0 10.5272L20 10.5272" stroke="#171717" stroke-width="3"/>
                </svg>
            </button>
            <button id="zoom-out" class="zoom-button">
                <svg width="20" height="4" viewBox="0 0 20 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0 2.02442L20 2.02441" stroke="#171717" stroke-width="3"/>
                </svg>
            </button>
        </div>
        <div class="info-map">
            <span class="btn-show">
                <svg width="17" height="10" viewBox="0 0 17 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M7.5557 9.6024L-8.39349e-08 1.92021L1.88859 -6.60541e-07L8.5 6.72209L15.1114 -8.2553e-08L17 1.92021L9.4443 9.6024C9.19383 9.85698 8.85416 10 8.5 10C8.14584 10 7.80617 9.85698 7.5557 9.6024Z" fill="#A9A9A9"/>
                </svg>
            </span>
            <?php if( $mapText ) { ?>
                <div class="wys">
                    <?php echo $mapText; ?>
                </div>
            <?php } ?>
            <form id="zip-search-form">
                <label for="zip-search-input">
                    <input type="number" id="zip-search-input" placeholder="Your ZIP-code">
                    <div class="wrap-btn">
                        <div class="submit-button">
                            <input class="submit" type="submit" value="Submit">
                        </div>
                    </div>
                </label>
            </form>
            <?php if ($locations) { ?>
                <div class="result">
                    <h3 class="title_location">Locations Found</h3>
                    <ul id="location-list">
                        <?php foreach ($locations as $block_item) { ?>
                            <li style="display: none;" data-zip="<?php echo $block_item['zip_code'] ?>" data-x="<?php echo $block_item['x_coordinates'] ?>" data-y="<?php echo $block_item['y_coordinates'] ?>">
                                <?php if( $block_item['title'] ) { ?>
                                    <h3><?php echo $block_item['title'] ?></h3>
                                <?php } ?>
                                <?php if( $block_item['description'] ) { ?>
                                    <p><?php echo $block_item['description'] ?></p>
                                <?php } ?>
                                <span class="go-to-street-view link" style="cursor: pointer">
                                    <?php echo __('Go to Street View', 'mira'); ?>
                                </span>
                            </li>
                        <?php } ?>
                    </ul>
                    <div class="none-result" style="display: none">
                        <h3>
                            <?php echo __('It doesn’t look like Mira services your location at this time.', 'mira'); ?>
                        </h3>
                        <p>
                            <strong>
                                <?php echo __('Don’t see your location?', 'mira'); ?>
                            </strong>
                            <br>
                            <?php echo __('We might be coming to your area soon. Get in touch to learn more.', 'mira'); ?>
                        </p>
                        <?php echo do_shortcode( '[contact-form-7 id="67da5d6" title="location"]' ); ?>
                    </div>
                </div>
            <?php } ?>
            <div class="modal-thanks" id="m-thanks">
                <div class="modal-thanks_wrapper">
                    <div class="container">
                        <?php if ($logo_modal) { ?>
                            <div class="logo">
                                <img src="<?php echo $logo_modal; ?>" alt="logo">
                            </div>
                        <?php } ?>
                        <?php if ($text_modal) { ?>
                            <p><?php echo $text_modal; ?></p>
                        <?php } ?>
                        <div class="btn-global small" id="close">
                            Continue
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    mapboxgl.accessToken = 'pk.eyJ1IjoibWlyYXBlc3QiLCJhIjoiY20wMnB6dGltMDM3bzJqcHptOXVoc2J1YiJ9.eWziw_dAKGbmGsYOcJ1hwQ';

    const map = new mapboxgl.Map({
        container: 'map',
        style: 'mapbox://styles/mapbox/light-v10',
        center: [-84.3880, 33.7490],
        zoom: 11
    });

    map.scrollZoom.disable();

    document.getElementById('zoom-in').addEventListener('click', () => {
        map.zoomIn();
    });

    document.getElementById('zoom-out').addEventListener('click', () => {
        map.zoomOut();
    });

    const points = <?php echo json_encode($locations); ?>;

    points.forEach((point) => {
        const markerElement = document.createElement('div');
        markerElement.innerHTML = `
        <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="7.54297" cy="7.84375" r="7" fill="#35A8F3"/>
        </svg>
    `;
        markerElement.style.width = '15px';
        markerElement.style.height = '15px';

        new mapboxgl.Marker(markerElement)
            .setLngLat([point['x_coordinates'], point['y_coordinates']])
            .addTo(map);
    });

    document.getElementById('zip-search-form').addEventListener('submit', function(event) {
        event.preventDefault();
        const searchValue = document.getElementById('zip-search-input').value.toLowerCase();
        const locationList = document.getElementById('location-list').getElementsByTagName('li');
        let hasResults = false;
        const title = document.querySelector('.title_location');

        Array.from(locationList).forEach((item) => {
            const zip = item.getAttribute('data-zip');
            if (zip.includes(searchValue)) {
                title.style.display = 'block';
                item.style.display = 'block';
                hasResults = true;
            } else {
                title.style.display = 'block';
                item.style.display = 'none';
            }
        });

        const noneResult = document.querySelector('.none-result');
        if (hasResults) {
            noneResult.style.display = 'none';
        } else {
            noneResult.style.display = 'block';
            title.style.display = 'none';
        }
    });

    document.querySelectorAll('.go-to-street-view').forEach((span) => {
        span.addEventListener('click', function() {
            const parentLi = this.closest('li');
            const x = parentLi.getAttribute('data-x');
            const y = parentLi.getAttribute('data-y');

            map.flyTo({
                center: [x, y],
                zoom: 15,
                speed: 1.5,
                curve: 1,
                easing: function (t) {
                    return t;
                }
            });
        });
    });

</script>

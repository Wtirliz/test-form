<?php
/**
 * Block Name: Map
 *
 * This is the template that displays the Left text.
 */
$mapText = get_field('text_map', 'options');
$locations = get_field('locations', 'options');
?>
<script src="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.js"></script>
<link href="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css" rel="stylesheet" />
<style>
    #map {
        height: 100%;
        width: 100%;
        position: absolute;
    }
    .map-wrapper {
        padding-top: 30px;
        position: relative;
        min-height: 900px;
        display: flex;
        align-items: flex-end;
        justify-content: flex-start;
    }
    .info-map {
        padding: 20px;
        background: #ffffff;
        border-top-right-radius: 35px;
    }
    .map-wrapper .info-map {
        position: relative;
        z-index: 2;
    }
</style>

<div class="map-wrapper">
    <div id="map"></div>
    <div class="info-map">
        <?php if( $mapText ) { ?>
            <div class="wys">
                <?php echo $mapText; ?>
            </div>
        <?php } ?>
        <form id="zip-search-form">
            <label for="zip-search-input">
                <input type="number" id="zip-search-input" placeholder="Your ZIP-code">
                <input type="submit" value="Submit">
            </label>
        </form>
        <?php if ($locations) { ?>
            <div class="result">
                <ul id="location-list">
                    <?php foreach ($locations as $block_item) { ?>
                        <li style="display: none;" data-zip="<?php echo $block_item['zip_code'] ?>" data-x="<?php echo $block_item['x_coordinates'] ?>" data-y="<?php echo $block_item['y_coordinates'] ?>">
                            <?php if( $block_item['title'] ) { ?>
                                <h3><?php echo $block_item['title'] ?></h3>
                            <?php } ?>
                            <?php if( $block_item['description'] ) { ?>
                                <p><?php echo $block_item['description'] ?></p>
                            <?php } ?>
                            <span class="go-to-street-view" style="cursor: pointer">
                               <?php echo __('Go to Street View', 'mira'); ?>
                                <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M6.26212 6.42277L1.25225 11.4326L0 10.1804L4.38375 5.79664L0 1.41289L1.25225 0.160645L6.26212 5.17052C6.42815 5.3366 6.52142 5.56181 6.52142 5.79664C6.52142 6.03148 6.42815 6.25669 6.26212 6.42277Z" fill="#A9A9A9"/>
                                </svg>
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
                    <?php echo do_shortcode( '[contact-form-7 id="d5641cf" title="location"]' ); ?>

                </div>
            </div>
        <?php } ?>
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

    const points = <?php echo json_encode($locations); ?>;

    points.forEach((point) => {
        new mapboxgl.Marker()
            .setLngLat([point['x_coordinates'], point['y_coordinates']])
            .addTo(map);
    });

    document.getElementById('zip-search-form').addEventListener('submit', function(event) {
        event.preventDefault();
        const searchValue = document.getElementById('zip-search-input').value.toLowerCase();
        const locationList = document.getElementById('location-list').getElementsByTagName('li');
        let hasResults = false;

        Array.from(locationList).forEach((item) => {
            const zip = item.getAttribute('data-zip');
            if (zip.includes(searchValue)) {
                item.style.display = 'block';
                hasResults = true;
            } else {
                item.style.display = 'none';
            }
        });

        const noneResult = document.querySelector('.none-result');
        if (hasResults) {
            noneResult.style.display = 'none';
        } else {
            noneResult.style.display = 'block';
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

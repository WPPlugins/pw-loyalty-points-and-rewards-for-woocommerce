<?php

defined( 'ABSPATH' ) or exit;

$this_section = 'promos';

?>
<?php pwlpara_section_opening_tag( $this_section ); ?>
    <div id="pwlpara-section-promos-main">
        <p>
            <?php esc_html_e( 'Promotions are automatically applied to qualifying orders, helping you drive sales for specific products or categories.', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
        </p>
        <p>
            <?php esc_html_e( 'For example, you can offer 2X points on all purchases in a specific category or bonus points when customers buy certain products.', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
        </p>
        <p>
            <?php esc_html_e( 'Promotions are part of our Pro version, which provides additional tools to help you boost sales and engage customers more effectively.', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
        </p>
        <a href="https://www.pimwick.com/pw-loyalty-points-and-rewards-for-woocommerce/" class="button button-primary" target="_blank">
            <?php esc_html_e( 'Upgrade to Pro', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
        </a>
    </div>
</div>
<?php

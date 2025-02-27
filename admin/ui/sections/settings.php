<?php

defined( 'ABSPATH' ) or exit;

$this_section = 'settings';
$is_custom_url = !array_key_exists( pwlpar_logo_url(), pwlpar_default_logos() );

?>
<?php pwlpara_section_opening_tag( $this_section ); ?>
    <form id="pwlpara-settings-form" method="post" data-action="save_settings" data-preview-email="<?php echo esc_attr( get_option( 'admin_email' ) ); ?>">
        <fieldset>
            <div class="pwlpara-fieldset">
                <div class="pwlpara-fieldset-title">
                    <?php esc_html_e( 'Rewards program status', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
                </div>

                <div class="pwlpara-form-field">
                    <label>
                        <input type="checkbox" name="is_active" value="yes" <?php checked( pwlpar_is_active( 'edit' ) ); ?>>
                        <?php esc_html_e( 'Active', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
                    </label>
                </div>
            </div>
        </fieldset>

        <div id="pwlpara-settings-container">
            <div id="pwlpara-settings-fields-container">
                <fieldset>
                    <div class="pwlpara-fieldset">
                        <div class="pwlpara-form-field">
                            <label>
                                <?php esc_html_e( 'Program name', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?><br>
                                <input type="text" id="pwlpara-program-name" name="program_name" value="<?php echo esc_attr( pwlpar_program_name() ); ?>" style="width: 250px;" required>
                            </label>
                        </div>
                        <div class="pwlpara-form-field">
                            <label>
                                <?php esc_html_e( 'Image', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?><br>
                                <select id="pwlpara-program-logo-url" name="logo_url">
                                    <?php
                                        foreach ( pwlpar_default_logos() as $url => $name ) {
                                            ?>
                                            <option value="<?php echo esc_attr( $url ); ?>" <?php selected( pwlpar_logo_url(), $url ); ?>><?php echo esc_html( $name ); ?></option>
                                            <?php
                                        }
                                    ?>
                                    <option value="custom" <?php selected( $is_custom_url ); ?>><?php esc_html_e( 'Custom image', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?></option>
                                </select>
                            </label>
                        </div>

                        <div id="pwlpara-custom-logo-container" class="pwlpara-form-field <?php if ( !$is_custom_url ) { echo 'pwlpar-hidden'; } ?>">
                            <label>
                                <input id="pwlpara-custom-logo" type="text" name="custom_logo" value="<?php echo esc_attr( pwlpar_logo_url() ); ?>" style="width: initial;" />
                                <a href="#" id="pwlpara-custom-logo-button" class="button"><?php esc_html_e( 'Select image', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?></a>
                            </label>
                        </div>
                        <div class="pwlpara-form-field">
                            <label><?php esc_html_e( 'Primary color', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?></label><br>
                            <input id="pwlpara-primary-color" type="text" name="primary_color" value="<?php echo esc_attr( pwlpar_primary_color() ); ?>" data-default-color="<?php echo esc_html( pwlpar_primary_color_default() ); ?>">
                        </div>
                        <div class="pwlpara-form-field">
                            <label><?php esc_html_e( 'Secondary color', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?></label><br>
                            <input id="pwlpara-secondary-color" type="text" name="secondary_color" value="<?php echo esc_attr( pwlpar_secondary_color() ); ?>" data-default-color="<?php echo esc_html( pwlpar_secondary_color_default() ); ?>">
                        </div>
                        <div class="pwlpara-form-field">
                            <label><?php esc_html_e( 'Text color', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?></label><br>
                            <input id="pwlpara-text-color" type="text" name="text_color" value="<?php echo esc_attr( pwlpar_text_color() ); ?>" data-default-color="<?php echo esc_html( pwlpar_text_color_default() ); ?>">
                        </div>
                        <div class="pwlpara-form-field">
                            <label><?php esc_html_e( 'Background color', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?></label><br>
                            <input id="pwlpara-background-color" type="text" name="background_color" value="<?php echo esc_attr( pwlpar_background_color() ); ?>" data-default-color="<?php echo esc_html( pwlpar_background_color_default() ); ?>">
                        </div>
                    </div>
                </fieldset>
            </div>
            <div id="pwlpara-settings-preview">
                <?php
                    pwlpar_heading( array(
                        'is_rewards_member' => true,
                        'point_balance' => pwlpar_format_points( '12345' ),
                    ) );

                    pwlpar_offer( array(
                        'offer' => new PWLPAR_Offer(),
                        'balance' => PHP_INT_MAX,
                        'image_url' => '',
                        'description' => __( 'This is a sample offer description.', 'pw-loyalty-points-and-rewards-for-woocommerce' ),
                    ) );
                ?>
                <div class="pwlpara-preview-label">
                    <?php esc_html_e( 'This is only a preview. The site Theme might override the styles on the front end website.', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
                </div>
            </div>
        </div>

        <fieldset>
            <div class="pwlpara-fieldset">
                <span class="pwlpara-fieldset-title">
                    <?php esc_html_e( 'Earning points', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
                </span>
                <?php echo wp_kses_post( wc_help_tip( esc_html__( 'These amounts can be overridden by Category or by Product in the Pro version.', 'pw-loyalty-points-and-rewards-for-woocommerce' ) ) ); ?>

                <div class="pwlpara-form-field">
                    <?php echo wp_kses_post( get_woocommerce_currency_symbol() ); ?><input type="text" name="reward_value" class="pwlpara-reward-number wc_input_price" value="<?php echo esc_attr( pwlpar_format_price( pwlpar_reward_value() ) ); ?>">
                    <span>=</span>
                    <input type="number" name="reward_points" class="pwlpara-reward-number" min="1" step="1" value="<?php echo esc_attr( pwlpar_format_points( pwlpar_reward_points() ) ); ?>">
                    <span><?php esc_html_e( 'points', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?></span>
                </div>
                <div class="pwlpara-form-field">
                    <div>
                        <label>
                            <input type="checkbox" name="earning_excludes_coupons" value="yes" <?php checked( pwlpar_earning_excludes_coupons() ); ?>>
                            <?php esc_html_e( 'Points are calculated after coupons and discounts have been applied.', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
                        </label>
                    </div>
                    <div>
                        <label>
                            <input type="checkbox" name="earning_includes_tax" value="yes" <?php checked( pwlpar_earning_includes_tax() ); ?>>
                            <?php esc_html_e( 'Earn points on Tax', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
                        </label>
                    </div>
                    <div>
                        <label>
                            <input type="checkbox" name="earning_includes_shipping" value="yes" <?php checked( pwlpar_earning_includes_shipping() ); ?>>
                            <?php esc_html_e( 'Earn points on Shipping fees', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
                        </label>
                    </div>
                    <div>
                        <label>
                            <input type="checkbox" name="earning_excludes_on_sale" value="yes" <?php checked( pwlpar_earning_excludes_on_sale() ); ?>>
                            <?php esc_html_e( 'Exclude products that are on sale', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
                        </label>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset>
            <div class="pwlpara-fieldset">
                <div class="pwlpara-fieldset-title">
                    <?php esc_html_e( 'Bonus points', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
                </div>

                <div class="pwlpara-form-field">
                    <div>
                        <?php esc_html_e( 'Sign up bonus', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
                        <?php echo wp_kses_post( wc_help_tip( esc_html__( 'Points that are awarded to the customer when they initially sign up.', 'pw-loyalty-points-and-rewards-for-woocommerce' ) ) ); ?>
                    </div>
                    <div>
                        <input type="number" name="signup_bonus_points" class="pwlpara-reward-number" min="0" value="<?php echo esc_attr( pwlpar_signup_bonus_points() ); ?>">
                        <span><?php esc_html_e( 'points', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?></span>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset>
            <div class="pwlpara-fieldset">
                <div class="pwlpara-fieldset-title">
                    <?php esc_html_e( 'Enrollment', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
                </div>

                <div class="pwlpara-form-field">
                    <div>
                        <?php esc_html_e( 'Sign up page', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
                        <?php
                            /* translators: %s: is the Join Rewards Shortcode */
                            echo wp_kses_post( wc_help_tip( sprintf( esc_html__( 'Select a page that has the shortcode [%s] and this will be used as the sign up page.', 'pw-loyalty-points-and-rewards-for-woocommerce' ), PWLPAR_JOIN_SHORTCODE ) ) );
                        ?>
                    </div>
                    <?php
                        $join_page_id = '';
                        $join_page = pwlpar_get_join_page();
                        if ( !is_null( $join_page ) ) {
                            $join_page_id = $join_page->ID;
                            $option_display_name = sprintf(
                                /* translators: 1: page name 2: page ID */
                                __( '%1$s (ID: %2$s)', 'pw-loyalty-points-and-rewards-for-woocommerce' ),

                                $join_page->post_title,
                                $join_page_id
                            );
                        }
                    ?>
                    <select
                        name="join_page_id"
                        id="pwlpara-program-join-page-id"
                        style="min-width: 300px;"
                        class="wc-page-search"
                        data-placeholder="<?php echo esc_attr( 'Search for a page&hellip;', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>"
                        data-allow_clear="true"
                        >
                        <option value=""></option>
                        <?php if ( !is_null( $join_page ) ) { ?>
                            <option value="<?php echo esc_attr( $join_page_id ); ?>" selected="selected">
                            <?php echo esc_html( $option_display_name ); ?>
                            </option>
                        <?php } ?>
                    </select>
                    <a href="<?php echo esc_attr( get_edit_post_link( $join_page_id ) ); ?>" id="pwlpara-settings-join-page-edit-button" class="button button-secondary" style="<?php echo esc_attr( pwlpar_display_none( $join_page_id, '' ) ); ?>"><?php esc_html_e( 'Edit page', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?></a>
                </div>

                <div class="pwlpara-form-field">
                    <span><?php esc_html_e( 'Checkout call to action', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?></span>
                    <?php echo wp_kses_post( wc_help_tip( esc_html__( 'Shown to the customer during checkout if they are not signed in or not a member of the rewards program. HTML is allowed.', 'pw-loyalty-points-and-rewards-for-woocommerce' ) ) ); ?>
                    <div>
                        <textarea name="checkout_join_cta" class="pwlpara-offer-edit-textarea" rows="5"><?php echo esc_html( pwlpar_checkout_join_cta() ); ?></textarea>
                    </div>
                </div>
        </fieldset>

        <fieldset>
            <div class="pwlpara-fieldset">
                <span class="pwlpara-fieldset-title">
                    <?php esc_html_e( 'Rewards home page', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
                </span>
                <?php
                    /* translators: %s: is the Rewards Home Shortcode */
                    echo wp_kses_post( wc_help_tip( sprintf( esc_html__( 'Select a page that has the shortcode [%s] and this will be used as the rewards home page.', 'pw-loyalty-points-and-rewards-for-woocommerce' ), PWLPAR_HOME_SHORTCODE ) ) );
                ?>

                <div class="pwlpara-form-field">
                    <?php
                        $home_page_id = '';
                        $home_page = pwlpar_get_home_page();
                        if ( !is_null( $home_page ) ) {
                            $home_page_id = $home_page->ID;
                            $option_display_name = sprintf(
                                /* translators: 1: page name 2: page ID */
                                __( '%1$s (ID: %2$s)', 'pw-loyalty-points-and-rewards-for-woocommerce' ),
                                $home_page->post_title,
                                $home_page_id
                            );
                        }
                    ?>
                    <select
                        name="home_page_id"
                        id="pwlpara-program-home-page-id"
                        style="min-width: 300px;"
                        class="wc-page-search"
                        data-placeholder="<?php echo esc_attr( 'Search for a page&hellip;', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>"
                        data-allow_clear="true"
                        >
                        <option value=""></option>
                        <?php if ( ! is_null( $home_page ) ) { ?>
                            <option value="<?php echo esc_attr( $home_page_id ); ?>" selected="selected">
                            <?php echo esc_html( $option_display_name ); ?>
                            </option>
                        <?php } ?>
                    </select>
                    <a href="<?php echo esc_attr( get_edit_post_link( $home_page_id ) ); ?>" id="pwlpara-settings-home-page-edit-button" class="button button-secondary" style="<?php echo esc_attr( pwlpar_display_none( $home_page_id, '' ) ); ?>"><?php esc_html_e( 'Edit page', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?></a>
                </div>
            </div>
        </fieldset>

        <div id="pwlpara-settings-form-message"></div>
        <div id="pwlpara-settings-form-buttons-container">
            <input type="submit" class="button button-primary" value="<?php esc_html_e( 'Save Settings', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>">
        </div>

        <fieldset>
            <div class="pwlpara-fieldset">
                <a href="<?php echo esc_attr( pwlpara_advanced_settings_url() ); ?>"><?php esc_html_e( 'Advanced settings', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?></a>
            </div>
        </fieldset>

        <hr>

        <div class="pwlpara-pro-feature">
            <?php
                pwlpara_pro_feature_notice( 'settings', '225px', '225px' );
            ?>
            <fieldset>
                <div class="pwlpara-fieldset">
                    <div id="pwlpara-settings-categories-title" class="pwlpara-fieldset-title">
                        <?php esc_html_e( 'Offer categories', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
                    </div>

                    <div class="pwlpara-form-field">
                        <div>
                            <a href="#" id="pwlpara-create-category-button" class="button button-secondary"><?php esc_html_e( 'Add category', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?></a>
                        </div>
                        <div id="pwlpara-settings-categories-list">
                            <?php

                                $example_categories = array(
                                    __( 'Appetizers', 'pw-loyalty-points-and-rewards-for-woocommerce' ),
                                    __( 'Entrees', 'pw-loyalty-points-and-rewards-for-woocommerce' ),
                                    __( 'Desserts', 'pw-loyalty-points-and-rewards-for-woocommerce' ),
                                );

                                foreach ( $example_categories as $category ) {
                                    ?>
                                    <div class="pwlpara-settings-category">
                                        <div>
                                            <span class="pwlpara-settings-category-title"><?php echo esc_html( $category ); ?></span>
                                        </div>
                                        <div class="pwlpara-settings-category-buttons">
                                            <div class="pwlpara-settings-rename-category button"><?php echo esc_attr( 'Rename', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?></div>
                                            <div class="pwlpara-settings-delete-category button pwlpara-button-danger"><?php echo esc_attr( 'Delete', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?></div>
                                        </div>
                                    </div>
                                    <?php
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <div class="pwlpara-fieldset">
                    <div class="pwlpara-fieldset-title">
                        <?php esc_html_e( 'Points expiration', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
                    </div>

                    <div class="pwlpara-form-field">
                        <div>
                            <?php esc_html_e( 'Number of days before earned points expire. Leave blank for no automatic point expiration.', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
                        </div>
                        <div>
                            <input type="text" class="pwlpara-reward-number" min="0" value="365">
                        </div>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <div class="pwlpara-fieldset">
                    <div class="pwlpara-fieldset-title">
                        <?php esc_html_e( 'Bonus points', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
                    </div>

                    <div class="pwlpara-form-field">
                        <div>
                            <?php esc_html_e( 'Review bonus', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
                            <?php echo wp_kses_post( wc_help_tip( esc_html__( 'Points that are awarded to the customer when they leave a product review.', 'pw-loyalty-points-and-rewards-for-woocommerce' ) ) ); ?>
                        </div>
                        <div>
                            <input type="text" class="pwlpara-reward-number" value="<?php echo esc_attr( pwlpar_reward_points() * 150 ); ?>">
                            <span><?php esc_html_e( 'points', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?></span>
                        </div>
                    </div>

                    <div class="pwlpara-form-field">
                        <label>
                            <input type="checkbox" id="pwlpara-settings-birthday-bonus" value="yes" checked>
                            <?php esc_html_e( 'Enable birthday bonus', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
                        </label>
                        <?php echo wp_kses_post( wc_help_tip( esc_html__( 'Encourage your customers to return to your shop by providing bonus points during their birthday month.', 'pw-loyalty-points-and-rewards-for-woocommerce' ) ) ); ?>
                    </div>

                    <div id="pwlpara-settings-birthday-bonus-container">
                        <div class="pwlpara-form-field">
                            <label>
                                <?php esc_html_e( 'Birthday bonus points', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?><br>
                                <input type="number" id="pwlpara-settings-birthday-bonus-points" class="pwlpara-reward-number" value="<?php echo esc_attr( pwlpar_reward_points() * 300 ); ?>">
                            </label>
                        </div>

                        <div class="pwlpara-form-field">
                            <label>
                                <input type="checkbox" id="pwlpara-settings-birthday-points-same-month" value="yes" checked>
                                <?php esc_html_e( 'Current month will receive points', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?>
                                <?php echo wp_kses_post( wc_help_tip( esc_html__( 'When a customer joins the rewards program and the current month is their birth month, award the birthday bonus points without waiting until next year.', 'pw-loyalty-points-and-rewards-for-woocommerce' ) ) ); ?>
                            </label>
                        </div>

                        <div class="pwlpara-form-field">
                            <a href="<?php echo esc_attr( pwlpara_edit_email_url( 'pwlpar_birthday' ) ); ?>" class="button button-secondary"><?php esc_html_e( 'Edit email settings', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?></a>
                            <a href="#" class="pwlpara-settings-preview-email-button button button-secondary"><?php esc_html_e( 'Send preview email', 'pw-loyalty-points-and-rewards-for-woocommerce' ); ?></a>
                        </div>
                    </div>
                </div>
            </fieldset>
        </div>
    </form>
</div>
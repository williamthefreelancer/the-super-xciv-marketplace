<?php
/**
 * Super Ninety Four Admin Settings view.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

?>

<div class="wrap super-ninety-four-admin-dashboard">
    <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
    <form action="options.php" method="post">
        <?php
        settings_fields( 'super_ninety_four_settings' );
        do_settings_sections( 'super-ninety-four-settings' );
        submit_button();
        ?>
    </form>
</div>

<style>
.super-ninety-four-admin-dashboard {
    background: #FFFFFF;
    color: #0F172A;
    padding: 1.5rem;
    border-radius: 0.5rem;
}
.super-ninety-four-admin-dashboard h1 {
    color: #0F172A;
}
.button-primary {
    background: #0F172A !important;
    border-color: #0F172A !important;
}
</style>

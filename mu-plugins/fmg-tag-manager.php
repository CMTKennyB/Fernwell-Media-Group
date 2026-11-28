<?php
/**
 * Plugin Name: FMG Tag Manager
 * Description: Google Tag Manager, consent-gated via WPConsent (statistics / google-tag-manager). Production only; admins excluded.
 * Version:     2.0.0
 * Author:      Fernwell Media Group
 */

defined( 'ABSPATH' ) || exit;

define( 'FMG_GTM_CONTAINER_ID', 'GTM-KWXRS796' );

function fmg_tag_manager_enabled() {
	$enabled = 'production' === wp_get_environment_type()
		&& ! current_user_can( 'manage_options' )
		&& ! is_feed()
		&& ! is_embed();
	return (bool) apply_filters( 'fmg_tag_manager_enabled', $enabled );
}

function fmg_tag_manager_head() {
	if ( ! fmg_tag_manager_enabled() ) {
		return;
	}
	$id  = FMG_GTM_CONTAINER_ID;
	$src = 'https://www.googletagmanager.com/gtm.js?id=' . rawurlencode( $id );
	?>
<script type="text/plain" data-wpconsent-category="statistics" data-wpconsent-name="google-tag-manager" data-wpconsent-src="<?php echo esc_url( $src ); ?>" async></script>
<script type="text/plain" data-wpconsent-category="statistics" data-wpconsent-name="google-tag-manager">
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
</script>
	<?php
}
add_action( 'wp_head', 'fmg_tag_manager_head', 20 );

function fmg_tag_manager_body() {
	if ( ! fmg_tag_manager_enabled() ) {
		return;
	}
	$id  = FMG_GTM_CONTAINER_ID;
	$src = 'https://www.googletagmanager.com/ns.html?id=' . rawurlencode( $id );
	?>
<noscript><iframe src="<?php echo esc_url( $src ); ?>" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
	<?php
}
add_action( 'wp_body_open', 'fmg_tag_manager_body' );

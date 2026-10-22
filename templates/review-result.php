<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<main class="rf-review">
	<div class="rf-notice <?php echo $success ? 'rf-notice--success' : 'rf-notice--error'; ?>" role="status">
		<p><?php echo esc_html( $message ); ?></p>
	</div>
</main>

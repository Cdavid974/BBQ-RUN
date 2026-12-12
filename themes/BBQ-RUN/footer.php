<?php
/**
 * Pied de page minimal nécessaire à l'en-tête personnalisé.
 *
 * @package BBQ_RUN
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
			<?php do_action( 'astra_content_bottom' ); ?>
		</div>
	</div>
	<?php do_action( 'astra_content_after' ); ?>
</div>

<?php wp_footer(); ?>
</body>
</html>

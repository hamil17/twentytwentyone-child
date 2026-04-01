<?php
/**
 * Displays the site navigation.
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_One
 * @since Twenty Twenty-One 1.0
 */

?>

<?php if ( has_nav_menu( 'max_mega_menu_1' ) ) : ?>
	<nav id="top-navigation" class="top-navigation" aria-label="<?php esc_attr_e( 'Menu top', 'twentytwentyone' ); ?>">
	<?php
		wp_nav_menu(
			array(
				'theme_location' => 'max_mega_menu_1',
				'menu_class'     => 'menu-top-wrapper',
				'container_class'=> 'menu-top-container', 
				'container'      => 'nav', 
			)
		);
	?>
	</nav>
<?php endif; ?>

<?php if ( has_nav_menu( 'primary' ) ) : ?>
	<nav id="site-navigation" class="primary-navigation" aria-label="<?php esc_attr_e( 'Primary menu', 'twentytwentyone' ); ?>">
		
		<?php
			wp_nav_menu(
				array(
					'theme_location'  => 'primary',
					'menu_class'      => 'menu-wrapper',
					'container_class' => 'primary-menu-container',
					'items_wrap'      => '<ul id="primary-menu-list" class="%2$s">%3$s</ul>',
					'fallback_cb'     => false,
				)
			);
		?>
		<div class="no_desktop"> <?php echo get_custom_logo(); ?> </div>
		<div class="no_desktop">
			<a href="/?s=">
				<svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M19.03 18.0444C18.8878 17.9119 18.6998 17.8398 18.5055 17.8432C18.3112 17.8467 18.1258 17.9254 17.9884 18.0628C17.851 18.2002 17.7723 18.3856 17.7688 18.5799C17.7654 18.7742 17.8375 18.9622 17.97 19.1044L19.03 18.0444ZM21.47 22.6044C21.6122 22.7369 21.8002 22.809 21.9945 22.8056C22.1888 22.8022 22.3742 22.7235 22.5116 22.586C22.649 22.4486 22.7277 22.2632 22.7312 22.0689C22.7346 21.8746 22.6625 21.6866 22.53 21.5444L21.47 22.6044ZM21.75 11.5744C21.75 10.2284 21.4849 8.8955 20.9698 7.65191C20.4547 6.40832 19.6996 5.27837 18.7478 4.32657C17.796 3.37477 16.6661 2.61976 15.4225 2.10465C14.1789 1.58954 12.846 1.32442 11.5 1.32442V2.82442C13.8206 2.82442 16.0462 3.74629 17.6872 5.38723C19.3281 7.02818 20.25 9.25377 20.25 11.5744H21.75ZM11.5 1.32442C8.78153 1.32442 6.1744 2.40432 4.25216 4.32657C2.32991 6.24882 1.25 8.85595 1.25 11.5744H2.75C2.75 9.25377 3.67187 7.02818 5.31282 5.38723C6.95376 3.74629 9.17936 2.82442 11.5 2.82442V1.32442ZM1.25 11.5744C1.25 14.2929 2.32991 16.9 4.25216 18.8223C6.1744 20.7445 8.78153 21.8244 11.5 21.8244V20.3244C9.17936 20.3244 6.95376 19.4025 5.31282 17.7616C3.67187 16.1207 2.75 13.8951 2.75 11.5744H1.25ZM11.5 21.8244C14.2185 21.8244 16.8256 20.7445 18.7478 18.8223C20.6701 16.9 21.75 14.2929 21.75 11.5744H20.25C20.25 13.8951 19.3281 16.1207 17.6872 17.7616C16.0462 19.4025 13.8206 20.3244 11.5 20.3244V21.8244ZM17.97 19.1044L21.47 22.6044L22.53 21.5444L19.03 18.0444L17.97 19.1044Z" fill="#007EA8"/>
				</svg>
			</a>
		</div>
	</nav><!-- #site-navigation -->
	<?php
endif;





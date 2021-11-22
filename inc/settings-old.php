<?php

function bbppt_settings_page()
{
global $bbppt_settings;
	?>
	<Form method="post" action="options.php">
	<?php wp_nonce_field( 'settings', 'settings-nonce' ) ?>
	<?php settings_fields( 'bbppt_settings' );
	?>	
	
	<div class="wrap">
		<div id="upb-wrap" class="upb-help">
			<h2><?php _e('bbp Topics for Posts Settings', 'bbpress-post-topics'); ?></h2>
			<?php
			if ( ! isset( $_REQUEST['updated'] ) )
				$_REQUEST['updated'] = false;
			?>
			<?php if ( false !== $_REQUEST['updated'] ) : ?>
			<div class="updated fade"><p><strong><?php _e( 'Settings saved', 'bbpress-post-topics'); ?> ); ?></strong></p></div>
			<?php endif; ?>
			
			
			<?php
			 _e('The settings for this plugin are held in dashboard>settings>discussion - click ' , 'bbpress-post-topics'); 
			echo '<a href="' . admin_url( 'options-discussion.php#disallowed_keys' ) . '">' ;
			_e('here' , 'bbpress-post-topics'); 
			
			echo '</a>' ;
			?>
			
						
			<table class="form-table">
			
		<!-------------------------------Custom Post Settings ---------------------------------------->
		<?php
		
		$post_types = bbppt_get_cpt() ;
	if (count($post_types)>0) {
		
		
		
		
			?>
		
		<!-------------------------------Custom Post Settings ---------------------------------------->
		
		<h3> <?php _e('Customs Post Settings' , 'bbpress-post-topics'); ?> </h3>
		<p>
			<?php _e('You have custom post types - By default you can set topics to be used instead of discussions on post and/or pages.' , 'bbpress-post-topics'); ?>
		</p>
			
				
		<?php
		
	$post_types = bbppt_get_cpt() ;
		
	if (count($post_types)>1) {
	?>
	<p>
			<?php _e('This section lets you add <i>Topics for posts</i> to your custom post types' , 'bbpress-post-topics'); ?>
		</p>
	<?php
	}
	else {
	?>
	<p>
			<?php _e('This section lets you add <i>Topics for posts</i> to your custom post type' , 'bbpress-post-topics'); ?>
		</p>
	<?php
		
		
	}
	
	foreach ( $post_types  as $post_type ) {
		$name =  'bbppt_settings['.$post_type.']' ;
		$item = (!empty($bbppt_settings[$post_type]) ? $bbppt_settings[$post_type] : 0);
		$display_name = bbppt_get_custom_post_type_name ($post_type) ; 
		?>
		
		<tr valign="top">
			<td>
				<?php
				echo '<input name="'.$name.'" id="'.$item.'" type="checkbox" value="'.$post_type.'" class="code"  ' . checked($post_type,$item, false ) . ' /> '.$display_name ;
				?>				
			</td>
			</tr>
		
			<?php
      }
	  
	  ?>
	  	  
	  
	  </table>
	 <!-- save the options -->
	<p class="submit">
		<input type="submit" class="button-primary" value="<?php _e( 'Save changes', 'bbp-style-pack' ); ?>" />
	</p>
</form> 

<?php
	  
	}
}

// register the plugin settings
function bbppt_register_settings() {

	register_setting( 'bbppt_settings', 'bbppt_settings' );
}
	
//call register settings function
add_action( 'admin_init', 'bbppt_register_settings' );

function bbppt_settings_menu() {
	//allows filter for which capability can access the settings page - default = 'manage_options'
	$cap = apply_filters('bbppt_plugin_settings_capability','manage_options');
	// add settings page
	add_submenu_page('options-general.php', __('bbp Topics for Posts', 'bbpress-post-topics'), __('bbp Topics for Posts', 'bbpress-post-topics'), $cap, 'bbp-topics-for-posts-settings', 'bbppt_settings_page');
}
add_action('admin_menu', 'bbppt_settings_menu');

function bbppt_get_cpt()  {
	//get all custom post types
		
		$args = array(
       'public'   => true,
       '_builtin' => false,
    );
			
		$post_types = get_post_types( $args); 
	
	//remove the bbpress post types
		
	unset ($post_types['topic']) ;
	unset ($post_types['reply']) ;
	unset ($post_types['forum']) ;
	
return $post_types ;
}


//add a link to the discussion settings if CPT exist

		add_action ('bbppt_display_options_fields' , 'bbppt_display_link_to_cpt', 10 , 2 ) ;

function bbppt_display_link_to_cpt () {
	$post_types = bbppt_get_cpt() ;
	if (count($post_types)>0) {
	echo '<b>To add a Custom Post Type to bbPress Topics for Posts click <a href = "/wp-admin/options-general.php?page=bbp-topics-for-posts-settings">here</a></b>' ;
	}
	
	
}
?>
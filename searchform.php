<form role="search" method="get" class="searchform" action="<?php echo esc_url( site_url('/') ); ?>">
	<div class="timeliner-form">
		<label class="screen-reader-text" for="timeliner-search-field"><?php esc_html_e( 'Search for...', 'timeliner' ); ?></label>
		<input type="search" value="" name="s" id="timeliner-search-field" class="form-control" placeholder="<?php esc_attr_e( 'Search for...', 'timeliner' ); ?>">
		<button type="submit" class="btn btn-default submit_form" aria-label="<?php esc_attr_e( 'Search for...', 'timeliner' ); ?>"><i class="fa fa-search" aria-hidden="true"></i></button>
	</div>
</form>

<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Runs the plugin setup sequence.
 *
 * @return void
 */
function setup(): void {
	new Init();
	new Register_Blocks();
	new Render_Block();
	new Register_Meta();
	new MediaPress();
	new Mediapress_Authors();
	new Settings();
	new Utils();
	new Post_Terms();
	new Recipes();
	new Reviews();
	new Register_Block_Binding_Source();
	new Image_Lazy_Load();
	new Featured_Image_Preload();
	new Query_Loop_Filters();
	new Monetization();
	new Smart_Search();
}

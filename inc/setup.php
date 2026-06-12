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
	new Register_Meta();
	new MediaPress();
	new Settings();

	// Scaffolded filter stubs for every mediapress-core filter, grouped by module.
	// Each class hooks every filter in that module to a no-op stub method — replace
	// the method body to customise, or remove the matching add_filter() call to opt out.
	new Core_Filters();
	new Authors_Filters();
	new Checklist_Filters();
	new Comments_Filters();
	new Editor_Tabs_Filters();
	new Fields_Filters();
	new Media_Filters();
	new Revisions_Filters();
	new Workflow_Filters();
	new Live_Filters();
	new Ads_Filters();
	new Polls_Filters();
	new Slider_Filters();
	new Share_Button_Filters();
}

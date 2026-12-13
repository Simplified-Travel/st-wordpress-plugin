<?php
/**
 * The Design tab: how a site owner changes how the planner looks, with an AI assistant of their choice.
 *
 * The guide the assistant reads is docs/PLANNER-DESIGN-GUIDE.md, shipped inside the plugin so it always matches
 * the widget version that is installed.
 *
 * @package SimplifiedTravel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Where the guide is on this server (the assistant reads it from disk when it runs next to the site). */
function st_design_guide_path() {
	return dirname( ST_PLUGIN_FILE ) . '/docs/PLANNER-DESIGN-GUIDE.md';
}

/** The text the owner pastes into their assistant to begin. */
function st_design_prompt() {
	return sprintf(
		"Read the Simplified Travel planner design guide at %s first, and follow it.\n\nThen change how my trip planner looks on this WordPress site: ",
		st_design_guide_path()
	);
}

/** The tab's content. */
function st_render_design_tab() {
	$guide = plugins_url( 'docs/PLANNER-DESIGN-GUIDE.md', ST_PLUGIN_FILE );
	echo '<h2>' . esc_html__( 'Change how your planner looks', 'simplified-travel-planner' ) . '</h2>';
	echo '<p>' . esc_html__( 'How the planner works is set by Simplified Travel. How it looks is yours to change: colours, fonts, spacing and layout. An AI assistant can do it for you, and a plugin update will not undo it.', 'simplified-travel-planner' ) . '</p>';

	echo '<h3>' . esc_html__( 'What you need', 'simplified-travel-planner' ) . '</h3>';
	echo '<ul style="list-style:disc;margin-left:1.5em">';
	echo '<li>' . esc_html__( 'A copy of this site running on your computer (a staging copy, not the live site).', 'simplified-travel-planner' ) . '</li>';
	echo '<li>' . esc_html__( 'An AI coding assistant, such as Claude Code. Your web developer will know how to set one up.', 'simplified-travel-planner' ) . '</li>';
	echo '<li>' . esc_html__( 'The design guide below. It tells the assistant how the planner is built and what it must not break.', 'simplified-travel-planner' ) . '</li>';
	echo '</ul>';

	echo '<h3>' . esc_html__( 'Steps', 'simplified-travel-planner' ) . '</h3>';
	echo '<ol style="margin-left:1.5em">';
	echo '<li>' . esc_html__( 'Open your assistant on the folder of your local WordPress site.', 'simplified-travel-planner' ) . '</li>';
	echo '<li>' . esc_html__( 'Paste the starter text below, then say what you want in plain words. For example: "Make the buttons our dark green and use our brand font", or "Match the planner to our new home page" (attach a screenshot).', 'simplified-travel-planner' ) . '</li>';
	echo '<li>' . esc_html__( 'Look at the planner page on your local site, on a desktop and on a phone-sized window. Ask for changes until you are happy.', 'simplified-travel-planner' ) . '</li>';
	echo '<li>' . esc_html__( 'Your web developer copies the changed files to the live site, as with any theme change.', 'simplified-travel-planner' ) . '</li>';
	echo '</ol>';

	echo '<h3>' . esc_html__( 'Starter text for your assistant', 'simplified-travel-planner' ) . '</h3>';
	echo '<p><textarea id="st-design-prompt" class="large-text code" rows="4" readonly>' . esc_textarea( st_design_prompt() ) . '</textarea></p>';
	echo '<p><button type="button" class="button button-primary" id="st-copy-prompt">' . esc_html__( 'Copy starter text', 'simplified-travel-planner' ) . '</button> ';
	echo '<a class="button" href="' . esc_url( $guide ) . '" download>' . esc_html__( 'Download the design guide', 'simplified-travel-planner' ) . '</a> ';
	echo '<span id="st-copy-status" role="status"></span></p>';
	echo '<p class="description">' . esc_html__( 'If your assistant runs on a different computer from this server, download the guide and give it that file instead.', 'simplified-travel-planner' ) . '</p>';
	echo '<script>(function(){var b=document.getElementById("st-copy-prompt"),t=document.getElementById("st-design-prompt"),s=document.getElementById("st-copy-status");if(!b||!t)return;b.addEventListener("click",function(){t.focus();t.select();var ok=false;try{ok=document.execCommand("copy");}catch(e){}if(navigator.clipboard&&!ok){navigator.clipboard.writeText(t.value);ok=true;}s.textContent=ok?' . wp_json_encode( __( 'Copied.', 'simplified-travel-planner' ) ) . ':' . wp_json_encode( __( 'Press Ctrl+C (or Cmd+C) to copy.', 'simplified-travel-planner' ) ) . ';});})();</script>';

	echo '<h3>' . esc_html__( 'If something looks wrong', 'simplified-travel-planner' ) . '</h3>';
	echo '<p>' . esc_html__( 'Tell the assistant "undo that last change". It keeps a backup before every change. If the planner stops working altogether, contact Simplified Travel.', 'simplified-travel-planner' ) . '</p>';

	echo '<h3>' . esc_html__( 'Contact Simplified Travel for these', 'simplified-travel-planner' ) . '</h3>';
	echo '<ul style="list-style:disc;margin-left:1.5em">';
	echo '<li>' . esc_html__( 'Changes to the questions asked, the destination, or what the planner can do. These are planner settings, not design.', 'simplified-travel-planner' ) . '</li>';
	echo '<li>' . esc_html__( 'The planner breaking after a plugin update.', 'simplified-travel-planner' ) . '</li>';
	echo '</ul>';
}

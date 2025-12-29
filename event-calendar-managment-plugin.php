<?php 

/**
 * Plugin Name:       Event Calendar Managment Plugin
 * Plugin URI:        https://github.com/aniab46/event-calendar-managment-plugin
 * Description:       Handle all Event Calendar Managment operations.
 * Version:           1.0
 * Requires at least: 5.2
 * Requires PHP:      7.2
 * Author:            Muhammad Aniab
 * Author URI:        https://example.com
 * License:           GPL v2 or later
 * Text Domain:       event-calendar-managment-plugin
 * Domain Path:       /languages
 */

class ECMP_event_Calendar_Managment_Plugin {

    public function __construct(){
        add_action('init',[$this,'init']);
        $this->defined_function();
        $this->single_page_content_modify();

    }

    public function init(){

        $this->register_custom_post_type();
        include_once plugin_dir_path(__FILE__) .'include/admin/meta_box_manage.php';
        new eventcalendar\includeadmin\metabox\meta_box_manage();
        // Event calendar Page
        include plugin_dir_path( __FILE__ ) . 'include/admin/event_calendar_menu.php';
        new calendar_managment_event\Event_calendar_menu();
        
    }

    public function single_page_content_modify(){
        include_once plugin_dir_path( __FILE__ ) . 'include/user/single_event_page.php';
            if ( class_exists( 'calendar_managmentincludeUser\\Single_event_page' ) ) {
                new \calendar_managmentincludeUser\Single_event_page();
            }
    }
    public function register_custom_post_type(){
        $labels=[
            'name'=>'Events',
            'singular_name'=>'Event',
            'menu_name'=>'Event',
            'name_admin_bar'=>'Event',
            'add_new'=>'Add New',
            'add_new_item'=>'Add New Event',
            'view_item'=>'View Events',
            'all_items'=>'All Events',
            'add_new'=>'Add New Event'

        ];
        $arg=[
            'labels'=>$labels,
            'public'=> true,
            'has_archive'=>true,
            'supports'=>['title', 'editor','thumbnail'],
            'menu_icon'=>'dashicons-calendar'
        ];
        register_post_type( 'event',$arg);
    } 
    public function defined_function(){
        define('PLUGIN_VERSION','1.0');
        define('PLUGIN_DIR', plugin_dir_url( __FILE__ ) );
    }


}

new ECMP_event_Calendar_Managment_Plugin();
<?php

namespace calendar_managment_event;

class Event_calendar_menu {
    public function __construct() {
        add_action( 'admin_menu', [ $this, 'add_event_calendar_menu' ] );
        // Script enqueue
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_script_function' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_script_function' ] );
    }

    public function add_event_calendar_menu() {
        add_submenu_page(
            'edit.php?post_type=event',
            'Event Calendar',
            'Event Calendar',
            'manage_options',
            'event-calendar',
            [ $this, 'render_calendar_page' ]
        );
    }

    public function render_calendar_page() {
        $current_month=date('n');
        $current_month_name=date('F');
        $current_year=date('Y');
        $days_of_the_month=cal_days_in_month(CAL_GREGORIAN,$current_month,$current_year);
        $first_days_of_month_in_week=date('w', strtotime("$current_year-$current_month-01"));

        $arg=[
            'post_type'      => 'event',
            'posts_per_page' => -1,
            'meta_query'     => array(
                array(
                    'key'     => 'event_calendar_date',
                    'value'   => array( "$current_year-$current_month-01", "$current_year-$current_month-$days_of_the_month" ),
                    'compare' => 'BETWEEN',
                    'type'    => 'DATE',
                ),
            ),
        ];

        $event_data=new \WP_Query($arg);
        $events=[];
        wp_reset_postdata();
        while ( $event_data->have_posts()){
                $event_data->the_post();
                $events[]=[
                    'date'=>get_post_meta( get_the_ID(), 'event_calendar_date', true ),
                    'title'=>get_the_title(),
                    'url'=>get_permalink(),
                ];
        }
        echo '<div class="wrap">';
        echo '<div class="max-w-6xl mx-auto py-8">';
        echo '<h1 class="text-2xl font-semibold mb-1 text-center">Event Calendar</h1>';
        echo '<h2 class="text-sm text-gray-600 mb-6 text-center">'. esc_html($current_month_name) . ' ' . esc_html($current_year) .'</h2>';
        ?>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="grid grid-cols-7 divide-x border-t border-l">
                <div class="bg-gray-100 text-center font-medium p-3 border-b">Sun</div>
                <div class="bg-gray-100 text-center font-medium p-3 border-b">Mon</div>
                <div class="bg-gray-100 text-center font-medium p-3 border-b">Tue</div>
                <div class="bg-gray-100 text-center font-medium p-3 border-b">Wed</div>
                <div class="bg-gray-100 text-center font-medium p-3 border-b">Thu</div>
                <div class="bg-gray-100 text-center font-medium p-3 border-b">Fri</div>
                <div class="bg-gray-100 text-center font-medium p-3 border-b">Sat</div>
            </div>

            <div class="grid grid-cols-7 gap-0">
                <?php
                    for($i=0;$i<$first_days_of_month_in_week;$i++){
                        echo '<div class="min-h-24 p-4 border-b border-r bg-gray-50"></div>';
                    }

                    for($day=1;$day<=$days_of_the_month;$day++){
                        echo '<div class="min-h-24 p-4 border-b border-r">';
                        echo '<div class="text-sm font-medium">'. $day .'</div>';
                        echo '<div class="mt-2 space-y-1">';
                        foreach($events as $event){
                            if(date('j',strtotime($event['date']))==$day){
                                $url = esc_url($event['url']);
                                $title = esc_html($event['title']);
                                echo "<a class=\"block text-blue-600 text-xs hover:underline\" href='{$url}'>". $title ."</a>";
                            }
                        }
                        echo '</div>';
                        echo '</div>';

                        if(($day+$first_days_of_month_in_week)%7==0){
                            // nothing required; grid auto-wraps per 7 columns
                        }
                    }
                ?>
            </div>
        </div>

        <?php
        echo '</div>';
        echo '</div>';
    }
    

    public function enqueue_script_function( $hook = '' ) {
        $style_url  = plugins_url( 'assets/css/style.css', __FILE__ );
        $tailwind_cdn = 'https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css';

        // Admin submenu page
        if ( $hook === 'event_page_event-calendar' ) {
            wp_enqueue_style( 'ecmp-tailwind', $tailwind_cdn, array(), '2.2.19' );
            wp_enqueue_style( 'ecmp-calendar-style', $style_url, array( 'ecmp-tailwind' ), PLUGIN_VERSION );
        }

        // Frontend single event pages: enqueue Tailwind so the single event date badge is styled
        if ( ! is_admin() && function_exists( 'is_singular' ) && is_singular( 'event' ) ) {
            wp_enqueue_style( 'ecmp-tailwind', $tailwind_cdn, array(), '2.2.19' );
            wp_enqueue_style( 'ecmp-calendar-style', $style_url, array( 'ecmp-tailwind' ), PLUGIN_VERSION );
        }
    }
}
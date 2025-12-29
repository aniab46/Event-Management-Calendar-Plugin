<?php 

namespace calendar_managmentincludeUser;

class Single_event_page{
    public function __construct(){
        add_filter('the_content',[$this,'event_single_page_content']);
    }

    public function event_single_page_content($content){

        if ( is_single() && 'event' == get_post_type() ) {
        $post_id=get_the_ID(  );
        $event_date=get_post_meta($post_id, 'event_calendar_date',true);
        $eventstrtostm = strtotime($event_date);
        $event_day_month = $eventstrtostm ? date('j F Y', $eventstrtostm) : $event_date;
        $date_html = '<div class="mt-6 flex justify-center">'
            . '<span class="inline-block bg-gray-100 text-gray-800 px-3 py-1 rounded text-sm">' . esc_html( $event_day_month ) . '</span>'
            . '</div>';

        return $content. ''. $date_html;
        }
        return $content;
    }
}
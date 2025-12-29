<?php 

namespace eventcalendar\includeadmin\metabox;

class meta_box_manage{
    public function __construct(){
        add_action('add_meta_boxes',[$this,'add_date_picker_meta_box']);
        add_action('save_post',[$this, 'save_date_picker_meta_box']);
    }

     public function add_date_picker_meta_box(){

        add_meta_box(
            'event_calendar_id',
            'Event Calender',
            [$this,'metabox_show'],
            'event'
         );

    }

    public function metabox_show($post){
        $post_id=$post->ID;
        $event_date_meta=get_post_meta( $post_id, 'event_calendar_date', true );

        ?>
        <form action="" method="post">
            <?php wp_nonce_field('event_date_nonce_name', 'event_date_nonce_action') ?>
            <label for="birthday">Event Date:</label>
            <input type="date" id="event_date" name="event_date" value="<?php echo esc_attr( $event_date_meta ? date('Y-m-d', strtotime( $event_date_meta )) : '' ); ?>">
        </form>
        <?php
    }

    public function save_date_picker_meta_box($postid){

        $event_date=isset($_POST['event_date']) ? $_POST['event_date'] :'';

        update_post_meta( $postid, 'event_calendar_date', $event_date );
    }
}
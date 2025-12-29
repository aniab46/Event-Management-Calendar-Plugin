jQuery(document).on('click', '.cal-nav', function () {

    let month = parseInt(jQuery(this).data('month'));
    let year  = parseInt(jQuery(this).data('year'));

    if (month < 1) {
        month = 12;
        year--;
    }
    if (month > 12) {
        month = 1;
        year++;
    }

    jQuery.ajax({
        url: ecmp_ajax_object.ajax_url,
        type: 'POST',
        data: {
            action: 'calendar_ajax_action',
            month: month,
            year: year
        },
        beforeSend: function () {
            jQuery('#calendar-container').html('<p>Loading...</p>');
        },
        success: function (response) {
            jQuery('#calendar-container').html(response);
        }
    });
});

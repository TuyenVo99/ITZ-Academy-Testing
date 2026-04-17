<?php
/**
 * Plugin Name: ITZ Academy Integration Plugin
 * Plugin URI:  https://itz-academy.com/
 * Description: ITZ Academy Integration Plugin
 * Version:     1.0.0
 * Author:      langtukqs
 * Author URI:  https://www.upwork.com/freelancers/~01144c12c5fd1effc1
 * License:     GPLv2 or later
 * Text Domain: itz-academy-integration-plugin
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define constants.
define( 'ITZ_ACADEMY_INTEGRATION_PLUGIN_VERSION', '1.0.0' );
define( 'ITZ_ACADEMY_INTEGRATION_PLUGIN_FILE', __FILE__ );
define( 'ITZ_ACADEMY_INTEGRATION_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

define( 'ITZ_ACADEMY_INTEGRATION_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Enqueue frontend scripts & styles
 */
function itz_academy_integration_plugin_enqueue_assets() {
    wp_enqueue_style( 'itz_academy_camp', ITZ_ACADEMY_INTEGRATION_PLUGIN_URL . 'assets/css/style.css', array(), '1.0.' . strtotime(current_time('mysql')), 'all' );
    wp_enqueue_style( 'tailwind', ITZ_ACADEMY_INTEGRATION_PLUGIN_URL . 'assets/css/tailwind.min.css', array(), '1.0.' . strtotime(current_time('mysql')), 'all' );
    wp_enqueue_style( 'itz_card', ITZ_ACADEMY_INTEGRATION_PLUGIN_URL . 'assets/css/card.min.css', array(), '1.1', 'all' );
    wp_enqueue_style( 'jquery-ui', ITZ_ACADEMY_INTEGRATION_PLUGIN_URL . 'assets/css/jquery-ui.css', array(), '1.2', 'all' );
    wp_enqueue_style( 'jquery-ui-timepicker', ITZ_ACADEMY_INTEGRATION_PLUGIN_URL . 'assets/css/jquery.timepicker.min.css', array(), '1.1', 'all' );

    wp_enqueue_script( 'itz_card', ITZ_ACADEMY_INTEGRATION_PLUGIN_URL . 'assets/js/jquery.card.min.js', array( 'jquery' ), '1.1', true );
    wp_enqueue_script( 'sweetalert', ITZ_ACADEMY_INTEGRATION_PLUGIN_URL . 'assets/js/sweetalert.all.min.js', array( 'jquery' ), '1.1', true );
    wp_enqueue_script( 'jquery-ui-timepicker', ITZ_ACADEMY_INTEGRATION_PLUGIN_URL . 'assets/js/jquery.timepicker.min.js', array( 'jquery' ), '1.1', true );
    wp_enqueue_script( 'itz_academy_camp', ITZ_ACADEMY_INTEGRATION_PLUGIN_URL . 'assets/js/script.js', array( 'jquery' ), '1.0.' . strtotime(current_time('mysql')), true );
    wp_localize_script( 'itz_academy_camp', 'ajaxData', array('url' => admin_url('admin-ajax.php'), 'cart_url' => get_permalink(463), 'shop_url' => get_permalink(495), 'rental_url' => get_permalink(0), 'lesson_booking_url' => get_permalink(0)));
}
add_action( 'wp_enqueue_scripts', 'itz_academy_integration_plugin_enqueue_assets' );

/**
 * Enqueue admin scripts & styles (optional)
 */
function itz_academy_integration_plugin_admin_assets() {
    wp_enqueue_style(
        'itz_academy_integration_plugin_admin_style',
        ITZ_ACADEMY_INTEGRATION_PLUGIN_URL . 'assets/css/admin.css',
        [],
        '1.0.' . strtotime(current_time('mysql'))
    );

    wp_enqueue_script(
        'itz_academy_integration_plugin_admin_script',
        ITZ_ACADEMY_INTEGRATION_PLUGIN_URL . 'assets/js/admin.js',
        ['jquery'],
        '1.0.' . strtotime(current_time('mysql')),
        true
    );
}
add_action( 'admin_enqueue_scripts', 'itz_academy_integration_plugin_admin_assets' );

/**
 * Plugin activation
 */
function itz_academy_integration_plugin_activate() {
    // Optional: create DB tables, default settings, etc.
}
register_activation_hook( ITZ_ACADEMY_INTEGRATION_PLUGIN_FILE, 'itz_academy_integration_plugin_activate' );

/**
 * Plugin deactivation
 */
function itz_academy_integration_plugin_deactivate() {
    // Optional: cleanup or flush rewrite rules.
}
register_deactivation_hook( ITZ_ACADEMY_INTEGRATION_PLUGIN_FILE, 'itz_academy_integration_plugin_deactivate' );

/**
* Example shortcode: [itz_academy_training_inquiry_form_shortcode]
*/
function itz_academy_training_inquiry_form_shortcode_func() {
    $time = strtotime('now');

    ob_start(); ?>
        <div class="itz-w-full itz-max-w-2xl itz-mx-auto itz-p-6 itz-bg-white itz-rounded-lg itz-shadow-md">
            <h2 class="itz-text-2xl itz-font-bold itz-mb-4">Growth Fitness Training Inquiry</h2>
            <form action="<?php echo home_url() ?>" method="post" id="itz_academy_training_inquiry_form" class="itz-block itz-w-full">
                <div id="itz_location_search_loading" class="itz-absolute itz-top-0 itz-left-0 itz-right-0 itz-bottom-0 itz-p-8" style="display: none;">
                    <div class="itz-flex itz-justify-center itz-items-center">
                        <div class="itz-animate-spin itz-rounded-full itz-h-32 itz-w-32 itz-border-solid itz-border-b-2 itz-border-t-2 itz-border-r-0 itz-border-l-0 itz-border-gray-900"> </div>
                    </div>
                </div>
                <div class="itz-form-field-group itz-mb-5">
                    <div class="itz-form-label">Student Information</div>  
                    <div class="itz-form-group" id="itz_lesson_new_student_fields">
                        <div class="itz-form-field itz-form-field-half">
                            <label for="student_first_name">First Name:</label>
                            <input type="text" id="student_first_name" name="student_first_name" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0 leading-6" placeholder="" autocomplete="off" required>
                        </div>
                        <div class="itz-form-field itz-form-field-half">
                            <label for="student_last_name">Last Name:</label>
                            <input type="text" id="student_last_name" name="student_last_name" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0 leading-6" placeholder="" autocomplete="off" required>
                        </div>
                        <div class="itz-form-field itz-form-field-half">
                            <label for="student_dob">Date of Birth:</label>
                            <input type="date" id="student_dob" name="student_dob" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0 leading-6" placeholder="" autocomplete="off" required>
                        </div>
                        <div class="itz-form-field itz-form-field-half">
                            <label for="student_email">Email:</label>
                            <input type="email" id="student_email" name="student_email" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0 leading-6" placeholder="" autocomplete="off" required>
                        </div>
                        <div class="itz-form-field">
                            <label for="student_phone">Phone:</label>
                            <input type="text" id="student_phone" name="student_phone" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0 leading-6" placeholder="" autocomplete="off" required>
                        </div>
                        <div class="itz-form-field itz-form-field-half">
                            <div class="itz-checkbox-group" style="margin-top: 0;">
                                <input type="checkbox" name="session_sms_permission" id="session_sms_permission" checked="true">
                                <label for="session_sms_permission">You may contact me by text regarding session booking and updates. (Uncheck to opt out)</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="itz-mb-5 itz-mt-8">
                    <div class="itz-flex itz-flex-wrap itz-gap-20">
                        <div class="itz-form-field itz-form-field-half">
                            <label>Check All That Apply</label>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_inquiry_categories[]" id="itz_session_inquiry_categories_private_training" value="Private 1:1 Training">
                                <label for="itz_session_inquiry_categories_private_training" class="itz-mr-2">Private 1:1 Training</label>
                            </div>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_inquiry_categories[]" id="itz_session_inquiry_categories_group_sessions" value="Group Sessions">
                                <label for="itz_session_inquiry_categories_group_sessions" class="itz-mr-2">Group Sessions</label>
                            </div>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_inquiry_categories[]" id="itz_session_inquiry_categories_nutrition_coaching" value="Nutrition Coaching">
                                <label for="itz_session_inquiry_categories_nutrition_coaching" class="itz-mr-2">Nutrition Coaching</label>
                            </div>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_inquiry_categories[]" id="itz_session_inquiry_categories_online_coaching" value="Online Coaching">
                                <label for="itz_session_inquiry_categories_online_coaching" class="itz-mr-2">Online Coaching</label>
                            </div>
                        </div>
                        <div class="itz-form-field itz-form-field-half">
                            <label>Days You Are Available (Check At Least 2)</label>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_inquiry_days[]" id="itz_session_inquiry_days_monday" value="Mon">
                                <label for="itz_session_inquiry_days_monday" class="itz-mr-2">Monday</label>
                            </div>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_inquiry_days[]" id="itz_session_inquiry_days_tuesday" value="Tue">
                                <label for="itz_session_inquiry_days_tuesday" class="itz-mr-2">Tuesday</label>
                            </div>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_inquiry_days[]" id="itz_session_inquiry_days_wednesday" value="Wed">
                                <label for="itz_session_inquiry_days_wednesday" class="itz-mr-2">Wednesday</label>
                            </div>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_inquiry_days[]" id="itz_session_inquiry_days_thursday" value="Thu">
                                <label for="itz_session_inquiry_days_thursday" class="itz-mr-2">Thursday</label>
                            </div>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_inquiry_days[]" id="itz_session_inquiry_days_friday" value="Fri">
                                <label for="itz_session_inquiry_days_friday" class="itz-mr-2">Friday</label>
                            </div>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_inquiry_days[]" id="itz_session_inquiry_days_saturday" value="Sat">
                                <label for="itz_session_inquiry_days_saturday" class="itz-mr-2">Saturday</label>
                            </div>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_inquiry_days[]" id="itz_session_inquiry_days_sunday" value="Sun">
                                <label for="itz_session_inquiry_days_sunday" class="itz-mr-2">Sunday</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="itz-mb-5 itz-mt-8">
                    <div class="g-recaptcha" data-sitekey="6LeBioMsAAAAAH4oz920tmjKDrGIlaEi6R_pmNvJ"></div>
                </div>
                <div class="itz-mb-5">
                    <button type="submit" class="itz-mt-4 itz-cursor-pointer itz-bg-red-500 hover:itz-bg-red-700 itz-text-white itz-font-bold itz-py-2 itz-px-4 itz-rounded focus:itz-outline-none focus:itz-shadow-outline">Submit</button>
                </div>
            </form>
        </div>

        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        <script>
            jQuery(document).ready(function ($) {
                $('#itz_academy_training_inquiry_form').on('submit', function (e) {
                    e.preventDefault();

                    let categories = $("input[name='itz_session_inquiry_categories[]']:checked").map(function(){ return $(this).val(); }).get();
                    if (categories.length < 1) {
                        Swal.fire({
                            icon: 'warning',
                            title: "Warning!",
                            html: "Please select at least 1 category of interest."
                        });
                        return false;
                    }

                    let available_days = $("input[name='itz_session_inquiry_days[]']:checked").map(function(){ return $(this).val(); }).get();
                    if (available_days.length < 2) {
                        Swal.fire({
                            icon: 'warning',
                            title: "Warning!",
                            html: "Please select at least 2 day preferences."
                        });
                        return false;
                    }

                    // Check if reCAPTCHA is completed
                    if (grecaptcha.getResponse() === '') {
                        alert('Please complete the reCAPTCHA to submit the form.');
                        return;
                    }

                    // Send AJAX request
                    $.ajax({
                        cache: false,
                        type: "post",
                        url: 'https://itz-academy.com/wp-json/itz-lesson/v1/session-form',
                        data: {
                            sport: 'Athletic Performance',
                            player_first_name: $('#student_first_name').val(),
                            player_last_name: $('#student_last_name').val(),
                            dob: $('#student_dob').val(),
                            age: '',
                            email: $('#student_email').val(),
                            phone: $('#student_phone').val(),
                            applied_lessons: categories.join("||"),
                            available_days: available_days.join("||"),
                            session_sms_permission: $('#session_sms_permission').is(':checked') ? 'Yes' : 'No',
                        }, beforeSend: function(){
                            $('#itz_location_search_loading').show();
                        }, success: function (response) {
                            console.log('Response from server: ', response);
                            $('#itz_location_search_loading').hide();
                            Swal.fire({
                                icon: 'success',
                                title: "Success!",
                                html: "Your inquiry has been submitted successfully!"
                            });
                            $('#itz_academy_training_inquiry_form')[0].reset();
                            grecaptcha.reset();
                        },
                        error: function () {
                            $('#itz_location_search_loading').hide();
                            Swal.fire({
                                icon: 'error',
                                title: "Oops!",
                                html: "An error occurred while submitting your inquiry. Please try again later."
                            });
                        }
                    });
                });
            });
        </script>
    <?php return ob_get_clean();
}
add_shortcode( 'itz_academy_training_inquiry_form_shortcode', 'itz_academy_training_inquiry_form_shortcode_func' );

/**
* Example shortcode: [itz_academy_small_group_inquiry_form_shortcode]
*/
function itz_academy_small_group_inquiry_form_shortcode_func() {
    $time = strtotime('now');

    ob_start(); ?>
        <div class="itz-w-full itz-max-w-2xl itz-mx-auto itz-p-6 itz-bg-white itz-rounded-lg itz-shadow-md">
            <h2 class="itz-text-2xl itz-font-bold itz-mb-4">Small Group Inquiry</h2>
            <form action="<?php echo home_url() ?>" method="post" id="itz_academy_small_group_inquiry_form" class="itz-block itz-w-full">
                <div id="itz_location_search_loading" class="itz-absolute itz-top-0 itz-left-0 itz-right-0 itz-bottom-0 itz-p-8" style="display: none;">
                    <div class="itz-flex itz-justify-center itz-items-center">
                        <div class="itz-animate-spin itz-rounded-full itz-h-32 itz-w-32 itz-border-solid itz-border-b-2 itz-border-t-2 itz-border-r-0 itz-border-l-0 itz-border-gray-900"> </div>
                    </div>
                </div>
                <div class="itz-form-field-group itz-mb-5">
                    <div class="itz-form-label">Student Information</div>  
                    <div class="itz-form-group" id="itz_lesson_new_student_fields">
                        <div class="itz-form-field itz-form-field-half">
                            <label for="student_first_name">First Name:</label>
                            <input type="text" id="student_first_name" name="student_first_name" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0 leading-6" placeholder="" autocomplete="off" required>
                        </div>
                        <div class="itz-form-field itz-form-field-half">
                            <label for="student_last_name">Last Name:</label>
                            <input type="text" id="student_last_name" name="student_last_name" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0 leading-6" placeholder="" autocomplete="off" required>
                        </div>
                        <div class="itz-form-field itz-form-field-half">
                            <label for="student_dob">Date of Birth:</label>
                            <input type="date" id="student_dob" name="student_dob" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0 leading-6" placeholder="" autocomplete="off" required>
                        </div>
                        <div class="itz-form-field itz-form-field-half">
                            <label for="student_email">Email:</label>
                            <input type="email" id="student_email" name="student_email" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0 leading-6" placeholder="" autocomplete="off" required>
                        </div>
                        <div class="itz-form-field">
                            <label for="student_phone">Phone:</label>
                            <input type="text" id="student_phone" name="student_phone" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0 leading-6" placeholder="" autocomplete="off" required>
                        </div>
                        <div class="itz-form-field itz-form-field-half">
                            <div class="itz-checkbox-group" style="margin-top: 0;">
                                <input type="checkbox" name="session_sms_permission" id="session_sms_permission" checked="true">
                                <label for="session_sms_permission">You may contact me by text regarding session booking and updates. (Uncheck to opt out)</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="itz-mb-5 itz-mt-8">
                    <div class="itz-form-field">
                        <label>Days You Are Available (Check At Least 2)</label>
                        <div class="itz-checkbox-group">
                            <input type="checkbox" name="itz_session_inquiry_days[]" id="itz_session_inquiry_days_monday" value="Mon">
                            <label for="itz_session_inquiry_days_monday" class="itz-mr-2">Monday</label>
                        </div>
                        <div class="itz-checkbox-group">
                            <input type="checkbox" name="itz_session_inquiry_days[]" id="itz_session_inquiry_days_tuesday" value="Tue">
                            <label for="itz_session_inquiry_days_tuesday" class="itz-mr-2">Tuesday</label>
                        </div>
                        <div class="itz-checkbox-group">
                            <input type="checkbox" name="itz_session_inquiry_days[]" id="itz_session_inquiry_days_wednesday" value="Wed">
                            <label for="itz_session_inquiry_days_wednesday" class="itz-mr-2">Wednesday</label>
                        </div>
                        <div class="itz-checkbox-group">
                            <input type="checkbox" name="itz_session_inquiry_days[]" id="itz_session_inquiry_days_thursday" value="Thu">
                            <label for="itz_session_inquiry_days_thursday" class="itz-mr-2">Thursday</label>
                        </div>
                        <div class="itz-checkbox-group">
                            <input type="checkbox" name="itz_session_inquiry_days[]" id="itz_session_inquiry_days_friday" value="Fri">
                            <label for="itz_session_inquiry_days_friday" class="itz-mr-2">Friday</label>
                        </div>
                        <div class="itz-checkbox-group">
                            <input type="checkbox" name="itz_session_inquiry_days[]" id="itz_session_inquiry_days_saturday" value="Sat">
                            <label for="itz_session_inquiry_days_saturday" class="itz-mr-2">Saturday</label>
                        </div>
                        <div class="itz-checkbox-group">
                            <input type="checkbox" name="itz_session_inquiry_days[]" id="itz_session_inquiry_days_sunday" value="Sun">
                            <label for="itz_session_inquiry_days_sunday" class="itz-mr-2">Sunday</label>
                        </div>
                    </div>
                </div>
                <div class="itz-mb-5 itz-mt-8">
                    <div class="g-recaptcha" data-sitekey="6LeBioMsAAAAAH4oz920tmjKDrGIlaEi6R_pmNvJ"></div>
                </div>
                <div class="itz-mb-5">
                    <!-- <div class="itz-text-center"> -->
                        <button type="submit" class="itz-mt-4 itz-cursor-pointer itz-bg-red-500 hover:itz-bg-red-700 itz-text-white itz-font-bold itz-py-2 itz-px-4 itz-rounded focus:itz-outline-none focus:itz-shadow-outline">Submit</button>
                    <!-- </div> -->
                </div>
            </form>
        </div>

        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        <script>
            jQuery(document).ready(function ($) {
                $('#itz_academy_small_group_inquiry_form').on('submit', function (e) {
                    e.preventDefault();

                    let available_days = $("input[name='itz_session_inquiry_days[]']:checked").map(function(){ return $(this).val(); }).get();
                    if (available_days.length < 2) {
                        Swal.fire({
                            icon: 'warning',
                            title: "Warning!",
                            html: "Please select at least 2 day preferences."
                        });
                        return false;
                    }

                    // Check if reCAPTCHA is completed
                    if (grecaptcha.getResponse() === '') {
                        alert('Please complete the reCAPTCHA to submit the form.');
                        return;
                    }

                    // Send AJAX request
                    $.ajax({
                        cache: false,
                        type: "post",
                        url: 'https://itz-academy.com/wp-json/itz-lesson/v1/session-form',
                        data: {
                            sport: 'Athletic Performance - Small Group',
                            player_first_name: $('#student_first_name').val(),
                            player_last_name: $('#student_last_name').val(),
                            dob: $('#student_dob').val(),
                            age: '',
                            email: $('#student_email').val(),
                            phone: $('#student_phone').val(),
                            applied_lessons: 'Growth',
                            available_days: available_days.join("||"),
                            session_sms_permission: $('#session_sms_permission').is(':checked') ? 'Yes' : 'No',
                        }, beforeSend: function(){
                            $('#itz_location_search_loading').show();
                        }, success: function (response) {
                            console.log('Response from server: ', response);
                            $('#itz_location_search_loading').hide();
                            Swal.fire({
                                icon: 'success',
                                title: "Success!",
                                html: "Your inquiry has been submitted successfully!"
                            });
                            $('#itz_academy_small_group_inquiry_form')[0].reset();
                            grecaptcha.reset();
                        },
                        error: function () {
                            $('#itz_location_search_loading').hide();
                            Swal.fire({
                                icon: 'error',
                                title: "Oops!",
                                html: "An error occurred while submitting your inquiry. Please try again later."
                            });
                        }
                    });
                });
            });
        </script>
    <?php return ob_get_clean();
}
add_shortcode( 'itz_academy_small_group_inquiry_form_shortcode', 'itz_academy_small_group_inquiry_form_shortcode_func' );

/**
* Example shortcode: [itz_academy_growth_fitness_session_booking_form_shortcode]
*/
function itz_academy_growth_fitness_session_booking_form_shortcode_func() {
    session_start();
    $time = strtotime('now');

    $booking_materials_raw = wp_remote_get("https://itz-academy.com/wp-json/itz-lesson/v1/growth-session-external-booking-materials?time={$time}");
    $booking_materials_arr = $location_arr = $coach_arr = $private_session_types_arr = $group_session_types_arr = array();
    // Handle response error.
    if( !is_wp_error($booking_materials_raw) ) {
        $booking_materials_arr = json_decode( wp_remote_retrieve_body($booking_materials_raw), true );
        if (isset($booking_materials_arr['locations']) && is_array($booking_materials_arr['locations'])) {
            $location_arr = $booking_materials_arr['locations'];
        }
        if (isset($booking_materials_arr['coaches']) && is_array($booking_materials_arr['coaches'])) {
            $coach_arr = $booking_materials_arr['coaches'];
        }
        if (isset($booking_materials_arr['private_session_types']) && is_array($booking_materials_arr['private_session_types'])) {
            $private_session_types_arr = $booking_materials_arr['private_session_types'];
        }
        if (isset($booking_materials_arr['group_session_types']) && is_array($booking_materials_arr['group_session_types'])) {
            $group_session_types_arr = $booking_materials_arr['group_session_types'];
        }
    }

    ob_start(); ?>
        <div id="waf_itz_growth_fitness_session_search_form_wrapper" class="itz-w-full">
            <h2 class="itz-text-2xl itz-font-bold itz-mb-4">Book Your Private Training Session With Randy</h2>
            <form action="<?php echo home_url() ?>" method="post" id="waf_itz_growth_fitness_session_search_form" class="itz-block itz-w-full itz-relative" style="height: max-content;">
                <div id="itz_location_search_loading" class="itz-absolute itz-top-0 itz-left-0 itz-right-0 itz-bottom-0 itz-p-8" style="display: none;">
                    <div class="itz-flex itz-justify-center itz-items-center">
                        <div class="itz-animate-spin itz-rounded-full itz-h-32 itz-w-32 itz-border-solid itz-border-b-2 itz-border-t-2 itz-border-r-0 itz-border-l-0 itz-border-gray-900"> </div>
                    </div>
                </div>
                <div class="itz-form-field-group itz-mb-5">
                    <?php if (isset($_COOKIE['itz_player_id']) && !empty($_COOKIE['itz_player_id']) && isset($_COOKIE['itz_player_name']) && !empty($_COOKIE['itz_player_name'])): ?>
                        <div class="itz-form-label">Client Information</div>
                        <p style="margin: 0;">Logged as <?php echo $_COOKIE['itz_player_name']; ?>, <a href="#" id="itz_session_logout_btn">Logout</a></p>
                        <input type="hidden" name="itz_session_player_id" id="itz_session_player_id" value="<?php echo $_COOKIE['itz_player_id']; ?>">
                    <?php else: ?>
                        <div class="itz-form-label">Client Information <span>(Have An Account Already? <a href="#" id="itz_session_open_login_form_btn">Click Here</a>)</span></div>
                        <div class="itz-form-group">
                            <div class="itz-form-field itz-form-field-half">
                                <label for="player_first_name">First Name:</label>
                                <input type="text" id="player_first_name" name="player_first_name" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0 leading-6" placeholder="" autocomplete="off" required>
                            </div>
                            <div class="itz-form-field itz-form-field-half">
                                <label for="player_last_name">Last Name:</label>
                                <input type="text" id="player_last_name" name="player_last_name" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0 leading-6" placeholder="" autocomplete="off" required>
                            </div>
                            <div class="itz-form-field itz-form-field-half">
                                <label for="player_dob">Date of Birth:</label>
                                <input type="date" id="player_dob" name="player_dob" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0 leading-6" placeholder="" autocomplete="off" required>
                            </div>
                            <div class="itz-form-field itz-form-field-half">
                                <label for="player_email">Email:</label>
                                <input type="email" id="player_email" name="player_email" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0 leading-6" placeholder="" autocomplete="off" required>
                            </div>
                            <div class="itz-form-field">
                                <label for="player_phone">Phone:</label>
                                <input type="text" id="player_phone" name="player_phone" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0 leading-6" placeholder="" autocomplete="off" required>
                            </div>
                            <div class="itz-form-field">
                                <div class="itz-checkbox-group" style="margin-top: 0;">
                                    <input type="checkbox" name="player_sms_permission" id="player_sms_permission" checked="true">
                                    <label for="player_sms_permission">I give permission to text me about session scheduling</label>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <?php if (1 == 2): ?>
                    <div class="itz-mb-5">
                        <div class="itz-form-field">
                            <label for="itz_session_search_category">Category</label>
                            <select name="itz_session_search_category" id="itz_session_search_category" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" required>
                                <option value="">Select</option>
                                <option value="Athletic Performance - Private">Athletic Performance - Private</option>
                                <option value="Athletic Performance - Small Group">Athletic Performance - Small Group</option>
                            </select>
                        </div>
                    </div>
                <?php endif; ?>
                <input type="hidden" name="itz_session_search_private_session_type" id="itz_session_search_private_session_type" value="97">
                <input type="hidden" name="itz_session_search_session_time_range" id="itz_session_search_session_time_range" value="3600">
                <?php if (1 == 2): ?>
                    <div class="itz-mb-5" id="itz_session_search_private_session_type_wrapper">
                        <div class="itz-form-field">
                            <label for="itz_session_search_private_session_type">Session Type</label>
                            <select name="itz_session_search_private_session_type" id="itz_session_search_private_session_type" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" required>
                                <option value="">Select</option>
                                <?php foreach ($private_session_types_arr as $session_type): ?>
                                    <option value="<?php echo $session_type['id']; ?>"><?php echo $session_type['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="itz-mb-5" id="itz_session_search_private_session_time_range_wrapper">
                        <div class="itz-form-field">
                            <label for="itz_session_search_session_time_range">Time Range</label>
                            <select name="itz_session_search_session_time_range" id="itz_session_search_session_time_range" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" required>
                                <option value="">Select</option>
                                <option value="1800">30 Minutes</option>
                                <option value="2700">0.75 Hour</option>
                                <option value="3600">1 Hour</option>
                                <option value="5400">1.5 Hour</option>
                                <option value="6300">1.75 Hour</option>
                                <option value="7200">2 Hour</option>
                            </select>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if (1 == 2): ?>
                    <div class="itz-mb-5 itz-hidden" id="itz_session_search_group_session_type_wrapper">
                        <div class="itz-form-field">
                            <label for="itz_session_search_group_session_type">Session Type</label>
                            <select name="itz_session_search_group_session_type" id="itz_session_search_group_session_type" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" required>
                                <option value="">Select</option>
                                <?php foreach ($group_session_types_arr as $session_type): ?>
                                    <option value="<?php echo $session_type['id']; ?>"><?php echo $session_type['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="itz-mb-5">
                    <div class="itz-flex itz-flex-wrap itz-gap-20">
                        <div class="itz-form-field itz-form-field-half">
                            <label>Day Preferences (Check At Least 2)</label>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_search_days[]" id="itz_session_search_days_monday" value="monday">
                                <label for="itz_session_search_days_monday" class="itz-mr-2">Monday</label>
                            </div>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_search_days[]" id="itz_session_search_days_tuesday" value="tuesday">
                                <label for="itz_session_search_days_tuesday" class="itz-mr-2">Tuesday</label>
                            </div>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_search_days[]" id="itz_session_search_days_wednesday" value="wednesday">
                                <label for="itz_session_search_days_wednesday" class="itz-mr-2">Wednesday</label>
                            </div>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_search_days[]" id="itz_session_search_days_thursday" value="thursday">
                                <label for="itz_session_search_days_thursday" class="itz-mr-2">Thursday</label>
                            </div>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_search_days[]" id="itz_session_search_days_friday" value="friday">
                                <label for="itz_session_search_days_friday" class="itz-mr-2">Friday</label>
                            </div>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_search_days[]" id="itz_session_search_days_saturday" value="saturday">
                                <label for="itz_session_search_days_saturday" class="itz-mr-2">Saturday</label>
                            </div>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_search_days[]" id="itz_session_search_days_sunday" value="sunday">
                                <label for="itz_session_search_days_sunday" class="itz-mr-2">Sunday</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="itz-mb-5">
                    <div class="g-recaptcha" data-sitekey="6LeBioMsAAAAAH4oz920tmjKDrGIlaEi6R_pmNvJ"></div>
                </div>
                <div class="itz-mb-5">
                    <!-- <div class="itz-text-center"> -->
                        <button type="submit" class="itz-mt-4 itz-cursor-pointer itz-bg-red-500 hover:itz-bg-red-700 itz-text-white itz-font-bold itz-py-2 itz-px-4 itz-rounded focus:itz-outline-none focus:itz-shadow-outline">Next</button>
                    <!-- </div> -->
                </div>
            </form>
        </div>

        <div id="itz_growth_fitness_session_result_wrapper" class="itz-mb-5 itz-hidden">
            <p class="itz-text-center">
                <a id="itz_session_result_contact_button" class="et_pb_more_button et_pb_button itz-hidden" href="#">Not ready to choose a date today — I’d like someone to contact me to discuss options.</a>
            </p>
            <h4 class="itz-text-center">HERE IS WHAT WE HAVE AVAILABLE FOR YOU. JUST CLICK THE TIME THAT WORKS AND PROCEED THROUGH THE BOOKING PROCESS.</h4>
            <p class="itz-text-center itz-mb-3">Session: <span id="itz_session_result_name"></span></p>
            <div id="itz_growth_fitness_session_result_no_session_found" class="itz-mt-3 itz-hidden"><p class="itz-text-center">There is no available session.</p></div>
            <ul id="itz_session_result_container"></ul>
            <div class="itz-block itz-text-center"><a href="#" id="itz_session_result_show_more_btn" class="itz-hidden">Show More</a></div>
        </div>
        
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        <script>
            jQuery(document).ready(function ($) {
                $('#waf_itz_growth_fitness_session_search_form').on('submit', function(e) {
                    e.preventDefault();
                    let available_days = $("input[name='itz_session_search_days[]']:checked").map(function(){ return $(this).val(); }).get();
                    if (available_days.length < 2) {
                        Swal.fire({
                            icon: 'warning',
                            title: "Warning!",
                            html: "Please select at least 2 day preferences."
                        });
                        return false;
                    }

                    // session_type = '';
                    // if ($('#itz_session_search_category').val() == 'Athletic Performance - Private') {
                    //     session_type = $('#itz_session_search_private_session_type').val();
                    // } else if ($('#itz_session_search_category').val() == 'Athletic Performance - Small Group') {
                    //     session_type = $('#itz_session_search_group_session_type').val();
                    // }

                    $.ajax({
                        cache: false,
                        type: "post",
                        url: 'https://itz-academy.com/wp-json/itz-lesson/v1/session-form-and-coaches-availabilities',
                        data: {
                            sport: 'Athletic Performance - Private',
                            player_id: $('#itz_session_player_id').val(),
                            player_first_name: $('#player_first_name').val(),
                            player_last_name: $('#player_last_name').val(),
                            player_dob: $('#player_dob').val(),
                            player_email: $('#player_email').val(),
                            player_phone: $('#player_phone').val(),
                            player_sms_permission: $('#player_sms_permission').is(':checked') ? 'Yes' : 'No',
                            session_type: $('#itz_session_search_private_session_type').val(),
                            time_range: $('#itz_session_search_session_time_range').val(),
                            available_days: available_days,
                            g_recaptcha_response: grecaptcha.getResponse()
                        }, beforeSend: function(){
                            $('#itz_location_search_loading').show();
                        }, success: function (response) {
                            if (response.status == 'success') {
                                console.log(response);
                                if (response.session_availabilites && response.session_availabilites.length > 0) {
                                    $('#itz_session_result_container').empty();
                                    $('#itz_session_result_name').text(response.session_type_name);
                                    $.each(response.session_availabilites, function(index, session) {
                                        let item_name = session.day + ", " + session.start + " - " + session.short_end + " w/ " + session.coach_name + ".";
                                        let session_html = '<li class="' + (index >= 5 ? ' itz-hidden' : '') + '" data-index="' + index + '">' +
                                                                '<a href="#" class="itz_session_booking_item" ' +
                                                                    'data-sport="' + response.sport + '" ' +
                                                                    'data-package-ids="' + response.package_ids + '" ' +
                                                                    'data-package-booking-id="' + response.package_booking_id + '" ' +
                                                                    'data-session-type="' + response.session_type + '" ' +
                                                                    'data-session-range="' + response.session_range + '" ' +
                                                                    'data-session-price="' + response.session_price + '" ' +
                                                                    'data-player-id="' + response.player_id + '" ' +
                                                                    'data-player-name="' + response.player_name + '" ' +
                                                                    'data-coach-id="' + session.coach_id + '" ' +
                                                                    'data-coach-name="' + session.coach_name + '" ' +
                                                                    'data-start="' + session.start + '" ' + 
                                                                    'data-start-stamp="' + session.start_stamp + '" ' +
                                                                    'data-title="' + session.title + '" ' +
                                                                '>' + item_name + '</a>' +
                                                            '</li>';
                                        $('#itz_session_result_container').append(session_html);
                                    });   
                                } else {
                                    $('#itz_growth_fitness_session_result_no_session_found').removeClass('itz-hidden');
                                }
                                $.ajax({
                                    cache: false,
                                    type: "post",
                                    url: "<?php echo admin_url('admin-ajax.php'); ?>",
                                    data: {
                                        action: 'itz_session_save_cookies',
                                        player_id: response.player_id,
                                        player_name: response.player_name,
                                        submission_id: response.submission_id,
                                    }, success: function (response) {
                                        // console.log(response);
                                    }
                                });
                                $('#itz_session_result_contact_button').data('itz-submission-id', response.submission_id);
                                $('#itz_session_result_contact_button').data('itz-player-id', response.player_id);
                                $('#itz_session_result_contact_button').data('itz-player-name', response.player_name);
                                $('#itz_session_result_contact_button').removeClass('itz-hidden');
                                if (response.session_availabilites.length > 5) {
                                    $('#itz_session_result_show_more_btn').data('current-index', 5);
                                    $('#itz_session_result_show_more_btn').data('total-lesson', response.session_availabilites.length);
                                    $('#itz_session_result_show_more_btn').removeClass('itz-hidden');
                                }
                                $('#waf_itz_growth_fitness_session_search_form_wrapper').addClass('itz-hidden');
                                $('#itz_growth_fitness_session_result_wrapper').removeClass('itz-hidden');
                                $("html, body").animate({ scrollTop: 0 }, "slow");
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: "Oops!",
                                    html: response.message
                                });
                            }
                            $('#itz_location_search_loading').hide();
                        }
                    });
                    return false;
                });

                $('#itz_session_result_contact_button').on('click', function (e) {
                    e.preventDefault();
                    let itz_submission_id = $(this).data('itz-submission-id');
                    let itz_player_id = $(this).data('itz-player-id');
                    $.ajax({
                        cache: false,
                        type: "post",
                        url: 'https://itz-academy.com/wp-json/itz-lesson/v1/send-lesson-form-contact-request',
                        data: {
                            itz_submission_id: itz_submission_id,
                            itz_player_id: itz_player_id
                        }, beforeSend: function () {
                            $('#loading-overlay').show();
                        }, success: function (response) {
                            // console.log(response);
                            if (response.status == 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: "Success!",
                                    html: response.message
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: "Oops!",
                                    html: response.message
                                });
                            }
                            $('#loading-overlay').hide();
                        }
                    });
                });

                $('#itz_session_result_show_more_btn').on('click', function(e) {
                    e.preventDefault();
                    let current_index = parseInt($(this).data('current-index'));
                    let total_lesson = parseInt($(this).data('total-lesson'));

                    for (let i = current_index; i < current_index + 5; i++) {
                        $('#itz_session_result_container li[data-index="' + i + '"]').removeClass('itz-hidden');
                    }

                    if (current_index + 5 >= total_lesson) {
                        $(this).addClass('itz-hidden');
                    } else {
                        $(this).data('current-index', current_index + 5);
                    }
                });

                $('#itz_session_reset_form_btn').on('click', function (e){
                    e.preventDefault();

                    $('#itz_growth_fitness_session_result_wrapper').addClass('itz-hidden');
                    $('#waf_itz_growth_fitness_session_search_form_wrapper').removeClass('itz-hidden');
                    $("html, body").animate({ scrollTop: 0 }, "slow");

                    return false;
                });

                $('#itz_session_open_login_form_btn').on('click', function(e) {
                    e.preventDefault();
                    let login_form_html = '<div style="width: 80%; margin: auto; padding: 30px; text-align: left;">' +
                        '<div class="itz-p-3 itz-bg-red-300 itz-text-red-600 itz-mb-5 itz_login_error_message itz-hidden"></div>' +
                        '<div style="margin-bottom: 15px;">' +
                        '<label><strong>Username or E-mail *</strong></label>' +
                        '<input type="text" name="itz_username_login" id="itz_username_login" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;"/>' +
                        '</div>' +
                        '<div style="margin-bottom: 15px;">' +
                        '<label><strong>Password *</strong></label>' +
                        '<input type="password" name="itz_password_login" id="itz_password_login" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;"/>' +
                        '</div>' +
                        '<div class="itz-text-center itz-mb-3">' +
                        '<button id="itz_session_submit_login_btn" style="padding: 12px 35px; cursor: pointer; font-weight: bold; border-radius: unset; border: none;">Login</button>' +
                        '</div>' +
                        '<p class="itz-text-center"><a href="#" id="itz_lost_password_btn">Lost your password?</a></p>' +
                        '</div>';
                    Swal.fire({
                        title: "Login",
                        html: login_form_html,
                        showCloseButton: true,
                        showConfirmButton: false,
                        clickClose: false
                    });
                });

                $('body').on('click', '#itz_session_submit_login_btn', function (e) {
                    e.preventDefault();
                    let username = $('#itz_username_login').val();
                    let password = $('#itz_password_login').val();
                    $.ajax({
                        cache: false,
                        type: "post",
                        url: "<?php echo admin_url('admin-ajax.php'); ?>",
                        data: {
                            action: 'itz_growth_fitness_session_login',
                            username: username,
                            password: password
                        }, beforeSend: function () {
                            $("#loading-overlay").show();
                        }, success: function (response) {
                            if (response) {
                                // console.log(response);
                                if (response.status == 'success') {
                                    location.reload();
                                } else {
                                    $('.itz_login_error_message').text(response.message);
                                    $('.itz_login_error_message').removeClass('itz-hidden');
                                }
                            }
                            $("#loading-overlay").hide();
                        }
                    });
                });

                $('body').on('click', '#itz_session_logout_btn', function(e) {
                    e.preventDefault();
                    $.ajax({
                        cache: false,
                        type: "post",
                        url: "<?php echo admin_url('admin-ajax.php'); ?>",
                        data: {
                            action: 'itz_growth_fitness_session_logout'
                        }, beforeSend: function() {
                            $("#loading-overlay").show();
                        }, success: function(response) {
                            if (response.status == 'success') {
                                localStorage.clear();
                                location.reload();
                            }
                            $("#loading-overlay").hide();
                        } 
                    });
                });

                $('body').on('change', '#itz_session_search_category', function(e) {
                    let category = $(this).val();
                    if (category == 'Athletic Performance - Private') {
                        $('#itz_session_search_private_session_type_wrapper').removeClass('itz-hidden');
                        $('#itz_session_search_private_session_type').prop('required', true);
                        $('#itz_session_search_group_session_type_wrapper').addClass('itz-hidden');
                        $('#itz_session_search_group_session_type').prop('required', false);
                    } else if (category == 'Athletic Performance - Small Group') {
                        $('#itz_session_search_private_session_type_wrapper').addClass('itz-hidden');
                        $('#itz_session_search_private_session_type').prop('required', false);
                        $('#itz_session_search_group_session_type_wrapper').removeClass('itz-hidden');
                        $('#itz_session_search_group_session_type').prop('required', true);
                    } else {
                        $('#itz_session_search_private_session_type_wrapper').addClass('itz-hidden');
                        $('#itz_session_search_private_session_type').prop('required', false);
                        $('#itz_session_search_group_session_type_wrapper').addClass('itz-hidden');
                        $('#itz_session_search_group_session_type').prop('required', false);
                    }
                });
            });
        </script>
    <?php return ob_get_clean();
}
add_shortcode( 'itz_academy_growth_fitness_session_booking_form_shortcode', 'itz_academy_growth_fitness_session_booking_form_shortcode_func' );

/**
* Example shortcode: [itz_academy_growth_fitness_free_consultation_session_booking_form_shortcode]
*/
function itz_academy_growth_fitness_free_consultation_session_booking_form_shortcode_func() {
    session_start();
    $time = strtotime('now');

    $booking_materials_raw = wp_remote_get("https://itz-academy.com/wp-json/itz-lesson/v1/growth-session-external-booking-materials?time={$time}");
    $booking_materials_arr = $location_arr = $coach_arr = $private_session_types_arr = $group_session_types_arr = array();
    // Handle response error.
    if (!is_wp_error($booking_materials_raw)) {
        $booking_materials_arr = json_decode(wp_remote_retrieve_body($booking_materials_raw), true);
        if (isset($booking_materials_arr['locations']) && is_array($booking_materials_arr['locations'])) {
            $location_arr = $booking_materials_arr['locations'];
        }
        if (isset($booking_materials_arr['coaches']) && is_array($booking_materials_arr['coaches'])) {
            $coach_arr = $booking_materials_arr['coaches'];
        }
        if (isset($booking_materials_arr['private_session_types']) && is_array($booking_materials_arr['private_session_types'])) {
            $private_session_types_arr = $booking_materials_arr['private_session_types'];
        }
        if (isset($booking_materials_arr['group_session_types']) && is_array($booking_materials_arr['group_session_types'])) {
            $group_session_types_arr = $booking_materials_arr['group_session_types'];
        }
    }

    ob_start(); ?>
        <div id="waf_itz_growth_fitness_session_search_form_wrapper" class="itz-w-full">
            <h2 class="itz-text-2xl itz-font-bold itz-mb-4">Book Your Free Consultation Session With Randy</h2>
            <form action="<?php echo home_url() ?>" method="post" id="waf_itz_growth_fitness_session_search_form" class="itz-block itz-w-full itz-relative" style="height: max-content;">
                <div id="itz_location_search_loading" class="itz-absolute itz-top-0 itz-left-0 itz-right-0 itz-bottom-0 itz-p-8" style="display: none;">
                    <div class="itz-flex itz-justify-center itz-items-center">
                        <div class="itz-animate-spin itz-rounded-full itz-h-32 itz-w-32 itz-border-solid itz-border-b-2 itz-border-t-2 itz-border-r-0 itz-border-l-0 itz-border-gray-900"> </div>
                    </div>
                </div>
                <div class="itz-form-field-group itz-mb-5">
                    <?php if (isset($_COOKIE['itz_player_id']) && !empty($_COOKIE['itz_player_id']) && isset($_COOKIE['itz_player_name']) && !empty($_COOKIE['itz_player_name'])): ?>
                        <div class="itz-form-label">Client Information</div>
                        <p style="margin: 0;">Logged as <?php echo $_COOKIE['itz_player_name']; ?>, <a href="#" id="itz_session_logout_btn">Logout</a></p>
                        <input type="hidden" name="itz_session_player_id" id="itz_session_player_id" value="<?php echo $_COOKIE['itz_player_id']; ?>">
                    <?php else: ?>
                        <div class="itz-form-label">Client Information <span>(If you have an existing Growth Fitness or ITZ Academy Account, Login <a href="#" id="itz_session_open_login_form_btn">here</a>)</span></div>
                        <div class="itz-form-group">
                            <div class="itz-form-field itz-form-field-half">
                                <label for="player_first_name">First Name:</label>
                                <input type="text" id="player_first_name" name="player_first_name" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0 leading-6" placeholder="" autocomplete="off" required>
                            </div>
                            <div class="itz-form-field itz-form-field-half">
                                <label for="player_last_name">Last Name:</label>
                                <input type="text" id="player_last_name" name="player_last_name" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0 leading-6" placeholder="" autocomplete="off" required>
                            </div>
                            <div class="itz-form-field itz-form-field-half">
                                <label for="player_dob">Date of Birth:</label>
                                <input type="date" id="player_dob" name="player_dob" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0 leading-6" placeholder="" autocomplete="off" required>
                            </div>
                            <div class="itz-form-field itz-form-field-half">
                                <label for="player_email">Email:</label>
                                <input type="email" id="player_email" name="player_email" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0 leading-6" placeholder="" autocomplete="off" required>
                            </div>
                            <div class="itz-form-field">
                                <label for="player_phone">Phone:</label>
                                <input type="text" id="player_phone" name="player_phone" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0 leading-6" placeholder="" autocomplete="off" required>
                            </div>
                            <div class="itz-form-field">
                                <div class="itz-checkbox-group" style="margin-top: 0;">
                                    <input type="checkbox" name="player_sms_permission" id="player_sms_permission" checked="true">
                                    <label for="player_sms_permission">I give permission to text me about session scheduling</label>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <input type="hidden" name="itz_session_search_private_session_type" id="itz_session_search_private_session_type" value="96">
                <input type="hidden" name="itz_session_search_session_time_range" id="itz_session_search_session_time_range" value="3600">
                <!-- <div class="itz-mb-5" id="itz_session_search_private_session_time_range_wrapper">
                    <div class="itz-form-field">
                        <label for="itz_session_search_session_time_range">Time Range</label>
                        <select name="itz_session_search_session_time_range" id="itz_session_search_session_time_range" class="itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" required>
                            <option value="">Select</option>
                            <option value="1800">30 Minutes</option>
                            <option value="2700">0.75 Hour</option>
                            <option value="3600">1 Hour</option>
                            <option value="5400">1.5 Hour</option>
                            <option value="6300">1.75 Hour</option>
                            <option value="7200">2 Hour</option>
                        </select>
                    </div>
                </div> -->
                <div class="itz-mb-5">
                    <div class="itz-flex itz-flex-wrap itz-gap-20">
                        <div class="itz-form-field itz-form-field-half">
                            <label>Day Preferences (Check At Least 2)</label>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_search_days[]" id="itz_session_search_days_monday" value="monday">
                                <label for="itz_session_search_days_monday" class="itz-mr-2">Monday</label>
                            </div>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_search_days[]" id="itz_session_search_days_tuesday" value="tuesday">
                                <label for="itz_session_search_days_tuesday" class="itz-mr-2">Tuesday</label>
                            </div>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_search_days[]" id="itz_session_search_days_wednesday" value="wednesday">
                                <label for="itz_session_search_days_wednesday" class="itz-mr-2">Wednesday</label>
                            </div>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_search_days[]" id="itz_session_search_days_thursday" value="thursday">
                                <label for="itz_session_search_days_thursday" class="itz-mr-2">Thursday</label>
                            </div>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_search_days[]" id="itz_session_search_days_friday" value="friday">
                                <label for="itz_session_search_days_friday" class="itz-mr-2">Friday</label>
                            </div>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_search_days[]" id="itz_session_search_days_saturday" value="saturday">
                                <label for="itz_session_search_days_saturday" class="itz-mr-2">Saturday</label>
                            </div>
                            <div class="itz-checkbox-group">
                                <input type="checkbox" name="itz_session_search_days[]" id="itz_session_search_days_sunday" value="sunday">
                                <label for="itz_session_search_days_sunday" class="itz-mr-2">Sunday</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="itz-mb-5">
                    <div class="g-recaptcha" data-sitekey="6LeBioMsAAAAAH4oz920tmjKDrGIlaEi6R_pmNvJ"></div>
                </div>
                <div class="itz-mb-5">
                    <!-- <div class="itz-text-center"> -->
                        <button type="submit" class="itz-mt-4 itz-cursor-pointer itz-bg-red-500 hover:itz-bg-red-700 itz-text-white itz-font-bold itz-py-2 itz-px-4 itz-rounded focus:itz-outline-none focus:itz-shadow-outline">Next</button>
                    <!-- </div> -->
                </div>
            </form>
        </div>

        <div id="itz_growth_fitness_session_result_wrapper" class="itz-mb-5 itz-hidden">
            <p class="itz-text-center">
                <a id="itz_session_result_contact_button" class="et_pb_more_button et_pb_button itz-hidden" href="#">Not ready to choose a date today — I’d like someone to contact me to discuss options.</a>
            </p>
            <h4 class="itz-text-center">HERE IS WHAT WE HAVE AVAILABLE FOR YOU. JUST CLICK THE TIME THAT WORKS AND PROCEED THROUGH THE BOOKING PROCESS.</h4>
            <p class="itz-text-center itz-mb-3">Session: <span id="itz_session_result_name"></span></p>
            <div id="itz_growth_fitness_session_result_no_session_found" class="itz-mt-3 itz-hidden"><p class="itz-text-center">There is no available session.</p></div>
            <ul id="itz_session_result_container"></ul>
            <div class="itz-block itz-text-center"><a href="#" id="itz_session_result_show_more_btn" class="itz-hidden">Show More</a></div>
        </div>
        
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        <script>
            jQuery(document).ready(function ($) {
                $('#waf_itz_growth_fitness_session_search_form').on('submit', function(e) {
                    e.preventDefault();
                    let available_days = $("input[name='itz_session_search_days[]']:checked").map(function(){ return $(this).val(); }).get();
                    if (available_days.length < 2) {
                        Swal.fire({
                            icon: 'warning',
                            title: "Warning!",
                            html: "Please select at least 2 day preferences."
                        });
                        return false;
                    }

                    $.ajax({
                        cache: false,
                        type: "post",
                        url: 'https://itz-academy.com/wp-json/itz-lesson/v1/session-form-and-coaches-availabilities',
                        data: {
                            sport: 'Growth Consultation',
                            player_id: $('#itz_session_player_id').val(),
                            player_first_name: $('#player_first_name').val(),
                            player_last_name: $('#player_last_name').val(),
                            player_dob: $('#player_dob').val(),
                            player_email: $('#player_email').val(),
                            player_phone: $('#player_phone').val(),
                            player_sms_permission: $('#player_sms_permission').is(':checked') ? 'Yes' : 'No',
                            session_type: $('#itz_session_search_private_session_type').val(),
                            time_range: $('#itz_session_search_session_time_range').val(),
                            available_days: available_days,
                            g_recaptcha_response: grecaptcha.getResponse()
                        }, beforeSend: function(){
                            $('#itz_location_search_loading').show();
                        }, success: function (response) {
                            if (response.status == 'success') {
                                // console.log(response);
                                if (response.session_availabilites && response.session_availabilites.length > 0) {
                                    $('#itz_session_result_container').empty();
                                    $('#itz_session_result_name').text(response.session_type_name);
                                    $.each(response.session_availabilites, function(index, session) {
                                        let item_name = session.day + ", " + session.start + " - " + session.short_end + " w/ " + session.coach_name + ".";
                                        let session_html = '<li class="' + (index >= 5 ? ' itz-hidden' : '') + '" data-index="' + index + '">' +
                                                                '<a href="#" class="itz_session_booking_item" ' +
                                                                    'data-sport="' + response.sport + '" ' +
                                                                    'data-session-type="' + response.session_type + '" ' +
                                                                    'data-session-range="' + response.session_range + '" ' +
                                                                    'data-session-price="' + response.session_price + '" ' +
                                                                    'data-player-id="' + response.player_id + '" ' +
                                                                    'data-player-name="' + response.player_name + '" ' +
                                                                    'data-coach-id="' + session.coach_id + '" ' +
                                                                    'data-coach-name="' + session.coach_name + '" ' +
                                                                    'data-start="' + session.start + '" ' + 
                                                                    'data-start-stamp="' + session.start_stamp + '" ' +
                                                                    'data-title="' + session.title + '" ' +
                                                                '>' + item_name + '</a>' +
                                                            '</li>';
                                        $('#itz_session_result_container').append(session_html);
                                    });   
                                } else {
                                    $('#itz_growth_fitness_session_result_no_session_found').removeClass('itz-hidden');
                                }
                                $.ajax({
                                    cache: false,
                                    type: "post",
                                    url: "<?php echo admin_url('admin-ajax.php'); ?>",
                                    data: {
                                        action: 'itz_session_save_cookies',
                                        player_id: response.player_id,
                                        player_name: response.player_name,
                                        submission_id: response.submission_id,
                                    }, success: function (response) {
                                        // console.log(response);
                                    }
                                });
                                $('#itz_session_result_contact_button').data('itz-submission-id', response.submission_id);
                                $('#itz_session_result_contact_button').data('itz-player-id', response.player_id);
                                $('#itz_session_result_contact_button').data('itz-player-name', response.player_name);
                                $('#itz_session_result_contact_button').removeClass('itz-hidden');
                                if (response.session_availabilites.length > 5) {
                                    $('#itz_session_result_show_more_btn').data('current-index', 5);
                                    $('#itz_session_result_show_more_btn').data('total-lesson', response.session_availabilites.length);
                                    $('#itz_session_result_show_more_btn').removeClass('itz-hidden');
                                }
                                $('#waf_itz_growth_fitness_session_search_form_wrapper').addClass('itz-hidden');
                                $('#itz_growth_fitness_session_result_wrapper').removeClass('itz-hidden');
                                $("html, body").animate({ scrollTop: 0 }, "slow");
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: "Oops!",
                                    html: response.message
                                });
                                $('#itz_gf_session_open_login_form_btn').on('click', function() {
                                    Swal.close();
                                    $('#itz_session_open_login_form_btn').trigger('click');
                                });
                            }
                            $('#itz_location_search_loading').hide();
                        }
                    });
                    return false;
                });

                $('#itz_session_result_contact_button').on('click', function (e) {
                    e.preventDefault();
                    let itz_submission_id = $(this).data('itz-submission-id');
                    let itz_player_id = $(this).data('itz-player-id');
                    $.ajax({
                        cache: false,
                        type: "post",
                        url: 'https://itz-academy.com/wp-json/itz-lesson/v1/send-lesson-form-contact-request',
                        data: {
                            itz_submission_id: itz_submission_id,
                            itz_player_id: itz_player_id
                        }, beforeSend: function () {
                            $('#loading-overlay').show();
                        }, success: function (response) {
                            // console.log(response);
                            if (response.status == 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: "Success!",
                                    html: response.message
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: "Oops!",
                                    html: response.message
                                });
                            }
                            $('#loading-overlay').hide();
                        }
                    });
                });

                $('#itz_session_result_show_more_btn').on('click', function(e) {
                    e.preventDefault();
                    let current_index = parseInt($(this).data('current-index'));
                    let total_lesson = parseInt($(this).data('total-lesson'));

                    for (let i = current_index; i < current_index + 5; i++) {
                        $('#itz_session_result_container li[data-index="' + i + '"]').removeClass('itz-hidden');
                    }

                    if (current_index + 5 >= total_lesson) {
                        $(this).addClass('itz-hidden');
                    } else {
                        $(this).data('current-index', current_index + 5);
                    }
                });

                $('#itz_session_reset_form_btn').on('click', function (e){
                    e.preventDefault();

                    $('#itz_growth_fitness_session_result_wrapper').addClass('itz-hidden');
                    $('#waf_itz_growth_fitness_session_search_form_wrapper').removeClass('itz-hidden');
                    $("html, body").animate({ scrollTop: 0 }, "slow");

                    return false;
                });

                $('#itz_session_open_login_form_btn').on('click', function(e) {
                    e.preventDefault();
                    let login_form_html = '<div style="width: 80%; margin: auto; padding: 30px; text-align: left;">' +
                        '<div class="itz-p-3 itz-bg-red-300 itz-text-red-600 itz-mb-5 itz_login_error_message itz-hidden"></div>' +
                        '<div style="margin-bottom: 15px;">' +
                        '<label><strong>Username or E-mail *</strong></label>' +
                        '<input type="text" name="itz_username_login" id="itz_username_login" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;"/>' +
                        '</div>' +
                        '<div style="margin-bottom: 15px;">' +
                        '<label><strong>Password *</strong></label>' +
                        '<input type="password" name="itz_password_login" id="itz_password_login" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;"/>' +
                        '</div>' +
                        '<div class="itz-text-center itz-mb-3">' +
                        '<button id="itz_session_submit_login_btn" style="padding: 12px 35px; cursor: pointer; font-weight: bold; border-radius: unset; border: none;">Login</button>' +
                        '</div>' +
                        '<p class="itz-text-center"><a href="#" id="itz_lost_password_btn">Lost your password?</a></p>' +
                        '</div>';
                    Swal.fire({
                        title: "Login",
                        html: login_form_html,
                        showCloseButton: true,
                        showConfirmButton: false,
                        clickClose: false
                    });
                });

                $('body').on('click', '#itz_session_submit_login_btn', function (e) {
                    e.preventDefault();
                    let username = $('#itz_username_login').val();
                    let password = $('#itz_password_login').val();
                    $.ajax({
                        cache: false,
                        type: "post",
                        url: "<?php echo admin_url('admin-ajax.php'); ?>",
                        data: {
                            action: 'itz_growth_fitness_session_login',
                            username: username,
                            password: password
                        }, beforeSend: function () {
                            $("#loading-overlay").show();
                        }, success: function (response) {
                            if (response) {
                                // console.log(response);
                                if (response.status == 'success') {
                                    location.reload();
                                } else {
                                    $('.itz_login_error_message').text(response.message);
                                    $('.itz_login_error_message').removeClass('itz-hidden');
                                }
                            }
                            $("#loading-overlay").hide();
                        }
                    });
                });

                $('body').on('click', '#itz_session_logout_btn', function(e) {
                    e.preventDefault();
                    $.ajax({
                        cache: false,
                        type: "post",
                        url: "<?php echo admin_url('admin-ajax.php'); ?>",
                        data: {
                            action: 'itz_growth_fitness_session_logout'
                        }, beforeSend: function() {
                            $("#loading-overlay").show();
                        }, success: function(response) {
                            if (response.status == 'success') {
                                localStorage.clear();
                                location.reload();
                            }
                            $("#loading-overlay").hide();
                        } 
                    });
                });
            });
        </script>
    <?php return ob_get_clean();
}
add_shortcode( 'itz_academy_growth_fitness_free_consultation_session_booking_form_shortcode', 'itz_academy_growth_fitness_free_consultation_session_booking_form_shortcode_func' );

add_action('wp_ajax_itz_growth_fitness_session_save_cookies', 'itz_growth_fitness_session_save_cookies_ajax_func');
add_action('wp_ajax_nopriv_itz_growth_fitness_session_save_cookies', 'itz_growth_fitness_session_save_cookies_ajax_func');
function itz_growth_fitness_session_save_cookies_ajax_func() {
    $player_id = intval(sanitize_text_field($_POST['player_id']));
    $player_name = sanitize_text_field($_POST['player_name']);
    $search_address = sanitize_text_field($_POST['search_address']);
    $search_address_lat = sanitize_text_field($_POST['search_address_lat']);
    $search_address_lng = sanitize_text_field($_POST['search_address_lng']);
    setcookie('itz_player_id', $player_id, time() + (86400 * 365 * 10), "/");
    setcookie('itz_player_name', $player_name, time() + (86400 * 365 * 10), "/");
    setcookie('itz_search_address', $search_address, time() + (86400 * 365 * 10), "/");
    setcookie('itz_search_address_lat', $search_address_lat, time() + (86400 * 365 * 10), "/");
    setcookie('itz_search_address_lng', $search_address_lng, time() + (86400 * 365 * 10), "/");
    echo 'success';
    wp_die();
}

add_action('wp_ajax_itz_growth_fitness_session_login', 'itz_growth_fitness_session_login_ajax_func');
add_action('wp_ajax_nopriv_itz_growth_fitness_session_login', 'itz_growth_fitness_session_login_ajax_func');
function itz_growth_fitness_session_login_ajax_func() {
    $username = sanitize_text_field($_POST['username']);
    $password = sanitize_text_field($_POST['password']);

    $itz_academy_username = 'anhtuan';
    $itz_academy_password = 'bHxi 2ouy 13lv CVI0 evwn rF74';

    $remote_login = wp_remote_post('https://itz-academy.com/wp-json/itz-academy/v1/growth-fitness-session-login', array(
        'headers' => array(
            'Authorization' => 'Basic ' . base64_encode($itz_academy_username . ':' . $itz_academy_password)
        ),
        'body'    => array(
            'user_name' => $username,
            'password' => $password
        )
    ));
    if (!is_wp_error($remote_login)) {
        $remote_response = json_decode(wp_remote_retrieve_body($remote_login), true);
        if ($remote_response) {
            if ($remote_response['status'] == 'success') {
                setcookie('itz_player_id', $remote_response['player_id'], time() + (86400 * 365 * 10), "/");
                setcookie('itz_player_name', $remote_response['player_name'], time() + (86400 * 365 * 10), "/");

                wp_send_json(array(
                    'status' => 'success'
                ));
                wp_die();
            } else {
                wp_send_json($remote_response);
                wp_die();
            }
        }
    }

    wp_send_json(array(
        'status' => 'error',
        'message' => 'There is something wrong. Please contact Administrator.'
    ));
    wp_die();
}

add_action('wp_ajax_itz_growth_fitness_session_logout', 'itz_growth_fitness_session_logout_ajax_func');
add_action('wp_ajax_nopriv_itz_growth_fitness_session_logout', 'itz_growth_fitness_session_logout_ajax_func');
function itz_growth_fitness_session_logout_ajax_func() {
    setcookie('itz_player_id', '', time() - 3600, "/");
    setcookie('itz_player_name', '', time() - 3600, "/");
    setcookie('itz_search_address', '', time() - 3600, "/");
    setcookie('itz_search_address_lat', '', time() - 3600, "/");
    setcookie('itz_search_address_lng', '', time() - 3600, "/");

    wp_send_json(array(
        'status' => 'success'
    ));
    wp_die();
}

add_action('wpforms_process_complete', 'tryout_registration_form_submit', 10, 4);
function tryout_registration_form_submit($fields, $entry, $form_data, $entry_id){
	if ( intval( $form_data['id'] ) !== 1152 && intval( $form_data['id'] ) !== 1166 ) {
		return;
	}

	$sport = "Boys Soccer";
    if (intval($form_data['id']) === 1166) {
        $sport = "Girls Soccer";
    }
	
	if ($fields['13']['value'] === "Yes") {
		$experience = "Yes";
		if ($fields['39']['value']) {
			$experience = $fields['39']['value'];
		}
	} else {
		$experience = "No";
	}

	$sms_permission = 'No';
	if ($fields['42']['value'] == 'I give permission to text me about tryout scheduling') {
		$sms_permission = 'Yes';
	}
	
	$request = wp_remote_post('https://itz-academy.com/wp-json/crm/v1/add_player', array(
			'headers' => array(
				'Authorization' => base64_encode('anhtuan:HDQE C9RG yrBs STk5 ZqHR disv')
			),
			'body' =>  array(
				'first_name'        => $fields['1']['value'],
				'last_name'         => $fields['25']['value'],
				'age'               => $fields['5']['value'],
				'dob'               => $fields['37']['value'],
				'grade'             => $fields['4']['value'],
				'high_school'       => $fields['6']['value'],
				'parent_first_name' => $fields['7']['value'],
				'parent_last_name'  => $fields['26']['value'],
				'email'             => $fields['9']['value'],
				'phone'             => $fields['10']['value'],
				'city'              => $fields['11']['value'],
				'state'             => $fields['12']['value'],
				'experience'        => $experience,
				'hits'              => $fields['15']['value'],
				'throws'            => $fields['16']['value'],
				'pos_1'             => $fields['19']['value'],
				'pos_2'             => $fields['20']['value'],
				'pos_3'             => $fields['21']['value'],
				'referred_by'       => $fields['22']['value'],
				'sport'             => $sport,
				'origin'            => 'Growth Fitness',
				// 'sms_permission'	=> $sms_permission,
			)
		)
	);
}

function wpf_dev_change_dob_input_type() {
	?>
		<script type="text/javascript">
			jQuery(function($) {
                if ($('#wpforms-1152-field_37').length > 0) {
                    $('#wpforms-1152-field_37').prop('type', 'date');
                    document.getElementById("wpforms-1152-field_1").tabIndex = 1;
                    document.getElementById("wpforms-1152-field_25").tabIndex = 2;
                    document.getElementById("wpforms-1152-field_37").tabIndex = 3;
                    document.getElementById("wpforms-1152-field_4").tabIndex = 4;
                    document.getElementById("wpforms-1152-field_6").tabIndex = 5;
                    document.getElementById("wpforms-1152-field_7").tabIndex = 6;
                    document.getElementById("wpforms-1152-field_26").tabIndex = 7;
                    document.getElementById("wpforms-1152-field_8").tabIndex = 8;
                    document.getElementById("wpforms-1152-field_22").tabIndex = 9;
                    document.getElementById("wpforms-1152-field_10").tabIndex = 10;
                    document.getElementById("wpforms-1152-field_9").tabIndex = 11;
                    document.getElementById("wpforms-1152-field_11").tabIndex = 12;
                    document.getElementById("wpforms-1152-field_12").tabIndex = 13;
                    document.getElementById("wpforms-1152-field_13").tabIndex = 14;
                    document.getElementById("wpforms-1152-field_39").tabIndex = 15;
                    document.getElementById("wpforms-1152-field_15").tabIndex = 16;
                    document.getElementById("wpforms-1152-field_16").tabIndex = 17;
                    document.getElementById("wpforms-1152-field_19").tabIndex = 18;
                    document.getElementById("wpforms-1152-field_20").tabIndex = 19;
                    document.getElementById("wpforms-1152-field_21").tabIndex = 20;
                }

                if ($('#wpforms-1166-field_37').length > 0) {
                    $('#wpforms-1166-field_37').prop('type', 'date');
                    document.getElementById("wpforms-1166-field_1").tabIndex = 1;
                    document.getElementById("wpforms-1166-field_25").tabIndex = 2;
                    document.getElementById("wpforms-1166-field_37").tabIndex = 3;
                    document.getElementById("wpforms-1166-field_4").tabIndex = 4;
                    document.getElementById("wpforms-1166-field_6").tabIndex = 5;
                    document.getElementById("wpforms-1166-field_7").tabIndex = 6;
                    document.getElementById("wpforms-1166-field_26").tabIndex = 7;
                    document.getElementById("wpforms-1166-field_8").tabIndex = 8;
                    document.getElementById("wpforms-1166-field_22").tabIndex = 9;
                    document.getElementById("wpforms-1166-field_10").tabIndex = 10;
                    document.getElementById("wpforms-1166-field_9").tabIndex = 11;
                    document.getElementById("wpforms-1166-field_11").tabIndex = 12;
                    document.getElementById("wpforms-1166-field_12").tabIndex = 13;
                    document.getElementById("wpforms-1166-field_13").tabIndex = 14;
                    document.getElementById("wpforms-1166-field_39").tabIndex = 15;
                    document.getElementById("wpforms-1166-field_15").tabIndex = 16;
                    document.getElementById("wpforms-1166-field_16").tabIndex = 17;
                    document.getElementById("wpforms-1166-field_19").tabIndex = 18;
                    document.getElementById("wpforms-1166-field_20").tabIndex = 19;
                    document.getElementById("wpforms-1166-field_21").tabIndex = 20;
                }
			});
		</script>
	<?php
}
add_action('wpforms_wp_footer_end', 'wpf_dev_change_dob_input_type', 30);

add_shortcode('itz_academy_camp_cart', 'itz_academy_camp_cart_shortcode');
function itz_academy_camp_cart_shortcode() {
    // $this->camp_clinic_enqueue();
    $itz_player_id = isset($_COOKIE['itz_player_id']) ? $_COOKIE['itz_player_id'] : '';
    $itz_player_name = isset($_COOKIE['itz_player_name']) ? $_COOKIE['itz_player_name'] : '';
    $itz_submission_id = isset($_COOKIE['itz_submission_id']) ? $_COOKIE['itz_submission_id'] : '';

    $itz_monthly_membership = 'No';
    $monthly_membership_price = 40;
    if ($itz_player_id && $itz_player_name) {
        $time = strtotime('now');
        $response_raw = wp_remote_get("https://itz-academy.com/wp-json/external-camp/v1/check-monthly-membership?player_id={$itz_player_id}&time={$time}");
        $response = json_decode(wp_remote_retrieve_body($response_raw), true);
        // print_r($response);
        if ($response && isset($response['has_active_membership']) && $response['has_active_membership'] === 'Yes') {
            $itz_monthly_membership = 'Yes';
        }
        if ($response && isset($response['monthly_membership_price']) && $response['monthly_membership_price']) {
            $monthly_membership_price = $response['monthly_membership_price'];
        }
    }

    ob_start(); ?>
    <style>
        a {
            color: #2ea3f2;
        }

        #itz_camp_cart_payment_secure_text,
        #itz_camp_cart_lesson_package_note,
        #itz_camp_cart_lesson_want_to_contact_text {
            line-height: 1.3;
            margin-bottom: 16px;
        }
    </style>
    <div class="itz-bg-white itz-relative itz-shadow-2xl itz-p-5 itz-rounded" id="itz_camp_cart_container">
        <div id="itz_camp_cart_loading" class="itz-absolute itz-top-0 itz-left-0 itz-right-0 itz-bottom-0" style="display: none;">
            <div class="itz-flex itz-justify-center itz-items-center">
                <div class="itz-animate-spin itz-rounded-full itz-h-32 itz-w-32 itz-border-solid itz-border-b-2 itz-border-t-2 itz-border-r-0 itz-border-l-0 itz-border-gray-900"> </div>
            </div>
        </div>
        <h2>Cart</h2>
        <input type="hidden" name="itz_player_id" id="itz_player_id" value="<?php echo $itz_player_id; ?>">
        <input type="hidden" name="itz_player_name" id="itz_player_name" value="<?php echo $itz_player_name; ?>">
        <input type="hidden" name="itz_monthly_membership" id="itz_monthly_membership" value="<?php echo $itz_monthly_membership; ?>">
        <input type="hidden" name="itz_monthly_membership_price" id="itz_monthly_membership_price" value="<?php echo $monthly_membership_price; ?>">
        <input type="hidden" name="itz_submission_id" id="itz_submission_id" value="<?php echo $itz_submission_id; ?>">
        <div id="itz_camp_cart_payment_secure_text">
            We take your security seriously. All transactions are handled through a secure connection and are processed by <a href="https://guides.payjunction.com/credit-card-processing" target="_blank">PayJunction</a>, a trusted and secure payment gateway. This system ensures that your sensitive cardholder data is protected and never stored on our servers, providing you with a safe and secure checkout experience.
        </div>
        <div id="itz_camp_cart_lesson_package_note" class="itz-hidden">Since you are purchasing a package,  your lesson will show as $0 and will be deducted from your package.</div>
        <div id="itz_camp_cart_lesson_want_to_contact_text" style="display: none;"></div>
        <div id="itz_camp_cart_error" class="itz-p-3 itz-bg-red-300 itz-text-red-600 itz-mb-5" style="display: none;"></div>
        <form action="<?php echo home_url() ?>" id="itz_camp_cart_form">
        <div class="itz-shadow itz-overflow-hidden itz-border-b itz-border-gray-200">
            <table class="itz-min-w-full itz-divide-y itz-divide-gray-200" id="itz_camp_cart_table">
                <thead class="itz-bg-gray-50">
                <tr>
                    <th scope="col" class="itz-px-6 itz-py-3 itz-text-left itz-text-xs itz-font-medium itz-text-gray-500 itz-uppercase itz-tracking-wider"> </th>
                    <th scope="col" class="itz-px-6 itz-py-3 itz-text-left itz-text-xs itz-font-medium itz-text-gray-500 itz-uppercase itz-tracking-wider"> </th>
                    <th scope="col" class="itz-px-6 itz-py-3 itz-text-left itz-text-xs itz-font-medium itz-text-gray-500 itz-uppercase itz-tracking-wider">
                        Product
                    </th>
                    <th scope="col" class="itz-px-6 itz-py-3 itz-text-left itz-text-xs itz-font-medium itz-text-gray-500 itz-uppercase itz-tracking-wider">
                        Price
                    </th>
                    <!-- <th scope="col" class="itz-px-6 itz-py-3 itz-text-left itz-text-xs itz-font-medium itz-text-gray-500 itz-uppercase itz-tracking-wider">
                        Quantity
                    </th> -->
                    <th scope="col" class="itz-px-6 itz-py-3 itz-text-left itz-text-xs itz-font-medium itz-text-gray-500 itz-uppercase itz-tracking-wider">
                        Subtotal
                    </th>
                </tr>
                </thead>
                <tbody class="itz-bg-white itz-divide-y itz-divide-gray-200"></tbody>
            </table>
        </div>
        </form>

        <div id="itz_camp_cross_sell_container" style="display: none">
            <h3 class="itz-mt-8">You may be interested in…</h3>
            <div id="itz_camp_cross_sell_container_inner" class="my-8 itz-grid itz-grid-cols-1 itz-gap-5 md:itz-grid-cols-4"></div>
        </div>

        <h2 class="itz-mt-10">Checkout</h2>
        <hr class="itz-my-3">
        <form action="<?php echo home_url(); ?>" id="itz_camp_checkout_form">
            <div class="itz-grid itz-grid-cols-1 itz-gap-4 md:itz-grid-cols-2">
                <div class="itz-flex itz-col-span-1">
                    <div class="itz-w-full">
                        <h3>Billing Details</h3>
                        <div class="itz-w-full">
                            <label class="itz-block">
                                <span class="itz-text-gray-700">Payment Method</span>
                                <select class="itz-block itz-w-full itz-mt-1 itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" name="itz_checkout_payment_method" id="itz_checkout_payment_method" required>
                                    <option value="">Choose a Payment Method</option>
                                    <option value="credit_card">Pay by Credit Card</option>
                                    <option value="cash_check">Cash/Check</option>
                                </select>
                            </label>
                        </div>
                        <div id="itz_checkout_card" class="itz-my-5 credit_card_container itz-hidden"></div>
                        <div class="itz-grid itz-grid-cols-2 itz-gap-4 itz-mt-4 cash_check_containter">
                            <div class="itz-flex itz-col-span-1">
                                <div class="itz-w-full">
                                    <label class="itz-block">
                                        <span class="itz-text-gray-700">First Name</span>
                                        <input type="text" class="itz-mt-1 itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0 leading-6" placeholder="First Name" name="itz_checkout_first_name" id="itz_checkout_first_name" autocomplete="given-name" required>
                                    </label>
                                </div>
                            </div>
                            <div class="itz-flex itz-col-span-1">
                                <div class="itz-w-full">
                                    <label class="itz-block">
                                        <span class="itz-text-gray-700">Last Name</span>
                                        <input type="text" class="itz-mt-1 itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" placeholder="Last Name" name="itz_checkout_last_name" id="itz_checkout_last_name" autocomplete="family-name" required>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="itz-w-full credit_card_container itz-mt-4 itz-hidden">
                            <label class="itz-block">
                                <span class="itz-text-gray-700">Credit card number</span>
                                <input type="text" class="itz-mt-1 itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" name="itz_checkout_card_number" id="itz_checkout_card_number" placeholder="**** **** **** ****" required>
                            </label>
                        </div>
                        <div class="itz-grid itz-grid-cols-2 itz-gap-4 itz-mt-4 credit_card_container itz-hidden">
                            <div class="itz-flex itz-col-span-1">
                                <div class="itz-w-full">
                                    <label class="itz-block">
                                        <span class="itz-text-gray-700">Expiration</span>
                                        <input type="text" class="itz-mt-1 itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" name="itz_checkout_card_expiration" id="itz_checkout_card_expiration" placeholder="**/****" required>
                                    </label>
                                </div>
                            </div>
                            <div class="itz-flex itz-col-span-1">
                                <div class="itz-w-full">
                                    <label class="itz-block">
                                        <span class="itz-text-gray-700">CVV</span>
                                        <input type="text" class="itz-mt-1 itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" name="itz_checkout_card_cvv" id="itz_checkout_card_cvv" placeholder="CVV" required>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="itz-w-full itz-mt-4 cash_check_containter">
                            <label class="itz-block">
                                <span class="itz-text-gray-700">Street address</span>
                                <input type="text" class="itz-mt-1 itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" name="itz_checkout_address" id="itz_checkout_address" required>
                            </label>
                        </div>
                        <div class="itz-w-full itz-mt-4 cash_check_containter">
                            <label class="itz-block">
                                <span class="itz-text-gray-700">Town / City</span>
                                <input type="text" class="itz-mt-1 itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" name="itz_checkout_city" id="itz_checkout_city" required>
                            </label>
                        </div>
                        <div class="itz-w-full itz-mt-4 cash_check_containter">
                            <label class="itz-block">
                                <span class="itz-text-gray-700">State</span>
                                <select class="itz-block itz-w-full itz-mt-1 itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" name="itz_checkout_state" id="itz_checkout_state" required>
                                    <option value="">Select an option…</option>
                                    <option value="AL">Alabama</option>
                                    <option value="AK">Alaska</option>
                                    <option value="AZ">Arizona</option>
                                    <option value="AR">Arkansas</option>
                                    <option value="CA">California</option>
                                    <option value="CO">Colorado</option>
                                    <option value="CT">Connecticut</option>
                                    <option value="DE">Delaware</option>
                                    <option value="DC">District Of Columbia</option>
                                    <option value="FL">Florida</option>
                                    <option value="GA">Georgia</option>
                                    <option value="HI">Hawaii</option>
                                    <option value="ID">Idaho</option>
                                    <option value="IL">Illinois</option>
                                    <option value="IN">Indiana</option>
                                    <option value="IA">Iowa</option>
                                    <option value="KS">Kansas</option>
                                    <option value="KY">Kentucky</option>
                                    <option value="LA">Louisiana</option>
                                    <option value="ME">Maine</option>
                                    <option value="MD">Maryland</option>
                                    <option value="MA">Massachusetts</option>
                                    <option value="MI">Michigan</option>
                                    <option value="MN">Minnesota</option>
                                    <option value="MS">Mississippi</option>
                                    <option value="MO">Missouri</option>
                                    <option value="MT">Montana</option>
                                    <option value="NE">Nebraska</option>
                                    <option value="NV">Nevada</option>
                                    <option value="NH">New Hampshire</option>
                                    <option value="NJ">New Jersey</option>
                                    <option value="NM">New Mexico</option>
                                    <option value="NY">New York</option>
                                    <option value="NC">North Carolina</option>
                                    <option value="ND">North Dakota</option>
                                    <option value="OH">Ohio</option>
                                    <option value="OK">Oklahoma</option>
                                    <option value="OR">Oregon</option>
                                    <option value="PA">Pennsylvania</option>
                                    <option value="RI">Rhode Island</option>
                                    <option value="SC">South Carolina</option>
                                    <option value="SD">South Dakota</option>
                                    <option value="TN">Tennessee</option>
                                    <option value="TX">Texas</option>
                                    <option value="UT">Utah</option>
                                    <option value="VT">Vermont</option>
                                    <option value="VA">Virginia</option>
                                    <option value="WA">Washington</option>
                                    <option value="WV">West Virginia</option>
                                    <option value="WI">Wisconsin</option>
                                    <option value="WY">Wyoming</option>
                                    <option value="AA">Armed Forces (AA)</option>
                                    <option value="AE">Armed Forces (AE)</option>
                                    <option value="AP">Armed Forces (AP)</option>
                                </select>
                            </label>
                        </div>
                        <div class="itz-w-full itz-mt-4 cash_check_containter">
                            <label class="itz-block">
                                <span class="itz-text-gray-700">Zip code</span>
                                <input type="text" class="itz-mt-1 itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" name="itz_checkout_zip_code" id="itz_checkout_zip_code" required>
                            </label>
                        </div>
                        <div class="itz-w-full itz-mt-4 cash_check_containter">
                            <label class="itz-block">
                                <span class="itz-text-gray-700">Phone</span>
                                <input type="text" class="itz-mt-1 itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" name="itz_checkout_phone" id="itz_checkout_phone" required>
                            </label>
                        </div>
                        <div class="itz-w-full itz-mt-4 cash_check_containter">
                            <label class="itz-block">
                                <span class="itz-text-gray-700">Email address</span>
                                <input type="email" class="itz-mt-1 itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" name="itz_checkout_email" id="itz_checkout_email" placeholder="name@example.com" required>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="itz-flex itz-col-span-1">
                    <div class="itz-w-full">
                        <h3 id="itz_camp_checkout_player_details_heading" style="display: none">Client Details</h3>
                        <div id="itz_camp_checkout_player_details"></div>
                    </div>
                </div>
            </div>
            <hr class="itz-my-3">
            <div class="itz-text-center">
                <button type="submit" class="itz-cursor-pointer itz-bg-red-500 hover:itz-bg-red-700 itz-text-white itz-font-bold itz-py-2 itz-px-4 itz-rounded focus:itz-outline-none focus:itz-shadow-outline">
                    Checkout
                </button>
            </div>
        </form>
    </div>
    <?php return ob_get_clean();
}

add_action('wp_footer', 'itz_academy_camp_cart_fixed_item');
function itz_academy_camp_cart_fixed_item() { ?>
    <div id="loading-overlay">
		<img src="https://itz-academy.com/wp-content/themes/Divi_Child/assets/images/loading.gif" alt="">
	</div>
    <div class="cd-cart cd-cart--empty js-cd-cart" id="js-cd-cart">
        <a href="<?php echo get_permalink(463) ?>" class="cd-cart__trigger text-replace">
            <ul class="cd-cart__count" id="cd-cart__count">
                <li>0</li>
                <li>0</li>
            </ul>
        </a>
    </div>
<?php }

add_action('wp_ajax_itz_checkout_process', 'itz_checkout_process_ajax');
add_action('wp_ajax_nopriv_itz_checkout_process', 'itz_checkout_process_ajax');
function itz_checkout_process_ajax() {
    $player_id = intval(sanitize_text_field($_POST['player_id']));
    $first_name = sanitize_text_field($_POST['first_name']);
    $last_name = sanitize_text_field($_POST['last_name']);
    $address = sanitize_text_field($_POST['address']);
    $email = sanitize_text_field($_POST['email']);
    $phone = sanitize_text_field($_POST['phone']);
    $city = sanitize_text_field($_POST['city']);
    $state = sanitize_text_field($_POST['state']);
    $zip_code = sanitize_text_field($_POST['zip_code']);
    $card_number = str_replace(" ", "", sanitize_text_field($_POST['card_number']));
    $card_expiration = explode("/", sanitize_text_field($_POST['card_expiration']));
    $card_exp_month = $card_expiration[0];
    $card_exp_month = str_replace(' ', '', $card_exp_month);
    $card_exp_year = $card_expiration[1];
    $card_exp_year = str_replace(' ', '', $card_exp_year);
    $card_cvv = sanitize_text_field($_POST['card_cvv']);
    $payment_method = sanitize_text_field($_POST['payment_method']);
    $has_active_monthly_membership = sanitize_text_field($_POST['has_active_monthly_membership']);
    $itz_monthly_membership_cart = sanitize_text_field($_POST['itz_monthly_membership_cart']);
    $products = $_POST['ordering_products'];
    $renting_lessons = $_POST['renting_lessons'];
    $waiver_form_file = $_POST['waiver_form_file'];

    if ($renting_lessons || ($player_id && ($products || $itz_monthly_membership_cart == 'Yes'))) {
        $itz_academy_username = 'anhtuan';
        $itz_academy_password = 'bHxi 2ouy 13lv CVI0 evwn rF74';
        $remote_booking = wp_remote_post('https://itz-academy.com/wp-json/external-camp/v1/session-booking', array(
            'headers' => array(
                'Authorization' => 'Basic ' . base64_encode($itz_academy_username . ':' . $itz_academy_password)
            ),
            'body'    => array(
                'player_id' => $player_id,
                'first_name' => $first_name,
                'last_name' => $last_name,
                'address' => $address,
                'email' => $email,
                'phone' => $phone,
                'city' => $city,
                'state' => $state,
                'postcode' => $zip_code,
                'card_number' => $card_number,
                'card_exp_month' => $card_exp_month,
                'card_exp_year' => $card_exp_year,
                'card_cvv' => $card_cvv,
                'order_prefix' => 'GF',
                'payment_method' => $payment_method,
                'has_active_monthly_membership' => $has_active_monthly_membership,
                'itz_monthly_membership_cart' => $itz_monthly_membership_cart,
                'products' => $products,
                'renting_lessons' => $renting_lessons,
                'waiver_form_file' => $waiver_form_file
            )
        ));
        if( is_wp_error($remote_booking) ) {
            wp_send_json($remote_booking);
            wp_die();
        }else{
            $remote_response = json_decode( wp_remote_retrieve_body($remote_booking), true );
            if($remote_response){
                wp_send_json($remote_response);
                wp_die();
            }
        }
    }
    $return['status'] = "error";
    $return['message'] = array("There are no products in your cart. Please choose some products before checkout");
    wp_send_json($return);
    wp_die();
}

add_action('wp_ajax_itz_update_dest_order', 'itz_update_dest_order_ajax');
add_action('wp_ajax_nopriv_itz_update_dest_order', 'itz_update_dest_order_ajax');
function itz_update_dest_order_ajax() {
    $order_id = sanitize_text_field($_POST['order_id']);
    $coupon_code = sanitize_text_field($_POST['coupon_code']);
    $current_cart = $_POST['current_cart'];
    if($current_cart){
        $itz_academy_username = 'anhtuan';
        $itz_academy_password = 'bHxi 2ouy 13lv CVI0 evwn rF74';
        $remote_booking = wp_remote_post('https://itz-academy.com/wp-json/external-camp/v1/coupon-check', array(
            'headers' => array(
                'Authorization' => 'Basic ' . base64_encode($itz_academy_username . ':' . $itz_academy_password)
            ),
            'body'    => array(
                'order_id' => $order_id,
                'coupon_code' => $coupon_code,
                'current_cart' => $current_cart,
            )
        ));
        if( is_wp_error($remote_booking) ) {
            $return['status'] = "error";
            $return['message'] = array("There are some errors with the remote booking, please try again or contact Administrator");
            wp_send_json($return);
            wp_die();
        }else{
            $remote_response = json_decode( wp_remote_retrieve_body($remote_booking), true );
            if($remote_response){
                wp_send_json($remote_response);
                wp_die();
            }
        }
    }
    $return['status'] = "error";
    $return['message'] = array("There current cart is empty, please try again or contact Administrator");
    wp_send_json($return);
    wp_die();
}

add_action('wp_ajax_itz_session_save_cookies', 'itz_session_save_cookies_ajax_func');
add_action('wp_ajax_nopriv_itz_session_save_cookies', 'itz_session_save_cookies_ajax_func');
function itz_session_save_cookies_ajax_func() {
    $player_id = intval(sanitize_text_field($_POST['player_id']));
    $player_name = sanitize_text_field($_POST['player_name']);
    $submission_id = intval(sanitize_text_field($_POST['submission_id']));
    setcookie('itz_player_id', $player_id, time() + (86400 * 365 * 10), "/");
    setcookie('itz_player_name', $player_name, time() + (86400 * 365 * 10), "/");
    setcookie('itz_submission_id', $submission_id, time() + (86400 * 365 * 10), "/");
    echo 'success';
    wp_die();
}

add_shortcode('itz_academy_camp_clinic', 'itz_academy_camp_clinic_shortcode');
function itz_academy_camp_clinic_shortcode($atts) {
    $time = strtotime('now');
    // $this->camp_clinic_enqueue();
    $atts = shortcode_atts( array(
        'category_ids' => null,
        'category_id' => 0,
        'product_id' => 0
    ), $atts, 'itz_academy_camp_clinic' );
    $search_raw = wp_remote_get("https://itz-academy.com/wp-json/external-camp/v1/listing?category_id=852&time={$time}");
    $search = json_decode(wp_remote_retrieve_body($search_raw), true);
    $shop_page_url = 'https://growthfitnessllc.com/group-classes-2/';

    $itz_player_id = isset($_COOKIE['itz_player_id']) ? $_COOKIE['itz_player_id'] : '';
    $itz_player_name = isset($_COOKIE['itz_player_name']) ? $_COOKIE['itz_player_name'] : '';

    $itz_monthly_membership = 'No';
    $monthly_membership_price = 40;
    if ($itz_player_id && $itz_player_name) {
        $response_raw = wp_remote_get("https://itz-academy.com/wp-json/external-camp/v1/check-monthly-membership?player_id={$itz_player_id}&time={$time}");
        $response = json_decode(wp_remote_retrieve_body($response_raw), true);
        // print_r($response);
        if ($response && isset($response['has_active_membership']) && $response['has_active_membership'] === 'Yes') {
            $itz_monthly_membership = 'Yes';
        }
        if ($response && isset($response['monthly_membership_price']) && $response['monthly_membership_price']) {
            $monthly_membership_price = $response['monthly_membership_price'];
        }
    }

    ob_start(); ?>
        <style>
            .itz-group-classes-page-container {
                width: 100%;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 50px;
            }

            #itz_sign_up_monthly_membership_btn {
                display: inline-block;
                margin-bottom: 20px;
                padding: 10px 20px;
                background-color: #2ea3f2;
                color: white;
                font-weight: bold;
                border-radius: 5px;
                text-decoration: none;
            }
        </style>
        <div class="itz-group-classes-page-container">
            <input type="hidden" name="itz_is_player_logged_in" id="itz_is_player_logged_in" value="<?php echo ($itz_player_id && $itz_player_name) ? 'Yes' : 'No'; ?>">
            <input type="hidden" name="itz_player_id" id="itz_player_id" value="<?php echo $itz_player_id; ?>">
            <input type="hidden" name="itz_player_name" id="itz_player_name" value="<?php echo $itz_player_name; ?>">
            <input type="hidden" name="itz_monthly_membership" id="itz_monthly_membership" value="<?php echo $itz_monthly_membership; ?>">
            <input type="hidden" name="itz_monthly_membership_price" id="itz_monthly_membership_price" value="<?php echo $monthly_membership_price; ?>">
            <?php if ($atts['product_id'] || $_GET['product_id']): ?>
                <?php
                    if ($_GET['product_id']) {
                        $product_id = intval(sanitize_text_field($_GET['product_id']));
                    } else {
                        $product_id = $atts['product_id'];
                    }
                    $product_raw = wp_remote_get( "https://itz-academy.com/wp-json/external-camp/v1/listing?product_id={$product_id}&time={$time}");
                ?>
                <?php if (is_wp_error($product_raw)): ?>
                    <div class="itz-bg-red-50 itz-text-red-700 itz-p-5 itz-rounded">There are something wrong with this shortcode. Please check again</div>
                <?php else: ?>
                    <?php $product = json_decode(wp_remote_retrieve_body($product_raw), true); ?>
                    <div class="itz-bg-white itz-shadow-2xl itz-p-5 itz-rounded" id="itz_camp_product_container">
                        <nav class="itz-bg-grey-light itz-rounded itz-mb-5 itz-w-full itz_camp_breadcrumb">
                            <ol class="itz-list-none itz-px-0 itz-text-grey-dark itz-m-0">
                                <li class="breadcrumb-item"><a href="<?php echo $shop_page_url; ?>" class="itz-font-bold">Group Classes</a></li>
                                <li><span class="itz-mx-2">/</span></li>
                                <?php foreach ($product['breadcrumbs'] as $item): ?>
                                    <li class="breadcrumb-item"><a href="<?php echo $shop_page_url . '?category_id=' . $item['id']; ?>" class="itz-font-bold"><?php echo $item['name']; ?></a></li>
                                    <li><span class="itz-mx-2">/</span></li>
                                <?php endforeach; ?>
                                <li class="breadcrumb-item"><?php echo $product['name']; ?></li>
                            </ol>
                        </nav>
                        <div class="itz-grid itz-grid-cols-1 itz-gap-4 md:itz-grid-cols-12">
                            <div class="md:itz-col-span-5 itz-col-span-1">
                                <img src="<?php echo $product['image'] ?>" alt="<?php echo $product['name'] ?>">
                            </div>
                            <div class="md:itz-col-span-7 itz-col-span-1">
                                <div class="itz-w-full itz-text-left">
                                    <h2 class="itz_camp_product_title"><?php echo $product['name'] ?></h2>
                                    <?php if ($product['schedules']): ?>
                                        <strong>Schedule(s)</strong>
                                        <?php echo $product['schedules']; ?>
                                    <?php endif; ?>
                                    <?php if ($itz_monthly_membership != 'Yes'): ?>
                                        <h3 class="itz_camp_single_price"><?php echo $product['price']; ?></h3>
                                    <?php endif; ?>
                                    <?php $stock_status = $product['stock_status']; ?>
                                    <?php if($stock_status === 'outofstock'): ?>
                                        <p class="itz_camp_single_stock outofstock itz-my-2">Sold Out</p>
                                    <?php else: ?>
                                        <?php if($product['stock_quantity']): ?>
                                            <p class="itz_camp_single_stock instock itz-my-2"><?php echo $product['stock_quantity']; ?> Spots</p>
                                        <?php else: ?>
                                            <p class="itz_camp_single_stock instock itz-my-2"><?php echo $product['stock_quantity']; ?>Spots Available</p>
                                        <?php endif; ?>
                                        <form class="row row-cols-lg-auto g-3 align-items-center" action="<?php echo home_url(); ?>" id="itz_camp_add_to_cart_form">
                                            <input type="hidden" name="itz_camp_product_id" id="itz_camp_product_id" value="<?php echo $product_id ?>">
                                            <input type="hidden" name="itz_camp_product_name" id="itz_camp_product_name" value="<?php echo $product['name'] ?>">
                                            <input type="hidden" name="itz_camp_product_image" id="itz_camp_product_image" value="<?php echo $product['image'] ?>">
                                            <input type="hidden" name="itz_camp_product_price" id="itz_camp_product_price" value="<?php echo $product['price_number'] ?>">
                                            <input type="hidden" name="itz_camp_product_stock" id="itz_camp_product_stock" value="<?php echo $product['stock_quantity'] ?>">
                                            <div class="itz-flex itz-col-span-7">
                                                <input type="number" class="input-text qty text itz-w-14 itz-hidden" step="1" min="1" max="1" name="quantity" id="itz_camp_product_quantity" value="1" title="Qty" size="4" placeholder="" inputmode="numeric" disabled>
                                                <button type="submit" class="itz-cursor-pointer itz-bg-red-500 hover:itz-bg-red-700 itz-text-white itz-font-bold itz-py-2 itz-px-4 itz-rounded focus:itz-outline-none focus:itz-shadow-outline">Add to cart</button>
                                            </div>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="itz-border-black itz-border itz-border-solid itz-p-3 itz-mt-4">
                            <?php echo $product['content']; ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <?php if ($itz_monthly_membership != 'Yes'): ?>
                <a href="#" id="itz_sign_up_monthly_membership_btn">Sign Up for Monthly Membership for FREE access to group trainings ($<?php echo $monthly_membership_price; ?>/month)</a>
                <?php endif; ?>
                <?php if ($search['children']): ?>
                    <div class="itz-grid itz-grid-cols-1 itz-gap-5 md:itz-grid-cols-3">
                        <?php foreach ($search['children'] as $item): ?>
                            <div class="itz-flex itz-col-span-1 itz-relative itz-bg-white itz-shadow-xl itz-p-3 mb-3 itz-rounded itz-transition itz-duration-300 hover:itz-shadow-none">
                                <?php
                                    if ($item['type'] === 'product') {
                                        if ($item['stock_status'] === 'outofstock') { ?>
                                            <span class="itz-p-3 itz-bg-red-600 itz-rounded itz-text-white itz_camp_stock">Sold Out</span>
                                        <?php } else { ?>
                                            <span class="itz-p-3 itz-bg-green-500 itz-rounded itz-text-white itz_camp_stock"><?php echo $item['stock_quantity']; ?> Spots</span>
                                        <?php } ?>
                                        <?php if ($itz_monthly_membership != 'Yes'): ?>
                                            <strong class="itz-p-3 itz-bg-yellow-500 itz-rounded itz-text-white itz_camp_price"><?php echo $item['price']; ?></strong>
                                        <?php endif; ?>
                                        <?php
                                        $link = $shop_page_url . '?product_id=' . $item['id'];
                                    } else {
                                        $link = $shop_page_url . '?category_id=' . $item['id'];
                                    }
                                ?>
                                <a class="itz-no-underline itz-w-full" href="<?php echo $link ?>" title="<?php echo $item['name'] ?>">
                                    <img src="<?php echo $item['image'] ?>" alt="<?php echo $item['name'] ?>">
                                    <p class="itz_camp_title itz-text-center"><strong class=""><?php echo $item['name'] ?></strong></p>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class='itz-text-center'>No Results</p>
                <?php endif; ?>

                <script>
                    jQuery(document).ready(function($) {
                        $('body').on('click', '#itz_session_submit_login_btn', function (e) {
                            e.preventDefault();
                            let username = $('#itz_username_login').val();
                            let password = $('#itz_password_login').val();
                            $.ajax({
                                cache: false,
                                type: "post",
                                url: "<?php echo admin_url('admin-ajax.php'); ?>",
                                data: {
                                    action: 'itz_growth_fitness_session_login',
                                    username: username,
                                    password: password
                                }, beforeSend: function () {
                                    $("#loading-overlay").show();
                                }, success: function (response) {
                                    if (response) {
                                        // console.log(response);
                                        if (response.status == 'success') {
                                            location.reload();
                                        } else {
                                            $('.itz_login_error_message').text(response.message);
                                            $('.itz_login_error_message').removeClass('itz-hidden');
                                        }
                                    }
                                    $("#loading-overlay").hide();
                                }
                            });
                        });
                    });
                </script>
            <?php endif; ?>
        </div>
    <?php return ob_get_clean();
}
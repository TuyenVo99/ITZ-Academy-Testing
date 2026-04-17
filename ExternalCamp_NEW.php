<?php
class ExternalCamp{
    public function __construct()
    {
        add_action('woocommerce_email_customer_details', array($this, 'email_confirmation_display_waiver_link'), 10, 4);
        add_filter('posts_where', function ($where, $query) {
            global $wpdb;
            $label = $query->query['query_label'] ?? '';
            if ($label === 'camp_clinic_future_only') {
                $where .= " AND {$wpdb->prefix}posts.menu_order > 0 ";
            }
            return $where;

        }, 10, 2);
        add_action('rest_api_init', function () {
            register_rest_route('external-camp/v1', '/listing', array(
                'methods' => 'GET',
                'callback' => array($this, 'external_camp_get_listing'),
                'permission_callback' => '__return_true'
            ));

            register_rest_route('external-camp/v1', '/category-select', array(
                'methods' => 'GET',
                'callback' => array($this, 'external_camp_get_category_select'),
                'permission_callback' => '__return_true'
            ));

            register_rest_route('external-camp/v1', '/custom-list', array(
                'methods' => 'GET',
                'callback' => array($this, 'external_camp_get_custom_list'),
                'permission_callback' => '__return_true'
            ));

            register_rest_route('external-camp/v1', '/cart-cross-sell', array(
                'methods' => 'GET',
                'callback' => array($this, 'external_camp_cart_cross_sells'),
                'permission_callback' => '__return_true'
            ));

            register_rest_route('external-camp/v1', '/booking', array(
                'methods' => 'POST',
                'callback' => array($this, 'external_camp_order_processing'),
                'permission_callback' => '__return_true',
            ));

            register_rest_route('external-camp/v1', '/session-booking', array(
                'methods' => 'POST',
                'callback' => array($this, 'external_session_order_processing'),
                'permission_callback' => '__return_true',
            ));

            register_rest_route('external-camp/v1', '/coupon-check', array(
                'methods' => 'POST',
                'callback' => array($this, 'external_camp_coupon_check'),
                'permission_callback' => '__return_true',
            ));

            register_rest_route('external-camp/v1', '/gf-group-training-add-monthly-membership-to-cart', array(
                'methods' => 'POST',
                'callback' => array($this, 'external_gf_group_training_add_monthly_membership_to_cart'),
                'permission_callback' => '__return_true',
            ));

            register_rest_route('external-camp/v1', '/check-monthly-membership', array(
                'methods' => 'GET',
                'callback' => array($this, 'external_gf_group_training_check_monthly_membership'),
                'permission_callback' => '__return_true',
            ));
        });
    }

    public function external_camp_get_listing($request){
        $params = wp_parse_args($request->get_params(), [
            'category_id' => 0,
            'product_id' => 0,
            'category_ids' => null,
            'from' => '',
            'to' => '',
            'sport' => '',
            'type' => ''
        ]);
        $return = array();
        if ($params['product_id']) {
            $product_id = intval($params['product_id']);
            if (get_post_type($product_id) === 'product') {
                $return = $this->get_product_data_by_id($product_id);
                $upsells = $this->get_product_upsells($product_id);
                if($upsells){
                    $return['upsell'] = $upsells;
                }
                $return['status'] = 'success';
            } else {
                $return['status'] = 'failed';
            }
        }elseif ($params['from'] || $params['to'] || $params['sport'] || $params['type']){
            $chosen_camp_ids = $chosen_cat_ids = array();
            if($params['from'] || $params['to']){
                $from = date('Ymd', strtotime($params['from']));
                $to = date('Ymd', strtotime($params['to']));
                global $wpdb;
                $date_query = "SELECT wpl9_postmeta.* FROM `wpl9_postmeta` INNER JOIN `wpl9_posts` ON wpl9_posts.ID = wpl9_postmeta.post_id WHERE wpl9_posts.post_status = 'publish' AND wpl9_postmeta.meta_key LIKE 'camp_clinic_datetime_%_date'";
                if($from){
                    $date_query .= " AND wpl9_postmeta.meta_value >= '{$from}'";
                }
                if($to){
                    $date_query .= " AND wpl9_postmeta.meta_value <= '{$to}'";
                }
                $camp_clinic_schedules = $wpdb->get_results($date_query);
                if($camp_clinic_schedules){
                    foreach ($camp_clinic_schedules as $schedule){
                        $chosen_camp_ids[] = $schedule->post_id;
                    }
                }else{
                    $chosen_camp_ids = array(0);
                }
            }
            if($params['sport']){
                if($params['sport'] === "Baseball"){
                    if($params['type']){
                        switch ($params['type']){
                            case "Catching":
                                $chosen_cat_ids = array(685);
                                break;
                            case "Defense":
                                $chosen_cat_ids = array(672);
                                break;
                            case "Hitting":
                                $chosen_cat_ids = array(668);
                                break;
                            case "Pitching":
                                $chosen_cat_ids = array(670);
                                break;
                            default:
                                $chosen_cat_ids = array(722);
                        }
                    }else{
                        $chosen_cat_ids = array(687);
                    }
                }else{
                    if($params['type']){
                        switch ($params['type']){
                            case "Catching":
                                $chosen_cat_ids = array(619);
                                break;
                            case "Defense":
                                $chosen_cat_ids = array(620);
                                break;
                            case "Hitting":
                                $chosen_cat_ids = array(682);
                                break;
                            case "Pitching":
                                $chosen_cat_ids = array(683);
                                break;
                            default:
                                $chosen_cat_ids = array(723);
                        }
                    }else{
                        $chosen_cat_ids = array(686);
                    }
                }
            }else{
                if($params['type']){
                    switch ($params['type']){
                        case "Catching":
                            $chosen_cat_ids = array(619, 685);
                            break;
                        case "Defense":
                            $chosen_cat_ids = array(620, 672);
                            break;
                        case "Hitting":
                            $chosen_cat_ids = array(682, 668);
                            break;
                        case "Pitching":
                            $chosen_cat_ids = array(683, 670);
                            break;
                        default:
                            $chosen_cat_ids = array(723, 722);
                    }
                }
            }
            if(!$chosen_cat_ids){
                $chosen_cat_ids = array(636);
            }
            $product_args = array(
                'post_type' => 'product',
                'posts_per_page' => -1,
                'orderby' => 'menu_order',
                'query_label' => 'camp_clinic_future_only',
                'order' => 'ASC',
                'tax_query' => array(
                    array(
                        'taxonomy' => 'product_cat',
                        'field' => 'term_id',
                        'terms' => $chosen_cat_ids,
                    ),
                )
            );
            if($chosen_camp_ids){
                $product_args['post__in'] = $chosen_camp_ids;
            }
            $return['name'] = "Search Results";
            $return['breadcrumbs'] = array();
            $products = new WP_Query($product_args);
            if ( $products->have_posts() ) :
                while ( $products->have_posts() ) : $products->the_post();
                    $product_id = get_the_ID();
                    $wc_product = wc_get_product($product_id);
                    $return['children'][] = array(
                        'type' => 'product',
                        'name' => get_the_title($product_id),
                        'id' => $product_id,
                        'image' => get_the_post_thumbnail_url($product_id, 'full'),
                        'price' => $wc_product->get_price_html(),
                        'price_number' => $wc_product->get_price(),
                        'stock_quantity' => $wc_product->get_stock_quantity(),
                        'stock_status' => $wc_product->get_stock_status(),
                    );
                endwhile;
                wp_reset_postdata();
            endif;
        }elseif ($params['category_id']) {
            $category_id = intval($params['category_id']);
            $return['name'] = get_term( $category_id )->name;
            $return['breadcrumbs'] = $this->get_product_breadcrumbs_data($category_id, 'category');
            $term_children = get_terms(
                array(
                    'taxonomy' => 'product_cat',
                    'hide_empty' => false,
                    'parent' => $category_id,
                )
            );
            $return['children'] = array();
            if ($term_children) {
                foreach ($term_children as $term_child) {
                    if($term_child->term_id !== 673){
                        $thumbnail_id = get_term_meta( $term_child->term_id, 'thumbnail_id', true );
                        $image = wp_get_attachment_url( $thumbnail_id );
                        $return['children'][] = array(
                            'type' => 'sub_category',
                            'name' => $term_child->name,
                            'id' => $term_child->term_id,
                            'image' => $image
                        );
                    }
                }
            } else {
                $product_args = array(
                    'post_type' => 'product',
                    'posts_per_page' => -1,
                    'orderby' => 'menu_order',
                    'query_label' => 'camp_clinic_future_only',
                    'order' => 'ASC',
                    'tax_query' => array(
                        array(
                            'taxonomy' => 'product_cat',
                            'field' => 'term_id',
                            'terms' => $category_id,
                        ),
                    )
                );
                $products = new WP_Query($product_args);
                if ( $products->have_posts() ) :
                    while ( $products->have_posts() ) : $products->the_post();
                        $product_id = get_the_ID();
                        $wc_product = wc_get_product($product_id);
                        $return['children'][] = array(
                            'type' => 'product',
                            'name' => get_the_title($product_id),
                            'id' => $product_id,
                            'image' => get_the_post_thumbnail_url($product_id, 'full'),
                            'price' => $wc_product->get_price_html(),
                            'price_number' => $wc_product->get_price(),
                            'stock_quantity' => $wc_product->get_stock_quantity(),
                            'stock_status' => $wc_product->get_stock_status(),
                        );
                    endwhile;
                    wp_reset_postdata();
                endif;
            }
        }elseif ($params['category_ids']) {
            $category_ids = explode(',', $params['category_ids']);
            if(is_array($category_ids) && !empty($category_ids)){
                $return['category'] = array();
                foreach ($category_ids as $category_id){
                    $term = get_term_by('id', $category_id, 'product_cat');
                    $thumbnail_id = get_term_meta($category_id, 'thumbnail_id', true);
                    $image = wp_get_attachment_image_src($thumbnail_id, 'full');
                    $return['category'][] =  array(
                        'name' => $term->name,
                        'id' => $category_id,
                        'image' => $image
                    );
                }
            }
        }
        wp_send_json($return);
        wp_die();
    }

    public function external_camp_get_category_select(){
        $category = wp_dropdown_categories(array(
            'show_option_none' => 'Choose a category',
            'option_none_value' => '',
            'required' => true,
            'orderby' => 'name',
            'order' => 'ASC',
            'child_of' => 636,
            'exclude' => 673,
            'echo' => 0,
            'hierarchical' => 1,
            'taxonomy' => 'product_cat',
            'name' => 'itz_camp_shortcode_generator_category',
            'id' => 'itz_camp_shortcode_generator_category',
            'class' => 'itz-block itz-w-full itz-max-w-full	 itz-mt-1 itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0',
        ));
        wp_send_json(array(
            'category' => $category
        ));
        wp_die();
    }

    public function external_camp_get_custom_list($request){
        $params = wp_parse_args($request->get_params(), [
            'category_id' => 0,
            'thumbnail' => 'Yes',
            'limit' => -1,
            'orderby' => 'menu_order',
            'order' => 'ASC',
            'shop_url' => ''
        ]);

        $product_args = array(
            'post_type' => 'product',
            'posts_per_page' => $params['limit'],
            'orderby' => $params['orderby'],
            'order' => $params['order'],
            'query_label' => 'camp_clinic_future_only',
            'tax_query' => array(
                array(
                    'taxonomy' => 'product_cat',
                    'field'    => 'term_id',
                    'terms'    => $params['category_id'],
                ),
            )
        );
        $products = new WP_Query($product_args);
        $product_list = "";
        if ( $products->have_posts() ) :
            ob_start() ?>
            <div class="itz-w-full">
                <ul class="itz-list-none itz-p-0">
                    <?php while ( $products->have_posts() ) : $products->the_post();
                        $product_id = get_the_ID();
                        ?>
                        <li>
                            <?php if($params['thumbnail'] === "Yes"){  ?>
                                <div class="itz-flex itz-gap-2">
                                    <div class="itz-flex-none itz-w-7 itz-h-7">
                                        <?php if($params['shop_url']) echo "<a href='{$params['shop_url']}?product_id={$product_id}'>" ?>
                                            <?php echo get_the_post_thumbnail($product_id, 'shop_thumbnail', array( 'class' => 'itz-inline-block itz-mr-2 itz-align-top' )); ?>
                                        <?php if($params['shop_url']) echo "</a>" ?>
                                    </div>
                                    <div class="flex-1">
                                        <?php if($params['shop_url']) echo "<a href='{$params['shop_url']}?product_id={$product_id}'>" ?>
                                            <?php echo get_the_title($product_id); ?>
                                        <?php if($params['shop_url']) echo "</a>" ?>
                                    </div>
                                </div>
                            <?php }else{  ?>
                                <?php if($params['shop_url']) echo "<a href='{$params['shop_url']}?product_id={$product_id}'>" ?>
                                    <?php echo get_the_title($product_id); ?>
                                <?php if($params['shop_url']) echo "</a>" ?>
                            <?php } ?>
                        </li>
                    <?php endwhile; ?>
                </ul>
            </div>
            <?php
            $product_list = ob_get_clean();
            wp_reset_postdata();
        endif;
        wp_send_json(array('product' => $product_list));
        wp_die();
    }

    public function external_camp_cart_cross_sells($request){
        $params = wp_parse_args($request->get_params(), [
            'product_ids' => null,
        ]);
        $return = array();
        if ($params['product_ids']) {
            $product_ids = explode(',', $params['product_ids']);
            if($product_ids){
                foreach ($product_ids as $product_id){
                    $cross_sells = $this->get_product_cross_sells($product_id);
                    if($cross_sells){
                        $return = array_merge($return, $cross_sells);
                    }
                }
            }
        }
        wp_send_json($return);
        wp_die();
    }

    public function external_camp_order_processing($request){
        global $wpdb;
        $return = array();
        $params = wp_parse_args($request->get_params(), [
            'first_name' => 0,
            'order_id' => '',
            'coupon_code' => '',
            'last_name' => 0,
            'email' => '',
            'phone' => '',
            'address' => '',
            'city' => '',
            'state' => '',
            'postcode' => '',
            'country' => '',
            'products' => array(),
            'renting_locations' => array(),
            'renting_lessons' => array(),
            'waiver_form_file' => '',
            'card_number' => '',
            'card_exp_month' => '',
            'card_exp_year' => '',
            'card_cvv' => '',
            'order_prefix' => ''
        ]);
        $order_id = $location_order_id = false;
        $order = false;
        $location_price = 0;
        $lesson_price = 0;
        $total_price = 0;
        $transaction_id = 0;
        $renting_lanes = "";
        $itz_location = new ItzLocation();
        if($params['products']){
            foreach ($params['products'] as $product){
                $wc_product = wc_get_product($product['id']);
                $product_name = get_the_title($product['id']);
                if(!$wc_product){
                    $return['status'] = 'error';
                    $return['message'] = array($product_name . ' does not existed in ITZ Academy');
                    wp_send_json($return);
                    wp_die();
                }else{
                    $real_quantity = $wc_product->get_stock_quantity();
                    if($real_quantity !== null){
                        $real_quantity = intval($wc_product->get_stock_quantity());
                        $ext_quantity = intval($product['quantity']);
                        if($ext_quantity > $real_quantity){
                            $return['status'] = 'error';
                            $return['message'] = array('The quantity for ' . $product_name . ' at ITZ Academy is not enough');
                            wp_send_json($return);
                            wp_die();
                        }
                    }
                }
            }
            $address = array(
                'first_name' => $params['first_name'],
                'last_name'  => $params['last_name'],
                'email'      => $params['email'],
                'phone'      => $params['phone'],
                'address_1'  => $params['address'],
                'city'       => $params['city'],
                'state'      => $params['state'],
                'postcode'   => $params['postcode'],
                'country'    => 'US'
            );
            // Now we create the order
            if($params['order_id'] === 'new_order'){
                $order = wc_create_order();
                // $order->update_status("pending", 'Order imported from external website.', TRUE);
            }else{
                $order = wc_get_order($params['order_id']);
                $order->remove_order_items();
            }
            if($order){
                $order_id = $order->get_id();

                // check parent account
                if (is_email($params['email'])) {
                    if (email_exists($params['email'])) {
                        $parent_account = get_user_by('email', $params['email']);
                        if ($parent_account) {
                            if (!in_array('parent', (array)$parent_account->roles)) {
                                $parent_account->add_role('parent');
                            }
                            $child_ids = get_field('child_ids', 'user_' . $parent_account->ID);
                            $child_name_arr = array();
                            foreach ($child_ids as $child_id){
                                $child = get_user_by('id', $child_id);
                                $child_name_arr[] = strtolower($child->first_name . ' ' . $child->last_name);
                            }
                        }
                    }
                }

                foreach ($params['products'] as $product) {
                    $order->add_product( wc_get_product($product['id']), intval($product['quantity']));
                    if($product['player']){
                        update_post_meta($order_id, 'player_' . $product['id'], $product['player']);
                    }
                    // update_post_meta($order_id, 'player_age_' . $product['id'], sanitize_text_field($product['player_age']));
                    
                    // add players
                    if ($parent_account) {
                        foreach ($product['player_arr'] as $player) {
                            if (!in_array(strtolower($player['first_name'] . ' ' . $player['last_name']), $child_name_arr)) {
                                $player_username = strtolower(sanitize_user($player['first_name'] . $player['last_name'], true));
                                $i = 1;
                                while (username_exists($player_username)) {
                                    $player_username = strtolower(sanitize_user($player['first_name'] . $player['last_name'], true) . "_" . $i);
                                    $i++;
                                }
                                $player_password = 'itzacademy1';
                                $created_player_id = wp_create_user($player_username, $player_password);
                                if (!is_wp_error($created_player_id)) {
                                    wp_update_user(
                                        array(
                                            'ID' => $created_player_id,
                                            'first_name' => $player['first_name'],
                                            'last_name' => $player['last_name'],
                                            'display_name' => $player['first_name'] . " " . $player['last_name'],
                                            'role' => 'student'
                                        )
                                    );
                                    update_user_meta($created_player_id, 'account_status', 'approved');
                                    $child_name_arr[] = strtolower($player['first_name'] . ' ' . $player['last_name']);

                                    $parent_child_ids = get_field('child_ids', 'user_' . $parent_account->ID);
                                    if(!is_array($parent_child_ids)){
                                        $parent_child_ids = array();
                                    }
                                    $parent_child_ids[] = strval($created_player_id);
                                    update_field('child_ids', $parent_child_ids, 'user_' . $parent_account->ID);
                                    update_field('parent_ids', array(strval($parent_account->ID)), 'user_' . $created_player_id);

                                    $player_email_template = get_field('player_welcome_email_after_camp_clinic_order', 'option');
                                    if (is_email($params['email']) && $player_email_template) {
                                        $mail_headers = array('Content-Type: text/html; charset=UTF-8');
                                        $searchReplaceArray = array(
                                            '{parent_full_name}' => $parent_account->first_name . " " . $parent_account->last_name,
                                            '{player_full_name}' => $player['first_name'] . " " . $player['last_name'],
                                            '{player_username}'  => $player_username,
                                            '{player_password}'  => $player_password,
                                            '\\'                 => ""
                                        );
                                        $player_email_subject = str_replace(
                                            array_keys($searchReplaceArray),
                                            array_values($searchReplaceArray),
                                            $player_email_template['subject']
                                        );
                                        $player_email_content = str_replace(
                                            array_keys($searchReplaceArray),
                                            array_values($searchReplaceArray),
                                            $player_email_template['content']
                                        );
                                        wp_mail($params['email'], $player_email_subject, $player_email_content, $mail_headers);
                                    }
                                }
                            }
                        }
                    }
                }
                $order->set_address( $address, 'billing' );
                if($params['coupon_code']){
                    $apply_coupon = $order->apply_coupon($params['coupon_code']);
                    if(is_wp_error($apply_coupon)){
                        $return['status'] = "error";
                        $return['message'] = array($apply_coupon->get_error_message());
                        wp_send_json($return);
                        wp_die();
                    }
                }
                $order->calculate_totals();
                $total_price += $order->get_total();
            }else{
                $return['status'] = 'error';
                $return['message'] = array('The order cannot be created at ITZ Academy. Please contact Administrator');
            }
            if($return['status'] === 'error'){
                wp_send_json($return);
                wp_die();
            }
        }
        if($params['renting_locations']){
            $price_30 = floatval(get_field('itz_location_30_minute_price', 'option'));
            $price_60 = floatval(get_field('itz_location_hourly_price', 'option'));
            $hittrax_30 = floatval(get_field('itz_location_hittrax_30_minute_price', 'option'));
            $hittrax_60 = floatval(get_field('itz_location_hittrax_hourly_price', 'option'));
            $machine_price = floatval(get_field('itz_location_machine_price', 'option'));
            $wpdb->insert('wpl9_itz_location_order',
                array(
                    'first_name' => $params['first_name'],
                    'last_name'  => $params['last_name'],
                    'email'      => $params['email'],
                    'phone'      => $params['phone'],
                    'address'  => $params['address'],
                    'city'       => $params['city'],
                    'state'      => $params['state'],
                    'postcode'   => $params['postcode'],
                    'status' => 'Pending',
                    'waiver_form_file' => $params['waiver_form_file']
                )
            );
            $location_order_id = $wpdb->insert_id;
            $renting_lanes .= "<ul>";
            foreach ($params['renting_locations'] as $location){
                $start_time = date('Y-m-d H:i:s', strtotime($location['start']));
                $end_time = date('Y-m-d H:i:s', strtotime($location['start']) + intval($location['range']));
                $lane_id = intval($location['lane']);
                $machine_id = intval($location['machine']);
                $mat_id = intval($location['mat']);
                $mound_id = intval($location['mound']);
                $hittrax_id = intval($location['hittrax']);
                $lane_usage = $wpdb->get_var("SELECT 1 FROM `wpl9_itz_location_usage` WHERE lane_id = '{$lane_id}' AND ((start_time >= '{$start_time}' AND start_time < '{$end_time}') OR (end_time > '{$start_time}' AND end_time <= '{$end_time}') OR (start_time < '{$start_time}' AND end_time > '{$end_time}'))  LIMIT 1");
                if(intval($location['range']) === 1800){
                    $price = $price_30;
                }else{
                    $price = $price_60;
                }
                if($lane_usage){
                    $wpdb->delete('wpl9_itz_location_order', array('ID' => $location_order_id));
                    $wpdb->delete('wpl9_itz_location_usage', array('type' => 'External Rental', 'schedule_id' => $location_order_id));
                    wp_send_json(array(
                        'status' => 'error',
                        'message' => array('The chosen Space is not available at the chosen time')
                    ));
                    wp_die();
                }
                if($machine_id){
                    $machine_usage = $wpdb->get_var("SELECT 1 FROM `wpl9_itz_location_usage` WHERE machine_id = '{$machine_id}' AND ((start_time >= '{$start_time}' AND start_time < '{$end_time}') OR (end_time > '{$start_time}' AND end_time <= '{$end_time}') OR (start_time < '{$start_time}' AND end_time > '{$end_time}'))  LIMIT 1");
                    if($machine_usage){
                        $wpdb->delete('wpl9_itz_location_order', array('ID' => $location_order_id));
                        ItzLocation::delete_location_facility_usage($location_order_id, 'External Rental');
                        wp_send_json(array(
                            'status' => 'error',
                            'message' => array('The chosen Pitching Machine is not available at the chosen time')
                        ));
                        wp_die();
                    }
                    $price += $machine_price;
                }
                if($mat_id){
                    $mat_usage = $wpdb->get_var("SELECT 1 FROM `wpl9_itz_location_usage` WHERE mat_id = '{$mat_id}' AND ((start_time >= '{$start_time}' AND start_time < '{$end_time}') OR (end_time > '{$start_time}' AND end_time <= '{$end_time}') OR (start_time < '{$start_time}' AND end_time > '{$end_time}'))  LIMIT 1");
                    if($mat_usage){
                        $wpdb->delete('wpl9_itz_location_order', array('ID' => $location_order_id));
                        ItzLocation::delete_location_facility_usage($location_order_id, 'External Rental');
                        wp_send_json(array(
                            'status' => 'error',
                            'message' => array('The chosen Pitching Mat is not available at the chosen time')
                        ));
                        wp_die();
                    }
                }
                if($mound_id){
                    $mound_usage = $wpdb->get_var("SELECT 1 FROM `wpl9_itz_location_usage` WHERE mound_id = '{$mound_id}' AND ((start_time >= '{$start_time}' AND start_time < '{$end_time}') OR (end_time > '{$start_time}' AND end_time <= '{$end_time}') OR (start_time < '{$start_time}' AND end_time > '{$end_time}'))  LIMIT 1");
                    if($mound_usage){
                        $wpdb->delete('wpl9_itz_location_order', array('ID' => $location_order_id));
                        ItzLocation::delete_location_facility_usage($location_order_id, 'External Rental');
                        wp_send_json(array(
                            'status' => 'error',
                            'message' => array('The chosen Pitching Mound is not available at the chosen time')
                        ));
                        wp_die();
                    }
                }
                if($hittrax_id){
                    $hittrax_usage = $wpdb->get_var("SELECT 1 FROM `wpl9_itz_location_usage` WHERE hittrax_id = '{$hittrax_id}' AND ((start_time >= '{$start_time}' AND start_time < '{$end_time}') OR (end_time > '{$start_time}' AND end_time <= '{$end_time}') OR (start_time < '{$start_time}' AND end_time > '{$end_time}'))  LIMIT 1");
                    if($hittrax_usage){
                        $wpdb->delete('wpl9_itz_location_order', array('ID' => $location_order_id));
                        ItzLocation::delete_location_facility_usage($location_order_id, 'External Rental');
                        wp_send_json(array(
                            'status' => 'error',
                            'message' => array('HitTrax is not available at the chosen time')
                        ));
                        wp_die();
                    }
                    if(intval($location['range']) === 1800){
                        $price += $hittrax_30;
                    }else{
                        $price += $hittrax_60;
                    }
                }
                $renting_lanes .= "<li>";
                if($location['sport']){
                    $renting_lanes .= "[" . $location['sport']. "] ";
                }
                $renting_lanes .= $location['title'] . " (from " . $location['start'] . ")</li>";
                $location_price += $price;
                $wpdb->insert('wpl9_itz_location_usage', array(
                    'type' => 'External Rental',
                    'schedule_id' => $location_order_id,
                    'lane_id' => $lane_id,
                    'start_time' => $start_time,
                    'end_time' => $end_time,
                    'machine_id' => $machine_id,
                    'mat_id' => $mat_id,
                    'mound_id' => $mound_id,
                    'hittrax_id' => $hittrax_id,
                    'price' => $price
                ));
                $usage_id = $wpdb->insert_id;
                $itz_location->add_location_activity('Usage Updated', $usage_id, $start_time, $end_time, $lane_id, $machine_id, $mat_id, $mound_id, $hittrax_id);
            }
            $renting_lanes .= "</ul>";
            $wpdb->update('wpl9_itz_location_order', array('price' => $location_price), array('ID' => $location_order_id));
            $total_price += $location_price;
            if($return['status'] === 'error'){
                wp_send_json($return);
                wp_die();
            }
        }
        //
        $is_test_v2 = false;
        if ($params['renting_lessons']) {
            foreach ($params['renting_lessons'] as $lesson) {
                if ($lesson['cart_package_id']) {
                    $lesson_price += 0;
                } else {
                    $lesson_price += $lesson['price'];
                }
                if (isset($lesson['booking_mode']) && $lesson['booking_mode'] == 'test_v2') {
                    $is_test_v2 = true;
                }
            }
            $total_price += $lesson_price;
        }
        //
        $api_mode = get_field("payjunction_api_mode", "option");
        // if ($is_test_v2 === true) {
        //     $api_mode = 'Sandbox';
        // }
        if($api_mode === "Sandbox"){
            $api_url = "https://api.payjunctionlabs.com";
            $api_key = get_field("payjunction_sandbox_api_key", "option");
            $api_username = get_field("payjunction_sandbox_api_username", "option");
            $api_password = get_field("payjunction_sandbox_api_password", "option");
        }else{
            $api_url = "https://api.payjunction.com";
            $api_key  = get_field("payjunction_api_key", "option");
            $api_username  = get_field("payjunction_api_username", "option");
            $api_password  = get_field("payjunction_api_password", "option");
        }
        if($order_id || $location_order_id || $params['renting_lessons']){
            if($params['payment_method'] === 'cash_check'){
                $return['message'] = [];
                if($order){
                    WC()->payment_gateways();
                    WC()->shipping();
                    WC()->mailer()->customer_invoice( $order );
                    $order->update_status("wc-invoiced", '');
                    $return['status'] = "success";
                    $return['message'][] = "Your order has been made successfully. Please check your email for more information";
                }
                if($location_order_id){
                    $waiver_link = home_url() . '/crm-actions/rental-waiver/' . $location_order_id . '/' . md5('CRM_rental-waiver' . $location_order_id);
                    $searchReplaceArray = array(
                        '{first_name}' => $params['first_name'],
                        '{last_name}'  => $params['last_name'],
                        '{email}'  => $params['email'],
                        '{phone}' => $params['phone'],
                        '{address}'  => $params['address'] . " " . $params['city'] . ", " . $params['state'] . " " . $params['postcode'],
                        '{renting_lanes}'  => $renting_lanes,
                        '{price}'  => '$' . $location_price,
                        '{status}' => 'Pending (Will Bring Cash/Check To Pay)',
                        // '{waiver_form_url}' => $waiver_link,
                        '{convenience_fee}' => 'Free',
                        '{total_price}' => '$' . $location_price,
                        '\\'                 => ""
                    );
                    $exist_waiver = $wpdb->get_row("SELECT waiver_form_file FROM `wpl9_itz_location_order` WHERE email = '" . $params['email'] . "' AND waiver_form_file != ''");
                    if ($exist_waiver && $exist_waiver->waiver_form_file != '') {
                        $searchReplaceArray['NOTE: Please use this link to sign the waiver form: {waiver_form_url}'] = '';
                    } else {
                        $searchReplaceArray['{waiver_form_url}'] = $waiver_link;
                    }
                    $this->rental_send_mail_and_update($searchReplaceArray, $location_order_id, $params['email']);
                    $this->create_account_for_rental($params, $location_order_id);
                    $return['status'] = "success";
                    // check email has signed waiver form
                    if ($exist_waiver && $exist_waiver->waiver_form_file != '') {
                        $wpdb->update('wpl9_itz_location_order', array('waiver_form_file' => $exist_waiver->waiver_form_file), array('ID' => $location_order_id));
                    } else {
                        $return['message'][] = "Please click <a href='" . $waiver_link . "' target='_blank'>HERE</a> to sign the waiver form.";
                    }
                    //
                }
                //
                if ($params['renting_lessons']) {
                    $itz_lesson = new ItzLesson();
                    foreach ($params['renting_lessons'] as $lesson) {
                        if (($lesson['type'] == 'single_lesson' && !$lesson['cart_package_id']) || $lesson['type'] == 'package_lesson') {
                            //
                            ob_start(); ?>
                            <ul>
                                <?php $booking_user = get_user_by('id', $lesson['player']); ?>
                                <?php if ($booking_user) { ?>
                                    <li>Player: <?php echo $booking_user->first_name . " " . $booking_user->last_name; ?></li>
                                <?php } ?>
                                <li>Sport: <?php echo $lesson['sport']; ?></li>
                                <?php if ($lesson['type'] == 'single_lesson') { ?>
                                    <li>Type: Single Lesson</li>
                                    <?php $lesson_type = $wpdb->get_var("SELECT name FROM `wpl9_lesson_types` WHERE ID='" . $lesson['lesson'] . "'"); ?>
                                    <?php if ($lesson_type) {
                                                if (strpos($lesson_type, "Rental") !== false || strpos($lesson_type, "rental") !== false) {
                                                    $booking_type = "Rental";
                                            }}
                                            ?>
                                    <li>Booking Type: <?php echo $lesson_type ?></li>
                                <?php } else { ?>
                                    <li>Type: Lesson Package</li>
                                    <?php $package = $wpdb->get_var("SELECT name FROM `wpl9_lesson_packages` WHERE ID='" . $lesson['package_id'] . "'"); ?>
                                    <?php if ($package) { ?>
                                        <li>Lesson Package: <?php echo $package ?></li>
                                    <?php } ?>
                                <?php } ?>
                                <li>Price: $<?php echo $lesson['price']; ?></li>
                            </ul>
                            <?php $booking_details = ob_get_clean();
                            //
                            if ($lesson['type'] == 'single_lesson') {
                                $wpdb->insert('wpl9_lesson_bookings',
                                    array(
                                        'sport' => $lesson['sport'],
                                        'type' => 'Single Lesson',
                                        'type_id' => $lesson['lesson'],
                                        'user_id' => $lesson['player'],
                                        'price' => $lesson['price'],
                                        'due_date' => current_time('Ymd'),
                                        'status' => 'Not Paid',
                                        'attached_lesson' => 0
                                    )
                                );
                            } else if ($lesson['type'] == 'package_lesson') {
                                $wpdb->insert('wpl9_lesson_bookings',
                                    array(
                                        'sport' => $lesson['sport'],
                                        'type' => 'Lesson Package',
                                        'type_id' => null,
                                        'package_id' => $lesson['package_id'],
                                        'user_id' => $lesson['player'],
                                        'price' => $lesson['price'],
                                        'due_date' => current_time('Ymd'),
                                        'status' => 'Not Paid',
                                        'attached_lesson' => 0
                                    )
                                );
                            }
                            $booking_id = $wpdb->insert_id;
                            $activity_type = "Booking Inserted";
                            $activity_content = "<h4>Booking Details:</h4>" . $booking_details;
                            if ($lesson['type'] == 'package_lesson') {
                                $wpdb->insert('wpl9_lesson_booking_activity',
                                    array(
                                        'booking_id' => $booking_id,
                                        'type' => $activity_type,
                                        'creator_id' => get_current_user_id(),
                                        'content' => $activity_content,
                                        'created_time' => current_time('mysql')
                                    )
                                );
                                // send billing
                                $billing_template = get_field('itz_lesson_package_billing_email', 'option');
                                $payment_link = home_url() . "/crm-actions/lesson-booking-payment/" . $booking_id . "/" . md5('CRM_lesson-booking-payment' . $booking_id);
                                $payment_short_link = create_short_url($payment_link);
                                $payment_link = '<a href="' . $payment_short_link . '">' . $payment_short_link . '</a>';
                                $player = get_user_by('id', $lesson['player']);
                                $package_name = $wpdb->get_var("SELECT name FROM `wpl9_lesson_packages` WHERE ID='" . $lesson['package_id'] . "'");
                                $searchReplaceArray = array(
                                    '{player_name}' => $player->first_name . " " . $player->last_name,
                                    '{package_name}' => $package_name,
                                    '{price}' => "$" . $lesson['price'],
                                    '{payment_link}' => $payment_link,
                                    '\\' => ""
                                );
                                $subject = str_replace(
                                    array_keys($searchReplaceArray),
                                    array_values($searchReplaceArray),
                                    $billing_template['subject']
                                );
                                $content = str_replace(
                                    array_keys($searchReplaceArray),
                                    array_values($searchReplaceArray),
                                    $billing_template['content']
                                );
                                $content = apply_filters('the_content', $content);
                                $mail_headers = array('Content-Type: text/html; charset=UTF-8');
                                itz_send_notification_func('billing', $player->user_email, $player->ID, $subject, $content, $mail_headers, array(), 'No');
                                $parents = get_parent_by_child_id($lesson['player']);
                                if($parents){
                                    foreach ($parents as $parent){
                                        itz_send_notification_func('billing', $parent->user_email, $parent->ID, $subject, $content, $mail_headers, array(), 'No');
                                    }
                                }
                                $send_sms = get_field('itz_lesson_package_send_billing_sms', 'option');
                                $sms_content = get_field('itz_lesson_package_billing_sms_template', 'option');
                                if ($send_sms === "Yes" && $sms_content) {
                                    $searchReplaceArray = array(
                                        '{player_name}' => $player->first_name . " " . $player->last_name,
                                        '{package_name}' => $package_name,
                                        '{price}' => "$" . $lesson['price'],
                                        '{payment_link}' => $payment_short_link,
                                        '\\' => ""
                                    );
                                    $sms_content = str_replace(
                                        array_keys($searchReplaceArray),
                                        array_values($searchReplaceArray),
                                        $sms_content
                                    );
                                    send_sms_message_via_openphone_for_customer('lesson', $player->ID, $sms_content);
                                }
                                // attach lesson for package
                                foreach ($params['renting_lessons'] as $single_lesson) {
                                    if ($single_lesson['cart_package_id'] == $lesson['id']) {
                                        //
                                        $end_time = date("Y-m-d H:i:s", strtotime($single_lesson['start']) + $single_lesson['range']);
                                        $lane = $wpdb->get_row("SELECT wpl9_itz_location_lanes.name, wpl9_itz_locations.ID AS location_id, wpl9_itz_locations.name AS location_name FROM `wpl9_itz_location_lanes` INNER JOIN `wpl9_itz_locations` ON wpl9_itz_locations.ID = wpl9_itz_location_lanes.location_id WHERE wpl9_itz_location_lanes.ID='" . $single_lesson['lane'] . "'");
                                        $location = $lane->location_name . " " . $lane->name;
                                        $wpdb->insert('wpl9_lesson_schedules_unconfirmed',
                                            array(
                                                'booking_id' => $booking_id,
                                                'type_id' => $single_lesson['lesson'],
                                                'location_type' => 'dropdown',
                                                'location' => $location,
                                                'itz_location_id' => $lane->location_id,
                                                'start_time' => date("Y-m-d H:i:s", strtotime($single_lesson['start'])),
                                                'end_time' => $end_time,
                                                'player' => $single_lesson['player'],
                                                'coach' => $single_lesson['coach'],
                                                'is_player_notification_sent' => 'No',
                                                'is_coach_notification_sent' => 'No',
                                                'status' => 'published',
                                                'confirm_status' => 'Pending'
                                            )
                                        );
                                        $inserted_schedule_id = $wpdb->insert_id;
                                        send_lesson_confirmation_email_for_coach($inserted_schedule_id);
                                    }
                                }
                                continue;
                            }
                            // lesson schedules
                            $end_time = date("Y-m-d H:i:s", strtotime($lesson['start']) + $lesson['range']);
                            $lane = $wpdb->get_row("SELECT wpl9_itz_location_lanes.name, wpl9_itz_locations.ID AS location_id, wpl9_itz_locations.name AS location_name FROM `wpl9_itz_location_lanes` INNER JOIN `wpl9_itz_locations` ON wpl9_itz_locations.ID = wpl9_itz_location_lanes.location_id WHERE wpl9_itz_location_lanes.ID='" . $lesson['lane'] . "'");
                            $location = $lane->location_name . " " . $lane->name;
                            $wpdb->insert('wpl9_lesson_schedules_unconfirmed',
                                array(
                                    'booking_id' => $booking_id,
                                    'type_id' => $lesson['lesson'],
                                    'location_type' => 'dropdown',
                                    'location' => $location,
                                    'itz_location_id' => $lane->location_id,
                                    'start_time' => date("Y-m-d H:i:s", strtotime($lesson['start'])),
                                    'end_time' => $end_time,
                                    'player' => $lesson['player'],
                                    'coach' => $lesson['coach'],
                                    'is_player_notification_sent' => 'No',
                                    'is_coach_notification_sent' => 'No',
                                    'status' => 'published',
                                    'confirm_status' => 'Pending'
                                )
                            );
                            $inserted_schedule_id = $wpdb->insert_id;
                            send_lesson_confirmation_email_for_coach($inserted_schedule_id);
                        }
                    }
                    $return['status'] = "success";
                    $return['message'][] = array("You're lesson request has been sent! Once approved by the coach, you will receive an email to confirm or a suggestion of another day or time if the coach has a conflict");
                }
                //
                $return["message"][] = "Remember To Bring Cash Or Check To Pay For Your Session";
            }else{
                if(!$total_price){
                    $return['status'] = 'error';
                    $return['message'] = array('This order is free.<br> Please choose Cash/Check as Payment Method to proceed');
                    wp_send_json($return);
                    wp_die();
                }else{
                    if($api_mode && $api_key && $api_username && $api_password){
                        if($order){
                            $subtotal = $order->get_total();
                            $item_fee = new WC_Order_Item_Fee();
                            $item_fee->set_name( "*A 3% technology fee will be added to all credit/debit card payments" ); // Generic fee name
                            $item_fee->set_amount( $subtotal * 0.03 ); // Fee amount
                            $item_fee->set_tax_status( 'none' ); // or 'none'
                            $item_fee->set_total( $subtotal * 0.03 ); // Fee amount
                            $total_price += $subtotal * 0.03;
                            $order->add_item( $item_fee );
                            $order->calculate_totals();
                        }
                        if($location_order_id){
                            $total_price += $location_price * 0.03;
                        }
                        $total_price = number_format($total_price, 2, '.', '');
                        if($order_id){
                            $invoice_number = $params['order_prefix'] . "_camp_" . $order_id;
                        }else{
                            $invoice_number = $params['order_prefix'] . "_rental_" . $location_order_id;
                        }
                        $raw_response = wp_remote_post( $api_url . "/transactions", array(
                            'headers' => array(
                                'Authorization' => 'Basic ' . base64_encode($api_username . ":" . $api_password),
                                'Accept' => 'application/json',
                                'X-PJ-Application-Key' => $api_key
                            ),
                            'body' => array(
                                "action" => "CHARGE",
                                "cardNumber" => $params['card_number'],
                                "cardExpMonth" => $params['card_exp_month'],
                                "cardExpYear" => $params['card_exp_year'],
                                "amountBase" => $total_price,
                                "avs" => "ADDRESS_AND_ZIP",
                                "billingAddress" => $params['address'],
                                "billingZip" => $params['postcode'],
                                "cvv" => "ON",
                                "cardCvv" => $params['card_cvv'],
                                "invoiceNumber" => $invoice_number,
                                "billingFirstName" => $params['first_name'],
                                "billingLastName" => $params['last_name'],
                                "billingPhone" => $params['phone'],
                                "billingCity" => $params['city'],
                                "billingState" => $params['state'],
                                "billingCountry" => 'USA',
                                "billingEmail" => $params['email']
                            )
                        ));
                        // Handle response error.
                        if( is_wp_error($raw_response) ) {
                            $return['status'] = "error";
                            $return['message'] = array("There are some errors when processing your payment, please try again or contact Administrator");
                            if($location_order_id){
                                $wpdb->delete('wpl9_itz_location_order', array('ID' => $location_order_id));
                                ItzLocation::delete_location_facility_usage($location_order_id, 'External Rental');
                            }
                            wp_send_json($return);
                            wp_die();
                            // Handle http error.
                        }
                        // Decode JSON response.
                        $pay_junction_response = json_decode( wp_remote_retrieve_body($raw_response), true );
                        if($pay_junction_response){
                            if($pay_junction_response['errors']){
                                $return['status'] = "error";
                                if(!$return['message']) $return['message'] = array();
                                foreach ($pay_junction_response['errors'] as $error){
                                    $return['message'][] = $error['message'];
                                }
                                if($location_order_id){
                                    $wpdb->delete('wpl9_itz_location_order', array('ID' => $location_order_id));
                                    ItzLocation::delete_location_facility_usage($location_order_id, 'External Rental');
                                }
                            }else{
                                $status = $pay_junction_response['status'];
                                $transaction_id = $pay_junction_response['transactionId'];
                                $payment_vault = $pay_junction_response['vault'];
                                $response = $pay_junction_response['response'];
                                if($status === "CAPTURE" && $response['approved']){
                                    $card_detail = $payment_vault['accountType'] . " " . $payment_vault['type'] . " ending with " . $payment_vault['lastFour'];
                                    if($order_id || $location_order_id || $params['renting_lessons']){
                                        if($order_id){
                                            $order_note = "The payment has been made successfully using " . $card_detail . ". Transaction ID: #" . $transaction_id . ".";
                                            $order->update_status("processing", $order_note, TRUE);
                                            update_post_meta($order_id, '_transaction_id', $transaction_id);
                                            update_post_meta($order_id, '_payment_method', 'payjunction_hp_gateway');
                                            update_post_meta($order_id, '_payment_method_title', 'Credit/Debit - Secure Checkout');
                                        }
                                        if($location_order_id){
                                            $this->create_account_for_rental($params, $location_order_id);
                                            $wpdb->update('wpl9_itz_location_order',
                                                array(
                                                    'status' => "Paid",
                                                    'transaction_id' => $transaction_id
                                                ),
                                                array('ID' => $location_order_id)
                                            );
                                            $waiver_link = home_url() . '/crm-actions/rental-waiver/' . $location_order_id . '/' . md5('CRM_rental-waiver' . $location_order_id);
                                            $searchReplaceArray = array(
                                                '{first_name}' => $params['first_name'],
                                                '{last_name}'  => $params['last_name'],
                                                '{email}'  => $params['email'],
                                                '{phone}' => $params['phone'],
                                                '{address}'  => $params['address'] . " " . $params['city'] . ", " . $params['state'] . " " . $params['postcode'],
                                                '{renting_lanes}'  => $renting_lanes,
                                                '{price}'  => '$' . $location_price,
                                                '{status}' => 'Paid',
                                                // '{waiver_form_url}' => $waiver_link,
                                                '{convenience_fee}' => '$' . number_format($location_price * 0.03, 2, '.', ''),
                                                '{total_price}' => '$' . number_format($location_price * 1.03, 2, '.', ''),
                                                '\\'                 => ""
                                            );
                                            $exist_waiver = $wpdb->get_row("SELECT waiver_form_file FROM `wpl9_itz_location_order` WHERE email = '" . $params['email'] . "' AND waiver_form_file != ''");
                                            if ($exist_waiver && $exist_waiver->waiver_form_file != '') {
                                                $searchReplaceArray['NOTE: Please use this link to sign the waiver form: {waiver_form_url}'] = '';
                                            } else {
                                                $searchReplaceArray['{waiver_form_url}'] = $waiver_link;
                                            }
                                            $this->rental_send_mail_and_update($searchReplaceArray, $location_order_id, $params['email']);
                                            $return['status'] = "success";
                                            // check email has signed waiver form
                                            if ($exist_waiver && $exist_waiver->waiver_form_file != '') {
                                                $wpdb->update('wpl9_itz_location_order', array('waiver_form_file' => $exist_waiver->waiver_form_file), array('ID' => $location_order_id));
                                                $return['message'] = array("Your order has been made successfully. Please check your email for more information");
                                            } else {
                                                $return['message'] = array("Your order has been made successfully. Please click <a href='" . $waiver_link . "' target='_blank'>HERE</a> to sign the waiver form.");
                                            }
                                            //
                                            wp_send_json($return);
                                            wp_die();
                                        }
                                        //
                                        if ($params['renting_lessons']) {
                                            $itz_lesson = new ItzLesson();
                                            foreach ($params['renting_lessons'] as $lesson) {
                                                if (($lesson['type'] == 'single_lesson' && !$lesson['cart_package_id']) || $lesson['type'] == 'package_lesson') {
                                                    ob_start(); ?>
                                                    <ul>
                                                        <?php $booking_user = get_user_by('id', $lesson['player']); ?>
                                                        <?php if ($booking_user) { ?>
                                                            <li>Player: <?php echo $booking_user->first_name . " " . $booking_user->last_name; ?></li>
                                                        <?php } ?>
                                                        <li>Sport: <?php echo $lesson['sport']; ?></li>
                                                        <?php if ($lesson['type'] == 'single_lesson') { ?>
                                                            <li>Type: Single Lesson</li>
                                                            <?php $lesson_type = $wpdb->get_var("SELECT name FROM `wpl9_lesson_types` WHERE ID='" . $lesson['lesson'] . "'"); ?>
                                                            <?php if ($lesson_type) {
                                                                        if (strpos($lesson_type, "Rental") !== false || strpos($lesson_type, "rental") !== false) {
                                                                            $booking_type = "Rental";
                                                                    }}
                                                                    ?>
                                                            <li>Booking Type: <?php echo $lesson_type ?></li>
                                                        <?php } else { ?>
                                                            <li>Type: Lesson Package</li>
                                                            <?php $package = $wpdb->get_var("SELECT name FROM `wpl9_lesson_packages` WHERE ID='" . $lesson['package_id'] . "'"); ?>
                                                            <?php if ($package) { ?>
                                                                <li>Lesson Package: <?php echo $package ?></li>
                                                            <?php } ?>
                                                        <?php } ?>
                                                        <li>Price: $<?php echo $lesson['price']; ?></li>
                                                    </ul>
                                                    <?php $booking_details = ob_get_clean();
                                                    $booking_id = '';
                                                    if ($lesson['type'] == 'single_lesson') {
                                                        if (isset($lesson['booking_mode']) && ($lesson['booking_mode'] == 'testing' || $lesson['booking_mode'] == 'test_v2')) {
                                                            $wpdb->insert('wpl9_lesson_bookings',
                                                                array(
                                                                    'sport' => $lesson['sport'],
                                                                    'type' => 'Single Lesson',
                                                                    'type_id' => $lesson['lesson'],
                                                                    'user_id' => $lesson['player'],
                                                                    'price' => $lesson['price'],
                                                                    'due_date' => current_time('Ymd'),
                                                                    'status' => 'Paid',
                                                                    'transaction_id' => $transaction_id,
                                                                    'attached_lesson' => 0,
                                                                    'credit_removed' => 'No'
                                                                )
                                                            );
                                                            $booking_id = $wpdb->insert_id;

                                                            $credit_amount = round(floatval($lesson['price']), 2);
                                                            $available_credit = round(floatval(get_user_meta($lesson['player'], 'itz_credit', true)), 2);
                                                            $available_credit = $available_credit + $credit_amount;
                                                            update_user_meta($lesson['player'], 'itz_credit', $available_credit);
                                                            $credit_activity_type = "Credit Added ($" . $credit_amount . ")";
                                                            $credit_activity_content = "<p>Added $" . $credit_amount . " to user credit from Lesson Booking #" . $booking_id . ". New Available Credit: $" . $available_credit . "</p>";
                                                            $wpdb->insert('wpl9_itz_credit_activity',
                                                                array(
                                                                    'user_id' => $lesson['player'],
                                                                    'type' => $credit_activity_type,
                                                                    'creator_id' => $lesson['player'],
                                                                    'content' => $credit_activity_content,
                                                                    'created_time' => current_time('mysql')
                                                                )
                                                            );
                                                        } else {
                                                            $wpdb->insert('wpl9_lesson_bookings',
                                                                array(
                                                                    'sport' => $lesson['sport'],
                                                                    'type' => 'Single Lesson',
                                                                    'type_id' => $lesson['lesson'],
                                                                    'user_id' => $lesson['player'],
                                                                    'price' => $lesson['price'],
                                                                    'due_date' => current_time('Ymd'),
                                                                    'status' => 'Paid',
                                                                    'transaction_id' => $transaction_id,
                                                                    'attached_lesson' => 0
                                                                )
                                                            );
                                                            $booking_id = $wpdb->insert_id;
                                                        }
                                                    } else if ($lesson['type'] == 'package_lesson') {
                                                        $wpdb->insert('wpl9_lesson_bookings',
                                                            array(
                                                                'sport' => $lesson['sport'],
                                                                'type' => 'Lesson Package',
                                                                'type_id' => null,
                                                                'package_id' => $lesson['package_id'],
                                                                'user_id' => $lesson['player'],
                                                                'price' => $lesson['price'],
                                                                'due_date' => current_time('Ymd'),
                                                                'status' => 'Paid',
                                                                'transaction_id' => $transaction_id,
                                                                'attached_lesson' => 0
                                                            )
                                                        );
                                                        $booking_id = $wpdb->insert_id;
                                                    }
                                                    
                                                    $activity_type = "Booking Inserted";
                                                    $activity_content = "<h4>Booking Details:</h4>" . $booking_details;
                                                    if ($lesson['type'] == 'package_lesson') {
                                                        $wpdb->insert('wpl9_lesson_booking_activity',
                                                            array(
                                                                'booking_id' => $booking_id,
                                                                'type' => $activity_type,
                                                                'creator_id' => get_current_user_id(),
                                                                'content' => $activity_content,
                                                                'created_time' => current_time('mysql')
                                                            )
                                                        );
                                                        foreach ($params['renting_lessons'] as $single_lesson) {
                                                            if ($single_lesson['cart_package_id'] == $lesson['id']) {
                                                                //
                                                                $end_time = date("Y-m-d H:i:s", strtotime($single_lesson['start']) + $single_lesson['range']);
                                                                $lane = $wpdb->get_row("SELECT wpl9_itz_location_lanes.name, wpl9_itz_locations.ID AS location_id, wpl9_itz_locations.name AS location_name FROM `wpl9_itz_location_lanes` INNER JOIN `wpl9_itz_locations` ON wpl9_itz_locations.ID = wpl9_itz_location_lanes.location_id WHERE wpl9_itz_location_lanes.ID='" . $single_lesson['lane'] . "'");
                                                                $location = $lane->location_name . " " . $lane->name;

                                                                if (isset($single_lesson['booking_mode']) && $single_lesson['booking_mode'] == 'test_v2') {
                                                                    if (isset($single_lesson['location_type']) && $single_lesson['location_type'] == 'satellite') {
                                                                        $location_type = 'satellite_location';
                                                                        $location = $wpdb->get_var("SELECT wpl9_satellite_locations.location FROM wpl9_satellite_locations INNER JOIN wpl9_satellite_location_lanes ON wpl9_satellite_location_lanes.location_id = wpl9_satellite_locations.ID WHERE wpl9_satellite_location_lanes.ID = '" . $single_lesson['lane'] . "'");
                                                                        $satellite_lane_id = $single_lesson['lane'];
                                                                        $itz_location_id = null;
                                                                    } else {
                                                                        $location_type = 'dropdown';
                                                                        $lane = $wpdb->get_row("SELECT wpl9_itz_location_lanes.name, wpl9_itz_locations.ID AS location_id, wpl9_itz_locations.name AS location_name FROM `wpl9_itz_location_lanes` INNER JOIN `wpl9_itz_locations` ON wpl9_itz_locations.ID = wpl9_itz_location_lanes.location_id WHERE wpl9_itz_location_lanes.ID='" . $single_lesson['lane'] . "'");
                                                                        $location = $lane->location_name . " " . $lane->name;
                                                                        // $itz_location_id = $single_lesson['lane'];
                                                                        $itz_location_id = $lane->location_id;
                                                                        $satellite_lane_id = null;
                                                                    }
                                                                    $wpdb->insert('wpl9_lesson_schedules',
                                                                        array(
                                                                            'booking_id' => $booking_id,
                                                                            'type_id' => $single_lesson['lesson'],
                                                                            'location_type' => $location_type,
                                                                            'location' => $location,
                                                                            'itz_location_id' => $itz_location_id,
                                                                            'satellite_lane_id' => $satellite_lane_id,
                                                                            'start_time' => date("Y-m-d H:i:s", strtotime($single_lesson['start'])),
                                                                            'end_time' => $end_time,
                                                                            'player' => $single_lesson['player'],
                                                                            'coach' => $single_lesson['coach'],
                                                                            'is_player_notification_sent' => 'No',
                                                                            'is_coach_notification_sent' => 'No',
                                                                            'status' => 'published',
                                                                            'externally_booked' => 'Yes'
                                                                        )
                                                                    );
                                                                    $inserted_schedule_id = $wpdb->insert_id;
                                                                    
                                                                    $schedule = $wpdb->get_row("SELECT * FROM `wpl9_lesson_schedules` WHERE ID = '{$inserted_schedule_id}'");
                                                                    if (isset($single_lesson['location_type']) && $single_lesson['location_type'] == 'itz_flanders') {
                                                                        // $itz_location->update_lesson_itz_location($schedule->itz_location_id, $schedule->type_id, $schedule->start_time, $single_lesson['range'], $single_lesson['sport'], false, $inserted_schedule_id, $schedule->coach, false);
                                                                        $wpdb->insert('wpl9_itz_location_usage', array(
                                                                            'type' => 'ITZ Lesson',
                                                                            'schedule_id' => $schedule->ID,
                                                                            'lane_id' => $single_lesson['lane'],
                                                                            'start_time' => $schedule->start_time,
                                                                            'end_time' => $schedule->end_time
                                                                        ));
                                                                        $usage_id = $wpdb->insert_id;
                                                                        $itz_location->add_location_activity('Usage Updated', $usage_id, $schedule->start_time, $schedule->end_time, $single_lesson['lane']);
                                                                    } else if (isset($single_lesson['location_type']) && $single_lesson['location_type'] == 'satellite') {
                                                                        $satellite_location_type = $wpdb->get_var("SELECT wpl9_satellite_locations.satellite_location_type FROM wpl9_satellite_locations INNER JOIN wpl9_satellite_location_lanes ON wpl9_satellite_location_lanes.location_id = wpl9_satellite_locations.ID WHERE wpl9_satellite_location_lanes.ID = '" . $schedule->satellite_lane_id . "'");
                                                                        if ($satellite_location_type == 'Internal') {
                                                                            SatelliteLocation::satellite_location_usage_request('create', 'lesson', array($inserted_schedule_id), $schedule->satellite_lane_id, 'Yes');
                                                                        } else {
                                                                            SatelliteLocation::satellite_location_usage_request('create', 'lesson', array($inserted_schedule_id), $schedule->satellite_lane_id, 'No');
                                                                        }
                                                                    }
                                                                    $wpdb->insert(
                                                                        'wpl9_lesson_activity',
                                                                        array(
                                                                            'schedule_id' => $inserted_schedule_id,
                                                                            'type' => "Lesson Schedule Inserted",
                                                                            'creator_id' => $single_lesson['player'],
                                                                            'content' => $itz_lesson->itz_lesson_get_details_for_activity("new_schedule", $schedule->coach, $schedule->type_id, $schedule->location, $schedule->start_time, $schedule->end_time, 'published'),
                                                                            'created_time' => current_time('mysql')
                                                                        )
                                                                    );
                                                                    $attached_lessons = $wpdb->get_results("SELECT * FROM `wpl9_lesson_schedules` WHERE booking_id='{$schedule->booking_id}' AND status='published'");
                                                                    $activity_type = 'Attached Schedule Inserted';
                                                                    $activity_content = "<h4>Attached Lessons</h4>";
                                                                    $lesson_count = 0;
                                                                    if ($attached_lessons) {
                                                                        $activity_content .= "<ol>";
                                                                        foreach ($attached_lessons as $attached_lesson) {
                                                                            if ($attached_lesson->status === "published") {
                                                                                $lesson_count++;
                                                                            }
                                                                            $status = ucfirst($attached_lesson->status);
                                                                            $coach = get_user_by('id', $attached_lesson->coach);
                                                                            if ($coach) {
                                                                                $coach_text = $coach->first_name . " " . $coach->last_name . ": ";
                                                                            } else {
                                                                                $coach_text = "";
                                                                            }
                                                                            $start_time_display = date('m/d/Y g:iA', strtotime($attached_lesson->start_time));
                                                                            $end_time_display = date('g:iA', strtotime($attached_lesson->end_time));
                                                                            $activity_content .= "<li>[{$status}] {$coach_text} {$start_time_display} - {$end_time_display} @ {$attached_lesson->location}</li>";
                                                                        }
                                                                        $activity_content .= "</ol>";
                                                                    }
                                                                    $wpdb->update('wpl9_lesson_bookings', array('attached_lesson' => $lesson_count), array('ID' => $schedule->booking_id));
                                                                    $wpdb->insert('wpl9_lesson_booking_activity',
                                                                        array(
                                                                            'booking_id' => $schedule->booking_id,
                                                                            'type' => $activity_type,
                                                                            'creator_id' => $single_lesson['player'],
                                                                            'content' => $activity_content,
                                                                            'created_time' => current_time('mysql')
                                                                        )
                                                                    );

                                                                    // send mail to coach
                                                                    $coach_notification_email = get_field('itz_lesson_booking_coach_email_template', 'option');
                                                                    $player = get_user_by('id', $schedule->player);
                                                                    $player_name = $player->first_name . ' ' . $player->last_name;
                                                                    $payment_status = $wpdb->get_var("SELECT status FROM `wpl9_lesson_bookings` WHERE ID='" . $schedule->booking_id . "'");
                                                                    $start_time_display = date('m/d/Y g:iA', strtotime($schedule->start_time));
                                                                    $lesson_type = $wpdb->get_var("SELECT name FROM `wpl9_lesson_types` WHERE ID='" . $schedule->type_id . "'");
                                                                    $date_time_display = date('m/d/Y g:iA', strtotime($schedule->start_time)) . ' - ' . date('g:iA', strtotime($schedule->end_time));
                                                                    $list_of_schedules = "<p><strong>{$lesson_type}, scheduled for {$date_time_display} @ {$schedule->location}</p>";
                                                                    
                                                                    $searchReplaceArray = array(
                                                                        '{player_name}' => $player_name,
                                                                        '{list_of_schedules}' => $list_of_schedules,
                                                                        '\\' => ""
                                                                    );
                                                                    $email_subject = str_replace(
                                                                        array_keys($searchReplaceArray),
                                                                        array_values($searchReplaceArray),
                                                                        $coach_notification_email['subject']
                                                                    );
                                                                    $email_content = str_replace(
                                                                        array_keys($searchReplaceArray),
                                                                        array_values($searchReplaceArray),
                                                                        $coach_notification_email['content']
                                                                    );

                                                                    $email_subject .= ' (Externally Booked)';

                                                                    $mailHeaders = array('Content-Type: text/html; charset=UTF-8');
                                                                    $coach = get_user_by('id', $schedule->coach);
                                                                    wp_mail($coach->user_email, $email_subject, $email_content, $mailHeaders);
                                                            
                                                                    // Send email notification for receivers
                                                                    // if (1 == 2) {
                                                                        $receivers = get_field('itz_lesson_booking_notification_receivers', 'option');
                                                                        if ($receivers) {
                                                                            $mail_headers = array('Content-Type: text/html; charset=UTF-8');
                                                                            $subject = "[ITZ Academy] New Lesson Schedule has been arranged for {$player_name} (Externally Booked)";
                                                                            ob_start() ?>
                                                                                <p>A Lesson Schedule has been arranged for <?php echo $player->first_name . ' ' . $player->last_name; ?> (Externally Booked)</p>
                                                                                <p>Chosen Coach: <?php echo $coach->first_name . ' ' . $coach->last_name; ?></p>
                                                                                <p>Start Time: <?php echo $start_time_display; ?></p>
                                                                                <p>Lesson Type: <?php echo $lesson_type; ?></p>
                                                                                <p>Location: <?php echo $schedule->location; ?></p>
                                                                                <p>Payment Status: <?php if ($payment_status == 'Paid') echo 'Paid'; else echo 'Pending'; ?></p>
                                                                                <p>Thank you!</p>
                                                                            <?php $content = ob_get_clean();
                                                                            foreach ($receivers as $receiver){
                                                                                wp_mail($receiver, $subject, $content, $mail_headers);
                                                                            }
                                                                        }
                                                                    // }

                                                                    // send approved mail notifications for parent
                                                                    $notification_email = get_field('itz_lesson_booking_email_template', 'option');
                                                                    $due_date = current_time('m/d/Y');
                                                                    if ($payment_status != 'Paid') {
                                                                        $payment_link = home_url() . "/crm-actions/lesson-booking-payment/" . $schedule->booking_id . "/" . md5('CRM_lesson-booking-payment' . $schedule->booking_id);
                                                                        $payment_link = '<a href="' . $payment_link . '" title="' . $lesson_type . '">Payment Link</a>';
                                                                        $list_of_schedules = "<p><strong>{$lesson_type}, due {$due_date}</strong> ({$payment_link}), scheduled for {$date_time_display} @ {$schedule->location}</p>";
                                                                    } else {
                                                                        $list_of_schedules = "<p><strong>{$lesson_type}, scheduled for {$date_time_display} @ {$schedule->location}</p>";
                                                                    }
                                                                    $searchReplaceArray = array(
                                                                        '{player_name}' => $player_name,
                                                                        '{list_of_schedules}' => $list_of_schedules,
                                                                        '{list_of_past_due_bookings}' => '',
                                                                        '\\' => ""
                                                                    );
                                                                    $email_subject = str_replace(
                                                                        array_keys($searchReplaceArray),
                                                                        array_values($searchReplaceArray),
                                                                        $notification_email['subject']
                                                                    );
                                                                    $email_content = str_replace(
                                                                        array_keys($searchReplaceArray),
                                                                        array_values($searchReplaceArray),
                                                                        $notification_email['content']
                                                                    );
                                                                    $parents = get_parent_by_child_id($schedule->player);
                                                                    if ($parents) {
                                                                        foreach ($parents as $parent){
                                                                            wp_mail($parent->user_email, $email_subject, $email_content, $mailHeaders);
                                                                            // send_sms_message_via_openphone('lesson', $parent->ID, $email_content);
                                                                        }
                                                                    }
                                                                } else {
                                                                    $wpdb->insert('wpl9_lesson_schedules_unconfirmed',
                                                                        array(
                                                                            'booking_id' => $booking_id,
                                                                            'type_id' => $single_lesson['lesson'],
                                                                            'location_type' => 'dropdown',
                                                                            'location' => $location,
                                                                            'itz_location_id' => $lane->location_id,
                                                                            'start_time' => date("Y-m-d H:i:s", strtotime($single_lesson['start'])),
                                                                            'end_time' => $end_time,
                                                                            'player' => $single_lesson['player'],
                                                                            'coach' => $single_lesson['coach'],
                                                                            'is_player_notification_sent' => 'No',
                                                                            'is_coach_notification_sent' => 'No',
                                                                            'status' => 'published',
                                                                            'confirm_status' => 'Pending'
                                                                        )
                                                                    );
                                                                    $inserted_schedule_id = $wpdb->insert_id;
                                                                    send_lesson_confirmation_email_for_coach($inserted_schedule_id);
                                                                }
                                                            }
                                                        }
                                                        continue;
                                                    }
                                                    // lesson schedules
                                                    $end_time = date("Y-m-d H:i:s", strtotime($lesson['start']) + $lesson['range']);
                                                    
                                                    if (isset($lesson['location_type']) && $lesson['location_type'] == 'satellite') {
                                                        $location_type = 'satellite_location';
                                                        $location = $wpdb->get_var("SELECT wpl9_satellite_locations.location FROM wpl9_satellite_locations INNER JOIN wpl9_satellite_location_lanes ON wpl9_satellite_location_lanes.location_id = wpl9_satellite_locations.ID WHERE wpl9_satellite_location_lanes.ID = '" . $lesson['lane'] . "'");
                                                        $satellite_lane_id = $lesson['lane'];
                                                        $itz_location_id = null;
                                                    } else {
                                                        $location_type = 'dropdown';
                                                        $lane = $wpdb->get_row("SELECT wpl9_itz_location_lanes.name, wpl9_itz_locations.ID AS location_id, wpl9_itz_locations.name AS location_name FROM `wpl9_itz_location_lanes` INNER JOIN `wpl9_itz_locations` ON wpl9_itz_locations.ID = wpl9_itz_location_lanes.location_id WHERE wpl9_itz_location_lanes.ID='" . $lesson['lane'] . "'");
                                                        $location = $lane->location_name . " " . $lane->name;
                                                        // $itz_location_id = $lesson['lane'];
                                                        $itz_location_id = $lane->location_id;
                                                        $satellite_lane_id = null;
                                                    }
                                                    
                                                    if (isset($lesson['booking_mode']) && $lesson['booking_mode'] == 'test_v2') {
                                                        $wpdb->insert('wpl9_lesson_schedules',
                                                            array(
                                                                'booking_id' => $booking_id,
                                                                'type_id' => $lesson['lesson'],
                                                                'location_type' => $location_type,
                                                                'location' => $location,
                                                                'itz_location_id' => $itz_location_id,
                                                                'satellite_lane_id' => $satellite_lane_id,
                                                                'start_time' => date("Y-m-d H:i:s", strtotime($lesson['start'])),
                                                                'end_time' => $end_time,
                                                                'player' => $lesson['player'],
                                                                'coach' => $lesson['coach'],
                                                                'is_player_notification_sent' => 'No',
                                                                'is_coach_notification_sent' => 'No',
                                                                'status' => 'published',
                                                                'externally_booked' => 'Yes'
                                                            )
                                                        );
                                                        $inserted_schedule_id = $wpdb->insert_id;
                                                        
                                                        $schedule = $wpdb->get_row("SELECT * FROM `wpl9_lesson_schedules` WHERE ID = '{$inserted_schedule_id}'");
                                                        if (isset($lesson['location_type']) && $lesson['location_type'] == 'itz_flanders') {
                                                            // $itz_location->update_lesson_itz_location($schedule->itz_location_id, $schedule->type_id, $schedule->start_time, $lesson['range'], $lesson['sport'], false, $inserted_schedule_id, $schedule->coach, false);
                                                            $wpdb->insert('wpl9_itz_location_usage', array(
                                                                'type' => 'ITZ Lesson',
                                                                'schedule_id' => $schedule->ID,
                                                                'lane_id' => $lesson['lane'],
                                                                'start_time' => $schedule->start_time,
                                                                'end_time' => $schedule->end_time
                                                            ));
                                                            $usage_id = $wpdb->insert_id;
                                                            $itz_location->add_location_activity('Usage Updated', $usage_id, $schedule->start_time, $schedule->end_time, $lesson['lane']);
                                                        } else if (isset($lesson['location_type']) && $lesson['location_type'] == 'satellite') {
                                                            $satellite_location_type = $wpdb->get_var("SELECT wpl9_satellite_locations.satellite_location_type FROM wpl9_satellite_locations INNER JOIN wpl9_satellite_location_lanes ON wpl9_satellite_location_lanes.location_id = wpl9_satellite_locations.ID WHERE wpl9_satellite_location_lanes.ID = '" . $schedule->satellite_lane_id . "'");
                                                            if ($satellite_location_type == 'Internal') {
                                                                SatelliteLocation::satellite_location_usage_request('create', 'lesson', array($inserted_schedule_id), $schedule->satellite_lane_id, 'Yes');
                                                            } else {
                                                                SatelliteLocation::satellite_location_usage_request('create', 'lesson', array($inserted_schedule_id), $schedule->satellite_lane_id, 'No');
                                                            }
                                                        }
                                                        $wpdb->insert(
                                                            'wpl9_lesson_activity',
                                                            array(
                                                                'schedule_id' => $inserted_schedule_id,
                                                                'type' => "Lesson Schedule Inserted",
                                                                'creator_id' => $lesson['player'],
                                                                'content' => $itz_lesson->itz_lesson_get_details_for_activity("new_schedule", $schedule->coach, $schedule->type_id, $schedule->location, $schedule->start_time, $schedule->end_time, 'published'),
                                                                'created_time' => current_time('mysql')
                                                            )
                                                        );
                                                        $attached_lessons = $wpdb->get_results("SELECT * FROM `wpl9_lesson_schedules` WHERE booking_id='{$schedule->booking_id}' AND status='published'");
                                                        $activity_type = 'Attached Schedule Inserted';
                                                        $activity_content = "<h4>Attached Lessons</h4>";
                                                        $lesson_count = 0;
                                                        if ($attached_lessons) {
                                                            $activity_content .= "<ol>";
                                                            foreach ($attached_lessons as $attached_lesson) {
                                                                if ($attached_lesson->status === "published") {
                                                                    $lesson_count++;
                                                                }
                                                                $status = ucfirst($attached_lesson->status);
                                                                $coach = get_user_by('id', $attached_lesson->coach);
                                                                if ($coach) {
                                                                    $coach_text = $coach->first_name . " " . $coach->last_name . ": ";
                                                                } else {
                                                                    $coach_text = "";
                                                                }
                                                                $start_time_display = date('m/d/Y g:iA', strtotime($attached_lesson->start_time));
                                                                $end_time_display = date('g:iA', strtotime($attached_lesson->end_time));
                                                                $activity_content .= "<li>[{$status}] {$coach_text} {$start_time_display} - {$end_time_display} @ {$attached_lesson->location}</li>";
                                                            }
                                                            $activity_content .= "</ol>";
                                                        }
                                                        $wpdb->update('wpl9_lesson_bookings', array('attached_lesson' => $lesson_count), array('ID' => $schedule->booking_id));
                                                        $wpdb->insert('wpl9_lesson_booking_activity',
                                                            array(
                                                                'booking_id' => $schedule->booking_id,
                                                                'type' => $activity_type,
                                                                'creator_id' => $lesson['player'],
                                                                'content' => $activity_content,
                                                                'created_time' => current_time('mysql')
                                                            )
                                                        );

                                                        // send mail to coach
                                                        $coach_notification_email = get_field('itz_lesson_booking_coach_email_template', 'option');
                                                        $player = get_user_by('id', $schedule->player);
                                                        $player_name = $player->first_name . ' ' . $player->last_name;
                                                        $payment_status = $wpdb->get_var("SELECT status FROM `wpl9_lesson_bookings` WHERE ID='" . $schedule->booking_id . "'");
                                                        $start_time_display = date('m/d/Y g:iA', strtotime($schedule->start_time));
                                                        $lesson_type = $wpdb->get_var("SELECT name FROM `wpl9_lesson_types` WHERE ID='" . $schedule->type_id . "'");
                                                        $date_time_display = date('m/d/Y g:iA', strtotime($schedule->start_time)) . ' - ' . date('g:iA', strtotime($schedule->end_time));
                                                        $list_of_schedules = "<p><strong>{$lesson_type}, scheduled for {$date_time_display} @ {$schedule->location}</p>";
                                                        
                                                        $searchReplaceArray = array(
                                                            '{player_name}' => $player_name,
                                                            '{list_of_schedules}' => $list_of_schedules,
                                                            '\\' => ""
                                                        );
                                                        $email_subject = str_replace(
                                                            array_keys($searchReplaceArray),
                                                            array_values($searchReplaceArray),
                                                            $coach_notification_email['subject']
                                                        );
                                                        $email_content = str_replace(
                                                            array_keys($searchReplaceArray),
                                                            array_values($searchReplaceArray),
                                                            $coach_notification_email['content']
                                                        );

                                                        $email_subject .= ' (Externally Booked)';

                                                        $mailHeaders = array('Content-Type: text/html; charset=UTF-8');
                                                        $coach = get_user_by('id', $schedule->coach);
                                                        wp_mail($coach->user_email, $email_subject, $email_content, $mailHeaders);
                                                
                                                        // Send email notification for receivers
                                                        // if (1 == 2) {
                                                            $receivers = get_field('itz_lesson_booking_notification_receivers', 'option');
                                                            if ($receivers) {
                                                                $mail_headers = array('Content-Type: text/html; charset=UTF-8');
                                                                $subject = "[ITZ Academy] New Lesson Schedule has been arranged for {$player_name} (Externally Booked)";
                                                                ob_start() ?>
                                                                    <p>A Lesson Schedule has been arranged for <?php echo $player->first_name . ' ' . $player->last_name; ?> (Externally Booked)</p>
                                                                    <p>Chosen Coach: <?php echo $coach->first_name . ' ' . $coach->last_name; ?></p>
                                                                    <p>Start Time: <?php echo $start_time_display; ?></p>
                                                                    <p>Lesson Type: <?php echo $lesson_type; ?></p>
                                                                    <p>Location: <?php echo $schedule->location; ?></p>
                                                                    <p>Payment Status: <?php if ($payment_status == 'Paid') echo 'Paid'; else echo 'Pending'; ?></p>
                                                                    <p>Thank you!</p>
                                                                <?php $content = ob_get_clean();
                                                                foreach ($receivers as $receiver){
                                                                    wp_mail($receiver, $subject, $content, $mail_headers);
                                                                }
                                                            }
                                                        // }

                                                        // send approved mail notifications for parent
                                                        $notification_email = get_field('itz_lesson_booking_email_template', 'option');
                                                        $due_date = current_time('m/d/Y');
                                                        if ($payment_status != 'Paid') {
                                                            $payment_link = home_url() . "/crm-actions/lesson-booking-payment/" . $schedule->booking_id . "/" . md5('CRM_lesson-booking-payment' . $schedule->booking_id);
                                                            $payment_link = '<a href="' . $payment_link . '" title="' . $lesson_type . '">Payment Link</a>';
                                                            $list_of_schedules = "<p><strong>{$lesson_type}, due {$due_date}</strong> ({$payment_link}), scheduled for {$date_time_display} @ {$schedule->location}</p>";
                                                        } else {
                                                            $list_of_schedules = "<p><strong>{$lesson_type}, scheduled for {$date_time_display} @ {$schedule->location}</p>";
                                                        }
                                                        $searchReplaceArray = array(
                                                            '{player_name}' => $player_name,
                                                            '{list_of_schedules}' => $list_of_schedules,
                                                            '{list_of_past_due_bookings}' => '',
                                                            '\\' => ""
                                                        );
                                                        $email_subject = str_replace(
                                                            array_keys($searchReplaceArray),
                                                            array_values($searchReplaceArray),
                                                            $notification_email['subject']
                                                        );
                                                        $email_content = str_replace(
                                                            array_keys($searchReplaceArray),
                                                            array_values($searchReplaceArray),
                                                            $notification_email['content']
                                                        );
                                                        $parents = get_parent_by_child_id($schedule->player);
                                                        if ($parents) {
                                                            foreach ($parents as $parent){
                                                                wp_mail($parent->user_email, $email_subject, $email_content, $mailHeaders);
                                                                // send_sms_message_via_openphone('lesson', $parent->ID, $email_content);
                                                            }
                                                        }
                                                    } else {
                                                        $wpdb->insert('wpl9_lesson_schedules_unconfirmed',
                                                            array(
                                                                'booking_id' => $booking_id,
                                                                'type_id' => $lesson['lesson'],
                                                                'location_type' => $location_type,
                                                                'location' => $location,
                                                                'itz_location_id' => $itz_location_id,
                                                                'satellite_lane_id' => $satellite_lane_id,
                                                                'start_time' => date("Y-m-d H:i:s", strtotime($lesson['start'])),
                                                                'end_time' => $end_time,
                                                                'player' => $lesson['player'],
                                                                'coach' => $lesson['coach'],
                                                                'is_player_notification_sent' => 'No',
                                                                'is_coach_notification_sent' => 'No',
                                                                'status' => 'published',
                                                                'confirm_status' => 'Pending'
                                                            )
                                                        );
                                                        $inserted_schedule_id = $wpdb->insert_id;
                                                        send_lesson_confirmation_email_for_coach($inserted_schedule_id);
                                                    }
                                                }
                                            }
                                            $geo = false;
                                            if ($params['postcode']) {
                                                $geo = get_address_lat_lng_by_zipcode($params['postcode']);
                                                if ($geo) {
                                                    update_user_meta($params['renting_lessons'][0]['player'], 'itz_lesson_billing_address_lat', $geo['lat']);
                                                    update_user_meta($params['renting_lessons'][0]['player'], 'itz_lesson_billing_address_lng', $geo['lng']);
                                                }
                                            }
                                            update_user_meta($params['renting_lessons'][0]['player'], 'itz_lesson_billing_address', $params['address']);
                                            update_user_meta($params['renting_lessons'][0]['player'], 'itz_lesson_billing_city', $params['city']);
                                            update_user_meta($params['renting_lessons'][0]['player'], 'itz_lesson_billing_state', $params['state']);
                                            update_user_meta($params['renting_lessons'][0]['player'], 'itz_lesson_billing_zipcode', $params['postcode']);
                                            update_user_meta($params['renting_lessons'][0]['player'], 'itz_lesson_billing_country', 'USA');
                                            $parents = get_parent_by_child_id($params['renting_lessons'][0]['player']);
                                            if (is_array($parents)) {
                                                foreach ($parents as $parent) {
                                                    update_user_meta($parent->ID, 'itz_lesson_billing_address', $params['address']);
                                                    update_user_meta($parent->ID, 'itz_lesson_billing_city', $params['city']);
                                                    update_user_meta($parent->ID, 'itz_lesson_billing_state', $params['state']);
                                                    update_user_meta($parent->ID, 'itz_lesson_billing_zipcode', $params['postcode']);
                                                    update_user_meta($parent->ID, 'itz_lesson_billing_country', 'USA');
                                                    if ($geo) {
                                                        update_user_meta($parent->ID, 'itz_lesson_billing_address_lat', $geo['lat']);
                                                        update_user_meta($parent->ID, 'itz_lesson_billing_address_lng', $geo['lng']);
                                                    }
                                                }
                                            }
                                        }
                                        //
                                        $return['status'] = "success";
                                        if ($params['renting_lessons'] && $is_test_v2 === false) {
                                            $return['message'] = array("You're lesson request has been sent! Once approved by the coach, you will receive an email to confirm or a suggestion of another day or time if the coach has a conflict");
                                        } else {
                                            $return['message'] = array("Your order has been made successfully. Please check your email for more information");
                                        }
                                        wp_send_json($return);
                                        wp_die();
                                    }
                                }else{
                                    $return['status'] = "error";
                                    $return['message'] = array($response['message']);
                                    if($location_order_id){
                                        $wpdb->delete('wpl9_itz_location_order', array('ID' => $location_order_id));
                                        ItzLocation::delete_location_facility_usage($location_order_id, 'External Rental');
                                    }
                                }
                            }
                        }else{
                            if($location_order_id){
                                $wpdb->delete('wpl9_itz_location_order', array('ID' => $location_order_id));
                                ItzLocation::delete_location_facility_usage($location_order_id, 'External Rental');
                            }
                            $return['status'] = 'error';
                            $return['message'] = array('There are some errors making payment using your Card. Please try again or contact Administrator.');
                        }
                    }else{
                        if($location_order_id){
                            $wpdb->delete('wpl9_itz_location_order', array('ID' => $location_order_id));
                            ItzLocation::delete_location_facility_usage($location_order_id, 'External Rental');
                        }
                        $return['status'] = 'error';
                        $return['message'] = array('There are some misconfigurations at ITZ Academy. Please contact Administrator');
                    }
                }
            }
        }else{
            $return['status'] = 'error';
            $return['message'] = array('Nothing is in the order. Please check again');
        }
        wp_send_json($return);
        wp_die();
    }

    public function external_session_order_processing($request){
        global $wpdb;
        $return = array();
        $params = wp_parse_args($request->get_params(), [
            'order_id' => 'new_order',
            'player_id' => 0,
            'first_name' => 0,
            'last_name' => 0,
            'email' => '',
            'phone' => '',
            'address' => '',
            'city' => '',
            'state' => '',
            'postcode' => '',
            'country' => '',
            'has_active_monthly_membership' => 'No',
            'itz_monthly_membership_cart' => 'No',
            'products' => array(),
            'renting_lessons' => array(),
            'waiver_form_file' => '',
            'card_number' => '',
            'card_exp_month' => '',
            'card_exp_year' => '',
            'card_cvv' => '',
            'order_prefix' => '',
        ]);

        $order_id = false;
        $order = false;

        $location_type = 'growth_fitness';
        $gf_private_training_location = get_field('itz_growth_fitness_private_training_session_location', 'option');
        $location = $gf_private_training_location ? $gf_private_training_location['location_address'] : '76 Franklin Ave Unit B, Rockaway NJ 07866';
        
        $lesson_price = 0;
        $total_price = 0;
        $transaction_id = 0;

        // $api_mode = get_field("payjunction_api_mode", "option");
        $api_mode = 'Sandbox';
        if ($api_mode === "Sandbox") {
            $api_url = "https://api.payjunctionlabs.com";
            $api_key = get_field("payjunction_sandbox_api_key", "option");
            $api_username = get_field("payjunction_sandbox_api_username", "option");
            $api_password = get_field("payjunction_sandbox_api_password", "option");
        } else {
            $api_url = "https://api.payjunction.com";
            $api_key  = get_field("payjunction_api_key", "option");
            $api_username  = get_field("payjunction_api_username", "option");
            $api_password  = get_field("payjunction_api_password", "option");
        }

        //
        if ($params['player_id'] && $params['has_active_monthly_membership'] == 'Yes') {
            $active_schedule_id = $this->external_gf_group_training_get_monthly_membership_schedule_id($params['player_id']);
            if ($active_schedule_id) {
                if ($params['products']) {
                    $order = wc_create_order();
                    $order_id = $order->get_id();
                    $order->set_customer_id($params['player_id']);
                    foreach ($params['products'] as $product) {
                        $item_id = $order->add_product(wc_get_product($product['id']), intval($product['quantity']));
                        // Get item and set price = 0
                        $item = $order->get_item($item_id);
                        $item->set_subtotal(0);
                        $item->set_total(0);
                        $item->save();
                        update_post_meta($order_id, 'player_id_' . $product['id'], array($params['player_id']));
                    }
                    // Recalculate totals
                    $order->calculate_totals();
                    $order->save();
                    $order_note = "This order is paid by external payment gateway. Monthly Membership Schedule ID: " . $active_schedule_id;
                    $order->update_status("processing", $order_note, TRUE);
                }
            } else {
                $return['status'] = "error";
                $return['message'] = array("The Monthly Membership for this player is not active, please check again or contact Administrator");
                wp_send_json($return);
                wp_die();
            }
            if (!$params['renting_lessons']) {
                $return['status'] = "success";
                $return['message'] = array("Your order has been made successfully. Please check your email for more information");
                wp_send_json($return);
                wp_die();
            }
        } else if ($params['player_id'] && $params['itz_monthly_membership_cart'] == 'Yes') {
            $gf_group_training_settings = get_field('itz_growth_fitness_group_training_settings', 'option');
            $monthly_membership_price = $gf_group_training_settings ? $gf_group_training_settings['monthly_membership_price'] : 0;
            
            if ($api_mode && $api_key && $api_username && $api_password) {
                $amount_base = number_format(floatval($monthly_membership_price), 2, '.', '');
                $raw_response = wp_remote_post($api_url . "/schedules", array(
                    'headers' => array(
                        'Authorization' => 'Basic ' . base64_encode($api_username . ":" . $api_password),
                        'Accept' => 'application/json',
                        'X-PJ-Application-Key' => $api_key
                    ),
                    'body' => array(
                        "cardNumber" => $params['card_number'],
                        "cardExpMonth" => $params['card_exp_month'],
                        "cardExpYear" => $params['card_exp_year'],
                        "amountBase" => $amount_base,
                        "avs" => "ADDRESS_AND_ZIP",
                        "billingAddress" => $params['address'],
                        "billingZip" => $params['postcode'],
                        "cvv" => "ON",
                        "cardCvv" => $params['card_cvv'],
                        "invoiceNumber" => 'GF_Membership_' . strtotime("now"),
                        "billingFirstName" => $params['first_name'],
                        "billingLastName" => $params['last_name'],
                        "billingPhone" => $params['phone'],
                        "billingCity" => $params['city'],
                        "billingState" => $params['state'],
                        "billingCountry" => 'USA',
                        "billingEmail" => $params['email'],
                        "scheduleType" => 'PERIODIC',
                        "interval" => 'MONTH',
                        "intervalCount" => 1,
                        "startDate" => current_time("Y-m-d")
                    )
                ));
                // Handle response error.
                if (is_wp_error($raw_response)) {
                    $return['status'] = "error";
                    $return['message'] = array("There are some errors when processing your payment, please try again or contact Administrator");
                    wp_send_json($return);
                    wp_die();
                    // Handle http error.
                }
                // Decode JSON response.
                $pay_junction_response = json_decode( wp_remote_retrieve_body($raw_response), true );
                if ($pay_junction_response) {
                    if ($pay_junction_response['errors']) {
                        $return['status'] = "error";
                        if(!$return['message']) $return['message'] = array();
                        foreach ($pay_junction_response['errors'] as $error) {
                            $return['message'][] = $error['message'];
                        }
                    } else {
                        if (isset($pay_junction_response['status']) && $pay_junction_response['status'] == 'ACTIVE' && isset($pay_junction_response['scheduleId']) && !empty($pay_junction_response['scheduleId'])) {
                            $wpdb->insert('wpl9_itz_gf_group_training_monthly_membership_booking', array(
                                'player_id' => $params['player_id'],
                                'payjunction_schedule_id' => $pay_junction_response['scheduleId'],
                                'created_time' => current_time('mysql')
                            ));

                            if ($params['products']) {
                                $order = wc_create_order();
                                $order_id = $order->get_id();
                                $order->set_customer_id($params['player_id']);
                                // $address = array(
                                //     'first_name' => $params['first_name'],
                                //     'last_name'  => $params['last_name'],
                                //     'email'      => $params['email'],
                                //     'phone'      => $params['phone'],
                                //     'address_1'  => $params['address'],
                                //     'city'       => $params['city'],
                                //     'state'      => $params['state'],
                                //     'postcode'   => $params['postcode'],
                                //     'country'    => 'US'
                                // );
                                // $order->set_address($address, 'billing');
                                foreach ($params['products'] as $product) {
                                    $item_id = $order->add_product(wc_get_product($product['id']), intval($product['quantity']));
                                    // Get item and set price = 0
                                    $item = $order->get_item($item_id);
                                    $item->set_subtotal(0);
                                    $item->set_total(0);
                                    $item->save();
                                    update_post_meta($order_id, 'player_id_' . $product['id'], array($params['player_id']));
                                }
                                // Recalculate totals
                                $order->calculate_totals();
                                $order->save();
                                $order_note = "This order is paid by external payment gateway. Monthly Membership Schedule ID: " . $pay_junction_response['scheduleId'];
                                $order->update_status("processing", $order_note, TRUE);
                            }
                        }
                    }
                }
            }

            if (!$params['renting_lessons']) {
                $return['status'] = "success";
                $return['message'] = array("Your order has been made successfully. Please check your email for more information");
                wp_send_json($return);
                wp_die();
            }
        } else if ($params['player_id'] && $params['products']) {
            foreach ($params['products'] as $product) {
                $wc_product = wc_get_product($product['id']);
                $product_name = get_the_title($product['id']);
                if (!$wc_product) {
                    $return['status'] = 'error';
                    $return['message'] = array($product_name . ' does not existed in ITZ Academy');
                    wp_send_json($return);
                    wp_die();
                } else {
                    $real_quantity = $wc_product->get_stock_quantity();
                    if ($real_quantity !== null) {
                        $real_quantity = intval($wc_product->get_stock_quantity());
                        $ext_quantity = intval($product['quantity']);
                        if ($ext_quantity > $real_quantity) {
                            $return['status'] = 'error';
                            $return['message'] = array('The quantity for ' . $product_name . ' at ITZ Academy is not enough');
                            wp_send_json($return);
                            wp_die();
                        } else {
                            if ($params['itz_monthly_membership_cart'] != 'Yes' && $params['has_active_monthly_membership'] != 'Yes') {
                                $total_price += floatval($wc_product->get_price()) * $ext_quantity;
                            }
                        }
                    }
                }
            }
        }

        //
        if ($params['renting_lessons']) {
            foreach ($params['renting_lessons'] as $lesson) {
                if ($lesson['cart_package_id']) {
                    $lesson_price += 0;
                } else {
                    $lesson_price += $lesson['price'];
                }
            }
            $total_price += $lesson_price;
        }
        
        //
        if ($params['renting_lessons'] || ($params['player_id'] && $params['products'] && $params['has_active_monthly_membership'] != 'Yes' && $params['itz_monthly_membership_cart'] != 'Yes')) {
            if (!$total_price) {
                $return['status'] = 'error';
                $return['message'] = array('This order is free.<br> Please choose Cash/Check as Payment Method to proceed');
                wp_send_json($return);
                wp_die();
            } else {
                if ($api_mode && $api_key && $api_username && $api_password) {
                    $total_price = number_format($total_price, 2, '.', '');
                    $invoice_number = $params['order_prefix'] . "_session_" . strtotime("now");
                    $raw_response = wp_remote_post( $api_url . "/transactions", array(
                        'headers' => array(
                            'Authorization' => 'Basic ' . base64_encode($api_username . ":" . $api_password),
                            'Accept' => 'application/json',
                            'X-PJ-Application-Key' => $api_key
                        ),
                        'body' => array(
                            "action" => "CHARGE",
                            "cardNumber" => $params['card_number'],
                            "cardExpMonth" => $params['card_exp_month'],
                            "cardExpYear" => $params['card_exp_year'],
                            "amountBase" => $total_price,
                            "avs" => "ADDRESS_AND_ZIP",
                            "billingAddress" => $params['address'],
                            "billingZip" => $params['postcode'],
                            "cvv" => "ON",
                            "cardCvv" => $params['card_cvv'],
                            "invoiceNumber" => $invoice_number,
                            "billingFirstName" => $params['first_name'],
                            "billingLastName" => $params['last_name'],
                            "billingPhone" => $params['phone'],
                            "billingCity" => $params['city'],
                            "billingState" => $params['state'],
                            "billingCountry" => 'USA',
                            "billingEmail" => $params['email']
                        )
                    ));
                    // Handle response error.
                    if( is_wp_error($raw_response) ) {
                        $return['status'] = "error";
                        $return['message'] = array("There are some errors when processing your payment, please try again or contact Administrator");
                        wp_send_json($return);
                        wp_die();
                        // Handle http error.
                    }
                    // Decode JSON response.
                    $pay_junction_response = json_decode( wp_remote_retrieve_body($raw_response), true );
                    if ($pay_junction_response) {
                        if ($pay_junction_response['errors']) {
                            $return['status'] = "error";
                            if(!$return['message']) $return['message'] = array();
                            foreach ($pay_junction_response['errors'] as $error) {
                                $return['message'][] = $error['message'];
                            }
                        } else {
                            $status = $pay_junction_response['status'];
                            $transaction_id = $pay_junction_response['transactionId'];
                            $payment_vault = $pay_junction_response['vault'];
                            $response = $pay_junction_response['response'];
                            if ($status === "CAPTURE" && $response['approved']) {
                                $card_detail = $payment_vault['accountType'] . " " . $payment_vault['type'] . " ending with " . $payment_vault['lastFour'];
                                if ($params['renting_lessons']) {
                                    //
                                    $itz_lesson = new ItzLesson();
                                    foreach ($params['renting_lessons'] as $lesson) {
                                        if (($lesson['type'] == 'single_lesson' && !$lesson['cart_package_id']) || $lesson['type'] == 'package_lesson') {
                                            ob_start(); ?>
                                            <ul>
                                                <?php $booking_user = get_user_by('id', $lesson['player']); ?>
                                                <?php if ($booking_user) { ?>
                                                    <li>Player: <?php echo $booking_user->first_name . " " . $booking_user->last_name; ?></li>
                                                <?php } ?>
                                                <li>Category: <?php echo $lesson['sport']; ?></li>
                                                <?php if ($lesson['type'] == 'single_lesson') { ?>
                                                    <li>Type: Single Session</li>
                                                    <?php $lesson_type = $wpdb->get_var("SELECT name FROM `wpl9_lesson_types` WHERE ID='" . $lesson['lesson'] . "'"); ?>
                                                    <li>Booking Type: <?php echo $lesson_type ?></li>
                                                <?php } else { ?>
                                                    <li>Type: Session Package</li>
                                                    <?php $package = $wpdb->get_var("SELECT name FROM `wpl9_lesson_packages` WHERE ID='" . $lesson['package_id'] . "'"); ?>
                                                    <?php if ($package) { ?>
                                                        <li>Session Package: <?php echo $package ?></li>
                                                    <?php } ?>
                                                <?php } ?>
                                                <li>Price: $<?php echo $lesson['price']; ?></li>
                                            </ul>
                                            <?php $booking_details = ob_get_clean();
                                            $booking_id = '';
                                            if ($lesson['type'] == 'single_lesson') {
                                                $wpdb->insert('wpl9_lesson_bookings',
                                                    array(
                                                        'sport' => $lesson['sport'],
                                                        'type' => 'Single Lesson',
                                                        'type_id' => $lesson['lesson'],
                                                        'user_id' => $lesson['player'],
                                                        'price' => $lesson['price'],
                                                        'due_date' => current_time('Ymd'),
                                                        'status' => 'Paid',
                                                        'transaction_id' => $transaction_id,
                                                        'attached_lesson' => 0,
                                                        'credit_removed' => 'No'
                                                    )
                                                );
                                                $booking_id = $wpdb->insert_id;

                                                $credit_amount = round(floatval($lesson['price']), 2);
                                                $available_credit = round(floatval(get_user_meta($lesson['player'], 'itz_credit', true)), 2);
                                                $available_credit = $available_credit + $credit_amount;
                                                update_user_meta($lesson['player'], 'itz_credit', $available_credit);
                                                $credit_activity_type = "Credit Added ($" . $credit_amount . ")";
                                                $credit_activity_content = "<p>Added $" . $credit_amount . " to user credit from Session Booking #" . $booking_id . ". New Available Credit: $" . $available_credit . "</p>";
                                                $wpdb->insert('wpl9_itz_credit_activity',
                                                    array(
                                                        'user_id' => $lesson['player'],
                                                        'type' => $credit_activity_type,
                                                        'creator_id' => $lesson['player'],
                                                        'content' => $credit_activity_content,
                                                        'created_time' => current_time('mysql')
                                                    )
                                                );
                                            } else if ($lesson['type'] == 'package_lesson') {
                                                $wpdb->insert('wpl9_lesson_bookings',
                                                    array(
                                                        'sport' => $lesson['sport'],
                                                        'type' => 'Lesson Package',
                                                        'type_id' => null,
                                                        'package_id' => $lesson['package_id'],
                                                        'user_id' => $lesson['player'],
                                                        'price' => $lesson['price'],
                                                        'due_date' => current_time('Ymd'),
                                                        'status' => 'Paid',
                                                        'transaction_id' => $transaction_id,
                                                        'attached_lesson' => 0
                                                    )
                                                );
                                                $booking_id = $wpdb->insert_id;
                                            }
                                            
                                            $activity_type = "Booking Inserted";
                                            $activity_content = "<h4>Booking Details:</h4>" . $booking_details;
                                            if ($lesson['type'] == 'package_lesson') {
                                                $wpdb->insert('wpl9_lesson_booking_activity',
                                                    array(
                                                        'booking_id' => $booking_id,
                                                        'type' => $activity_type,
                                                        'creator_id' => get_current_user_id(),
                                                        'content' => $activity_content,
                                                        'created_time' => current_time('mysql')
                                                    )
                                                );
                                                foreach ($params['renting_lessons'] as $single_lesson) {
                                                    if ($single_lesson['cart_package_id'] == $lesson['id']) {
                                                        //
                                                        $end_time = date("Y-m-d H:i:s", strtotime($single_lesson['start']) + $single_lesson['range']);

                                                        $wpdb->insert('wpl9_lesson_schedules',
                                                            array(
                                                                'booking_id' => $booking_id,
                                                                'type_id' => $single_lesson['lesson'],
                                                                'location_type' => $location_type,
                                                                'location' => $location,
                                                                'itz_location_id' => null,
                                                                'satellite_lane_id' => null,
                                                                'start_time' => date("Y-m-d H:i:s", strtotime($single_lesson['start'])),
                                                                'end_time' => $end_time,
                                                                'player' => $single_lesson['player'],
                                                                'coach' => $single_lesson['coach'],
                                                                'is_player_notification_sent' => 'No',
                                                                'is_coach_notification_sent' => 'No',
                                                                'status' => 'published',
                                                                'externally_booked' => 'Yes'
                                                            )
                                                        );
                                                        $inserted_schedule_id = $wpdb->insert_id;
                                                        
                                                        $schedule = $wpdb->get_row("SELECT * FROM `wpl9_lesson_schedules` WHERE ID = '{$inserted_schedule_id}'");
                                                        $wpdb->insert(
                                                            'wpl9_lesson_activity',
                                                            array(
                                                                'schedule_id' => $inserted_schedule_id,
                                                                'type' => "Session Schedule Inserted",
                                                                'creator_id' => $single_lesson['player'],
                                                                'content' => $itz_lesson->itz_lesson_get_details_for_activity("new_schedule", $schedule->coach, $schedule->type_id, $schedule->location, $schedule->start_time, $schedule->end_time, 'published'),
                                                                'created_time' => current_time('mysql')
                                                            )
                                                        );
                                                        $attached_lessons = $wpdb->get_results("SELECT * FROM `wpl9_lesson_schedules` WHERE booking_id='{$schedule->booking_id}' AND status='published'");
                                                        $activity_type = 'Attached Schedule Inserted';
                                                        $activity_content = "<h4>Attached Sessions</h4>";
                                                        $lesson_count = 0;
                                                        if ($attached_lessons) {
                                                            $activity_content .= "<ol>";
                                                            foreach ($attached_lessons as $attached_lesson) {
                                                                if ($attached_lesson->status === "published") {
                                                                    $lesson_count++;
                                                                }
                                                                $status = ucfirst($attached_lesson->status);
                                                                $coach = get_user_by('id', $attached_lesson->coach);
                                                                if ($coach) {
                                                                    $coach_text = $coach->first_name . " " . $coach->last_name . ": ";
                                                                } else {
                                                                    $coach_text = "";
                                                                }
                                                                $start_time_display = date('m/d/Y g:iA', strtotime($attached_lesson->start_time));
                                                                $end_time_display = date('g:iA', strtotime($attached_lesson->end_time));
                                                                $activity_content .= "<li>[{$status}] {$coach_text} {$start_time_display} - {$end_time_display} @ {$attached_lesson->location}</li>";
                                                            }
                                                            $activity_content .= "</ol>";
                                                        }
                                                        $wpdb->update('wpl9_lesson_bookings', array('attached_lesson' => $lesson_count), array('ID' => $schedule->booking_id));
                                                        $wpdb->insert('wpl9_lesson_booking_activity',
                                                            array(
                                                                'booking_id' => $schedule->booking_id,
                                                                'type' => $activity_type,
                                                                'creator_id' => $single_lesson['player'],
                                                                'content' => $activity_content,
                                                                'created_time' => current_time('mysql')
                                                            )
                                                        );

                                                        // send mail to coach
                                                        $coach_notification_email = get_field('itz_growth_session_booking_email_template_for_coach', 'option');
                                                        $player = get_user_by('id', $schedule->player);
                                                        $player_name = $player->first_name . ' ' . $player->last_name;
                                                        $payment_status = $wpdb->get_var("SELECT status FROM `wpl9_lesson_bookings` WHERE ID='" . $schedule->booking_id . "'");
                                                        $start_time_display = date('m/d/Y g:iA', strtotime($schedule->start_time));
                                                        $lesson_type = $wpdb->get_var("SELECT name FROM `wpl9_lesson_types` WHERE ID='" . $schedule->type_id . "'");
                                                        $date_time_display = date('m/d/Y g:iA', strtotime($schedule->start_time)) . ' - ' . date('g:iA', strtotime($schedule->end_time));
                                                        $list_of_schedules = "<p><strong>{$lesson_type}, scheduled for {$date_time_display} @ {$schedule->location}</p>";
                                                        
                                                        $searchReplaceArray = array(
                                                            '{player_name}' => $player_name,
                                                            '{list_of_schedules}' => $list_of_schedules,
                                                            '\\' => ""
                                                        );
                                                        $email_subject = str_replace(
                                                            array_keys($searchReplaceArray),
                                                            array_values($searchReplaceArray),
                                                            $coach_notification_email['subject']
                                                        );
                                                        $email_content = str_replace(
                                                            array_keys($searchReplaceArray),
                                                            array_values($searchReplaceArray),
                                                            $coach_notification_email['content']
                                                        );

                                                        $email_subject .= ' (Externally Booked)';

                                                        change_growth_fitness_email_header_from();
                                                        $mailHeaders = array('Content-Type: text/html; charset=UTF-8');
                                                        $coach = get_user_by('id', $schedule->coach);
                                                        wp_mail($coach->user_email, $email_subject, $email_content, $mailHeaders);
                                                        change_itz_email_header_from();
                                                
                                                        // Send email notification for receivers
                                                        // if (1 == 2) {
                                                            $receivers = get_field('itz_growth_session_booking_notification_receivers', 'option');
                                                            if ($receivers) {
                                                                change_growth_fitness_email_header_from();
                                                                $mail_headers = array('Content-Type: text/html; charset=UTF-8');
                                                                $subject = "[ITZ Academy] New Session Schedule has been arranged for {$player_name} (Externally Booked)";
                                                                ob_start() ?>
                                                                    <p>A Session Schedule has been arranged for <?php echo $player->first_name . ' ' . $player->last_name; ?> (Externally Booked)</p>
                                                                    <p>Chosen Coach: <?php echo $coach->first_name . ' ' . $coach->last_name; ?></p>
                                                                    <p>Start Time: <?php echo $start_time_display; ?></p>
                                                                    <p>Session Type: <?php echo $lesson_type; ?></p>
                                                                    <p>Location: <?php echo $schedule->location; ?></p>
                                                                    <p>Payment Status: <?php if ($payment_status == 'Paid') echo 'Paid'; else echo 'Pending'; ?></p>
                                                                    <p>Thank you!</p>
                                                                <?php $content = ob_get_clean();
                                                                foreach ($receivers as $receiver){
                                                                    wp_mail($receiver, $subject, $content, $mail_headers);
                                                                }
                                                                change_itz_email_header_from();
                                                            }
                                                        // }

                                                        // send approved mail notifications for parent
                                                        $notification_email = get_field('itz_growth_session_booking_email_template', 'option');
                                                        $due_date = current_time('m/d/Y');
                                                        if ($payment_status != 'Paid') {
                                                            $payment_link = home_url() . "/crm-actions/lesson-booking-payment/" . $schedule->booking_id . "/" . md5('CRM_lesson-booking-payment' . $schedule->booking_id);
                                                            $payment_link = '<a href="' . $payment_link . '" title="' . $lesson_type . '">Payment Link</a>';
                                                            $list_of_schedules = "<p><strong>{$lesson_type}, due {$due_date}</strong> ({$payment_link}), scheduled for {$date_time_display} @ {$schedule->location}</p>";
                                                        } else {
                                                            $list_of_schedules = "<p><strong>{$lesson_type}, scheduled for {$date_time_display} @ {$schedule->location}</p>";
                                                        }
                                                        $searchReplaceArray = array(
                                                            '{player_name}' => $player_name,
                                                            '{list_of_schedules}' => $list_of_schedules,
                                                            '{list_of_past_due_bookings}' => '',
                                                            '\\' => ""
                                                        );
                                                        $email_subject = str_replace(
                                                            array_keys($searchReplaceArray),
                                                            array_values($searchReplaceArray),
                                                            $notification_email['subject']
                                                        );
                                                        $email_content = str_replace(
                                                            array_keys($searchReplaceArray),
                                                            array_values($searchReplaceArray),
                                                            $notification_email['content']
                                                        );
                                                        if ($player->user_email) {
                                                            change_growth_fitness_email_header_from();
                                                            wp_mail($player->user_email, $email_subject, $email_content, $mailHeaders);
                                                            change_itz_email_header_from();
                                                        }
                                                    }
                                                }
                                                continue;
                                            }
                                            // lesson schedules
                                            $end_time = date("Y-m-d H:i:s", strtotime($lesson['start']) + $lesson['range']);
                                            
                                            $wpdb->insert('wpl9_lesson_schedules',
                                                array(
                                                    'booking_id' => $booking_id,
                                                    'type_id' => $lesson['lesson'],
                                                    'location_type' => $location_type,
                                                    'location' => $location,
                                                    'itz_location_id' => null,
                                                    'satellite_lane_id' => null,
                                                    'start_time' => date("Y-m-d H:i:s", strtotime($lesson['start'])),
                                                    'end_time' => $end_time,
                                                    'player' => $lesson['player'],
                                                    'coach' => $lesson['coach'],
                                                    'is_player_notification_sent' => 'No',
                                                    'is_coach_notification_sent' => 'No',
                                                    'status' => 'published',
                                                    'externally_booked' => 'Yes'
                                                )
                                            );
                                            $inserted_schedule_id = $wpdb->insert_id;
                                            
                                            $schedule = $wpdb->get_row("SELECT * FROM `wpl9_lesson_schedules` WHERE ID = '{$inserted_schedule_id}'");
                                            $wpdb->insert(
                                                'wpl9_lesson_activity',
                                                array(
                                                    'schedule_id' => $inserted_schedule_id,
                                                    'type' => "Session Schedule Inserted",
                                                    'creator_id' => $lesson['player'],
                                                    'content' => $itz_lesson->itz_lesson_get_details_for_activity("new_schedule", $schedule->coach, $schedule->type_id, $schedule->location, $schedule->start_time, $schedule->end_time, 'published'),
                                                    'created_time' => current_time('mysql')
                                                )
                                            );
                                            $attached_lessons = $wpdb->get_results("SELECT * FROM `wpl9_lesson_schedules` WHERE booking_id='{$schedule->booking_id}' AND status='published'");
                                            $activity_type = 'Attached Schedule Inserted';
                                            $activity_content = "<h4>Attached Sessions</h4>";
                                            $lesson_count = 0;
                                            if ($attached_lessons) {
                                                $activity_content .= "<ol>";
                                                foreach ($attached_lessons as $attached_lesson) {
                                                    if ($attached_lesson->status === "published") {
                                                        $lesson_count++;
                                                    }
                                                    $status = ucfirst($attached_lesson->status);
                                                    $coach = get_user_by('id', $attached_lesson->coach);
                                                    if ($coach) {
                                                        $coach_text = $coach->first_name . " " . $coach->last_name . ": ";
                                                    } else {
                                                        $coach_text = "";
                                                    }
                                                    $start_time_display = date('m/d/Y g:iA', strtotime($attached_lesson->start_time));
                                                    $end_time_display = date('g:iA', strtotime($attached_lesson->end_time));
                                                    $activity_content .= "<li>[{$status}] {$coach_text} {$start_time_display} - {$end_time_display} @ {$attached_lesson->location}</li>";
                                                }
                                                $activity_content .= "</ol>";
                                            }
                                            $wpdb->update('wpl9_lesson_bookings', array('attached_lesson' => $lesson_count), array('ID' => $schedule->booking_id));
                                            $wpdb->insert('wpl9_lesson_booking_activity',
                                                array(
                                                    'booking_id' => $schedule->booking_id,
                                                    'type' => $activity_type,
                                                    'creator_id' => $lesson['player'],
                                                    'content' => $activity_content,
                                                    'created_time' => current_time('mysql')
                                                )
                                            );

                                            // send mail to coach
                                            $coach_notification_email = get_field('itz_growth_session_booking_email_template_for_coach', 'option');
                                            $player = get_user_by('id', $schedule->player);
                                            $player_name = $player->first_name . ' ' . $player->last_name;
                                            $payment_status = $wpdb->get_var("SELECT status FROM `wpl9_lesson_bookings` WHERE ID='" . $schedule->booking_id . "'");
                                            $start_time_display = date('m/d/Y g:iA', strtotime($schedule->start_time));
                                            $lesson_type = $wpdb->get_var("SELECT name FROM `wpl9_lesson_types` WHERE ID='" . $schedule->type_id . "'");
                                            $date_time_display = date('m/d/Y g:iA', strtotime($schedule->start_time)) . ' - ' . date('g:iA', strtotime($schedule->end_time));
                                            $list_of_schedules = "<p><strong>{$lesson_type}, scheduled for {$date_time_display} @ {$schedule->location}</p>";
                                            
                                            $searchReplaceArray = array(
                                                '{player_name}' => $player_name,
                                                '{list_of_schedules}' => $list_of_schedules,
                                                '\\' => ""
                                            );
                                            $email_subject = str_replace(
                                                array_keys($searchReplaceArray),
                                                array_values($searchReplaceArray),
                                                $coach_notification_email['subject']
                                            );
                                            $email_content = str_replace(
                                                array_keys($searchReplaceArray),
                                                array_values($searchReplaceArray),
                                                $coach_notification_email['content']
                                            );

                                            $email_subject .= ' (Externally Booked)';

                                            change_growth_fitness_email_header_from();
                                            $mailHeaders = array('Content-Type: text/html; charset=UTF-8');
                                            $coach = get_user_by('id', $schedule->coach);
                                            wp_mail($coach->user_email, $email_subject, $email_content, $mailHeaders);
                                            change_itz_email_header_from();
                                    
                                            // Send email notification for receivers
                                            // if (1 == 2) {
                                                $receivers = get_field('itz_growth_session_booking_notification_receivers', 'option');
                                                if ($receivers) {
                                                    change_growth_fitness_email_header_from();
                                                    $mail_headers = array('Content-Type: text/html; charset=UTF-8');
                                                    $subject = "[Growth Fitness + ITZ Academy] New Session Schedule has been arranged for {$player_name} (Externally Booked)";
                                                    ob_start() ?>
                                                        <p>A Session Schedule has been arranged for <?php echo $player->first_name . ' ' . $player->last_name; ?> (Externally Booked)</p>
                                                        <p>Chosen Coach: <?php echo $coach->first_name . ' ' . $coach->last_name; ?></p>
                                                        <p>Start Time: <?php echo $start_time_display; ?></p>
                                                        <p>Session Type: <?php echo $lesson_type; ?></p>
                                                        <p>Location: <?php echo $schedule->location; ?></p>
                                                        <p>Payment Status: <?php if ($payment_status == 'Paid') echo 'Paid'; else echo 'Pending'; ?></p>
                                                        <p>Thank you!</p>
                                                    <?php $content = ob_get_clean();
                                                    foreach ($receivers as $receiver){
                                                        wp_mail($receiver, $subject, $content, $mail_headers);
                                                    }
                                                    change_itz_email_header_from();
                                                }
                                            // }

                                            // send approved mail notifications for parent
                                            $notification_email = get_field('itz_growth_session_booking_email_template', 'option');
                                            $due_date = current_time('m/d/Y');
                                            if ($payment_status != 'Paid') {
                                                $payment_link = home_url() . "/crm-actions/lesson-booking-payment/" . $schedule->booking_id . "/" . md5('CRM_lesson-booking-payment' . $schedule->booking_id);
                                                $payment_link = '<a href="' . $payment_link . '" title="' . $lesson_type . '">Payment Link</a>';
                                                $list_of_schedules = "<p><strong>{$lesson_type}, due {$due_date}</strong> ({$payment_link}), scheduled for {$date_time_display} @ {$schedule->location}</p>";
                                            } else {
                                                $list_of_schedules = "<p><strong>{$lesson_type}, scheduled for {$date_time_display} @ {$schedule->location}</p>";
                                            }
                                            $searchReplaceArray = array(
                                                '{player_name}' => $player_name,
                                                '{list_of_schedules}' => $list_of_schedules,
                                                '{list_of_past_due_bookings}' => '',
                                                '\\' => ""
                                            );
                                            $email_subject = str_replace(
                                                array_keys($searchReplaceArray),
                                                array_values($searchReplaceArray),
                                                $notification_email['subject']
                                            );
                                            $email_content = str_replace(
                                                array_keys($searchReplaceArray),
                                                array_values($searchReplaceArray),
                                                $notification_email['content']
                                            );
                                            if ($player->user_email) {
                                                change_growth_fitness_email_header_from();
                                                wp_mail($player->user_email, $email_subject, $email_content, $mailHeaders);
                                                change_itz_email_header_from();
                                            }
                                        }
                                    }
                                    $geo = false;
                                    if ($params['postcode']) {
                                        $geo = get_address_lat_lng_by_zipcode($params['postcode']);
                                        if ($geo) {
                                            update_user_meta($params['renting_lessons'][0]['player'], 'itz_lesson_billing_address_lat', $geo['lat']);
                                            update_user_meta($params['renting_lessons'][0]['player'], 'itz_lesson_billing_address_lng', $geo['lng']);
                                        }
                                    }
                                    update_user_meta($params['renting_lessons'][0]['player'], 'itz_lesson_billing_address', $params['address']);
                                    update_user_meta($params['renting_lessons'][0]['player'], 'itz_lesson_billing_city', $params['city']);
                                    update_user_meta($params['renting_lessons'][0]['player'], 'itz_lesson_billing_state', $params['state']);
                                    update_user_meta($params['renting_lessons'][0]['player'], 'itz_lesson_billing_zipcode', $params['postcode']);
                                    update_user_meta($params['renting_lessons'][0]['player'], 'itz_lesson_billing_country', 'USA');
                                }

                                if ($params['products']) {
                                    $order = wc_create_order();
                                    $order_id = $order->get_id();
                                    $order->set_customer_id($params['player_id']);
                                    foreach ($params['products'] as $product) {
                                        $item_id = $order->add_product(wc_get_product($product['id']), intval($product['quantity']));
                                        // Get item and set price = 0
                                        $item = $order->get_item($item_id);
                                        $item->set_subtotal(0);
                                        $item->set_total(0);
                                        $item->save();
                                        update_post_meta($order_id, 'player_id_' . $product['id'], array($params['player_id']));
                                    }
                                    // Recalculate totals
                                    $order->calculate_totals();
                                    $order->save();
                                    $order_note = "The payment has been made successfully using " . $card_detail . ". Transaction ID: #" . $transaction_id . ".";
                                    $order->update_status("processing", $order_note, TRUE);
                                    update_post_meta($order_id, '_transaction_id', $transaction_id);
                                    update_post_meta($order_id, '_payment_method', 'payjunction_hp_gateway');
                                    update_post_meta($order_id, '_payment_method_title', 'Credit/Debit - Secure Checkout');
                                }

                                $return['status'] = "success";
                                $return['message'] = array("Your order has been made successfully. Please check your email for more information");
                                wp_send_json($return);
                                wp_die();
                            } else {
                                $return['status'] = "error";
                                $return['message'] = array($response['message']);
                            }
                        }
                    } else {
                        $return['status'] = 'error';
                        $return['message'] = array('There are some errors making payment using your Card. Please try again or contact Administrator.');
                    }
                } else {
                    $return['status'] = 'error';
                    $return['message'] = array('There are some misconfigurations at ITZ Academy. Please contact Administrator');
                }
            }
        }else{
            $return['status'] = 'error';
            $return['message'] = array('Nothing is in the order. Please check again');
        }
        wp_send_json($return);
        wp_die();
    }

    public function external_gf_group_training_add_monthly_membership_to_cart($request) {
        header('Access-Control-Allow-Origin: *');
        global $wpdb;
        $params = wp_parse_args($request->get_params(), [
            'player_id' => '',
        ]);

        $gf_group_training_settings = get_field('itz_growth_fitness_group_training_settings', 'option');
        $monthly_membership_price = isset($gf_group_training_settings['monthly_membership_price']) ? $gf_group_training_settings['monthly_membership_price'] : 0;

        if ($params['player_id']) {
            $active_schedule_id = false;
            $monthly_membership_booking = $wpdb->get_row("SELECT * FROM `wpl9_itz_gf_group_training_monthly_membership_booking` WHERE player_id = '" . $params['player_id'] . "' ORDER BY ID DESC LIMIT 1");
            if ($monthly_membership_booking) {
                // $api_mode = get_field("payjunction_api_mode", "option");
                $api_mode = 'Sandbox';
                if ($api_mode === "Sandbox") {
                    $api_url = "https://api.payjunctionlabs.com";
                    $api_key = get_field("payjunction_sandbox_api_key", "option");
                    $api_username = get_field("payjunction_sandbox_api_username", "option");
                    $api_password = get_field("payjunction_sandbox_api_password", "option");
                } else {
                    $api_url = "https://api.payjunction.com";
                    $api_key  = get_field("payjunction_api_key", "option");
                    $api_username  = get_field("payjunction_api_username", "option");
                    $api_password  = get_field("payjunction_api_password", "option");
                }

                if ($api_url && $api_key && $api_username && $api_password) {
                    $raw_response = wp_remote_get($api_url . "/schedules/" . $monthly_membership_booking->payjunction_schedule_id, array(
                        'headers' => array(
                            'Authorization' => 'Basic ' . base64_encode($api_username . ":" . $api_password),
                            'Accept' => 'application/json',
                            'X-PJ-Application-Key' => $api_key
                        )
                    ));

                    if (!is_wp_error($raw_response)) {
                        // Decode JSON response.
                        $pay_junction_response = json_decode(wp_remote_retrieve_body($raw_response), true);
                        if ($pay_junction_response) {
                            if (!$pay_junction_response['errors']) {
                                if (isset($pay_junction_response['scheduleId']) && $pay_junction_response['scheduleId'] == $monthly_membership_booking->payjunction_schedule_id && isset($pay_junction_response['status']) && $pay_junction_response['status'] === "ACTIVE") {
                                    $active_schedule_id = $pay_junction_response['scheduleId'];
                                }
                            }
                        }
                    }
                }
            }

            if ($active_schedule_id) {
                wp_send_json(array(
                    'status' => 'info',
                    'message' => 'You have already booked the monthly membership. Please check your cart or contact Administrator if you want to book another one.',
                    'monthly_membership_price' => $monthly_membership_price
                ));
                wp_die();
            } else {
                wp_send_json(array(
                    'status' => 'success',
                    'message' => 'Monthly membership has been added to your cart.',
                    'monthly_membership_price' => $monthly_membership_price
                ));
                wp_die();
            }
        }

        wp_send_json(
            array(
                'status' => 'error',
                'message' => 'There are some errors when processing your request. Please try again or contact Administrator.',
                'monthly_membership_price' => $monthly_membership_price
            )
        );
        wp_die();
    }

    public function external_gf_group_training_check_monthly_membership($request) {
        header('Access-Control-Allow-Origin: *');
        global $wpdb;
        $params = wp_parse_args($request->get_params(), [
            'player_id' => '',
        ]);

        $gf_group_training_settings = get_field('itz_growth_fitness_group_training_settings', 'option');
        $monthly_membership_price = isset($gf_group_training_settings['monthly_membership_price']) ? $gf_group_training_settings['monthly_membership_price'] : 0;

        if ($params['player_id']) {
            $active_schedule_id = false;
            $monthly_membership_booking = $wpdb->get_row("SELECT * FROM `wpl9_itz_gf_group_training_monthly_membership_booking` WHERE player_id = '" . $params['player_id'] . "' ORDER BY ID DESC LIMIT 1");
            if ($monthly_membership_booking) {
                // $api_mode = get_field("payjunction_api_mode", "option");
                $api_mode = 'Sandbox';
                if ($api_mode === "Sandbox") {
                    $api_url = "https://api.payjunctionlabs.com";
                    $api_key = get_field("payjunction_sandbox_api_key", "option");
                    $api_username = get_field("payjunction_sandbox_api_username", "option");
                    $api_password = get_field("payjunction_sandbox_api_password", "option");
                } else {
                    $api_url = "https://api.payjunction.com";
                    $api_key  = get_field("payjunction_api_key", "option");
                    $api_username  = get_field("payjunction_api_username", "option");
                    $api_password  = get_field("payjunction_api_password", "option");
                }

                if ($api_url && $api_key && $api_username && $api_password) {
                    $raw_response = wp_remote_get($api_url . "/schedules/" . $monthly_membership_booking->payjunction_schedule_id, array(
                        'headers' => array(
                            'Authorization' => 'Basic ' . base64_encode($api_username . ":" . $api_password),
                            'Accept' => 'application/json',
                            'X-PJ-Application-Key' => $api_key
                        )
                    ));

                    if (!is_wp_error($raw_response)) {
                        // Decode JSON response.
                        $pay_junction_response = json_decode(wp_remote_retrieve_body($raw_response), true);
                        if ($pay_junction_response) {
                            if (!$pay_junction_response['errors']) {
                                if (isset($pay_junction_response['scheduleId']) && $pay_junction_response['scheduleId'] == $monthly_membership_booking->payjunction_schedule_id && isset($pay_junction_response['status']) && $pay_junction_response['status'] === "ACTIVE") {
                                    $active_schedule_id = $pay_junction_response['scheduleId'];
                                }
                            }
                        }
                    }
                }
            }

            if ($active_schedule_id) {
                wp_send_json(array(
                    'status' => 'info',
                    'message' => 'You have already booked the monthly membership. Please check your cart or contact Administrator if you want to book another one.',
                    'has_active_membership' => 'Yes',
                    'monthly_membership_price' => $monthly_membership_price
                ));
                wp_die();
            } else {
                wp_send_json(array(
                    'status' => 'success',
                    'message' => 'Monthly membership has been added to your cart.',
                    'has_active_membership' => 'No',
                    'monthly_membership_price' => $monthly_membership_price
                ));
                wp_die();
            }
        }

        wp_send_json(
            array(
                'status' => 'error',
                'message' => 'There are some errors when processing your request. Please try again or contact Administrator.',
                'has_active_membership' => 'No',
                'monthly_membership_price' => $monthly_membership_price
            )
        );
        wp_die();
    }

    public function external_gf_group_training_get_monthly_membership_schedule_id($player_id) {
        global $wpdb;
        $active_schedule_id = false;
        $monthly_membership_booking = $wpdb->get_row("SELECT * FROM `wpl9_itz_gf_group_training_monthly_membership_booking` WHERE player_id = '" . $player_id . "' ORDER BY ID DESC LIMIT 1");
        if ($monthly_membership_booking) {
            // $api_mode = get_field("payjunction_api_mode", "option");
            $api_mode = 'Sandbox';
            if ($api_mode === "Sandbox") {
                $api_url = "https://api.payjunctionlabs.com";
                $api_key = get_field("payjunction_sandbox_api_key", "option");
                $api_username = get_field("payjunction_sandbox_api_username", "option");
                $api_password = get_field("payjunction_sandbox_api_password", "option");
            } else {
                $api_url = "https://api.payjunction.com";
                $api_key  = get_field("payjunction_api_key", "option");
                $api_username  = get_field("payjunction_api_username", "option");
                $api_password  = get_field("payjunction_api_password", "option");
            }

            if ($api_url && $api_key && $api_username && $api_password) {
                $raw_response = wp_remote_get($api_url . "/schedules/" . $monthly_membership_booking->payjunction_schedule_id, array(
                    'headers' => array(
                        'Authorization' => 'Basic ' . base64_encode($api_username . ":" . $api_password),
                        'Accept' => 'application/json',
                        'X-PJ-Application-Key' => $api_key
                    )
                ));

                if (!is_wp_error($raw_response)) {
                    // Decode JSON response.
                    $pay_junction_response = json_decode(wp_remote_retrieve_body($raw_response), true);
                    if ($pay_junction_response) {
                        if (!$pay_junction_response['errors']) {
                            if (isset($pay_junction_response['scheduleId']) && $pay_junction_response['scheduleId'] == $monthly_membership_booking->payjunction_schedule_id && isset($pay_junction_response['status']) && $pay_junction_response['status'] === "ACTIVE") {
                                $active_schedule_id = $pay_junction_response['scheduleId'];
                            }
                        }
                    }
                }
            }
        }

        return $active_schedule_id;
    }

    public function external_camp_coupon_check($request){
        $return = array();
        $params = wp_parse_args($request->get_params(), [
            'order_id' => '',
            'coupon_code' => '',
            'current_cart' => array(),
        ]);
        if($params['order_id'] === 'new_order'){
            $order = wc_create_order();
        }else{
            $order = wc_get_order($params['order_id']);
            $order->remove_order_items();
        }
        if($params['current_cart']){
            if($order){
                foreach ($params['current_cart'] as $product){
                    $order->add_product( wc_get_product($product['id']), intval($product['quantity']));
                }
                if($params['coupon_code']){
                    $apply_coupon = $order->apply_coupon($params['coupon_code']);
                    if(is_wp_error($apply_coupon)){
                        $return['status'] = "error";
                        $return['message'] = array($apply_coupon->get_error_message());
                        $order->calculate_totals();
                        wp_send_json($return);
                        wp_die();
                    }
                }
                $order->calculate_totals();
                // $order->update_status("pending", 'Order imported from external website.', TRUE);
                $total_price = number_format($order->get_total(), 2, '.', '');
                $discounted_amount = number_format($order->get_discount_total(), 2, '.', '');
                $return['status'] = "success";
                $return['order_id'] = $order->get_id();
                $return['discounted_amount'] = $discounted_amount;
                $return['discounted_total'] = $total_price;
            }else{
                $return['status'] = 'error';
                $return['message'] = array('The order cannot be created at ITZ Academy. Please contact Administrator');
            }
        }else{
            $return['status'] = 'error';
            $return['message'] = array('There is no product in the order. Please check again');
        }
        wp_send_json($return);
        wp_die();
    }

    public function get_product_breadcrumbs_data($id, $type = 'product'): array
    {
        $crumbs = array();
        if ($type === 'product') {
            $post = get_post($id);
            $terms = wc_get_product_terms(
                $post->ID,
                'product_cat',
                apply_filters(
                    'woocommerce_breadcrumb_product_terms_args',
                    array(
                        'orderby' => 'parent',
                        'order' => 'DESC',
                    )
                )
            );
            if ($terms) {
                $main_term = apply_filters('woocommerce_breadcrumb_main_term', $terms[0], $terms);
                $ancestors = get_ancestors($main_term->term_id, 'product_cat');
                $ancestors = array_reverse($ancestors);
                foreach ($ancestors as $ancestor) {
                    $ancestor = get_term($ancestor, 'product_cat');
                    if (!is_wp_error($ancestor) && $ancestor && $ancestor->term_id !== 636) {
                        $crumbs[] = array(
                            'name' => $ancestor->name,
                            'id' => $ancestor->term_id
                        );
                    }
                }
                $crumbs[] = array(
                    'name' => $main_term->name,
                    'id' => $main_term->term_id
                );
            }
        }
        if ($type === 'category') {
            $ancestors = get_ancestors($id, 'product_cat');
            $ancestors = array_reverse($ancestors);
            foreach ($ancestors as $ancestor) {
                $ancestor = get_term($ancestor, 'product_cat');
                if (!is_wp_error($ancestor) && $ancestor && $ancestor->term_id !== 636) {
                    $crumbs[] = array(
                        'name' => $ancestor->name,
                        'id' => $ancestor->term_id
                    );
                }
            }
        }
        return $crumbs;
    }

    public function get_product_data_by_id($product_id): array{
        global $wpdb;
        $return = array();
        $return['name'] = get_the_title($product_id);
        $return['id'] = $product_id;
        $return['type'] = 'product';
        $return['content'] = apply_filters('the_content', get_post_field('post_content', $product_id));
        $return['breadcrumbs'] = $this->get_product_breadcrumbs_data($product_id);
        $schedules = get_field('camp_clinic_datetime', $product_id);
        $return['schedules'] = "";
        if ($schedules) {
            $return['schedules'] = "<ul>";
            foreach ($schedules as $schedule) {
                //
                $location_type = $schedule['location_type'];
                $location = '';
                if ($location_type != '') {
                    if ($location_type === "satellite_location") {
                        $satellite_location = $schedule['satellite_location'];
                        $location = $wpdb->get_var("SELECT wpl9_satellite_locations.location FROM wpl9_satellite_locations INNER JOIN wpl9_satellite_location_lanes ON wpl9_satellite_location_lanes.location_id = wpl9_satellite_locations.ID WHERE wpl9_satellite_location_lanes.ID = '{$satellite_location}'");
                    } else if ($location_type === "dropdown") {
                        $dropdown_location = $schedule['dropdown_location'];
                        $dropdown_location_room = $schedule['location_room'];
                        $dropdown_location_rooms = (array) $dropdown_location_room;
                        $room_name = array();
                        foreach ($dropdown_location_rooms as $dropdown_location_room) {
                            $location_room = $wpdb->get_row("SELECT wpl9_itz_locations.name AS location_name, wpl9_itz_location_rooms.name AS room_name FROM `wpl9_itz_location_rooms` INNER JOIN `wpl9_itz_locations` ON wpl9_itz_location_rooms.location_id = wpl9_itz_locations.ID WHERE wpl9_itz_location_rooms.ID = '{$dropdown_location_room}'");
                            $room_name[] = $location_room->room_name;
                            $location_name = $location_room->location_name;
                        }
                        $location = $location_name . ", " . implode(' & ', $room_name);
                    } else if ($location_type === "google_map") {
                        $gg_location = $schedule['location'];
                        $decoded_location = $gg_location;
                        if (is_array($decoded_location) && isset($decoded_location['address']) && !empty($decoded_location['address'])) {
                            $location = $decoded_location['address'];
                        }
                        if (is_object($decoded_location) && isset($decoded_location->address) && !empty($decoded_location->address)) {
                            $location = $decoded_location->address;
                        }
                    } else if ($location_type === "mohs_dome") {
                        $location = "MOHS Dome";
                    } else if ($location_type === "growth_fitness") {
                        $location = "76 Franklin Ave unit b, Rockaway, NJ 07866, USA";
                    } else {
                        $location = "";
                    }
                }
                //
                $date = date('Y-m-d', strtotime($schedule['date']));
                if ($schedule['all_day'] === 'Yes') {
                    if ($location != '') {
                        $return['schedules'] .= "<li>" . date('m/d/Y', strtotime($date)) . " (All day) @ ". $location ."</li>";
                    } else {
                        $return['schedules'] .= "<li>" . date('m/d/Y', strtotime($date)) . " (All day)</li>";
                    }
                } else {
                    if ($location != '') {
                        $return['schedules'] .= "<li>" . date('m/d/Y g:iA', strtotime($date . " " . $schedule['start_time'])) . " - " . date('g:iA', strtotime($date . " " . $schedule['end_time'])) . " @ ". $location ."</li>";
                    } else {
                        $return['schedules'] .= "<li>" . date('m/d/Y g:iA', strtotime($date . " " . $schedule['start_time'])) . " - " . date('g:iA', strtotime($date . " " . $schedule['end_time'])) . "</li>";
                    }
                }
            }
            $return['schedules'] .= "</ul>";
        }
        $product = wc_get_product($product_id);
        $thumbnail = wp_get_attachment_image_src($product->get_image_id(), 'full', false);
        if ($thumbnail) {
            $return['image'] = $thumbnail[0];
        } else {
            $return['image'] = '';
        }
        $return['price'] = $product->get_price_html();
        $return['price_number'] = $product->get_price();
        $return['stock_quantity'] = $product->get_stock_quantity();
        $return['stock_status'] = $product->get_stock_status();
        return $return;
    }

    /**
     * @param $product_id
     * @return array|false
     */
    public function get_product_upsells($product_id){
        $product = new WC_Product($product_id);
        $upsells = $product->get_upsell_ids();
        $upsell_products = array();
        if($upsells){
            foreach ($upsells as $upsell_id){
                $upsell_product = get_post($upsell_id);
                if($upsell_product->menu_order > 0){
                    $upsell_products[] = $this->get_product_data_by_id($upsell_id);
                }
            }
            return $upsell_products;
        }
        return false;
    }
    public function get_product_cross_sells($product_id){
        $product = new WC_Product($product_id);
        $cross_sells = $product->get_cross_sell_ids();
        $cross_sell_products = array();
        if($cross_sells){
            foreach ($cross_sells as $cross_sell_id){
                $cross_sell_product = get_post($cross_sell_id);
                if($cross_sell_product->menu_order > 0){
                    $cross_sell_products[] = $this->get_product_data_by_id($product_id);
                }
            }
            return $cross_sell_products;
        }
        return false;
    }
    public function email_confirmation_display_waiver_link($order, $sent_to_admin, $plain_text, $email) {
        $payment_url = $order->get_checkout_payment_url();
        if ($plain_text) {
            echo "\nPay for your order:\n";
            echo $payment_url . "\n";
        } else {
            echo '<p>';
            echo '<strong>Complete your payment:</strong>';
            echo ' <a href="' . esc_url( $payment_url ) . '">' . esc_html__( 'Pay for this order', 'woocommerce' ) . '</a>';
            echo '</p>';
        }

        $items = $order->get_items();
        foreach ( $items as $item ){
            $product_name = $item->get_name();
            $product_id = $item->get_product_id();
            if(has_term( 636, 'product_cat', $product_id)){
                $waiver_link = home_url() . "/crm-actions/camp-clinic-waiver/{$order->get_id()}/{$product_id}/";
                echo "<h4>Please click <strong><a href='{$waiver_link}'>HERE</a></strong> to sign the Waiver Form for {$product_name}</h4>";
            }
        }
    }

    /**
     * @param array $searchReplaceArray
     * @param int $location_order_id
     * @param $email
     * @return void
     */
    public function rental_send_mail_and_update(array $searchReplaceArray, int $location_order_id, $email): void
    {
        $admin_notification = get_field('itz_location_new_order_notification', 'option');
        $admin_notification_receivers = get_field('itz_location_new_rental_notification_receivers', 'option');
        $mail_headers = array('Content-Type: text/html; charset=UTF-8');
        if ($admin_notification && $admin_notification_receivers) {
            $email_subject = str_replace(
                array_keys($searchReplaceArray),
                array_values($searchReplaceArray),
                $admin_notification['subject']
            );
            $email_content = str_replace(
                array_keys($searchReplaceArray),
                array_values($searchReplaceArray),
                $admin_notification['content']
            );
            foreach ($admin_notification_receivers as $receiver) {
                if (is_email($receiver['email'])) {
                    wp_mail($receiver['email'], $email_subject, $email_content, $mail_headers);
                }
            }
            global $wpdb;
            $usages = $wpdb->get_results("SELECT ID FROM `wpl9_itz_location_usage` WHERE type = 'External Rental' AND schedule_id='{$location_order_id}'");
            if ($usages) {
                foreach ($usages as $usage) {
                    $wpdb->insert('wpl9_itz_location_usage_activity', array(
                        'usage_id' => $usage->ID,
                        'type' => 'External Rental Order Added',
                        'creator_id' => 0,
                        'content' => $email_content,
                        'created_time' => current_time('mysql')
                    ));
                }
            }
        }
        $receipt_template = get_field('itz_location_order_receipt_template', 'option');
        if (is_email($email)) {
            $email_subject = str_replace(
                array_keys($searchReplaceArray),
                array_values($searchReplaceArray),
                $receipt_template['subject']
            );
            $email_content = str_replace(
                array_keys($searchReplaceArray),
                array_values($searchReplaceArray),
                $receipt_template['content']
            );
            wp_mail($email, $email_subject, $email_content, $mail_headers);
        }
    }

    /**
     * @param array $params
     * @param int $location_order_id
     * @return void
     */
    public function create_account_for_rental(array $params, int $location_order_id): void
    {
        if (is_email($params['email'])) {
            global $wpdb;
            if (email_exists($params['email'])) {
                $user = get_user_by('email', $params['email']);
                if ($user) {
                    if (!in_array('um_rental-customer', (array)$user->roles)) {
                        $user->add_role('um_rental-customer');
                    }
                    $wpdb->update('wpl9_itz_location_order',
                        array('user_id' => $user->ID),
                        array('ID' => $location_order_id)
                    );
                }
            } else {
                $username = trim($params['first_name']) . trim($params['last_name']);
                $original_username = $username;
                $i = 1;
                while (username_exists($username)) {
                    $username = $original_username . $i;
                    $i++;
                }
                $user_id = wp_insert_user(array(
                    'user_pass' => 'itzacademy1',
                    'user_login' => $username,
                    'user_email' => $params['email'],
                    'first_name' => $params['first_name'],
                    'last_name' => $params['last_name'],
                    'display_name' => $params['first_name'] . " " . $params['last_name'],
                    'role' => 'um_rental-customer'
                ));
                if (!is_wp_error($user_id)) {
                    $wpdb->update('wpl9_itz_location_order',
                        array('user_id' => $user_id),
                        array('ID' => $location_order_id)
                    );
                }
            }
        }
    }
}
$external_camp = new ExternalCamp();
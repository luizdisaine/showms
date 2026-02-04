<?php
// Hook to capture client IP address when the front-page is accessed
function capture_client_ip() {
    if (is_front_page()) {
        $client_ip = $_SERVER['REMOTE_ADDR'];
        $stored_ips = get_option('captured_client_ips', []);
        if (!in_array($client_ip, $stored_ips)) {
            $stored_ips[] = $client_ip;
            update_option('captured_client_ips', $stored_ips);
        }
    }
}
add_action('wp', 'capture_client_ip');

// Add a menu item in the WordPress admin
function register_client_ip_menu_page() {
    add_menu_page(
        'Client IPs',
        'Client IPs',
        'manage_options',
        'client-ips',
        'display_client_ips_page',
        'dashicons-admin-network',
        20
    );
}
add_action('admin_menu', 'register_client_ip_menu_page');

// Display the captured IPs and allow admin to choose which to store
function display_client_ips_page() {
    if (!current_user_can('manage_options')) {
        return;
    }

    $stored_ips = get_option('stored_client_ips', []);
    $captured_ips = get_option('captured_client_ips', []);

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['store_ips'])) {
        $stored_ips = array_intersect($captured_ips, $_POST['store_ips']);
        update_option('stored_client_ips', $stored_ips);
    }

    ?>
    <div class="wrap">
        <h1>Client IPs</h1>
        <form method="post">
            <h2>Captured IPs</h2>
            <ul>
                <?php foreach ($captured_ips as $ip): ?>
                    <li>
                        <label>
                            <input type="checkbox" name="store_ips[]" value="<?php echo esc_attr($ip); ?>" <?php checked(in_array($ip, $stored_ips)); ?>>
                            <?php echo esc_html($ip); ?>
                        </label>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p>
                <input type="submit" value="Store Selected IPs" class="button button-primary">
            </p>
        </form>
    </div>
    <?php
}
?>
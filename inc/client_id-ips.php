<?php

// Hook to capture client IP address and MAC address when the front-page is accessed
function capture_client_ip_and_mac() {
    if (is_front_page()) {
        $client_ip = $_SERVER['REMOTE_ADDR'];
        $client_mac = ''; // Placeholder for MAC address, needs to be captured on the client side

        $stored_ips_and_macs = get_option('captured_client_ips_and_macs', []);
        $client_data = ['ip' => $client_ip, 'mac' => $client_mac];

        if (!in_array($client_data, $stored_ips_and_macs)) {
            $stored_ips_and_macs[] = $client_data;
            update_option('captured_client_ips_and_macs', $stored_ips_and_macs);
        }
    }
}
add_action('wp', 'capture_client_ip_and_mac');

// Add a menu item in the WordPress admin
function register_client_ip_menu_page() {
    add_menu_page(
        'Client IPs and MACs',
        'Client IPs and MACs',
        'manage_options',
        'client-ips-macs',
        'display_client_ips_and_macs_page',
        'dashicons-admin-network',
        20
    );
}
add_action('admin_menu', 'register_client_ip_menu_page');

// Display the captured IPs and MACs and allow admin to choose which to store
function display_client_ips_and_macs_page() {
    if (!current_user_can('manage_options')) {
        return;
    }

    $stored_ips_and_macs = get_option('stored_client_ips_and_macs', []);
    $captured_ips_and_macs = get_option('captured_client_ips_and_macs', []);

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['store_ips_and_macs'])) {
        $stored_ips_and_macs = array_intersect($captured_ips_and_macs, $_POST['store_ips_and_macs']);
        update_option('stored_client_ips_and_macs', $stored_ips_and_macs);
    }

    ?>
    <div class="wrap">
        <h1>Client IPs and MACs</h1>
        <form method="post">
            <h2>Captured IPs and MACs</h2>
            <ul>
                <?php foreach ($captured_ips_and_macs as $data): ?>
                    <li>
                        <label>
                            <input type="checkbox" name="store_ips_and_macs[]" value="<?php echo esc_attr(json_encode($data)); ?>" <?php checked(in_array($data, $stored_ips_and_macs)); ?>>
                            <?php echo esc_html($data['ip'] . ' - ' . $data['mac']); ?>
                        </label>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p>
                <input type="submit" value="Store Selected IPs and MACs" class="button button-primary">
            </p>
        </form>
    </div>
    <?php
}
?>
<?php
namespace app\controllers\home;

use core\Controller;
use core\Request;

class StorefrontController extends Controller
{
    public string $layout = 'storefront';

    /**
     * Public Storefront Homepage / Catalog Showcase
     */
    public function show(Request $request, $slug)
    {
        $db = app()->db;
        $slug = strtolower(trim($slug));

        $settings = $db->table('store_settings')->where('slug', $slug)->first();
        if (!$settings) {
            http_response_code(404);
            return $this->render('home/404', [
                'title' => 'Store Not Found - AtelierDesk'
            ]);
        }

        $studio = $db->table('studios')->find($settings['studio_id']);

        // Query real categories with real active product counts
        $categories = $db->fetchAll(
            "SELECT c.*, COUNT(p.id) as product_count 
             FROM store_categories c 
             LEFT JOIN store_products p ON p.category_id = c.id AND p.status = 'active'
             WHERE c.studio_id = ? AND c.is_active = 1 
             GROUP BY c.id 
             ORDER BY c.sort_order ASC, c.name ASC",
            [$settings['studio_id']]
        );

        $catSlug = $_GET['category'] ?? null;
        $sort = $_GET['sort'] ?? 'new';

        $query = "SELECT p.*, c.name as category_name, c.slug as category_slug 
                  FROM store_products p 
                  LEFT JOIN store_categories c ON p.category_id = c.id 
                  WHERE p.studio_id = ? AND p.status = 'active'";
        $params = [$settings['studio_id']];

        if ($catSlug) {
            $query .= " AND c.slug = ?";
            $params[] = $catSlug;
        }

        if ($sort === 'low') {
            $query .= " ORDER BY p.price ASC";
        } elseif ($sort === 'high') {
            $query .= " ORDER BY p.price DESC";
        } else {
            $query .= " ORDER BY p.is_featured DESC, p.created_at DESC";
        }

        $products = $db->fetchAll($query, $params);

        // Process images for each product
        foreach ($products as &$prod) {
            $prod['image_list'] = json_decode($prod['images'] ?? '[]', true) ?: [];
            $prod['main_image'] = $prod['image_list'][0] ?? null;
        }
        unset($prod);

        $theme = \app\services\StorefrontThemes::get($settings['template'] ?? 'atelier');
        $tpl = $theme['id'];
        $viewPath = "storefront/templates/{$tpl}/home";
        $fullPath = dirname(__DIR__, 2) . "/views/{$viewPath}.php";
        if (!file_exists($fullPath)) {
            $viewPath = 'storefront/home';
        }

        return $this->render($viewPath, [
            'title' => ($settings['store_name'] ?? 'Bespoke Atelier') . ' - Official Online Store',
            'settings' => $settings,
            'studio' => $studio,
            'categories' => $categories,
            'products' => $products,
            'currentCategory' => $catSlug,
            'currentSort' => $sort
        ]);
    }

    /**
     * Product Detail Page
     */
    public function product(Request $request, $slug, $productSlug)
    {
        $db = app()->db;
        $slug = strtolower(trim($slug));

        $settings = $db->table('store_settings')->where('slug', $slug)->first();
        if (!$settings) {
            redirect('/store/' . $slug);
            return;
        }

        $studio = $db->table('studios')->find($settings['studio_id']);

        $product = $db->fetchAll(
            "SELECT p.*, c.name as category_name, c.slug as category_slug 
             FROM store_products p 
             LEFT JOIN store_categories c ON p.category_id = c.id 
             WHERE p.studio_id = ? AND p.slug = ? AND p.status = 'active' LIMIT 1",
            [$settings['studio_id'], $productSlug]
        );

        if (empty($product)) {
            session()->setFlash('error', 'Design not found.');
            redirect('/store/' . $slug);
            return;
        }

        $p = $product[0];
        $p['image_list'] = json_decode($p['images'] ?? '[]', true) ?: [];
        $p['main_image'] = $p['image_list'][0] ?? null;

        // Fetch related products
        $relatedProducts = $db->fetchAll(
            "SELECT p.*, c.name as category_name 
             FROM store_products p 
             LEFT JOIN store_categories c ON p.category_id = c.id 
             WHERE p.studio_id = ? AND p.id != ? AND p.status = 'active'
             ORDER BY p.is_featured DESC, p.created_at DESC LIMIT 4",
            [$settings['studio_id'], $p['id']]
        );

        foreach ($relatedProducts as &$rp) {
            $rp['image_list'] = json_decode($rp['images'] ?? '[]', true) ?: [];
            $rp['main_image'] = $rp['image_list'][0] ?? null;
        }
        unset($rp);

        $theme = \app\services\StorefrontThemes::get($settings['template'] ?? 'atelier');
        $tpl = $theme['id'];
        $viewPath = "storefront/templates/{$tpl}/product";
        $fullPath = dirname(__DIR__, 2) . "/views/{$viewPath}.php";
        if (!file_exists($fullPath)) {
            $viewPath = 'storefront/product_detail';
        }

        return $this->render($viewPath, [
            'title' => $p['name'] . ' - ' . ($settings['store_name'] ?? 'Storefront'),
            'settings' => $settings,
            'studio' => $studio,
            'product' => $p,
            'relatedProducts' => $relatedProducts
        ]);
    }

    /**
     * Checkout Page
     */
    public function checkout(Request $request, $slug)
    {
        $db = app()->db;
        $slug = strtolower(trim($slug));

        $settings = $db->table('store_settings')->where('slug', $slug)->first();
        if (!$settings) {
            redirect('/');
            return;
        }

        $studio = $db->table('studios')->find($settings['studio_id']);

        $theme = \app\services\StorefrontThemes::get($settings['template'] ?? 'atelier');
        $tpl = $theme['id'];
        $viewPath = "storefront/templates/{$tpl}/checkout";
        if (!file_exists(dirname(__DIR__, 2) . "/views/{$viewPath}.php")) {
            $viewPath = 'storefront/checkout';
        }

        return $this->render($viewPath, [
            'title' => 'Checkout - ' . ($settings['store_name'] ?? 'Storefront'),
            'settings' => $settings,
            'studio' => $studio
        ]);
    }

    /**
     * Store Catalog Showcase Page (/store/{slug}/shop)
     */
    public function shop(Request $request, $slug)
    {
        $db = app()->db;
        $slug = strtolower(trim($slug));

        $settings = $db->table('store_settings')->where('slug', $slug)->first();
        if (!$settings) {
            http_response_code(404);
            return $this->render('home/404', ['title' => 'Store Not Found - AtelierDesk']);
        }
        $studio = $db->table('studios')->find($settings['studio_id']);

        $categories = $db->fetchAll(
            "SELECT c.*, COUNT(p.id) as product_count 
             FROM store_categories c 
             LEFT JOIN store_products p ON p.category_id = c.id AND p.status = 'active'
             WHERE c.studio_id = ? AND c.is_active = 1 
             GROUP BY c.id 
             ORDER BY c.sort_order ASC, c.name ASC",
            [$settings['studio_id']]
        );

        $catSlug = $_GET['category'] ?? null;
        $sort = $_GET['sort'] ?? 'new';

        $query = "SELECT p.*, c.name as category_name, c.slug as category_slug 
                  FROM store_products p 
                  LEFT JOIN store_categories c ON p.category_id = c.id 
                  WHERE p.studio_id = ? AND p.status = 'active'";
        $params = [$settings['studio_id']];

        if ($catSlug) {
            $query .= " AND c.slug = ?";
            $params[] = $catSlug;
        }

        if ($sort === 'low') {
            $query .= " ORDER BY p.price ASC";
        } elseif ($sort === 'high') {
            $query .= " ORDER BY p.price DESC";
        } else {
            $query .= " ORDER BY p.is_featured DESC, p.created_at DESC";
        }

        $products = $db->fetchAll($query, $params);
        foreach ($products as &$prod) {
            $prod['image_list'] = json_decode($prod['images'] ?? '[]', true) ?: [];
            $prod['main_image'] = $prod['image_list'][0] ?? null;
        }
        unset($prod);

        $theme = \app\services\StorefrontThemes::get($settings['template'] ?? 'atelier');
        $tpl = $theme['id'];
        $viewPath = "storefront/templates/{$tpl}/shop";
        if (!file_exists(dirname(__DIR__, 2) . "/views/{$viewPath}.php")) {
            $viewPath = "storefront/templates/{$tpl}/home";
        }

        return $this->render($viewPath, [
            'title' => 'Shop Collection - ' . ($settings['store_name'] ?? 'Bespoke Atelier'),
            'settings' => $settings,
            'studio' => $studio,
            'categories' => $categories,
            'products' => $products,
            'currentCategory' => $catSlug,
            'currentSort' => $sort
        ]);
    }

    /**
     * Our Story / About Page (/store/{slug}/about)
     */
    public function about(Request $request, $slug)
    {
        $db = app()->db;
        $slug = strtolower(trim($slug));
        $settings = $db->table('store_settings')->where('slug', $slug)->first();
        if (!$settings) {
            http_response_code(404);
            return $this->render('home/404', ['title' => 'Store Not Found - AtelierDesk']);
        }
        $studio = $db->table('studios')->find($settings['studio_id']);
        $categories = $db->fetchAll("SELECT * FROM store_categories WHERE studio_id = ? AND is_active = 1 ORDER BY sort_order ASC", [$settings['studio_id']]);

        $theme = \app\services\StorefrontThemes::get($settings['template'] ?? 'atelier');
        $tpl = $theme['id'];
        $viewPath = "storefront/templates/{$tpl}/about";

        return $this->render($viewPath, [
            'title' => 'Our Story - ' . ($settings['store_name'] ?? 'Bespoke Atelier'),
            'settings' => $settings,
            'studio' => $studio,
            'categories' => $categories
        ]);
    }

    /**
     * Contact & Fittings Page (/store/{slug}/contact)
     */
    public function contact(Request $request, $slug)
    {
        $db = app()->db;
        $slug = strtolower(trim($slug));
        $settings = $db->table('store_settings')->where('slug', $slug)->first();
        if (!$settings) {
            http_response_code(404);
            return $this->render('home/404', ['title' => 'Store Not Found - AtelierDesk']);
        }
        $studio = $db->table('studios')->find($settings['studio_id']);
        $categories = $db->fetchAll("SELECT * FROM store_categories WHERE studio_id = ? AND is_active = 1 ORDER BY sort_order ASC", [$settings['studio_id']]);

        $theme = \app\services\StorefrontThemes::get($settings['template'] ?? 'atelier');
        $tpl = $theme['id'];
        $viewPath = "storefront/templates/{$tpl}/contact";

        return $this->render($viewPath, [
            'title' => 'Contact & Fittings - ' . ($settings['store_name'] ?? 'Bespoke Atelier'),
            'settings' => $settings,
            'studio' => $studio,
            'categories' => $categories
        ]);
    }

    /**
     * Dedicated Full Shopping Bag Page (/store/{slug}/cart)
     */
    public function cart(Request $request, $slug)
    {
        $db = app()->db;
        $slug = strtolower(trim($slug));
        $settings = $db->table('store_settings')->where('slug', $slug)->first();
        if (!$settings) {
            redirect('/store/' . $slug);
            return;
        }
        $studio = $db->table('studios')->find($settings['studio_id']);
        $categories = $db->fetchAll("SELECT * FROM store_categories WHERE studio_id = ? AND is_active = 1 ORDER BY sort_order ASC", [$settings['studio_id']]);

        $theme = \app\services\StorefrontThemes::get($settings['template'] ?? 'atelier');
        $tpl = $theme['id'];
        $viewPath = "storefront/templates/{$tpl}/cart";

        return $this->render($viewPath, [
            'title' => 'Your Bag - ' . ($settings['store_name'] ?? 'Storefront'),
            'settings' => $settings,
            'studio' => $studio,
            'categories' => $categories
        ]);
    }

    /**
     * Helper to get currently logged-in customer for this storefront
     */
    protected function getAuthenticatedCustomer(int $studioId): ?array
    {
        $db = app()->db;
        $customerId = session()->get("store_customer_{$studioId}");
        if ($customerId) {
            $cust = $db->table('customers')->where('id', $customerId)->where('studio_id', $studioId)->first();
            if ($cust) {
                return $cust;
            }
        }

        // Check persistent cookie if present
        $cookieToken = $_COOKIE["sf_c_auth_{$studioId}"] ?? null;
        if ($cookieToken) {
            $cust = $db->table('customers')->where('auth_token', $cookieToken)->where('studio_id', $studioId)->first();
            if ($cust) {
                session()->set("store_customer_{$studioId}", $cust['id']);
                return $cust;
            }
        }

        return null;
    }

    /**
     * Customer Account Sign In / Sign Up (/store/{slug}/login)
     */
    public function login(Request $request, $slug)
    {
        $db = app()->db;
        $slug = strtolower(trim($slug));
        $settings = $db->table('store_settings')->where('slug', $slug)->first();
        if (!$settings) {
            redirect('/store/' . $slug);
            return;
        }
        $studio = $db->table('studios')->find($settings['studio_id']);

        $currentCustomer = $this->getAuthenticatedCustomer($settings['studio_id']);
        if ($currentCustomer) {
            redirect('/store/' . $slug . '/account');
            return;
        }

        $theme = \app\services\StorefrontThemes::get($settings['template'] ?? 'atelier');
        $tpl = $theme['id'];
        $viewPath = "storefront/templates/{$tpl}/login";

        return $this->render($viewPath, [
            'title' => 'Account Sign In - ' . ($settings['store_name'] ?? 'Storefront'),
            'settings' => $settings,
            'studio' => $studio,
            'customer' => null,
            'error' => session()->getFlash('error'),
            'success' => session()->getFlash('success')
        ]);
    }

    /**
     * Process Storefront Customer Login
     */
    public function processLogin(Request $request, $slug)
    {
        $db = app()->db;
        $slug = strtolower(trim($slug));
        $settings = $db->table('store_settings')->where('slug', $slug)->first();
        if (!$settings) {
            redirect('/');
            return;
        }

        $identifier = trim($_POST['identifier'] ?? $_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $remember = !empty($_POST['remember']);

        if (empty($identifier) || empty($password)) {
            session()->setFlash('error', 'Please enter your email/phone and password.');
            redirect('/store/' . $slug . '/login');
            return;
        }

        $customer = $db->query(
            "SELECT * FROM customers WHERE studio_id = ? AND (email = ? OR phone = ?) LIMIT 1",
            [$settings['studio_id'], $identifier, $identifier]
        )->fetch(\PDO::FETCH_ASSOC);

        if (!$customer) {
            session()->setFlash('error', 'No account found with this email or phone.');
            redirect('/store/' . $slug . '/login');
            return;
        }

        $valid = false;
        if (!empty($customer['password_hash'])) {
            $valid = password_verify($password, $customer['password_hash']);
        }

        if (!$valid) {
            session()->setFlash('error', 'Invalid password. Please try again.');
            redirect('/store/' . $slug . '/login');
            return;
        }

        // Establish session
        session()->set("store_customer_{$settings['studio_id']}", $customer['id']);

        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $db->query("UPDATE customers SET auth_token = ? WHERE id = ?", [$token, $customer['id']]);
            setcookie("sf_c_auth_{$settings['studio_id']}", $token, time() + (86400 * 30), '/');
        }

        session()->setFlash('success', 'Welcome back, ' . htmlspecialchars($customer['name']) . '!');
        redirect('/store/' . $slug . '/account');
    }

    /**
     * Process Storefront Customer Registration
     */
    public function processRegister(Request $request, $slug)
    {
        $db = app()->db;
        $slug = strtolower(trim($slug));
        $settings = $db->table('store_settings')->where('slug', $slug)->first();
        if (!$settings) {
            redirect('/');
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $phone = trim($_POST['phone'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($name) || empty($password) || (empty($email) && empty($phone))) {
            session()->setFlash('error', 'Name, password, and email/phone are required to register.');
            redirect('/store/' . $slug . '/login');
            return;
        }

        if (strlen($password) < 6) {
            session()->setFlash('error', 'Password must be at least 6 characters.');
            redirect('/store/' . $slug . '/login');
            return;
        }

        // Check if customer already exists for this studio
        $existing = null;
        if (!empty($email)) {
            $existing = $db->query(
                "SELECT * FROM customers WHERE studio_id = ? AND email = ? LIMIT 1",
                [$settings['studio_id'], $email]
            )->fetch(\PDO::FETCH_ASSOC);
        }
        if (!$existing && !empty($phone)) {
            $existing = $db->query(
                "SELECT * FROM customers WHERE studio_id = ? AND phone = ? LIMIT 1",
                [$settings['studio_id'], $phone]
            )->fetch(\PDO::FETCH_ASSOC);
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $token = bin2hex(random_bytes(32));

        if ($existing) {
            // Existing customer from prior offline/storefront order -> upgrade with password
            $db->query(
                "UPDATE customers SET name = ?, password_hash = ?, auth_token = ? WHERE id = ?",
                [$name, $hash, $token, $existing['id']]
            );
            $customerId = $existing['id'];
        } else {
            // New customer registration
            $custUuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
                mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff),
                mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000,
                mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
            );

            $db->table('customers')->insert([
                'uuid' => $custUuid,
                'studio_id' => $settings['studio_id'],
                'name' => $name,
                'email' => !empty($email) ? $email : null,
                'phone' => !empty($phone) ? $phone : null,
                'password_hash' => $hash,
                'auth_token' => $token,
                'measurements' => json_encode([
                    'bust' => '',
                    'waist' => '',
                    'hips' => '',
                    'shoulder' => '',
                    'length' => '',
                    'sleeve' => ''
                ])
            ]);
            $customerId = $db->lastInsertId();
        }

        session()->set("store_customer_{$settings['studio_id']}", $customerId);
        setcookie("sf_c_auth_{$settings['studio_id']}", $token, time() + (86400 * 30), '/');

        session()->setFlash('success', 'Your account has been created successfully!');
        redirect('/store/' . $slug . '/account');
    }

    /**
     * Storefront Customer Logout
     */
    public function logout(Request $request, $slug)
    {
        $db = app()->db;
        $slug = strtolower(trim($slug));
        $settings = $db->table('store_settings')->where('slug', $slug)->first();
        if ($settings) {
            session()->remove("store_customer_{$settings['studio_id']}");
            setcookie("sf_c_auth_{$settings['studio_id']}", '', time() - 3600, '/');
        }
        redirect('/store/' . $slug . '/login');
    }

    /**
     * Customer Account Dashboard (/store/{slug}/account)
     */
    public function account(Request $request, $slug)
    {
        $db = app()->db;
        $slug = strtolower(trim($slug));
        $settings = $db->table('store_settings')->where('slug', $slug)->first();
        if (!$settings) {
            redirect('/store/' . $slug);
            return;
        }
        $studio = $db->table('studios')->find($settings['studio_id']);

        $customer = $this->getAuthenticatedCustomer($settings['studio_id']);
        if (!$customer) {
            redirect('/store/' . $slug . '/login');
            return;
        }

        // Real customer orders
        $orders = $db->fetchAll(
            "SELECT * FROM store_orders WHERE studio_id = ? AND (customer_email = ? OR customer_phone = ? OR synced_customer_id = ?) ORDER BY created_at DESC",
            [$settings['studio_id'], $customer['email'] ?? '', $customer['phone'] ?? '', $customer['id']]
        );

        // Calculate stats
        $totalOrders = count($orders);
        $activeOrders = 0;
        $totalSpent = 0;
        foreach ($orders as $ord) {
            if (in_array(strtolower($ord['order_status'] ?? ''), ['pending', 'processing', 'in_production', 'cutting', 'sewing', 'ready'])) {
                $activeOrders++;
            }
            $totalSpent += (float)($ord['total_amount'] ?? 0);
        }

        $latestOrder = !empty($orders) ? $orders[0] : null;

        // Parse measurements
        $measurements = [];
        if (!empty($customer['measurements'])) {
            $decoded = json_decode($customer['measurements'], true);
            if (is_array($decoded)) {
                $measurements = $decoded;
            }
        }

        $theme = \app\services\StorefrontThemes::get($settings['template'] ?? 'atelier');
        $tpl = $theme['id'];
        $viewPath = "storefront/templates/{$tpl}/account";

        return $this->render($viewPath, [
            'title' => 'My Account - ' . ($settings['store_name'] ?? 'Storefront'),
            'settings' => $settings,
            'studio' => $studio,
            'customer' => $customer,
            'orders' => $orders,
            'totalOrders' => $totalOrders,
            'activeOrders' => $activeOrders,
            'totalSpent' => $totalSpent,
            'latestOrder' => $latestOrder,
            'measurements' => $measurements
        ]);
    }

    /**
     * Customer Orders History (/store/{slug}/orders)
     */
    public function orders(Request $request, $slug)
    {
        $db = app()->db;
        $slug = strtolower(trim($slug));
        $settings = $db->table('store_settings')->where('slug', $slug)->first();
        if (!$settings) {
            redirect('/store/' . $slug);
            return;
        }
        $studio = $db->table('studios')->find($settings['studio_id']);

        $customer = $this->getAuthenticatedCustomer($settings['studio_id']);
        if (!$customer) {
            redirect('/store/' . $slug . '/login');
            return;
        }

        $orders = $db->fetchAll(
            "SELECT * FROM store_orders WHERE studio_id = ? AND (customer_email = ? OR customer_phone = ? OR synced_customer_id = ?) ORDER BY created_at DESC",
            [$settings['studio_id'], $customer['email'] ?? '', $customer['phone'] ?? '', $customer['id']]
        );

        $theme = \app\services\StorefrontThemes::get($settings['template'] ?? 'atelier');
        $tpl = $theme['id'];
        $viewPath = "storefront/templates/{$tpl}/orders";

        return $this->render($viewPath, [
            'title' => 'My Orders - ' . ($settings['store_name'] ?? 'Storefront'),
            'settings' => $settings,
            'studio' => $studio,
            'customer' => $customer,
            'orders' => $orders
        ]);
    }

    /**
     * Order Tracking & Details (/store/{slug}/orders/{orderNo})
     */
    public function orderDetails(Request $request, $slug, $orderNo)
    {
        $db = app()->db;
        $slug = strtolower(trim($slug));
        $settings = $db->table('store_settings')->where('slug', $slug)->first();
        if (!$settings) {
            redirect('/store/' . $slug);
            return;
        }
        $studio = $db->table('studios')->find($settings['studio_id']);

        $orderNo = trim($orderNo);
        // Find order by order_number or uuid
        $order = $db->query(
            "SELECT * FROM store_orders WHERE studio_id = ? AND (order_number = ? OR uuid = ?) LIMIT 1",
            [$settings['studio_id'], $orderNo, $orderNo]
        )->fetch(\PDO::FETCH_ASSOC);

        if (!$order) {
            session()->setFlash('error', "Order #{$orderNo} could not be found.");
            redirect('/store/' . $slug . '/orders');
            return;
        }

        $items = $db->fetchAll("SELECT * FROM store_order_items WHERE order_id = ?", [$order['id']]);

        $theme = \app\services\StorefrontThemes::get($settings['template'] ?? 'atelier');
        $tpl = $theme['id'];
        $viewPath = "storefront/templates/{$tpl}/order";

        return $this->render($viewPath, [
            'title' => 'Order ' . ($order['order_number'] ?? $orderNo) . ' - ' . ($settings['store_name'] ?? 'Storefront'),
            'settings' => $settings,
            'studio' => $studio,
            'order' => $order,
            'orderItems' => $items,
            'orderNo' => $order['order_number'] ?? $orderNo
        ]);
    }

    /**
     * Customer Account Settings & Measurements (/store/{slug}/settings)
     */
    public function customerSettings(Request $request, $slug)
    {
        $db = app()->db;
        $slug = strtolower(trim($slug));
        $settings = $db->table('store_settings')->where('slug', $slug)->first();
        if (!$settings) {
            redirect('/store/' . $slug);
            return;
        }
        $studio = $db->table('studios')->find($settings['studio_id']);

        $customer = $this->getAuthenticatedCustomer($settings['studio_id']);
        if (!$customer) {
            redirect('/store/' . $slug . '/login');
            return;
        }

        $measurements = [];
        if (!empty($customer['measurements'])) {
            $decoded = json_decode($customer['measurements'], true);
            if (is_array($decoded)) {
                $measurements = $decoded;
            }
        }

        $theme = \app\services\StorefrontThemes::get($settings['template'] ?? 'atelier');
        $tpl = $theme['id'];
        $viewPath = "storefront/templates/{$tpl}/settings";

        return $this->render($viewPath, [
            'title' => 'Account Settings - ' . ($settings['store_name'] ?? 'Storefront'),
            'settings' => $settings,
            'studio' => $studio,
            'customer' => $customer,
            'measurements' => $measurements,
            'success' => session()->getFlash('success'),
            'error' => session()->getFlash('error')
        ]);
    }

    /**
     * Process Customer Settings & Measurements Update
     */
    public function updateCustomerSettings(Request $request, $slug)
    {
        $db = app()->db;
        $slug = strtolower(trim($slug));
        $settings = $db->table('store_settings')->where('slug', $slug)->first();
        if (!$settings) {
            redirect('/');
            return;
        }

        $customer = $this->getAuthenticatedCustomer($settings['studio_id']);
        if (!$customer) {
            redirect('/store/' . $slug . '/login');
            return;
        }

        $name = trim($_POST['name'] ?? $customer['name']);
        $phone = trim($_POST['phone'] ?? $customer['phone']);
        $email = trim($_POST['email'] ?? $customer['email']);
        $birthday = trim($_POST['birthday'] ?? $customer['birthday'] ?? '');
        $address = trim($_POST['address'] ?? $customer['address'] ?? '');
        $city = trim($_POST['city'] ?? $customer['city'] ?? '');
        $country = trim($_POST['country'] ?? $customer['country'] ?? 'Nigeria');

        // Measurement inputs in inches
        $measurements = [
            'bust' => trim($_POST['bust'] ?? ''),
            'waist' => trim($_POST['waist'] ?? ''),
            'hips' => trim($_POST['hips'] ?? $_POST['hip'] ?? ''),
            'shoulder' => trim($_POST['shoulder'] ?? ''),
            'length' => trim($_POST['length'] ?? ''),
            'sleeve' => trim($_POST['sleeve'] ?? '')
        ];

        $db->query(
            "UPDATE customers SET name = ?, phone = ?, email = ?, birthday = ?, address = ?, city = ?, country = ?, measurements = ? WHERE id = ?",
            [
                $name,
                $phone,
                $email,
                $birthday,
                $address,
                $city,
                $country,
                json_encode($measurements),
                $customer['id']
            ]
        );

        // Also save to customer_measurements table if not exists or update
        try {
            $mRecord = $db->table('customer_measurements')->where('customer_id', $customer['id'])->first();
            if ($mRecord) {
                $db->query("UPDATE customer_measurements SET measurements_data = ? WHERE id = ?", [json_encode($measurements), $mRecord['id']]);
            } else {
                $mUuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
                    mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff),
                    mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000,
                    mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
                );
                $db->table('customer_measurements')->insert([
                    'uuid' => $mUuid,
                    'customer_id' => $customer['id'],
                    'profile_name' => 'Default Store Profile',
                    'template' => 'storefront',
                    'measurements_data' => json_encode($measurements)
                ]);
            }
        } catch (\Exception $e) {}

        session()->setFlash('success', 'Your details and measurements have been updated.');
        redirect('/store/' . $slug . '/settings');
    }

    /**
     * Process Order Placement
     */
    public function processCheckout(Request $request, $slug)
    {
        $db = app()->db;
        $slug = strtolower(trim($slug));

        $settings = $db->table('store_settings')->where('slug', $slug)->first();
        if (!$settings) {
            redirect('/');
            return;
        }

        $cartJson = $_POST['cart_data'] ?? '[]';
        $cart = json_decode($cartJson, true);
        if (empty($cart) || !is_array($cart)) {
            session()->setFlash('error', 'Your shopping bag is empty.');
            redirect('/store/' . $slug . '/checkout');
            return;
        }

        $customerName = trim($_POST['customer_name'] ?? '');
        $customerEmail = trim($_POST['customer_email'] ?? '');
        $customerPhone = trim($_POST['customer_phone'] ?? '');
        $shippingAddress = trim($_POST['shipping_address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $state = trim($_POST['state'] ?? '');
        $country = trim($_POST['country'] ?? 'Nigeria');
        $notes = trim($_POST['notes'] ?? '');
        $paymentMethod = $_POST['payment_method'] ?? 'bank_transfer';

        if (empty($customerName) || empty($customerEmail) || empty($customerPhone) || empty($shippingAddress)) {
            session()->setFlash('error', 'Please fill in all required delivery and contact fields.');
            redirect('/store/' . $slug . '/checkout');
            return;
        }

        // Calculate Subtotal & Line items
        $subtotal = 0;
        $bespokeMeasurements = [];
        foreach ($cart as $item) {
            $qty = max(1, (int)($item['quantity'] ?? 1));
            $price = (float)($item['price'] ?? 0);
            $subtotal += ($price * $qty);

            if (!empty($item['is_bespoke']) && !empty($item['measurements'])) {
                $bespokeMeasurements[$item['name']] = $item['measurements'];
            }
        }

        $shippingFee = 0.00; // Calculated on delivery or free
        $totalAmount = $subtotal + $shippingFee;

        // Generate Order Number: SF-123456
        $orderNumber = 'SF-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));

        $orderUuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );

        $paymentStatus = 'pending';
        $paystackRef = null;

        if ($paymentMethod === 'paystack') {
            $paystackRef = 'PSTK_' . uniqid();
        }

        // Find or create customer record
        $existingCustomer = null;
        if (!empty($customerEmail)) {
            $existingCustomer = $db->query(
                "SELECT * FROM customers WHERE studio_id = ? AND email = ? LIMIT 1",
                [$settings['studio_id'], $customerEmail]
            )->fetch(\PDO::FETCH_ASSOC);
        }
        if (!$existingCustomer && !empty($customerPhone)) {
            $existingCustomer = $db->query(
                "SELECT * FROM customers WHERE studio_id = ? AND phone = ? LIMIT 1",
                [$settings['studio_id'], $customerPhone]
            )->fetch(\PDO::FETCH_ASSOC);
        }

        $customerId = null;
        if ($existingCustomer) {
            $customerId = $existingCustomer['id'];
            $db->query(
                "UPDATE customers SET name = ?, address = ?, city = ?, country = ? WHERE id = ?",
                [$customerName, $shippingAddress, $city, $country, $customerId]
            );
        } else {
            $custUuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
                mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff),
                mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000,
                mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
            );
            $db->table('customers')->insert([
                'uuid' => $custUuid,
                'studio_id' => $settings['studio_id'],
                'name' => $customerName,
                'email' => $customerEmail,
                'phone' => $customerPhone,
                'address' => $shippingAddress,
                'city' => $city,
                'country' => $country
            ]);
            $customerId = $db->lastInsertId();
        }

        // Auto-login customer session so they can immediately see their order in their account
        session()->set("store_customer_{$settings['studio_id']}", $customerId);

        // 1. Insert store_orders
        $db->table('store_orders')->insert([
            'uuid' => $orderUuid,
            'studio_id' => $settings['studio_id'],
            'order_number' => $orderNumber,
            'customer_name' => $customerName,
            'customer_email' => $customerEmail,
            'customer_phone' => $customerPhone,
            'shipping_address' => $shippingAddress,
            'city' => $city,
            'state' => $state,
            'country' => $country,
            'notes' => $notes,
            'custom_measurements' => !empty($bespokeMeasurements) ? json_encode($bespokeMeasurements) : null,
            'subtotal' => $subtotal,
            'shipping_fee' => $shippingFee,
            'total_amount' => $totalAmount,
            'payment_method' => $paymentMethod,
            'payment_status' => $paymentStatus,
            'paystack_reference' => $paystackRef,
            'order_status' => 'pending',
            'synced_customer_id' => $customerId
        ]);

        $orderId = $db->lastInsertId();

        // 2. Insert line items
        foreach ($cart as $item) {
            $qty = max(1, (int)($item['quantity'] ?? 1));
            $price = (float)($item['price'] ?? 0);
            $db->table('store_order_items')->insert([
                'order_id' => $orderId,
                'product_id' => !empty($item['id']) ? (int)$item['id'] : null,
                'product_name' => $item['name'] ?? 'Garment',
                'price' => $price,
                'quantity' => $qty,
                'selected_size' => $item['size'] ?? 'Standard',
                'selected_color' => $item['color'] ?? '',
                'image_url' => $item['image'] ?? null,
                'total' => $price * $qty
            ]);
        }

        // 3. Log notification for the studio in AtelierDesk
        try {
            $notifUuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
                mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff),
                mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000,
                mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
            );
            $db->table('notifications')->insert([
                'uuid' => $notifUuid,
                'studio_id' => $settings['studio_id'],
                'type' => 'order',
                'title' => 'New Storefront Order #' . $orderNumber,
                'message' => $customerName . ' placed an order for ₦' . number_format($totalAmount, 2),
                'is_read' => 0
            ]);
        } catch (\Exception $e) {}

        redirect('/store/' . $slug . '/order/' . $orderUuid);
    }

    /**
     * Order Success Confirmation Page
     */
    public function orderSuccess(Request $request, $slug, $uuid)
    {
        $db = app()->db;
        $slug = strtolower(trim($slug));

        $settings = $db->table('store_settings')->where('slug', $slug)->first();
        if (!$settings) {
            redirect('/');
            return;
        }

        $studio = $db->table('studios')->find($settings['studio_id']);

        $order = $db->table('store_orders')->where('uuid', $uuid)->where('studio_id', $settings['studio_id'])->first();
        if (!$order) {
            redirect('/store/' . $slug);
            return;
        }

        $orderItems = $db->fetchAll("SELECT * FROM store_order_items WHERE order_id = ?", [$order['id']]);

        return $this->render('storefront/order_success', [
            'title' => 'Order Confirmed #' . $order['order_number'] . ' - ' . ($settings['store_name'] ?? 'Storefront'),
            'settings' => $settings,
            'studio' => $studio,
            'order' => $order,
            'orderItems' => $orderItems
        ]);
    }
}

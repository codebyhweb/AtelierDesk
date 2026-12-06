<?php
namespace app\controllers\app;

use core\Request;
use core\Application;

class StorefrontController extends AppBaseController
{
    /**
     * Get or initialize store settings for the current studio.
     */
    protected function getStoreSettings(int $studioId, array $studio): array
    {
        $db = app()->db;
        $settings = $db->table('store_settings')->where('studio_id', $studioId)->first();

        if (!$settings) {
            $baseSlug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $studio['name'] ?? 'studio')));
            $baseSlug = trim($baseSlug, '-');
            if (empty($baseSlug)) {
                $baseSlug = 'atelier-' . $studioId;
            }

            // Ensure unique slug
            $slug = $baseSlug;
            $counter = 1;
            while ($db->table('store_settings')->where('slug', $slug)->first()) {
                $slug = $baseSlug . '-' . $counter++;
            }

            $defaultPayments = json_encode([
                'paystack' => [
                    'enabled' => true,
                    'public_key' => '',
                    'secret_key' => ''
                ],
                'bank_transfer' => [
                    'enabled' => true,
                    'bank_name' => 'First Bank of Nigeria',
                    'account_number' => '0123456789',
                    'account_name' => $studio['name'] ?? 'Fashion Studio',
                    'instructions' => 'Transfer exact order amount and upload/send receipt via WhatsApp.'
                ],
                'whatsapp' => [
                    'enabled' => true,
                    'number' => $studio['phone'] ?? ''
                ],
                'pickup' => [
                    'enabled' => true,
                    'instructions' => 'Pay cash or transfer upon picking up your garment at the atelier.'
                ]
            ]);

            $uuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
                mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff),
                mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000,
                mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
            );

            $db->table('store_settings')->insert([
                'uuid' => $uuid,
                'studio_id' => $studioId,
                'store_name' => $studio['name'] ?? 'Bespoke Atelier',
                'slug' => $slug,
                'headline' => 'Artisanal Fashion & Bespoke Tailoring',
                'bio' => 'Carefully curated collections and custom made-to-measure tailoring. Discover timeless elegance tailored to your silhouette.',
                'template' => 'atelier',
                'primary_color' => '#1C1A22',
                'accent_color' => '#1C1A22',
                'announcement_bar' => 'Free Lagos delivery on orders over ₦100,000 · Made-to-measure available',
                'contact_email' => $studio['email'] ?? '',
                'contact_phone' => $studio['phone'] ?? '',
                'whatsapp_number' => $studio['phone'] ?? '',
                'instagram_handle' => '',
                'address' => $studio['address'] ?? '',
                'currency' => 'NGN',
                'payment_methods' => $defaultPayments,
                'is_active' => 1
            ]);

            // Add default categories if none exist
            $defaultCategories = [
                ['name' => 'Ready To Wear', 'slug' => 'ready-to-wear', 'desc' => 'Instant elegance available in standard sizes.'],
                ['name' => 'Bespoke / Made-to-Measure', 'slug' => 'bespoke', 'desc' => 'Crafted exclusively to your personal measurements.'],
                ['name' => 'Bridal & Ceremonial', 'slug' => 'bridal', 'desc' => 'Luxury couture for milestone celebrations.'],
                ['name' => 'Fabrics & Silks', 'slug' => 'fabrics', 'desc' => 'Premium sourced African prints and imported textiles.']
            ];

            foreach ($defaultCategories as $i => $cat) {
                $catUuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
                    mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff),
                    mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000,
                    mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
                );
                $db->table('store_categories')->insert([
                    'uuid' => $catUuid,
                    'studio_id' => $studioId,
                    'name' => $cat['name'],
                    'slug' => $cat['slug'],
                    'description' => $cat['desc'],
                    'sort_order' => $i + 1,
                    'is_active' => 1
                ]);
            }

            $settings = $db->table('store_settings')->where('studio_id', $studioId)->first();
        }

        return $settings;
    }

    /**
     * Storefront Overview / Dashboard
     */
    public function index()
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;
        $settings = $this->getStoreSettings($studio['id'], $studio);

        $productCount = ($db->fetchOne("SELECT COUNT(*) as c FROM store_products WHERE studio_id = ?", [$studio['id']])['c'] ?? 0);
        $orderCount = ($db->fetchOne("SELECT COUNT(*) as c FROM store_orders WHERE studio_id = ?", [$studio['id']])['c'] ?? 0);
        $pendingOrderCount = ($db->fetchOne("SELECT COUNT(*) as c FROM store_orders WHERE studio_id = ? AND order_status = 'pending'", [$studio['id']])['c'] ?? 0);
        $totalRevenue = ($db->fetchOne("SELECT SUM(total_amount) as s FROM store_orders WHERE studio_id = ? AND payment_status = 'paid'", [$studio['id']])['s'] ?? 0);

        $recentOrders = $db->fetchAll(
            "SELECT * FROM store_orders WHERE studio_id = ? ORDER BY created_at DESC LIMIT 5",
            [$studio['id']]
        );

        $topProducts = $db->fetchAll(
            "SELECT p.*, c.name as category_name FROM store_products p 
             LEFT JOIN store_categories c ON p.category_id = c.id 
             WHERE p.studio_id = ? ORDER BY p.is_featured DESC, p.created_at DESC LIMIT 6",
            [$studio['id']]
        );

        return $this->render('app/storefront/index', [
            'title' => 'Storefront - AtelierDesk',
            'studio' => $studio,
            'settings' => $settings,
            'productCount' => (int)$productCount,
            'orderCount' => (int)$orderCount,
            'pendingOrderCount' => (int)$pendingOrderCount,
            'totalRevenue' => (float)$totalRevenue,
            'recentOrders' => $recentOrders,
            'topProducts' => $topProducts
        ]);
    }

    /**
     * Store Products / Catalog Management
     */
    public function products()
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;
        $settings = $this->getStoreSettings($studio['id'], $studio);

        $categories = $db->fetchAll("SELECT * FROM store_categories WHERE studio_id = ? ORDER BY sort_order ASC, name ASC", [$studio['id']]);

        $filterCat = $_GET['category'] ?? null;
        $search = trim($_GET['q'] ?? '');

        $query = "SELECT p.*, c.name as category_name FROM store_products p 
                  LEFT JOIN store_categories c ON p.category_id = c.id 
                  WHERE p.studio_id = ?";
        $params = [$studio['id']];

        if ($filterCat) {
            $query .= " AND c.slug = ?";
            $params[] = $filterCat;
        }

        if ($search !== '') {
            $query .= " AND (p.name LIKE ? OR p.description LIKE ?)";
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }

        $query .= " ORDER BY p.is_featured DESC, p.created_at DESC";
        $products = $db->fetchAll($query, $params);

        return $this->render('app/storefront/products', [
            'title' => 'Products & Catalog - Storefront - AtelierDesk',
            'studio' => $studio,
            'settings' => $settings,
            'products' => $products,
            'categories' => $categories,
            'currentFilter' => $filterCat,
            'search' => $search
        ]);
    }

    /**
     * Create Product
     */
    public function createProduct(Request $request)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $name = trim($_POST['name'] ?? '');
        if (empty($name)) {
            session()->setFlash('error', 'Product name is required.');
            redirect('/app/storefront/products');
            return;
        }

        $price = (float)($_POST['price'] ?? 0);
        $comparePrice = !empty($_POST['compare_at_price']) ? (float)$_POST['compare_at_price'] : null;
        $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
        $description = trim($_POST['description'] ?? '');
        $isBespoke = !empty($_POST['is_bespoke']) ? 1 : 0;
        $type = $isBespoke ? 'bespoke' : 'ready_to_wear';
        $stockQuantity = isset($_POST['stock_quantity']) && $_POST['stock_quantity'] !== '' ? (int)$_POST['stock_quantity'] : -1;
        $isFeatured = !empty($_POST['is_featured']) ? 1 : 0;

        // Process Sizes
        $sizesInput = $_POST['sizes'] ?? [];
        if (is_string($sizesInput)) {
            $sizes = array_filter(array_map('trim', explode(',', $sizesInput)));
        } else {
            $sizes = is_array($sizesInput) ? $sizesInput : [];
        }

        // Process Colors
        $colorsInput = trim($_POST['colors'] ?? '');
        $colors = !empty($colorsInput) ? array_filter(array_map('trim', explode(',', $colorsInput))) : [];

        // Process Images
        $images = [];
        if (!empty($_POST['image_urls'])) {
            $urls = array_filter(array_map('trim', explode("\n", $_POST['image_urls'])));
            foreach ($urls as $u) {
                if (filter_var($u, FILTER_VALIDATE_URL) || str_starts_with($u, '/')) {
                    $images[] = $u;
                }
            }
        }

        // Handle uploaded file if present
        if (!empty($_FILES['image']['tmp_name'])) {
            $uploaded = $this->handleImageUpload($_FILES['image']);
            if ($uploaded) {
                array_unshift($images, $uploaded);
            }
        }

        // Generate slug
        $baseSlug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        $slug = $baseSlug;
        $counter = 1;
        while ($db->fetchOne("SELECT id FROM store_products WHERE studio_id = ? AND slug = ?", [$studio['id'], $slug])) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $uuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );

        $db->table('store_products')->insert([
            'uuid' => $uuid,
            'studio_id' => $studio['id'],
            'category_id' => $categoryId,
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
            'price' => $price,
            'compare_at_price' => $comparePrice,
            'is_bespoke' => $isBespoke,
            'type' => $type,
            'images' => json_encode($images),
            'sizes' => json_encode($sizes),
            'colors' => json_encode($colors),
            'stock_quantity' => $stockQuantity,
            'is_featured' => $isFeatured,
            'status' => 'active'
        ]);

        session()->setFlash('success', 'Product added to storefront successfully!');
        redirect('/app/storefront/products');
    }

    /**
     * Update Product
     */
    public function updateProduct(Request $request, $uuid)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $product = $db->table('store_products')->where('uuid', $uuid)->where('studio_id', $studio['id'])->first();
        if (!$product) {
            session()->setFlash('error', 'Product not found.');
            redirect('/app/storefront/products');
            return;
        }

        $name = trim($_POST['name'] ?? $product['name']);
        $price = isset($_POST['price']) ? (float)$_POST['price'] : $product['price'];
        $comparePrice = !empty($_POST['compare_at_price']) ? (float)$_POST['compare_at_price'] : null;
        $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
        $description = trim($_POST['description'] ?? $product['description']);
        $isBespoke = isset($_POST['is_bespoke']) ? 1 : 0;
        $status = $_POST['status'] ?? $product['status'];
        $stockQuantity = isset($_POST['stock_quantity']) && $_POST['stock_quantity'] !== '' ? (int)$_POST['stock_quantity'] : -1;
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;

        $existingImages = json_decode($product['images'] ?? '[]', true) ?: [];
        if (!empty($_POST['image_urls'])) {
            $urls = array_filter(array_map('trim', explode("\n", $_POST['image_urls'])));
            $existingImages = $urls;
        }

        if (!empty($_FILES['image']['tmp_name'])) {
            $uploaded = $this->handleImageUpload($_FILES['image']);
            if ($uploaded) {
                array_unshift($existingImages, $uploaded);
            }
        }

        $sizesInput = $_POST['sizes'] ?? [];
        if (is_string($sizesInput)) {
            $sizes = array_filter(array_map('trim', explode(',', $sizesInput)));
        } else {
            $sizes = is_array($sizesInput) ? $sizesInput : [];
        }

        $colorsInput = trim($_POST['colors'] ?? '');
        $colors = !empty($colorsInput) ? array_filter(array_map('trim', explode(',', $colorsInput))) : [];

        $db->table('store_products')->where('id', $product['id'])->update([
            'name' => $name,
            'category_id' => $categoryId,
            'description' => $description,
            'price' => $price,
            'compare_at_price' => $comparePrice,
            'is_bespoke' => $isBespoke,
            'type' => $isBespoke ? 'bespoke' : 'ready_to_wear',
            'images' => json_encode($existingImages),
            'sizes' => json_encode($sizes),
            'colors' => json_encode($colors),
            'stock_quantity' => $stockQuantity,
            'is_featured' => $isFeatured,
            'status' => $status
        ]);

        session()->setFlash('success', 'Product updated successfully!');
        redirect('/app/storefront/products');
    }

    /**
     * Delete Product
     */
    public function deleteProduct(Request $request, $uuid)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $db->pdo->prepare("DELETE FROM store_products WHERE uuid = ? AND studio_id = ?")->execute([$uuid, $studio['id']]);
        session()->setFlash('success', 'Product deleted.');
        redirect('/app/storefront/products');
    }

    /**
     * Store Orders List
     */
    public function orders()
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;
        $settings = $this->getStoreSettings($studio['id'], $studio);

        $statusFilter = $_GET['status'] ?? 'all';

        $query = "SELECT * FROM store_orders WHERE studio_id = ?";
        $params = [$studio['id']];

        if ($statusFilter !== 'all') {
            $query .= " AND order_status = ?";
            $params[] = $statusFilter;
        }

        $query .= " ORDER BY created_at DESC";
        $orders = $db->fetchAll($query, $params);

        // Fetch order items for each order
        $enrichedOrders = [];
        foreach ($orders as $ord) {
            $items = $db->fetchAll("SELECT * FROM store_order_items WHERE order_id = ?", [$ord['id']]);
            $ord['items'] = $items;
            $enrichedOrders[] = $ord;
        }

        return $this->render('app/storefront/orders', [
            'title' => 'Store Orders - Storefront - AtelierDesk',
            'studio' => $studio,
            'settings' => $settings,
            'orders' => $enrichedOrders,
            'currentStatus' => $statusFilter
        ]);
    }

    /**
     * Update Store Order Status
     */
    public function updateOrderStatus(Request $request, $uuid)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $order = $db->table('store_orders')->where('uuid', $uuid)->where('studio_id', $studio['id'])->first();
        if (!$order) {
            session()->setFlash('error', 'Order not found.');
            redirect('/app/storefront/orders');
            return;
        }

        $orderStatus = $_POST['order_status'] ?? $order['order_status'];
        $paymentStatus = $_POST['payment_status'] ?? $order['payment_status'];

        $db->table('store_orders')->where('id', $order['id'])->update([
            'order_status' => $orderStatus,
            'payment_status' => $paymentStatus
        ]);

        session()->setFlash('success', 'Order status updated.');
        redirect('/app/storefront/orders');
    }

    /**
     * Convert / Sync Storefront Order into AtelierDesk Atelier Order
     */
    public function syncOrder(Request $request, $uuid)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $order = $db->table('store_orders')->where('uuid', $uuid)->where('studio_id', $studio['id'])->first();
        if (!$order) {
            session()->setFlash('error', 'Order not found.');
            redirect('/app/storefront/orders');
            return;
        }

        if (!empty($order['synced_order_id'])) {
            session()->setFlash('info', 'This order has already been synchronized to your atelier orders.');
            redirect('/app/storefront/orders');
            return;
        }

        // 1. Find or create Customer in AtelierDesk customers table
        $customer = null;
        if (!empty($order['customer_email'])) {
            $customer = $db->table('customers')->where('studio_id', $studio['id'])->where('email', $order['customer_email'])->first();
        }
        if (!$customer && !empty($order['customer_phone'])) {
            $customer = $db->table('customers')->where('studio_id', $studio['id'])->where('phone', $order['customer_phone'])->first();
        }

        if (!$customer) {
            $custUuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
                mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff),
                mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000,
                mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
            );
            $db->table('customers')->insert([
                'uuid' => $custUuid,
                'studio_id' => $studio['id'],
                'first_name' => $order['customer_name'],
                'last_name' => '',
                'email' => $order['customer_email'],
                'phone' => $order['customer_phone'],
                'address' => $order['shipping_address']
            ]);
            $customerId = $db->lastInsertId();
        } else {
            $customerId = $customer['id'];
        }

        // 2. Create AtelierDesk Atelier Order
        $items = $db->fetchAll("SELECT * FROM store_order_items WHERE order_id = ?", [$order['id']]);
        $itemNames = array_map(function($i) { return $i['product_name'] . ' (x' . $i['quantity'] . ')'; }, $items);
        $description = 'Storefront Order ' . $order['order_number'] . ': ' . implode(', ', $itemNames);
        if (!empty($order['notes'])) {
            $description .= "\nNotes: " . $order['notes'];
        }

        $orderUuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );

        $db->table('orders')->insert([
            'uuid' => $orderUuid,
            'studio_id' => $studio['id'],
            'customer_id' => $customerId,
            'description' => $description,
            'total_amount' => $order['total_amount'],
            'status' => 'fabric received',
            'priority' => 'Medium',
            'due_date' => date('Y-m-d', strtotime('+14 days'))
        ]);
        $atelierOrderId = $db->lastInsertId();

        // 3. If paid, create payment record
        if ($order['payment_status'] === 'paid') {
            $payUuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
                mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff),
                mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000,
                mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
            );
            $db->table('payments')->insert([
                'uuid' => $payUuid,
                'studio_id' => $studio['id'],
                'order_id' => $atelierOrderId,
                'customer_id' => $customerId,
                'amount' => $order['total_amount'],
                'payment_method' => $order['payment_method'],
                'payment_reference' => $order['paystack_reference'] ?: $order['order_number'],
                'notes' => 'Storefront online payment'
            ]);
        }

        // 4. Mark store order as synced
        $db->table('store_orders')->where('id', $order['id'])->update([
            'synced_order_id' => $atelierOrderId,
            'synced_customer_id' => $customerId,
            'order_status' => 'confirmed'
        ]);

        session()->setFlash('success', 'Order successfully synced into your Atelier Orders! (ID: #' . $atelierOrderId . ')');
        redirect('/app/orders/' . $orderUuid);
    }

    /**
     * Storefront Settings & Template Customization
     */
    public function settings()
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $settings = $this->getStoreSettings($studio['id'], $studio);

        $paymentMethods = json_decode($settings['payment_methods'] ?? '{}', true) ?: [];
        $themes = \app\services\StorefrontThemes::all();
        $activeTheme = \app\services\StorefrontThemes::get($settings['template'] ?? 'atelier');

        return $this->render('app/storefront/settings', [
            'title' => 'Storefront Settings & Templates - AtelierDesk',
            'studio' => $studio,
            'settings' => $settings,
            'payments' => $paymentMethods,
            'themes' => $themes,
            'activeTheme' => $activeTheme
        ]);
    }

    /**
     * Instant 1-Click Template Switch
     */
    public function switchTemplate(Request $request)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $template = trim($_POST['template'] ?? 'atelier');
        $themeDef = \app\services\StorefrontThemes::get($template);

        $db->table('store_settings')->where('studio_id', $studio['id'])->update([
            'template' => $themeDef['id'],
            'primary_color' => $themeDef['ac'],
            'accent_color' => $themeDef['ac']
        ]);

        if ($request->isAjax()) {
            return $this->json(['success' => true, 'template' => $themeDef['id'], 'theme' => $themeDef]);
        }

        session()->setFlash('success', 'Theme updated to ' . $themeDef['name'] . '!');
        redirect('/app/storefront/settings');
    }

    /**
     * Save Storefront Settings & Template
     */
    public function updateSettings(Request $request)
    {
        $this->requireAuth();
        $studio = $this->getStudioData();
        $db = app()->db;

        $storeName = trim($_POST['store_name'] ?? '');
        $rawSlug = trim($_POST['slug'] ?? '');
        $slug = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $rawSlug));
        $slug = trim($slug, '-');

        if (empty($storeName) || empty($slug)) {
            session()->setFlash('error', 'Store name and URL slug are required.');
            redirect('/app/storefront/settings');
            return;
        }

        // Validate slug uniqueness across other studios
        $exists = $db->fetchOne("SELECT id FROM store_settings WHERE slug = ? AND studio_id != ?", [$slug, $studio['id']]);
        if ($exists) {
            session()->setFlash('error', 'The URL slug "' . htmlspecialchars($slug) . '" is already taken. Please choose another.');
            redirect('/app/storefront/settings');
            return;
        }

        $template = $_POST['template'] ?? 'atelier';
        $themeDef = \app\services\StorefrontThemes::get($template);
        $template = $themeDef['id'];

        $headline = trim($_POST['headline'] ?? '');
        $bio = trim($_POST['bio'] ?? '');
        $announcement = trim($_POST['announcement_bar'] ?? '');
        $primaryColor = !empty($_POST['primary_color']) ? $_POST['primary_color'] : $themeDef['ac'];
        $accentColor = !empty($_POST['accent_color']) ? $_POST['accent_color'] : $themeDef['ac'];
        $contactEmail = trim($_POST['contact_email'] ?? '');
        $contactPhone = trim($_POST['contact_phone'] ?? '');
        $whatsappNumber = trim($_POST['whatsapp_number'] ?? '');
        $instagramHandle = trim(str_replace('@', '', $_POST['instagram_handle'] ?? ''));
        $address = trim($_POST['address'] ?? '');
        $currency = $_POST['currency'] ?? 'NGN';
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        // Banner and Logo handling
        $bannerUrl = trim($_POST['banner_url'] ?? '');
        $logoUrl = trim($_POST['logo_url'] ?? '');

        if (!empty($_FILES['banner_file']['tmp_name'])) {
            $uploadedBanner = $this->handleImageUpload($_FILES['banner_file']);
            if ($uploadedBanner) $bannerUrl = $uploadedBanner;
        }

        if (!empty($_FILES['logo_file']['tmp_name'])) {
            $uploadedLogo = $this->handleImageUpload($_FILES['logo_file']);
            if ($uploadedLogo) $logoUrl = $uploadedLogo;
        }

        // Payment configurations with deposit percentage
        $payments = [
            'paystack' => [
                'enabled' => isset($_POST['paystack_enabled']),
                'public_key' => trim($_POST['paystack_public_key'] ?? ''),
                'secret_key' => trim($_POST['paystack_secret_key'] ?? '')
            ],
            'bank_transfer' => [
                'enabled' => isset($_POST['bank_transfer_enabled']),
                'bank_name' => trim($_POST['bank_name'] ?? ''),
                'account_number' => trim($_POST['account_number'] ?? ''),
                'account_name' => trim($_POST['account_name'] ?? ''),
                'instructions' => trim($_POST['bank_instructions'] ?? '')
            ],
            'whatsapp' => [
                'enabled' => isset($_POST['whatsapp_checkout_enabled']),
                'number' => trim($_POST['whatsapp_checkout_number'] ?? $whatsappNumber)
            ],
            'pickup' => [
                'enabled' => isset($_POST['pickup_enabled']),
                'instructions' => trim($_POST['pickup_instructions'] ?? '')
            ],
            'deposit_percent' => $_POST['deposit_percent'] ?? '50%',
            'show_watermark' => isset($_POST['show_watermark']),
            'announcement_active' => isset($_POST['announcement_active']),
            'custom_domain' => trim($_POST['custom_domain'] ?? '')
        ];

        $db->table('store_settings')->where('studio_id', $studio['id'])->update([
            'store_name' => $storeName,
            'slug' => $slug,
            'template' => $template,
            'headline' => $headline,
            'bio' => $bio,
            'announcement_bar' => $announcement,
            'primary_color' => $primaryColor,
            'accent_color' => $accentColor,
            'banner_url' => $bannerUrl,
            'logo_url' => $logoUrl,
            'contact_email' => $contactEmail,
            'contact_phone' => $contactPhone,
            'whatsapp_number' => $whatsappNumber,
            'instagram_handle' => $instagramHandle,
            'address' => $address,
            'currency' => $currency,
            'payment_methods' => json_encode($payments),
            'is_active' => $isActive
        ]);

        session()->setFlash('success', 'Storefront settings & theme updated successfully!');
        redirect('/app/storefront/settings');
    }

    /**
     * Helper to safely store public images
     */
    protected function handleImageUpload(array $file): ?string
    {
        if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return null;
        }

        $extension = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'svg'];
        if (!in_array($extension, $allowed)) {
            return null;
        }

        $targetDir = \core\Application::$ROOT_DIR . '/public/uploads/storefront/';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $fileName = 'prod_' . bin2hex(random_bytes(10)) . '.' . $extension;
        if (move_uploaded_file($file['tmp_name'], $targetDir . $fileName)) {
            return '/uploads/storefront/' . $fileName;
        }

        return null;
    }
}

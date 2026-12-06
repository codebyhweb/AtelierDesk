<?php

/** @var \core\Router $router */

$router->use(static function ($request, $response, $next) {
    $path = \app\services\PublicSeo::normalizePath($request->getPath());
    $indexable = $request->isGet() && \app\services\PublicSeo::isIndexablePath($path);

    if (!in_array($path, ['/robots.txt', '/sitemap.xml'], true)) {
        $response->header(
            'X-Robots-Tag',
            $indexable ? 'index, follow, max-image-preview:large' : 'noindex, nofollow, noarchive, nosnippet'
        );
    }

    if (preg_match('#^/(?:app|manage|api|auth|track)(?:/|$)#', $path)) {
        $response->header('Cache-Control', 'private, no-store, max-age=0');
        $response->header('Pragma', 'no-cache');
    }

    return $next();
});

// ==========================================
// PUBLIC & MARKETING ROUTES
// ==========================================
$router->get('/robots.txt', [\app\controllers\home\MarketingController::class, 'robots']);
$router->get('/sitemap.xml', [\app\controllers\home\MarketingController::class, 'sitemap']);
$router->get('/', [\app\controllers\home\MarketingController::class, 'index']);
$router->get('/features', [\app\controllers\home\MarketingController::class, 'features']);
$router->get('/pricing', [\app\controllers\home\MarketingController::class, 'pricing']);
$router->get('/stories', [\app\controllers\home\MarketingController::class, 'stories']);
$router->get('/integrations', [\app\controllers\home\MarketingController::class, 'integrations']);
$router->get('/changelog', [\app\controllers\home\MarketingController::class, 'changelog']);
$router->get('/about', [\app\controllers\home\MarketingController::class, 'about']);
$router->get('/careers', [\app\controllers\home\MarketingController::class, 'careers']);
$router->get('/contact', [\app\controllers\home\MarketingController::class, 'contact']);

$router->get('/privacy', [\app\controllers\home\LegalController::class, 'privacy']);
$router->get('/terms', [\app\controllers\home\LegalController::class, 'terms']);
$router->get('/cookies', [\app\controllers\home\LegalController::class, 'cookies']);

$router->get('/help', [\app\controllers\home\ResourcesController::class, 'help']);
$router->get('/guide', [\app\controllers\home\ResourcesController::class, 'guide']);
$router->get('/tutorials', [\app\controllers\home\ResourcesController::class, 'tutorials']);
$router->get('/forum', [\app\controllers\home\ResourcesController::class, 'forum']);

$router->get('/track', [\app\controllers\home\TrackingController::class, 'show']);
$router->get('/track/{uuid}', [\app\controllers\home\TrackingController::class, 'show']);
$router->post('/track/message', [\app\controllers\home\TrackingController::class, 'sendMessage']);
$router->post('/track/{uuid}/message', [\app\controllers\home\TrackingController::class, 'sendMessage']);

// ==========================================
// PUBLIC STOREFRONT ROUTES (Full Multi-Page Experience)
// ==========================================
$router->get('/store/{slug}', [\app\controllers\home\StorefrontController::class, 'show']);
$router->get('/store/{slug}/shop', [\app\controllers\home\StorefrontController::class, 'shop']);
$router->get('/store/{slug}/about', [\app\controllers\home\StorefrontController::class, 'about']);
$router->get('/store/{slug}/contact', [\app\controllers\home\StorefrontController::class, 'contact']);
$router->get('/store/{slug}/product/{productSlug}', [\app\controllers\home\StorefrontController::class, 'product']);
$router->get('/store/{slug}/cart', [\app\controllers\home\StorefrontController::class, 'cart']);
$router->get('/store/{slug}/checkout', [\app\controllers\home\StorefrontController::class, 'checkout']);
$router->post('/store/{slug}/checkout', [\app\controllers\home\StorefrontController::class, 'processCheckout']);
$router->get('/store/{slug}/order/{uuid}', [\app\controllers\home\StorefrontController::class, 'orderSuccess']);
$router->get('/store/{slug}/confirm/{uuid}', [\app\controllers\home\StorefrontController::class, 'orderSuccess']);
$router->get('/store/{slug}/login', [\app\controllers\home\StorefrontController::class, 'login']);
$router->post('/store/{slug}/login', [\app\controllers\home\StorefrontController::class, 'processLogin']);
$router->post('/store/{slug}/register', [\app\controllers\home\StorefrontController::class, 'processRegister']);
$router->get('/store/{slug}/logout', [\app\controllers\home\StorefrontController::class, 'logout']);
$router->get('/store/{slug}/account', [\app\controllers\home\StorefrontController::class, 'account']);
$router->get('/store/{slug}/orders', [\app\controllers\home\StorefrontController::class, 'orders']);
$router->get('/store/{slug}/orders/{orderNo}', [\app\controllers\home\StorefrontController::class, 'orderDetails']);
$router->get('/store/{slug}/settings', [\app\controllers\home\StorefrontController::class, 'customerSettings']);
$router->post('/store/{slug}/settings', [\app\controllers\home\StorefrontController::class, 'updateCustomerSettings']);


// ==========================================
// AUTHENTICATION
// ==========================================
$router->group(['prefix' => '/auth'], function($router) {
    $router->get('/signup', [\app\controllers\auth\SignupController::class, 'index']);
    $router->post('/signup', [\app\controllers\auth\SignupController::class, 'index']);
    
    $router->get('/signin', [\app\controllers\auth\SigninController::class, 'index']);
    $router->post('/signin', [\app\controllers\auth\SigninController::class, 'index']);
    
    $router->get('/logout', [\app\controllers\auth\LogoutController::class, 'index']);
    $router->post('/logout', [\app\controllers\auth\LogoutController::class, 'index']);
    
    $router->get('/verify', [\app\controllers\auth\VerifyController::class, 'index']);
    $router->post('/verify', [\app\controllers\auth\VerifyController::class, 'index']);
    $router->post('/verify/resend', [\app\controllers\auth\VerifyController::class, 'resend']);
    
    $router->get('/forget', [\app\controllers\auth\ResetController::class, 'forget']);
    $router->post('/forget', [\app\controllers\auth\ResetController::class, 'forget']);
    $router->get('/reset', [\app\controllers\auth\ResetController::class, 'reset']);
    $router->post('/reset', [\app\controllers\auth\ResetController::class, 'reset']);
    $router->post('/resend', [\app\controllers\auth\ResetController::class, 'resend']);
});


// ==========================================
// MAIN APP PORTAL
// ==========================================
$appAuthMiddleware = static function ($request, $response, $next) {
    if (\core\Application::isGuest()) {
        $response->redirect('/auth/signin');
    }

    return $next();
};

$router->group(['prefix' => '/app', 'middleware' => $appAuthMiddleware], function($router) {
    
    // Core Dashboard
    $router->get('/', [\app\controllers\app\DashboardController::class, 'index']);
    $router->get('/dashboard', [\app\controllers\app\DashboardController::class, 'index']);
    $router->get('/setup', [\app\controllers\app\SetupController::class, 'index']);
    $router->post('/setup', [\app\controllers\app\SetupController::class, 'index']);
    
    // AI Assistant
    $router->get('/assistant', [\app\controllers\app\AiAssistantController::class, 'index']);
    $router->post('/assistant/analyze', [\app\controllers\app\AiAssistantController::class, 'analyze']);
    
    // Billing & Subscriptions
    $router->get('/billing', [\app\controllers\app\BillingController::class, 'index']);
    $router->post('/billing/plan', [\app\controllers\app\BillingController::class, 'updatePlan']);
    $router->post('/billing/renew', [\app\controllers\app\BillingController::class, 'toggleRenew']);
    $router->post('/billing/details', [\app\controllers\app\BillingController::class, 'updateDetails']);
    $router->get('/billing/receipt/{uuid}', [\app\controllers\app\BillingController::class, 'receipt']);
    
    // Calendar
    $router->get('/calendar', [\app\controllers\app\CalendarController::class, 'index']);
    $router->post('/calendar/update', [\app\controllers\app\CalendarController::class, 'updateDate']);
    
    // Customers
    $router->get('/customers', [\app\controllers\app\CustomersController::class, 'index']);
    $router->get('/customers/create', [\app\controllers\app\CustomersController::class, 'create']);
    $router->post('/customers/create', [\app\controllers\app\CustomersController::class, 'store']);
    $router->get('/customers/{uuid}', [\app\controllers\app\CustomersController::class, 'show']);
    $router->post('/customers/{uuid}/update', [\app\controllers\app\CustomersController::class, 'update']);
    $router->post('/customers/{uuid}/delete', [\app\controllers\app\CustomersController::class, 'destroy']);
    
    // Measurements
    $router->post('/customers/{uuid}/measurements', [\app\controllers\app\MeasurementsController::class, 'store']);
    $router->post('/customers/{uuid}/measurements/{m_uuid}/update', [\app\controllers\app\MeasurementsController::class, 'update']);
    $router->post('/customers/{uuid}/measurements/{m_uuid}/duplicate', [\app\controllers\app\MeasurementsController::class, 'duplicate']);
    $router->post('/customers/{uuid}/measurements/{m_uuid}/delete', [\app\controllers\app\MeasurementsController::class, 'destroy']);
    
    // Expenses
    $router->get('/expenses', [\app\controllers\app\ExpensesController::class, 'index']);
    $router->post('/expenses', [\app\controllers\app\ExpensesController::class, 'store']);
    $router->post('/expenses/{uuid}/delete', [\app\controllers\app\ExpensesController::class, 'delete']);
    
    // Inventory
    $router->get('/inventory', [\app\controllers\app\InventoryController::class, 'index']);
    $router->post('/inventory', [\app\controllers\app\InventoryController::class, 'store']);
    $router->get('/inventory/{uuid}', [\app\controllers\app\InventoryController::class, 'show']);
    $router->post('/inventory/{uuid}/update', [\app\controllers\app\InventoryController::class, 'update']);
    $router->post('/inventory/{uuid}/delete', [\app\controllers\app\InventoryController::class, 'delete']);
    
    // Reports
    $router->get('/reports', [\app\controllers\app\ReportsController::class, 'index']);

    // Staff
    $router->get('/staff', [\app\controllers\app\StaffController::class, 'index']);
    $router->post('/staff', [\app\controllers\app\StaffController::class, 'store']);
    $router->post('/staff/update/{uuid}', [\app\controllers\app\StaffController::class, 'update']);
    $router->post('/staff/delete/{uuid}', [\app\controllers\app\StaffController::class, 'delete']);

    // Notifications
    $router->get('/notifications', [\app\controllers\app\NotificationsController::class, 'index']);
    $router->post('/notifications/read', [\app\controllers\app\NotificationsController::class, 'markAsRead']);
    
    // Orders
    $router->get('/orders', [\app\controllers\app\OrdersController::class, 'index']);
    $router->get('/orders/create', [\app\controllers\app\OrdersController::class, 'create']);
    $router->post('/orders/create', [\app\controllers\app\OrdersController::class, 'store']);
    $router->get('/orders/files/{uuid}', [\app\controllers\app\OrdersController::class, 'file']);
    $router->get('/orders/{uuid}', [\app\controllers\app\OrdersController::class, 'show']);
    $router->post('/orders/{uuid}/status', [\app\controllers\app\OrdersController::class, 'updateStatus']);
    $router->post('/orders/{uuid}/discount', [\app\controllers\app\OrdersController::class, 'applyDiscount']);
    
    // Payments
    $router->get('/payments', [\app\controllers\app\PaymentsController::class, 'index']);
    $router->post('/orders/{uuid}/payment', [\app\controllers\app\PaymentsController::class, 'store']);
    $router->get('/orders/{uuid}/receipt/{payment_uuid}', [\app\controllers\app\PaymentsController::class, 'receipt']);
    
    // Reports
    $router->get('/reports', [\app\controllers\app\ReportsController::class, 'index']);
    $router->get('/reports/export', [\app\controllers\app\ReportsController::class, 'export']);
    
    // Settings
    $router->get('/settings', [\app\controllers\app\SettingsController::class, 'index']);
    $router->get('/settings/logo', [\app\controllers\app\SettingsController::class, 'logo']);
    $router->post('/settings/business', [\app\controllers\app\SettingsController::class, 'updateBusiness']);
    $router->post('/settings/notifications', [\app\controllers\app\SettingsController::class, 'updateNotifications']);
    $router->post('/settings/ticket', [\app\controllers\app\SettingsController::class, 'submitTicket']);
    
    // Security Settings
    $router->get('/settings/security', [\app\controllers\app\SecurityController::class, 'index']);
    $router->post('/settings/security/password', [\app\controllers\app\SecurityController::class, 'updatePassword']);
    $router->post('/settings/security/2fa', [\app\controllers\app\SecurityController::class, 'toggle2FA']);
    
    // Staff
    $router->get('/staff', [\app\controllers\app\StaffController::class, 'index']);
    $router->post('/staff', [\app\controllers\app\StaffController::class, 'store']);
    $router->post('/staff/{uuid}/update', [\app\controllers\app\StaffController::class, 'update']);
    $router->post('/staff/{uuid}/delete', [\app\controllers\app\StaffController::class, 'delete']);
    
    // Tasks
    $router->get('/tasks', [\app\controllers\app\TasksController::class, 'index']);
    $router->post('/tasks', [\app\controllers\app\TasksController::class, 'store']);
    $router->post('/tasks/{uuid}/status', [\app\controllers\app\TasksController::class, 'updateStatus']);

    // Storefront Management
    $router->get('/storefront', [\app\controllers\app\StorefrontController::class, 'index']);
    $router->get('/storefront/products', [\app\controllers\app\StorefrontController::class, 'products']);
    $router->post('/storefront/products/create', [\app\controllers\app\StorefrontController::class, 'createProduct']);
    $router->post('/storefront/products/{uuid}/update', [\app\controllers\app\StorefrontController::class, 'updateProduct']);
    $router->post('/storefront/products/{uuid}/delete', [\app\controllers\app\StorefrontController::class, 'deleteProduct']);
    $router->get('/storefront/orders', [\app\controllers\app\StorefrontController::class, 'orders']);
    $router->post('/storefront/orders/{uuid}/status', [\app\controllers\app\StorefrontController::class, 'updateOrderStatus']);
    $router->post('/storefront/orders/{uuid}/sync', [\app\controllers\app\StorefrontController::class, 'syncOrder']);
    $router->get('/storefront/settings', [\app\controllers\app\StorefrontController::class, 'settings']);
    $router->post('/storefront/settings', [\app\controllers\app\StorefrontController::class, 'updateSettings']);
    $router->post('/storefront/switch-template', [\app\controllers\app\StorefrontController::class, 'switchTemplate']);
});


// ==========================================
// SUPER ADMIN PORTAL (/manage)
// ==========================================

// Legacy / Convenience Redirects: /admin -> /manage/login
$router->get('/admin', function() {
    redirect(env('APP_URL', 'https://atelierdesk.hwebtechnologies.com') . '/manage/login');
});
$router->get('/admin/login', function() {
    redirect(env('APP_URL', 'https://atelierdesk.hwebtechnologies.com') . '/manage/login');
});
$router->get('/admin/dashboard', function() {
    redirect('/manage/dashboard');
});
$router->get('/admin/{any}', function($any) {
    redirect('/manage/' . $any);
});
$router->post('/admin/login', [\app\controllers\admin\AdminAuthController::class, 'loginPost']);
$router->post('/admin/logout', [\app\controllers\admin\AdminAuthController::class, 'logout']);

// Primary Portal Routes (/manage)
$router->group(['prefix' => '/manage'], function($router) {
    // Auth
    $router->get('/login', [\app\controllers\admin\AdminAuthController::class, 'login']);
    $router->post('/login', [\app\controllers\admin\AdminAuthController::class, 'loginPost']);
    $router->get('/logout', [\app\controllers\admin\AdminAuthController::class, 'logout']);
    $router->post('/logout', [\app\controllers\admin\AdminAuthController::class, 'logout']);

    // Dashboard & Metrics
    $router->get('/', [\app\controllers\admin\AdminDashboardController::class, 'index']);
    $router->get('/dashboard', [\app\controllers\admin\AdminDashboardController::class, 'index']);
    $router->get('/businesses', [\app\controllers\admin\AdminDashboardController::class, 'businesses']);
    $router->post('/businesses/status', [\app\controllers\admin\AdminDashboardController::class, 'updateStudioStatus']);
    $router->get('/support', [\app\controllers\admin\AdminDashboardController::class, 'support']);
    $router->post('/support/close', [\app\controllers\admin\AdminDashboardController::class, 'closeTicket']);
    
    // Announcements & Audit
    $router->get('/announcements', [\app\controllers\admin\AdminDashboardController::class, 'announcements']);
    $router->post('/announcements', [\app\controllers\admin\AdminDashboardController::class, 'createAnnouncement']);
    $router->post('/announcements/create', [\app\controllers\admin\AdminDashboardController::class, 'createAnnouncement']);
    $router->get('/audit', [\app\controllers\admin\AdminDashboardController::class, 'audit']);

    // Subscription Plans
    $router->get('/plans', [\app\controllers\admin\AdminPlansController::class, 'index']);
    $router->post('/plans/update', [\app\controllers\admin\AdminPlansController::class, 'update']);
});


// ==========================================
// MOBILE API (JSON) — consumed by the mobile app
// ==========================================
$router->group(['prefix' => '/api'], function($router) {
    // Health check
    $router->get('/health', function () {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'AtelierDesk API is running.']);
        exit;
    });

    // Auth
    $router->post('/auth/signup', [\app\controllers\api\AuthController::class, 'signup']);
    $router->post('/auth/login', [\app\controllers\api\AuthController::class, 'login']);
    $router->post('/auth/logout', [\app\controllers\api\AuthController::class, 'logout']);
    $router->get('/auth/me', [\app\controllers\api\AuthController::class, 'me']);
    $router->post('/auth/verify', [\app\controllers\api\AuthController::class, 'verify']);
    $router->post('/auth/resend-verification', [\app\controllers\api\AuthController::class, 'resendVerification']);
    $router->post('/auth/change-password', [\app\controllers\api\AuthController::class, 'changePassword']);

    // Data (all require a bearer token)
    $router->get('/dashboard', [\app\controllers\api\DashboardController::class, 'index']);
    $router->get('/orders', [\app\controllers\api\OrdersController::class, 'index']);
    $router->post('/orders', [\app\controllers\api\OrdersController::class, 'store']);
    $router->get('/orders/{uuid}', [\app\controllers\api\OrdersController::class, 'show']);
    $router->post('/orders/{uuid}/status', [\app\controllers\api\OrdersController::class, 'updateStatus']);
    $router->get('/customers', [\app\controllers\api\CustomersController::class, 'index']);
    $router->post('/customers', [\app\controllers\api\CustomersController::class, 'store']);
    $router->get('/customers/{uuid}', [\app\controllers\api\CustomersController::class, 'show']);
    $router->post('/customers/import', [\app\controllers\api\CustomersController::class, 'importCustomers']);
    $router->put('/customers/{uuid}', [\app\controllers\api\CustomersController::class, 'update']);
    $router->post('/customers/{uuid}/archive', [\app\controllers\api\CustomersController::class, 'archive']);

    // Measurements (per customer)
    $router->get('/measurement-templates', [\app\controllers\api\MeasurementsController::class, 'templates']);
    $router->get('/customers/{uuid}/measurements', [\app\controllers\api\MeasurementsController::class, 'index']);
    $router->post('/customers/{uuid}/measurements', [\app\controllers\api\MeasurementsController::class, 'store']);
    $router->post('/customers/{uuid}/measurements/{m_uuid}/update', [\app\controllers\api\MeasurementsController::class, 'update']);
    $router->post('/customers/{uuid}/measurements/{m_uuid}/duplicate', [\app\controllers\api\MeasurementsController::class, 'duplicate']);
    $router->delete('/customers/{uuid}/measurements/{m_uuid}', [\app\controllers\api\MeasurementsController::class, 'destroy']);

    $router->get('/payments', [\app\controllers\api\PaymentsController::class, 'index']);
    $router->post('/payments', [\app\controllers\api\PaymentsController::class, 'store']);
    $router->get('/calendar', [\app\controllers\api\CalendarController::class, 'index']);
    $router->get('/locations', [\app\controllers\api\LocationsController::class, 'index']);
    $router->get('/billing', [\app\controllers\api\BillingController::class, 'index']);
    $router->post('/billing/plan', [\app\controllers\api\BillingController::class, 'changePlan']);
    $router->post('/billing/subscribe', [\app\controllers\api\BillingController::class, 'subscribe']);
    $router->post('/billing/quote', [\app\controllers\api\BillingController::class, 'quote']);
    $router->post('/billing/renew', [\app\controllers\api\BillingController::class, 'toggleRenew']);
    $router->post('/billing/details', [\app\controllers\api\BillingController::class, 'saveDetails']);
    $router->get('/notifications', [\app\controllers\api\NotificationsController::class, 'index']);
    $router->post('/notifications/read-all', [\app\controllers\api\NotificationsController::class, 'readAll']);
    $router->post('/notifications/{uuid}/read', [\app\controllers\api\NotificationsController::class, 'read']);
    $router->post('/notifications/test', [\app\controllers\api\NotificationsController::class, 'test']);
    $router->get('/notification-preferences', [\app\controllers\api\NotificationsController::class, 'preferences']);
    $router->post('/notification-preferences', [\app\controllers\api\NotificationsController::class, 'savePreferences']);
    $router->post('/push-token', [\app\controllers\api\NotificationsController::class, 'registerPush']);
    $router->get('/setup', [\app\controllers\api\SetupController::class, 'index']);
    $router->post('/setup', [\app\controllers\api\SetupController::class, 'store']);
});


// ==========================================
// PUBLIC CRON (guarded by CRON_KEY in .env)
// ==========================================
$router->get('/cron/notifications', [\app\controllers\app\CronController::class, 'notifications']);

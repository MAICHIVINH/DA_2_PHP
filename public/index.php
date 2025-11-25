    <?php
    // public/index.php – PHIÊN BẢN CUỐI CÙNG, HOÀN HẢO, CHẠY NGON 100%
    session_start();
    require_once '../vendor/autoload.php';
    require_once '../app/config/config.php';
    require_once '../app/core/Helpers.php';
    require_once '../app/core/Database.php';
    require_once '../app/core/Auth.php';

    use App\Core\Auth;

    Auth::validateSession();

    // === LẤY URI CHUẨN ===
    $requestUri = $_SERVER['REQUEST_URI'];
    $basePath   = dirname($_SERVER['SCRIPT_NAME']); // /quan-ly-thiet-bi/public
    $uri        = str_replace($basePath, '', parse_url($requestUri, PHP_URL_PATH));
    $uri        = $uri === '' || $uri === '/' ? '/' : '/' . ltrim($uri, '/');

    // === ROUTE RÕ RÀNG, ĐẦY ĐỦ, KHÔNG LỖI ===
    $controllerName = 'AuthController';
    $action = 'login';
    $params         = [];

    $id = $_GET['id'] ?? null;

    switch ($uri) {
        case '/':
        case '/login':
            $action = $_SERVER['REQUEST_METHOD'] === 'POST' ? 'processLogin' : 'login';
            break;

        case '/logout':
            $controllerName = 'AuthController';
            $action = 'logout';
            break;

        case '/dashboard':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'HomeController';
            $action = 'index';
            break;

        case '/users':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'UserController';
            $action = 'index';
            break;

        case '/users/create':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'UserController';
            $action = 'create';
            break;


        case '/users/store':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'UserController';
            $action = 'store';
            break;

        case '/users/edit':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'UserController';
            $action = 'edit';
            break;

        case '/users/update':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'UserController';
            $action = 'update';
            break;

        case '/users/delete':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'UserController';
            $action = 'delete';
            break;

        case '/users/lock':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'UserController';
            $action = 'lock';
            break;

        case '/users/destroy':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'UserController';
            $action = 'destroy';
            break;

        case '/rooms/update':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'RoomController';
            $action = 'update'; // ← Không cần tham số ID vì lấy từ POST
            break;

        case '/rooms/edit':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'RoomController';
            $action = 'edit';
            break;

        case '/rooms/create':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'RoomController';
            $action = 'create';
            break;

        case '/rooms/store':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'RoomController';
            $action = 'store';
            break;

        case '/rooms':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'RoomController';
            $action = 'index';
            break;

        case '/rooms/delete':
            if (!Auth::check()) redirect('/login');
            $id = $_GET['id'] ?? null;
            if (!$id) {
                $_SESSION['error'] = 'Thiếu ID phòng!';
                redirect('/rooms');
            }
            $controllerName = 'RoomController';
            $action = 'delete';
            $params = [$id]; // ← BÂY GIỜ ĐÚNG RỒI!
            break;

        case '/devices':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'DeviceController';
            $action = 'index';
            break;

        case '/devices/create':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'DeviceController';
            $action = 'create';
            break;

        case (preg_match('#^/devices/show/(\d+)$#', $uri, $matches) ? true : false):
            if (!Auth::check()) redirect('/login');
            $controllerName = 'DeviceController';
            $action = 'show';
            $params = [$matches[1]];
            break;

        case '/devices/store':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'DeviceController';
            $action = 'store';
            break;

        case '/devices/edit':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'DeviceController';
            $action = 'edit';
            break;

        case '/devices/update':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'DeviceController';
            $action = 'update';
            break;

        case '/devices/delete':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'DeviceController';
            $action = 'delete';
            break;

        case '/incidents':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'IncidentController';
            $action = 'index';
            break;

        case '/incidents/create':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'IncidentController';
            $action = 'create';
            break;

        case '/incidents/store':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'IncidentController';
            $action = 'store';
            break;

        case '/incidents/show':
            if (!Auth::check()) redirect('/login');
            $id = $_GET['id'] ?? null;
            if (!$id) {
                $_SESSION['error'] = 'Thiếu ID báo lỗi!';
                redirect('/incidents');
            }
            $controllerName = 'IncidentController';
            $action = 'show';
            $params = [$id];
            break;

        case '/incidents/assign':
            if (!Auth::check()) redirect('/login');
            if (!$id) {
                $_SESSION['error'] = 'Thiếu ID báo lỗi!';
                redirect('/incidents');
            }
            $controllerName = 'IncidentController';
            $action = 'assign';
            $params = [$id]; // ← BÂY GIỜ ĐÚNG RỒI!
            break;

        case '/incidents/resolve':
            if (!Auth::check()) redirect('/login');
            if (!$id) {
                $_SESSION['error'] = 'Thiếu ID báo lỗi!';
                redirect('/incidents');
            }
            $controllerName = 'IncidentController';
            $action = 'resolve';
            $params = [$id];
            break;

        // === LỊCH BẢO TRÌ THIẾT BỊ (MAINTENANCE) – GIỐNG HỆT BÁO LỖI ===
        case '/maintenances':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'MaintenanceController';
            $action = 'index';
            break;

        case '/maintenances/create':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'MaintenanceController';
            $action = 'create';
            break;

        case '/maintenances/store':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'MaintenanceController';
            $action = 'store';
            break;

        case '/maintenances/start':
            if (!Auth::check()) redirect('/login');
            if (!$id) {
                $_SESSION['error'] = 'Thiếu ID lịch bảo trì!';
                redirect('/maintenances');
            }
            $controllerName = 'MaintenanceController';
            $action = 'start';
            $params = [$id];
            break;

        case '/maintenances/complete':
            if (!Auth::check()) redirect('/login');
            if (!$id) {
                $_SESSION['error'] = 'Thiếu ID lịch bảo trì!';
                redirect('/maintenances');
            }
            $controllerName = 'MaintenanceController';
            $action = 'complete';
            $params = [$id];
            break;

        case '/reports/devices/export':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'ReportController';
            $action = 'exportDevices';
            break;

        case '/attachments/upload':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'AttachmentController';
            $action = 'upload';
            break;

        case '/attachments/delete':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'AttachmentController';
            $action = 'delete';
            break;

        case '/reports/import-devices':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'ReportController';
            $action = 'importDevices';
            break;

        case '/reports/import-devices/store':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'ReportController';
            $action = 'importDevicesStore';
            break;

        case '/replacements':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'ReplacementController';
            $action = 'index';
            break;

        case '/replacements/create':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'ReplacementController';
            $action = 'create';
            break;

        case '/replacements/store':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'ReplacementController';
            $action = 'store';
            break;

        // API endpoint để lấy thiết bị theo phòng (AJAX)
        case '/replacements/get-devices':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'ReplacementController';
            $action = 'getDevicesByRoom';
            break;

        case '/bookings':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'BookingController';
            $action = 'index';
            break;

        case '/bookings/create':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'BookingController';
            $action = 'create';
            break;

        case '/bookings/store':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'BookingController';
            $action = 'store';
            break;

        case '/bookings/edit':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'BookingController';
            $action = 'edit';
            break;

        case '/bookings/update':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'BookingController';
            $action = 'update';
            break;

        case '/bookings/approve':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'BookingController';
            $action = 'approve';
            break;

        case '/bookings/reject':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'BookingController';
            $action = 'reject';
            break;

        case '/bookings/cancel':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'BookingController';
            $action = 'cancel';
            break;

        case '/bookings/delete':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'BookingController';
            $action = 'delete';
            break;

        case '/bookings/calendar':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'BookingController';
            $action = 'calendar';
            break;

        case '/bookings/events':
            if (!Auth::check()) redirect('/login');
            $controllerName = 'BookingController';
            $action = 'getEvents';
            break;

        case (preg_match('#^/bookings/show/(\d+)$#', $uri, $matches) ? true : false):
            if (!Auth::check()) redirect('/login');
            $controllerName = 'BookingController';
            $action = 'show';
            $params = [$matches[1]];
            break;

        default:
            if (Auth::check()) {
                redirect('/dashboard');
            } else {
                redirect('/login');
            }
            break;
    }

    // === GỌI CONTROLLER ===
    $controllerClass = "App\\Controllers\\" . $controllerName;

    if (!class_exists($controllerClass)) {
        die("Controller $controllerName không tồn tại!");
    }

    $controller = new $controllerClass();

    if (!method_exists($controller, $action)) {
        die("Action $action không tồn tại trong $controllerName!");
    }

    call_user_func_array([$controller, $action], $params);

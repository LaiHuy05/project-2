<?php
class App {
    protected $controller = 'Home';
    protected $action = 'Get_data'; // Action mặc định
    protected $params = [];

    function __construct() {
        // 1. Lấy mảng từ URL
        $arr = $this->processURL();

        // 2. Xử lý Controller
        if ($arr != null && file_exists('./MVC/Controllers/' . $arr[0] . '.php')) {
            $this->controller = $arr[0];
            unset($arr[0]);
        }
        
        // Include file controller
        require_once './MVC/Controllers/' . $this->controller . '.php';
        
        // Khởi tạo đối tượng controller mới
        $this->controller = new $this->controller;

        // 3. Xử lý Action (Hàm)
        if (isset($arr[1])) {
            // Kiểm tra xem trong controller đó có hàm này không
            if (method_exists($this->controller, $arr[1])) {
                $this->action = $arr[1];
            }
            unset($arr[1]);
        }

        // 4. Xử lý Params (Tham số)
        // Nếu mảng còn phần tử thì lấy, không thì rỗng
        $this->params = $arr ? array_values($arr) : [];

        // 5. Gọi hàm và truyền tham số
        call_user_func_array([$this->controller, $this->action], $this->params);
    }

    function processURL() {
        if (isset($_GET['url'])) {
            // Thêm dấu '/' vào trim để cắt sạch 2 đầu
            return explode('/', filter_var(trim($_GET['url'], '/'), FILTER_DEFAULT));
        }
    }
}
?>
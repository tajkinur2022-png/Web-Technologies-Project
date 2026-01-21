<?php
class CartController extends Controller {
    
    public function index() {
        if(!isset($_SESSION['user_id'])) {
            $this->redirect('user/login');
        }
        
        $cartModel = $this->model('Cart');
        $productModel = $this->model('Product');
        
        $cartItems = $cartModel->getCartItems($_SESSION['user_id']) ?? [];
        $cartTotal = $cartModel->getCartTotal($_SESSION['user_id']) ?? 0;
        $cartCount = $cartModel->getCartCount($_SESSION['user_id']) ?? 0;
        
        $data = [
            'title' => 'Shopping Cart',
            'cartItems' => $cartItems,
            'cartTotal' => $cartTotal,
            'productModel' => $productModel,
            'cartCount' => $cartCount
        ];
        
        $this->view('cart/index', $data);
    }
    
    public function add() {
        if(!isset($_SESSION['user_id'])) {
            $this->json(['success' => false, 'message' => 'Please login first']);
        }
        
        // Verify CSRF token (optional for AJAX, but recommended)
        if(isset($_POST['csrf_token']) && !CSRF::verify($_POST['csrf_token'])) {
            $this->json(['success' => false, 'message' => 'Security validation failed']);
        }
        
        $product_id = $_POST['product_id'] ?? null;
        $quantity = $_POST['quantity'] ?? 1;
        
        // Validate inputs
        if(!$product_id || !Validation::validatePositiveInteger($product_id)) {
            $this->json(['success' => false, 'message' => 'Invalid product']);
        }
        
        if(!Validation::validatePositiveInteger($quantity) || $quantity > 999) {
            $quantity = 1; // Use default if invalid
        }
        
        // Verify product exists
        $productModel = $this->model('Product');
        $product = $productModel->getProductById($product_id);
        if(!$product) {
            $this->json(['success' => false, 'message' => 'Product not found']);
        }
        
        $cartModel = $this->model('Cart');
        $result = $cartModel->addToCart($_SESSION['user_id'], $product_id, $quantity);
        
        $cartCount = $cartModel->getCartCount($_SESSION['user_id']);
        
        $this->json([
            'success' => true,
            'message' => 'Product added to cart',
            'cartCount' => $cartCount
        ]);
    }
    
    public function remove() {
        if(!isset($_SESSION['user_id'])) {
            $this->redirect('user/login');
        }
        
        // Verify CSRF token
        if(!CSRF::verify($_POST['csrf_token'] ?? null)) {
            $this->redirect('cart');
        }
        
        $product_id = $_POST['product_id'] ?? null;
        
        if($product_id && Validation::validatePositiveInteger($product_id)) {
            $cartModel = $this->model('Cart');
            $cartModel->removeFromCart($_SESSION['user_id'], $product_id);
        }
        
        $this->redirect('cart');
    }
    
    public function update() {
        if(!isset($_SESSION['user_id'])) {
            $this->redirect('user/login');
        }
        
        // Verify CSRF token
        if(!CSRF::verify($_POST['csrf_token'] ?? null)) {
            $this->redirect('cart');
        }
        
        $product_id = $_POST['product_id'] ?? null;
        $quantity = $_POST['quantity'] ?? 1;
        
        if($product_id && Validation::validatePositiveInteger($product_id) && Validation::validatePositiveInteger($quantity) && $quantity <= 999) {
            $cartModel = $this->model('Cart');
            $cartModel->updateQuantity($_SESSION['user_id'], $product_id, $quantity);
        }
        
        $this->redirect('cart');
    }
}
?>

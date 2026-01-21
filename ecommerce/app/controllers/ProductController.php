<?php
class ProductController extends Controller {
    
    public function index() {
        $productModel = $this->model('Product');
        
        $cartCount = 0;
        if(isset($_SESSION['user_id'])) {
            $cartModel = $this->model('Cart');
            $cartCount = $cartModel->getCartCount($_SESSION['user_id']);
        }
        
        
        if(isset($_GET['brand'])) {
            $brand = Validation::sanitizeString($_GET['brand']);
            if(!Validation::validateSearchKeyword($brand)) {
                $this->redirect('product');
            }
            $products = $productModel->getProductsByBrand($brand);
            $pageTitle = htmlspecialchars($brand) . ' Products';
        } elseif(isset($_GET['category'])) {
            $category = $_GET['category'];
            if(!Validation::validatePositiveInteger($category)) {
                $this->redirect('product');
            }
            $products = $productModel->getProductsByCategory($category);
            $pageTitle = 'Category Products';
        } elseif(isset($_GET['search'])) {
            $search = Validation::sanitizeString($_GET['search']);
            if(!Validation::validateSearchKeyword($search)) {
                $this->redirect('product');
            }
            $products = $productModel->searchProducts($search);
            $pageTitle = 'Search Results for: ' . htmlspecialchars($search);
        } else {
            $products = $productModel->getAllProducts(100); 
            $pageTitle = 'All Products';
        }
        
        $data = [
            'title' => $pageTitle,
            'products' => $products ?? [],
            'productModel' => $productModel,
            'cartCount' => $cartCount
        ];
        
        $this->view('products/index', $data);
    }
    
    public function detail($id) {
        if(!Validation::validatePositiveInteger($id)) {
            $this->redirect('product');
        }
        
        $productModel = $this->model('Product');
        $product = $productModel->getProductById($id);
        
        if(!$product) {
            $this->redirect('product');
        }
        
        $cartCount = 0;
        if(isset($_SESSION['user_id'])) {
            $cartModel = $this->model('Cart');
            $cartCount = $cartModel->getCartCount($_SESSION['user_id']);
        }
        
        $data = [
            'title' => $product['product_name'] ?? 'Product',
            'product' => $product,
            'productModel' => $productModel,
            'cartCount' => $cartCount
        ];
        
        $this->view('products/detail', $data);
    }
}
?>

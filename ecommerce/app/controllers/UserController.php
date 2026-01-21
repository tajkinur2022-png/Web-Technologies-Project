<?php
class UserController extends Controller {
    
    public function login() {
        // Redirect if already logged in
        if(isset($_SESSION['user_id'])) {
            $this->redirect('home');
        }
        
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Verify CSRF token
            if(!CSRF::verify($_POST['csrf_token'] ?? null)) {
                $this->json(['success' => false, 'message' => 'Security token validation failed']);
            }
            
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            // Basic validation
            if(empty($username) || empty($password)) {
                $data = [
                    'title' => 'Login',
                    'error' => 'Username and password are required',
                    'cartCount' => 0
                ];
                $this->view('user/login', $data);
                return;
            }
            
            $userModel = $this->model('User');
            $user = $userModel->login($username, $password);
            
            if($user) {
                $_SESSION['user_id'] = $user['user_id'] ?? null;
                $_SESSION['username'] = $user['username'] ?? null;
                $_SESSION['full_name'] = $user['full_name'] ?? null;
                
                $this->redirect('home');
            } else {
                $data = [
                    'title' => 'Login',
                    'error' => 'Invalid username or password',
                    'cartCount' => 0
                ];
                $this->view('user/login', $data);
            }
        } else {
            $data = [
                'title' => 'Login',
                'cartCount' => 0
            ];
            $this->view('user/login', $data);
        }
    }
    
    public function register() {
        // Redirect if already logged in
        if(isset($_SESSION['user_id'])) {
            $this->redirect('home');
        }
        
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Verify CSRF token
            if(!CSRF::verify($_POST['csrf_token'] ?? null)) {
                $this->json(['success' => false, 'message' => 'Security token validation failed']);
            }
            
            $userData = [
                'username' => $_POST['username'] ?? '',
                'email' => $_POST['email'] ?? '',
                'password' => $_POST['password'] ?? '',
                'full_name' => $_POST['full_name'] ?? '',
                'phone' => $_POST['phone'] ?? ''
            ];
            
            // Validate input
            $errors = [];
            
            if(empty($userData['username'])) {
                $errors[] = 'Username is required';
            } elseif(!Validation::validateUsername($userData['username'])) {
                $errors[] = 'Username must be 3-20 characters (alphanumeric and underscore only)';
            }
            
            if(empty($userData['email'])) {
                $errors[] = 'Email is required';
            } elseif(!Validation::validateEmail($userData['email'])) {
                $errors[] = 'Please enter a valid email address';
            }
            
            if(empty($userData['password'])) {
                $errors[] = 'Password is required';
            } elseif(!Validation::validatePassword($userData['password'])) {
                $errors[] = 'Password must be at least 6 characters';
            }
            
            if(empty($userData['full_name'])) {
                $errors[] = 'Full name is required';
            }
            
            if(!empty($userData['phone']) && !Validation::validatePhone($userData['phone'])) {
                $errors[] = 'Phone number must be 10-15 digits';
            }
            
            // Check for existing user
            if(empty($errors)) {
                $userModel = $this->model('User');
                
                if($userModel->usernameExists($userData['username'])) {
                    $errors[] = 'Username already exists';
                }
                
                if($userModel->emailExists($userData['email'])) {
                    $errors[] = 'Email already registered';
                }
            }
            
            if(empty($errors)) {
                $userModel = $this->model('User');
                $result = $userModel->register($userData);
                
                if($result) {
                    $data = [
                        'title' => 'Login',
                        'success' => 'Registration successful! Please login.',
                        'cartCount' => 0
                    ];
                    $this->view('user/login', $data);
                } else {
                    $errors[] = 'Registration failed. Please try again.';
                }
            }
            
            if(!empty($errors)) {
                $data = [
                    'title' => 'Register',
                    'errors' => $errors,
                    'cartCount' => 0,
                    'old_data' => [
                        'username' => htmlspecialchars($userData['username']),
                        'email' => htmlspecialchars($userData['email']),
                        'full_name' => htmlspecialchars($userData['full_name']),
                        'phone' => htmlspecialchars($userData['phone'])
                    ]
                ];
                $this->view('user/register', $data);
            }
        } else {
            $data = [
                'title' => 'Register',
                'cartCount' => 0
            ];
            $this->view('user/register', $data);
        }
    }
    
    public function logout() {
        session_destroy();
        $this->redirect('home');
    }
    
    public function profile() {
        if(!isset($_SESSION['user_id'])) {
            $this->redirect('user/login');
        }
        
        $userModel = $this->model('User');
        $orderModel = $this->model('Order');
        $cartModel = $this->model('Cart');
        
        $user = $userModel->getUserById($_SESSION['user_id']);
        $orders = $orderModel->getUserOrders($_SESSION['user_id']) ?? [];
        $cartCount = $cartModel->getCartCount($_SESSION['user_id']) ?? 0;
        
        if(!$user) {
            session_destroy();
            $this->redirect('user/login');
        }
        
        $data = [
            'title' => 'My Profile',
            'user' => $user,
            'orders' => $orders,
            'cartCount' => $cartCount
        ];
        
        $this->view('user/profile', $data);
    }
}
?>

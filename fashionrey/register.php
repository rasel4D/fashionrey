<?php
require_once 'includes/init.php';

if(isset($_SESSION['user_id'])) {
    header('Location: account.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'config/database.php';
    $database = new Database();
    $db = $database->getConnection();

    // Validate form data
    if (empty($_POST['email'])) {
        $errors[] = "Email is required";
    }
    if (empty($_POST['password'])) {
        $errors[] = "Password is required";
    }
    if ($_POST['password'] !== $_POST['confirm_password']) {
        $errors[] = "Passwords do not match";
    }
    if (empty($_POST['first_name'])) {
        $errors[] = "First name is required";
    }
    if (empty($_POST['last_name'])) {
        $errors[] = "Last name is required";
    }

    if (empty($errors)) {
        $email = $_POST['email'];
        $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];

        // Check if email exists
        $check_query = "SELECT user_id FROM users WHERE email = ?";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->execute([$email]);

        if ($check_stmt->rowCount() > 0) {
            $errors[] = "Email already exists";
        } else {
            // Insert new user
            $insert_query = "INSERT INTO users (email, password_hash, first_name, last_name) VALUES (?, ?, ?, ?)";
            $insert_stmt = $db->prepare($insert_query);
            
            if ($insert_stmt->execute([$email, $password_hash, $first_name, $last_name])) {
                $_SESSION['success_message'] = "Registration successful! Please login.";
                header('Location: login.php');
                exit;
            } else {
                // Debug information
                error_log("Registration failed: " . print_r($insert_stmt->errorInfo(), true));
                $errors[] = "Registration failed. Please try again.";
            }
        }
    }
}

require_once 'includes/header.php';
?>

<div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
            Create your account
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
            Already have an account?
            <a href="login.php" class="font-medium text-royal hover:text-royal-dark">
                Sign in
            </a>
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
            <?php if(!empty($errors)): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                    <p class="font-medium">Please fix the following errors:</p>
                    <ul class="mt-2 list-disc list-inside">
                        <?php foreach($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form class="space-y-6" action="register.php" method="POST">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="first_name" class="block text-sm font-medium text-gray-700">
                            First Name
                        </label>
                        <input type="text" id="first_name" name="first_name" required 
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 
                                      focus:outline-none focus:ring-royal focus:border-royal sm:text-sm">
                    </div>
                    <div>
                        <label for="last_name" class="block text-sm font-medium text-gray-700">
                            Last Name
                        </label>
                        <input type="text" id="last_name" name="last_name" required 
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 
                                      focus:outline-none focus:ring-royal focus:border-royal sm:text-sm">
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">
                        Email address
                    </label>
                    <input type="email" id="email" name="email" required 
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 
                                  focus:outline-none focus:ring-royal focus:border-royal sm:text-sm">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">
                        Password
                    </label>
                    <input type="password" id="password" name="password" required 
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 
                                  focus:outline-none focus:ring-royal focus:border-royal sm:text-sm">
                </div>

                <div>
                    <label for="confirm_password" class="block text-sm font-medium text-gray-700">
                        Confirm Password
                    </label>
                    <input type="password" id="confirm_password" name="confirm_password" required 
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 
                                  focus:outline-none focus:ring-royal focus:border-royal sm:text-sm">
                </div>

                <div>
                    <button type="submit" 
                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md 
                                   shadow-sm text-sm font-medium text-white bg-royal hover:bg-royal-dark 
                                   focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-royal">
                        Create Account
                    </button>
                </div>
            </form>

            <!-- Social Login Section -->
            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-500">Or continue with</span>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-2 gap-3">
                    <!-- Google Login Button -->
                    <a href="#" 
                       class="flex items-center justify-center px-4 py-2 border border-gray-300 
                              rounded-md shadow-sm text-sm font-medium text-gray-700 
                              bg-white hover:bg-gray-50 transition-colors">
                        <img src="https://www.svgrepo.com/show/475656/google-color.svg" 
                             alt="Google Logo" 
                             class="h-5 w-5 mr-2">
                        Google
                    </a>

                    <!-- Facebook Login Button -->
                    <a href="#" 
                       class="flex items-center justify-center px-4 py-2 border border-gray-300 
                              rounded-md shadow-sm text-sm font-medium text-gray-700 
                              bg-white hover:bg-gray-50 transition-colors">
                        <svg class="h-5 w-5 mr-2 text-[#1877F2]" 
                             fill="currentColor" 
                             viewBox="0 0 24 24" 
                             aria-hidden="true">
                            <path fill-rule="evenodd" 
                                  d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" 
                                  clip-rule="evenodd" />
                        </svg>
                        Facebook
                    </a>
                </div>

                <!-- Terms and Privacy Notice -->
                <p class="mt-6 text-xs text-center text-gray-600">
                    By continuing, you agree to our 
                    <a href="#" class="text-royal hover:underline">Terms of Service</a> and 
                    <a href="#" class="text-royal hover:underline">Privacy Policy</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?> 
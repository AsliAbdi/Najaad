<?php
// Authentication Controller

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Core\EmailService;
use App\Models\User;
use App\Models\Role;
use App\Models\AuditLog;

class AuthController extends Controller {
    private User $userModel;
    private Role $roleModel;

    public function __construct() {
        Session::start();
        $this->userModel = new User();
        $this->roleModel = new Role();
    }

    /**
     * Handles User Login (GET & POST)
     */
    public function login(): void {
        // If already logged in, redirect to dashboard
        if (Session::has('user_id')) {
            $this->redirect('/dashboard');
        }

        $error = null;
        $success = null;

        // Session timeout alert check
        if (Request::get('timeout') === '1') {
            $error = "Your session expired due to inactivity. Please log in again.";
        }
        if (Request::get('registered') === '1') {
            $success = "Registration request submitted! Your account is pending approval, and the administrator has been notified.";
        }

        if (Request::isPost()) {
            $username = Request::post('username');
            $password = Request::post('password');

            if (empty($username) || empty($password)) {
                $error = "Please fill in all fields.";
            } else {
                $auth = $this->userModel->authenticate($username, $password);

                if ($auth['success']) {
                    $user = $auth['user'];
                    
                    // Prevent session fixation
                    Session::regenerate();
                    
                    // Set session details
                    Session::set('user_id', $user['id']);
                    Session::set('username', $user['username']);
                    Session::set('full_name', $user['full_name']);
                    Session::set('role_name', $user['role_name']);
                    Session::set('role_display', $user['role_display']);
                    Session::set('last_activity', time());

                    // Log audit trail
                    AuditLog::log($user['id'], 'USER_LOGIN_SUCCESS', "User {$username} logged in successfully.");

                    $this->redirect('/dashboard');
                } else {
                    $error = $auth['message'];
                    AuditLog::log(null, 'USER_LOGIN_FAILURE', "Failed login attempt for username '{$username}'. Reason: {$error}");
                }
            }
        }

        $this->view('auth/login', [
            'error' => $error,
            'success' => $success,
            'title' => 'Login | INLAPMS Portal'
        ]);
    }

    /**
     * Handles Registration requests (GET & POST)
     */
    public function register(): void {
        if (Session::has('user_id')) {
            $this->redirect('/dashboard');
        }

        $roles = $this->roleModel->getAll();
        $errors = [];
        $oldInput = [];

        if (Request::isPost()) {
            $username = Request::post('username');
            $email = Request::post('email');
            $fullName = Request::post('full_name');
            $password = Request::post('password');
            $confirmPassword = Request::post('confirm_password');
            $roleId = intval(Request::post('role_id'));

            // Store old inputs for repopulating
            $oldInput = [
                'username'  => $username,
                'email'     => $email,
                'full_name' => $fullName,
                'role_id'   => $roleId
            ];

            // Validation
            if (empty($username) || empty($email) || empty($fullName) || empty($password) || empty($roleId)) {
                $errors[] = "All fields are required.";
            }
            if ($password !== $confirmPassword) {
                $errors[] = "Passwords do not match.";
            }
            if (strlen($password) < 8) {
                $errors[] = "Password must be at least 8 characters long.";
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Please enter a valid email address.";
            }

            // Check if username or email already exists
            if (empty($errors)) {
                if ($this->userModel->findByUsername($username)) {
                    $errors[] = "Username is already taken.";
                }
                if ($this->userModel->findByEmail($email)) {
                    $errors[] = "Email is already registered.";
                }
            }

            // Register User
            if (empty($errors)) {
                $userData = [
                    'username'  => $username,
                    'email'     => $email,
                    'full_name' => $fullName,
                    'password'  => $password,
                    'role_id'   => $roleId,
                    'status'    => 'pending' // Enforces pending status
                ];

                $newUser = $this->userModel->create($userData);

                if ($newUser) {
                    // Log Registration Request in Audit Logs
                    AuditLog::log(null, 'USER_REGISTRATION_REQUEST', "Registration request submitted by {$fullName} ({$username}) for role ID {$roleId}.");

                    // Send Email Notification to Super Admin
                    EmailService::sendAdminRegistrationNotification($newUser);

                    $this->redirect('/login?registered=1');
                } else {
                    $errors[] = "Registration failed. Please try again.";
                }
            }
        }

        $this->view('auth/register', [
            'roles' => $roles,
            'errors' => $errors,
            'old' => $oldInput,
            'title' => 'Request Account | INLAPMS Portal'
        ]);
    }

    /**
     * Handles User Logout
     */
    public function logout(): void {
        if (Session::has('user_id')) {
            $userId = Session::get('user_id');
            $username = Session::get('username');
            AuditLog::log($userId, 'USER_LOGOUT', "User {$username} logged out.");
        }
        
        Session::destroy();
        $this->redirect('/login');
    }
}

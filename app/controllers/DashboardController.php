<?php
// Dashboard Controller

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Core\EmailService;
use App\Models\User;
use App\Models\AuditLog;

class DashboardController extends Controller {
    private User $userModel;

    public function __construct() {
        Session::start();
        $this->userModel = new User();
    }

    /**
     * Renders role-specific Dashboard
     */
    public function index(): void {
        $role = Session::get('role_name');
        $data = [
            'fullName'   => Session::get('full_name'),
            'username'   => Session::get('username'),
            'roleDisplay'=> Session::get('role_display'),
            'title'      => 'Dashboard | INLAPMS'
        ];

        // Specific data fetching based on roles
        if ($role === 'super_admin') {
            $data['pendingUsers'] = $this->userModel->getPendingUsers();
            $data['recentLogs']   = AuditLog::getRecentLogs(10);
            $data['msgSuccess']   = null;
            $data['msgError']     = null;

            if (Request::get('approved') === '1') {
                $data['msgSuccess'] = "User registration has been approved successfully, and they have been notified by email.";
            } elseif (Request::get('rejected') === '1') {
                $data['msgSuccess'] = "User registration has been rejected successfully, and they have been notified by email.";
            } elseif (Request::get('err') === '1') {
                $data['msgError'] = "An error occurred. User not found.";
            }

            $this->view('dashboard/super_admin', $data);
        } else {
            // Render specific dashboard views for other roles
            $this->view("dashboard/{$role}", $data);
        }
    }

    /**
     * Approves a pending user registration
     */
    public function approve(): void {
        if (!Request::isPost()) {
            $this->redirect('/dashboard');
        }

        $userId = intval(Request::post('user_id'));
        $targetUser = $this->userModel->findById($userId);

        if (!$targetUser) {
            $this->redirect('/dashboard?err=1');
        }

        // Update status to active
        $success = $this->userModel->updateStatus($userId, 'active');

        if ($success) {
            $adminName = Session::get('full_name');
            $adminId   = Session::get('user_id');
            
            // Log Event
            AuditLog::log($adminId, 'USER_APPROVAL_SUCCESS', "Administrator {$adminName} approved account for {$targetUser['full_name']} ({$targetUser['username']}).");

            // Send Confirmation Email to the user
            EmailService::sendUserApprovalNotification($targetUser);

            $this->redirect('/dashboard?approved=1');
        } else {
            $this->redirect('/dashboard?err=1');
        }
    }

    /**
     * Rejects a pending user registration
     */
    public function reject(): void {
        if (!Request::isPost()) {
            $this->redirect('/dashboard');
        }

        $userId = intval(Request::post('user_id'));
        $targetUser = $this->userModel->findById($userId);

        if (!$targetUser) {
            $this->redirect('/dashboard?err=1');
        }

        // Update status to rejected
        $success = $this->userModel->updateStatus($userId, 'rejected');

        if ($success) {
            $adminName = Session::get('full_name');
            $adminId   = Session::get('user_id');
            
            // Log Event
            AuditLog::log($adminId, 'USER_REJECTION_SUCCESS', "Administrator {$adminName} rejected account for {$targetUser['full_name']} ({$targetUser['username']}).");

            // Send rejection email to user
            EmailService::sendUserRejectionNotification($targetUser);

            $this->redirect('/dashboard?rejected=1');
        } else {
            $this->redirect('/dashboard?err=1');
        }
    }
}

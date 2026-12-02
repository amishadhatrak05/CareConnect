<?php
/**
 * AuthController
 *
 * Handles registration (with secure role provisioning), email/password login,
 * database-authoritative role redirection, and CSRF-protected logout.
 */

declare(strict_types=1);

require_once BASE_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'auth.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'User.php';
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'SystemLog.php';

class AuthController
{
    public function showLogin(): void
    {
        $user = currentUser();
        if ($user !== null) {
            redirectToDashboard($user['role']);
        }

        renderView('auth/login', [
            'pageTitle' => 'Sign In – CareConnect',
        ], null);
    }

    public function login(): void
    {
        verifyCsrf();

        $email    = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');

        setOldInput(['email' => $email]);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            setFlash('danger', 'Please enter a valid email address and password.');
            redirect('/login');
        }

        $user = User::findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            SystemLog::record(
                $user['id'] ?? null,
                'warning',
                'AUTH_LOGIN_FAILED',
                'Failed login attempt for email: ' . $email
            );
            setFlash('danger', 'Invalid email or password.');
            redirect('/login');
        }

        if ((int) $user['is_active'] !== 1) {
            SystemLog::record(
                (int) $user['id'],
                'warning',
                'AUTH_INACTIVE_BLOCKED',
                'Blocked sign-in for inactive account: ' . $email
            );
            setFlash('danger', 'Your account is currently deactivated. Please contact the clinic administrator.');
            redirect('/login');
        }

        // Authoritative role comes exclusively from the database record
        loginUser($user);
        clearOldInput();

        SystemLog::record(
            (int) $user['id'],
            'info',
            'AUTH_LOGIN_SUCCESS',
            sprintf('User %s (%s) signed in.', $user['email'], $user['role'])
        );

        setFlash('success', 'Welcome back, ' . $user['full_name'] . '!');
        redirectToDashboard((string) $user['role']);
    }

    public function showRegister(): void
    {
        $user = currentUser();
        if ($user !== null) {
            redirectToDashboard($user['role']);
        }

        renderView('auth/register', [
            'pageTitle' => 'Create Account – CareConnect',
        ], null);
    }

    public function register(): void
    {
        verifyCsrf();

        $fullName        = trim((string) ($_POST['full_name'] ?? ''));
        $email           = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password        = (string) ($_POST['password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');
        $role            = trim((string) ($_POST['role'] ?? 'patient'));
        $inviteCode      = trim((string) ($_POST['provisioning_code'] ?? ''));
        $specialty       = trim((string) ($_POST['specialty'] ?? 'General Medicine'));

        setOldInput([
            'full_name' => $fullName,
            'email'     => $email,
            'role'      => $role,
            'specialty' => $specialty,
        ]);

        $errors = [];
        if (mb_strlen($fullName) < 2 || mb_strlen($fullName) > 120) {
            $errors[] = 'Full name must be between 2 and 120 characters.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please provide a valid email address.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        }
        if ($password !== $confirmPassword) {
            $errors[] = 'Password and confirmation password do not match.';
        }
        if (!in_array($role, ['patient', 'doctor', 'admin'], true)) {
            $errors[] = 'Invalid account role selected.';
        }

        // Secure role provisioning: prevent unverified public escalation to doctor/admin
        if ($role === 'doctor') {
            $expectedDocCode = (string) env('DOCTOR_INVITE_CODE', '');
            if ($expectedDocCode === '' || $inviteCode === '' || !hash_equals($expectedDocCode, $inviteCode)) {
                SystemLog::record(null, 'warning', 'ROLE_PROVISION_DENIED', 'Invalid doctor provisioning code for ' . $email);
                $errors[] = 'A valid Doctor provisioning code is required to register as a Doctor.';
            }
            if ($specialty === '') {
                $errors[] = 'Please specify your medical specialty.';
            }
        } elseif ($role === 'admin') {
            $expectedAdminCode = (string) env('ADMIN_INVITE_CODE', '');
            if ($expectedAdminCode === '' || $inviteCode === '' || !hash_equals($expectedAdminCode, $inviteCode)) {
                SystemLog::record(null, 'warning', 'ROLE_PROVISION_DENIED', 'Invalid admin provisioning code for ' . $email);
                $errors[] = 'A valid Admin provisioning code is required to register as an Admin.';
            }
        }

        if (empty($errors) && User::emailExists($email)) {
            $errors[] = 'An account with this email address already exists.';
        }

        if (!empty($errors)) {
            setFlash('danger', implode(' ', $errors));
            redirect('/register');
        }

        try {
            User::register($fullName, $email, $password, $role, [
                'specialty' => $specialty,
            ]);
            clearOldInput();
            setFlash('success', 'Account created successfully! Please sign in with your credentials.');
            redirect('/login');
        } catch (Throwable $ex) {
            appLog('error', 'Registration failed: ' . $ex->getMessage());
            setFlash('danger', 'Unable to complete registration right now. Please try again.');
            redirect('/register');
        }
    }

    public function logout(): void
    {
        verifyCsrf();
        $user = currentUser();
        if ($user !== null) {
            SystemLog::record(
                (int) $user['id'],
                'info',
                'AUTH_LOGOUT',
                sprintf('User %s signed out.', $user['email'])
            );
        }

        logoutUser();
        setFlash('success', 'You have been signed out securely.');
        redirect('/login');
    }
}

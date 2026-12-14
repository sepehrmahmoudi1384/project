<?php

namespace Auth;

use database\Database;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class Auth
{
    protected function redirect(string $url)
    {
        header("Location: " . (trim(BASE_URL, '/ ') . '/' . trim($url, '/ ')));
        exit;
    }

    protected function redirectBack()
    {
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    }

    private function hash(string $password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    private function sendMail(
        string $emailAddress,
        string $subject,
        string $body
    ) {
        $mail = new PHPMailer(true);

        try {
            //Server settings
            $mail->SMTPDebug = SMTP::DEBUG_OFF;
            $mail->CharSet = "UTF-8";
            $mail->isSMTP();
            $mail->Host       = MAIL_HOST;
            $mail->SMTPAuth   = SMTP_AUTH;
            $mail->Username   = MAIL_USERNAME;
            $mail->Password   = MAIL_PASSWORD;
            $mail->SMTPSecure = 'tls';
            $mail->Port       = MAIL_PORT;

            //Recipients
            $mail->setFrom(SENDER_MAIL, SENDER_NAME);
            $mail->addAddress($emailAddress);

            //Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $body;

            $result = $mail->send();
            return $result;
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
            return false;
        }
    }

    public function random()
    {
        return bin2hex(random_bytes(32));
    }

    public function activationMessage(
        string $username,
        string $verifyToken
    ) {
        $message = '
        <h1>فعالسازی حساب کاربری</h1>
        <p>' . $username . ' عزیز لطفا برای فعالسازی حساب کاربری خود روی لینک زیر کلیک نمایید</p>
        <div>
            <a href="' . url("activation/$verifyToken") . '">فعالسازی حساب</a>
        </div>';
        return $message;
    }

    public function register()
    {
        require_once BASE_PATH . '/template/auth/register.php';
    }

    public function registerStore(array $request)
    {
        if (
            empty($request['email']) ||
            empty($request['username']) ||
            empty($request['password'])
        ) {
            flash('register_error', "all fields are required");
            $this->redirectBack();
        } elseif (strlen($request['password']) < 8) {
            flash('register_error', "password must have at least 8 characters");
            $this->redirectBack();
        } elseif (!filter_var($request['email'], FILTER_VALIDATE_EMAIL)) {
            flash('register_error', "email is not in valid format");
            $this->redirectBack();
        } else {
            // check if user not exists before
            $db = new Database;
            $user = $db
                ->select(
                    'SELECT * FROM users WHERE email=?',
                    [$request['email']]
                )
                ->fetch();

            if ($user != null) {
                flash('register_error', "a user already exists with this email");
                $this->redirectBack();
            }

            $randomToken = $this->random();
            $activationMessage = $this->activationMessage($request['username'], $randomToken);

            $result = $this->sendMail(
                $request['email'],
                'فعالسازی حساب کاربری',
                $activationMessage
            );

            if ($result) {
                $request['verify_token'] = $randomToken;
                $request['password'] = $this->hash($request['password']);
                $db->insert('users', array_keys($request), $request);
                $this->redirect('login');
            } else {
                flash('register_error', "cannot send activation email");
                $this->redirectBack();
            }
        }
    }

    function activation(string $verifyToken)
    {
        $db = new Database;
        $user = $db
            ->select(
                "SELECT * FROM users WHERE verify_token=? AND is_active = 0",
                [$verifyToken]
            )
            ->fetch();

        if (!$user) {
            $this->redirect('login');
        }

        $db->update('users', $user['id'], ['is_active'], [1]);
        $this->redirect('login');
    }

    function login()
    {
        if (isset($_SESSION['user'])) {
            $this->redirect('admin');
        }

        require_once BASE_PATH . '/template/auth/login.php';
    }

    function checkLogin(array $request)
    {
        if (
            empty($request['email']) ||
            empty($request['password'])
        ) {
            flash('login_error', 'all fields are required');
            $this->redirectBack();
        } else {
            $db = new Database;
            $user = $db
                ->select(
                    "SELECT * FROM users WHERE email=?",
                    [$request['email']]
                )
                ->fetch();

            if (!$user) {
                flash('login_error', "user with this info not found");
                $this->redirectBack();
            }

            if ($user['is_active'] !== 1) {
                flash('login_error', "user is not actived");
                $this->redirectBack();
            }

            if (
                !password_verify($request['password'], $user['password'])
            ) {
                flash('login_error', "user with this info not found");
                $this->redirectBack();
            }

            $_SESSION['user'] = $user['id'];
            $http_referer = str_replace(BASE_URL, '', $_SESSION['http_referer']);
            unset($_SESSION['http_referer']);

            if (!empty($http_referer)) {
                $this->redirect($http_referer);
            } else {
                $this->redirect('admin');
            }
        }
    }

    public function checkAdmin()
    {
        if (!isset($_SESSION['user'])) {
            $this->redirect('home');
        }

        $db = new Database;
        $user = $db
            ->select(
                "SELECT * FROM users WHERE id=?",
                [$_SESSION['user']]
            )
            ->fetch();

        if (!$user) {
            $this->redirect('home');
        }

        if ($user['permission'] !== 'admin') {
            $http_referer = str_replace(BASE_URL, '', $_SESSION['http_referer']);
            unset($_SESSION['http_referer']);

            if (!empty($http_referer)) {
                $this->redirect($http_referer);
            } else {
                $this->redirect('home');
            }
        }
    }

    public function logout()
    {
        if (isset($_SESSION['user'])) {
            unset($_SESSION['user']);
            session_destroy();
        }

        $this->redirect('login');
    }

    public function forgot()
    {
        require_once BASE_PATH . '/template/auth/forgot.php';
    }

    public function forgotMessage(
        string $username,
        string $forgotToken
    ) {
        $message = '
        <h1>بازیابی کلمه عبور حساب کاربری</h1>
        <p>' . $username . ' عزیز لطفا برای بازیابی کلمه عبور حساب کاربری خود روی لینک زیر کلیک نمایید</p>
        <div>
            <a href="' . url("reset-password-form/$forgotToken") . '">بازیابی کلمه عبور</a>
        </div>';
        return $message;
    }

    public function forgotRequest($request)
    {
        if (empty($request['email'])) {
            flash("forgot_error", "email field is required");
            $this->redirectBack();
        }

        if (!filter_var($request['email'], FILTER_VALIDATE_EMAIL)) {
            flash("forgot_error", "email is not in correct format ");
            $this->redirectBack();
        }

        $db = new Database;
        $user = $db
            ->select("SELECT * FROM users WHERE email=?", [$request['email']])
            ->fetch();

        if (!$user) {
            flash("forgot_error", "user with this email not exists");
            $this->redirectBack();
        }

        if ($user['is_active'] !== 1) {
            flash("forgot_error", "user is not actived");
            $this->redirectBack();
        }

        $randomToken = $this->random();
        $forgotMessage = $this->forgotMessage($user['username'], $randomToken);
        $result = $this->sendMail($request['email'], 'فراموشی کلمه عبور', $forgotMessage);

        if ($result) {
            $db->update(
                'users',
                $user['id'],
                ['forgot_token', 'forgot_token_expire'],
                [$randomToken, date('Y-m-d H:i:s', strtotime('+15 minutes'))]
            );
            $this->redirect('login');
        } else {
            flash("forgot_error", "email is not sent");
            $this->redirectBack();
        }
    }

    public function resetPasswordForm($forgotToken)
    {
        require_once BASE_PATH . '/template/auth/reset-password.php';
    }

    public function resetPassword($request, $forgotToken)
    {
        if (!isset($request['password'])) {
            flash('reset_error', 'password field is required');
            $this->redirectBack();
        }
        if (strlen($request['password']) < 8) {
            flash('reset_error', 'password field must be at least 8 characters');
            $this->redirectBack();
        }

        $db = new Database;
        $user = $db
            ->select("SELECT * FROM users WHERE forgot_token=?", [$forgotToken])
            ->fetch();

        if (!$user) {
            flash('reset_error', 'user not found');
            $this->redirectBack();
        }

        if ($user['forgot_token_expire'] < date('Y-m-d H:i:s')) {
            flash('reset_error', 'your password reset request is expired');
            $this->redirectBack();
        }

        $db->update(
            'users',
            $user['id'],
            ['password'],
            [$this->hash($request['password'])]
        );
        $this->redirect('login');
    }
}

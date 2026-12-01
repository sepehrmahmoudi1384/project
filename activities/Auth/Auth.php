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
            $mail->SMTPDebug = SMTP::DEBUG_OFF;                      //Enable verbose debug output
            $mail->CharSet = "UTF-8";
            $mail->isSMTP();                                            //Send using SMTP
            $mail->Host       = MAIL_HOST;                     //Set the SMTP server to send through
            $mail->SMTPAuth   = SMTP_AUTH;                                   //Enable SMTP authentication
            $mail->Username   = MAIL_USERNAME;                     //SMTP username
            $mail->Password   = MAIL_PASSWORD;                               //SMTP password
            $mail->SMTPSecure = 'tls';            //Enable implicit TLS encryption
            $mail->Port       = MAIL_PORT;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

            //Recipients
            $mail->setFrom(SENDER_MAIL, SENDER_NAME);
            $mail->addAddress($emailAddress);

            //Content
            $mail->isHTML(true);                                  //Set email format to HTML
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
            $this->redirectBack();
        } elseif (strlen($request['password']) < 8) {
            $this->redirectBack();
        } elseif (!filter_var($request['email'], FILTER_VALIDATE_EMAIL)) {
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
}

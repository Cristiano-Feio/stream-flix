<?php

namespace App\Service;

use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;
use Psr\Log\LoggerInterface;

class EmailService
{
    public function __construct(
        private MailerInterface $mailer,
        private LoggerInterface $logger,
    ) {}

    public function sendVerificationEmail(string $to, string $token): void
    {
        $verifyUrl = "http://localhost:8081/api/auth/verify?token=" . $token;

        $html = $this->buildVerificationTemplate($verifyUrl);

        $email = (new Email())
            ->from(new Address('noreplystreamflix@gmail.com', 'Streamflix'))
            ->replyTo('noreply@streamflix.com')
            ->to($to)
            ->subject('Verify your StreamFlix account')
            ->html($html)
            ->text("Verify your email at: {$verifyUrl}");

        $this->sendEmail($email, "Verification email sent to: {$to}", "Verification URL: {$verifyUrl}");
    }

    public function sendPasswordResetEmail(string $to, string $resetUrl): void
    {
        $html = $this->buildPasswordResetTemplate($resetUrl);

        $email = (new Email())
            ->from(new Address('noreplystreamflix@gmail.com', 'Streamflix'))
            ->replyTo('noreply@streamflix.com')
            ->to($to)
            ->subject('Reset your StreamFlix password')
            ->html($html)
            ->text("Reset your password at: {$resetUrl}");

        $this->sendEmail($email, "Password reset email sent to: {$to}", "Reset URL: {$resetUrl}");
    }

    public function sendInvitationEmail(string $to, string $inviterEmail, int $invitationId): void
    {
        $signupUrl = "http://localhost:8081/signup?invite=" . $invitationId;

        $html = $this->buildInvitationTemplate($inviterEmail, $signupUrl);

        $email = (new Email())
            ->from(new Address('noreplystreamflix@gmail.com', 'Streamflix'))
            ->replyTo('noreply@streamflix.com')
            ->to($to)
            ->subject("{$inviterEmail} invited you to StreamFlix!")
            ->html($html)
            ->text("{$inviterEmail} invited you to StreamFlix! Sign up at: {$signupUrl}");

        $this->sendEmail($email, "Invitation sent to: {$to}", "Invitation URL: {$signupUrl}");
    }

    private function sendEmail(Email $email, string $successMessage, string $fallbackMessage): void
    {
        try {
            $this->mailer->send($email);
            $this->logger->info($successMessage);
        } catch (\Exception $e) {
            $this->logger->error("Email failed: " . $e->getMessage());
            $this->logger->info($fallbackMessage);
        }
    }

    private function buildVerificationTemplate(string $verifyUrl): string
    {
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #E50914; margin: 0 0 20px; font-size: 28px; }
        .button { display: inline-block; padding: 14px 28px; background: #E50914; color: white; text-decoration: none; border-radius: 4px; font-weight: bold; margin: 20px 0; }
        .button:hover { background: #b20710; }
        .code-box { background: #f4f4f4; padding: 15px; border-radius: 4px; font-family: monospace; word-break: break-all; margin: 15px 0; font-size: 12px; }
        .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 12px; color: #999; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to StreamFlix!</h1>
        <p>Thank you for registering. Please verify your email address to activate your account.</p>
        <p style="text-align: center;">
            <a href="{$verifyUrl}" class="button">Verify Email Address</a>
        </p>
        <p><strong>Or copy this link:</strong></p>
        <div class="code-box">{$verifyUrl}</div>
        <p class="footer">This link expires in 24 hours.<br>If you didn't create a StreamFlix account, please ignore this email.</p>
    </div>
</body>
</html>
HTML;
    }

    private function buildPasswordResetTemplate(string $resetUrl): string
    {
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #E50914; margin: 0 0 20px; font-size: 28px; }
        .button { display: inline-block; padding: 14px 28px; background: #E50914; color: white; text-decoration: none; border-radius: 4px; font-weight: bold; margin: 20px 0; }
        .warning { background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; margin: 20px 0; border-radius: 4px; }
        .code-box { background: #f4f4f4; padding: 15px; border-radius: 4px; font-family: monospace; word-break: break-all; margin: 15px 0; font-size: 12px; }
        .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 12px; color: #999; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Reset Your Password</h1>
        <p>You requested to reset your StreamFlix password. Click the button below to continue:</p>
        <p style="text-align: center;">
            <a href="{$resetUrl}" class="button">Reset Password</a>
        </p>
        <p><strong>Or copy this link:</strong></p>
        <div class="code-box">{$resetUrl}</div>
        <div class="warning">
            <strong>Security Notice:</strong><br>
            This link expires in 1 hour. If you didn't request this, ignore this email.
        </div>
        <p class="footer">StreamFlix Security Team</p>
    </div>
</body>
</html>
HTML;
    }

    private function buildInvitationTemplate(string $inviterEmail, string $signupUrl): string
    {
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #E50914; margin: 0 0 20px; font-size: 28px; }
        .button { display: inline-block; padding: 14px 28px; background: #E50914; color: white; text-decoration: none; border-radius: 4px; font-weight: bold; margin: 20px 0; }
        .highlight { background: #d4edda; padding: 15px; border-left: 4px solid #28a745; margin: 20px 0; border-radius: 4px; color: #155724; }
        .code-box { background: #f4f4f4; padding: 15px; border-radius: 4px; font-family: monospace; word-break: break-all; margin: 15px 0; font-size: 12px; }
        .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 12px; color: #999; }
    </style>
</head>
<body>
    <div class="container">
        <h1>You're Invited to StreamFlix!</h1>
        <p><strong>{$inviterEmail}</strong> has invited you to join StreamFlix.</p>
        <div class="highlight">
            <strong>Special Offer:</strong> Sign up now and you BOTH get <strong>10% off</strong> for 2 months!
        </div>
        <p style="text-align: center;">
            <a href="{$signupUrl}" class="button">Accept Invitation</a>
        </p>
        <p><strong>Or copy this link:</strong></p>
        <div class="code-box">{$signupUrl}</div>
        <p class="footer">Enjoy unlimited movies and series!<br>This invitation expires in 30 days.</p>
    </div>
</body>
</html>
HTML;
    }
}

<?php
declare(strict_types=1);

interface NotificationInterface
{
    public const MAX_LENGTH = 250;

    public function send(string $recipient, string $message): bool;
    public function getChannelName(): string;
    // Причина последней ошибки (нужна для отчёта)
    public function getLastError(): string;
}

class EmailNotification implements NotificationInterface
{
    private string $error = '';

    public function send(string $recipient, string $message): bool
    {
        $this->error = '';
        if (!str_contains($recipient, '@')) {
            $this->error = 'в адресе нет символа @';
            return false;
        }
        if (mb_strlen($message) > self::MAX_LENGTH) {
            $this->error = 'сообщение длиннее ' . self::MAX_LENGTH . ' символов';
            return false;
        }
        return true;
    }

    public function getChannelName(): string
    {
        return 'Email';
    }

    public function getLastError(): string
    {
        return $this->error;
    }
}

class SmsNotification implements NotificationInterface
{
    private string $error = '';

    public function send(string $recipient, string $message): bool
    {
        $this->error = '';
        if (!str_starts_with($recipient, '+')) {
            $this->error = 'номер должен начинаться с +';
            return false;
        }
        if (mb_strlen($message) > 70) {
            $this->error = 'сообщение длиннее 70 символов';
            return false;
        }
        return true;
    }

    public function getChannelName(): string
    {
        return 'SMS';
    }

    public function getLastError(): string
    {
        return $this->error;
    }
}

class PushNotification implements NotificationInterface
{
    public function send(string $recipient, string $message): bool
    {
        // Длинное сообщение просто обрезается
        $message = mb_substr($message, 0, self::MAX_LENGTH);
        return true;
    }

    public function getChannelName(): string
    {
        return 'Push';
    }

    public function getLastError(): string
    {
        return '';
    }
}

class NotificationService
{
    public function sendAll(array $channels, string $recipient, string $message): void
    {
        foreach ($channels as $channel) {
            $ok = $channel->send($recipient, $message);
            echo $channel->getChannelName() . ': ';
            echo $ok ? "успешно\n" : "ошибка (" . $channel->getLastError() . ")\n";
        }
    }
}

$channels = [new EmailNotification(), new SmsNotification(), new PushNotification()];
$service = new NotificationService();

$short = "Ваш заказ отправлен";
$long = str_repeat("Очень длинное сообщение. ", 15);

echo "--- Короткое сообщение, получатель user@mail.com ---\n";
$service->sendAll($channels, "user@mail.com", $short);

echo "\n--- Короткое сообщение, получатель +79001234567 ---\n";
$service->sendAll($channels, "+79001234567", $short);

echo "\n--- Длинное сообщение (" . mb_strlen($long) . " символов), получатель +79001234567 ---\n";
$service->sendAll($channels, "+79001234567", $long);

echo "\n--- Длинное сообщение, получатель user@mail.com ---\n";
$service->sendAll($channels, "user@mail.com", $long);

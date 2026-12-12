<?php

declare(strict_types=1);

interface NotificationInterface
{
    public const int MAX_LENGTH = 250;

    public function send(string $recipient, string $message): bool;

    public function getChannelName(): string;
}

class EmailNotification implements NotificationInterface
{
    public function getChannelName(): string
    {
        return "Email";
    }

    public function send(string $recipient, string $message): bool
    {
        $hasAt = str_contains($recipient, '@');
        $lenOk = mb_strlen($message) <= self::MAX_LENGTH;

        if (!$hasAt || !$lenOk) {
            return false;
        }

        return true;
    }
}

class SmsNotification implements NotificationInterface
{
    public function getChannelName(): string
    {
        return "SMS";
    }

    public function send(string $recipient, string $message): bool
    {
        $startsWithPlus = str_starts_with($recipient, '+');
        $lenOk = mb_strlen($message) <= 70;

        if (!$startsWithPlus || !$lenOk) {
            return false;
        }

        return true;
    }
}

class PushNotification implements NotificationInterface
{
    public function getChannelName(): string
    {
        return "Push";
    }

    public function send(string $recipient, string $message): bool
    {
        if (mb_strlen($message) > self::MAX_LENGTH) {
            $trimmed = mb_substr($message, 0, self::MAX_LENGTH);
            unset($trimmed);
        }

        return true;
    }
}

class NotificationService
{
    /**
     * @param NotificationInterface[] $channels
     */
    public function sendAll(array $channels, string $recipient, string $message): void
    {
        echo "Получатель: {$recipient} | Длина сообщения: " . mb_strlen($message) . " симв." . PHP_EOL;

        foreach ($channels as $channel) {
            $ok = $channel->send($recipient, $message);
            $name = $channel->getChannelName();

            if ($ok) {
                if ($channel instanceof PushNotification && mb_strlen($message) > NotificationInterface::MAX_LENGTH) {
                    echo "  [{$name}] -> успешно (сообщение обрезано до " . NotificationInterface::MAX_LENGTH . " символов)" . PHP_EOL;
                } else {
                    echo "  [{$name}] -> успешно" . PHP_EOL;
                }
            } else {
                $reason = $this->detectErrorReason($channel, $recipient, $message);
                echo "  [{$name}] -> ошибка ({$reason})" . PHP_EOL;
            }
        }
        echo PHP_EOL;
    }

    private function detectErrorReason(NotificationInterface $channel, string $recipient, string $message): string
    {
        $reasons = [];

        if ($channel instanceof EmailNotification) {
            if (!str_contains($recipient, '@')) {
                $reasons[] = "нет символа '@' в адресе";
            }
            if (mb_strlen($message) > NotificationInterface::MAX_LENGTH) {
                $reasons[] = "длина больше " . NotificationInterface::MAX_LENGTH . " символов";
            }
        } elseif ($channel instanceof SmsNotification) {
            if (!str_starts_with($recipient, '+')) {
                $reasons[] = "номер должен начинаться с '+'";
            }
            if (mb_strlen($message) > 70) {
                $reasons[] = "длина больше 70 символов";
            }
        }

        return $reasons ? implode(", ", $reasons) : "неизвестная причина";
    }
}

$service = new NotificationService();
$channels = [
    new EmailNotification(),
    new SmsNotification(),
    new PushNotification(),
];

$shortMessage = "Ваш заказ подтверждён. Код: 4821.";
$service->sendAll($channels, "user@example.com", $shortMessage);

$longMessage = str_repeat("Важное уведомление о статусе доставки заказа. ", 8); // > 250 символов
$service->sendAll($channels, "+79991112233", $longMessage);
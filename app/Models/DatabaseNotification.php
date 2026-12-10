<?php

namespace App\Models;

use Illuminate\Notifications\DatabaseNotification as BaseDatabaseNotification;

class DatabaseNotification extends BaseDatabaseNotification
{
    /**
     * @return array<string, mixed>
     */
    public function payload(): array
    {
        return is_array($this->data) ? $this->data : [];
    }

    public function title(): string
    {
        return (string) ($this->payload()['title'] ?? 'Notification');
    }

    public function message(): string
    {
        return (string) ($this->payload()['message'] ?? '');
    }

    public function icon(): string
    {
        return (string) ($this->payload()['icon'] ?? 'bell');
    }

    public function url(): ?string
    {
        $url = $this->payload()['url'] ?? null;

        return is_string($url) && $url !== '' ? $url : null;
    }

    public function advice(): ?string
    {
        $advice = $this->payload()['advice'] ?? null;

        return is_string($advice) && $advice !== '' ? $advice : null;
    }

    public function severity(): string
    {
        $severity = $this->payload()['severity'] ?? 'info';

        return in_array($severity, ['info', 'warning', 'danger'], true) ? $severity : 'info';
    }

    public function key(): ?string
    {
        $key = $this->payload()['key'] ?? null;

        return is_string($key) && $key !== '' ? $key : null;
    }
}

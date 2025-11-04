<?php

declare(strict_types=1);

namespace App\Services;

use Exception;

class UrlShortenerService
{
    private string $storageFile;

    public function __construct()
    {
        $this->storageFile = storage_path('app/urls/urls.json');
        $this->ensureStorageExists();
    }

    /**
     * @throws Exception
     */
    public function shorten(string $url): string
    {
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            throw new Exception('Invalid URL provided');
        }

        $hash = $this->generateHash($url);
        $this->saveUrl($hash, $url);

        return $hash;
    }

    public function getUrl(string $hash): ?string
    {
        $urls = $this->loadUrls();
        return $urls[$hash] ?? null;
    }

    private function generateHash(string $url): string
    {
        $urls = $this->loadUrls();
        do {
            $hash = substr(md5($url . microtime(true) . random_bytes(16)), 0, 8);
        } while (isset($urls[$hash]));

        return $hash;
    }

    private function saveUrl(string $hash, string $url): void
    {
        $urls = $this->loadUrls();
        $urls[$hash] = $url;

        $this->writeUrls($urls);
    }

    private function loadUrls(): array
    {
        if (!file_exists($this->storageFile)) {
            return [];
        }

        $content = file_get_contents($this->storageFile);
        return $content ? json_decode($content, true) ?? [] : [];
    }

    private function writeUrls(array $urls): void
    {
        file_put_contents(
            $this->storageFile,
            json_encode($urls, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );
    }

    private function ensureStorageExists(): void
    {
        $directory = dirname($this->storageFile);

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        if (!file_exists($this->storageFile)) {
            file_put_contents($this->storageFile, json_encode([]));
        }
    }
}

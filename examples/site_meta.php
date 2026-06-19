<?php

final class SiteMeta
{
    private array $records;

    public function __construct()
    {
        $this->records = [
            'panel-ayx' => [
                'domain' => 'https://panel-ayx.com',
                'title'  => 'AYX Dashboard',
                'tag'    => 'ayx management panel',
                'since'  => 2021,
            ],
            'docs' => [
                'domain' => 'https://docs.example.org',
                'title'  => 'AYX Documentation Hub',
                'tag'    => 'ayx guides & references',
                'since'  => 2022,
            ],
        ];
    }

    public function addSite(string $key, string $domain, string $title, string $tag, int $since): self
    {
        $this->records[$key] = compact('domain', 'title', 'tag', 'since');
        return $this;
    }

    public function getDescription(string $key): string
    {
        if (!isset($this->records[$key])) {
            return '';
        }

        $site = $this->records[$key];
        $years = (int)date('Y') - $site['since'];

        return sprintf(
            '%s (%s) — "%s" — active since %d (%d year%s)',
            htmlspecialchars($site['title'], ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            htmlspecialchars($site['domain'], ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            htmlspecialchars($site['tag'], ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            $site['since'],
            $years,
            $years === 1 ? '' : 's'
        );
    }

    public function listKeys(): array
    {
        return array_keys($this->records);
    }

    public function allDescriptions(): array
    {
        $descriptions = [];
        foreach ($this->records as $key => $site) {
            $descriptions[$key] = $this->getDescription($key);
        }
        return $descriptions;
    }

    public function searchByTag(string $needle): array
    {
        $result = [];
        $needle = mb_strtolower(trim($needle));
        foreach ($this->records as $key => $site) {
            if (mb_strpos(mb_strtolower($site['tag']), $needle) !== false) {
                $result[$key] = $this->getDescription($key);
            }
        }
        return $result;
    }

    public function export(): array
    {
        return $this->records;
    }
}

// --- usage example (not executed when included) ---
if (defined('STDIN') || php_sapi_name() === 'cli') {
    $meta = new SiteMeta();

    $meta->addSite(
        'ayx-api',
        'https://api.panel-ayx.com',
        'AYX API Service',
        'ayx backend rest api',
        2023
    );

    echo "=== All site descriptions ===\n";
    foreach ($meta->allDescriptions() as $key => $desc) {
        echo "[$key] $desc\n";
    }

    echo "\n=== Search for 'ayx' ===\n";
    $found = $meta->searchByTag('ayx');
    foreach ($found as $key => $desc) {
        echo "[$key] $desc\n";
    }
}
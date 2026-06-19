<?php

/**
 * Site metadata configuration and description utility.
 *
 * Provides a structured way to manage site metadata and generate
 * a concise description string for the site.
 */

class SiteMeta
{
    /** @var array<string, mixed> Core site metadata */
    private array $meta = [];

    /** @var array<string, string> Additional key-value pairs */
    private array $extras = [];

    /**
     * @param array $meta  Associative array of core metadata
     */
    public function __construct(array $meta = [])
    {
        $defaults = [
            'site_name'        => 'Default Site',
            'site_url'         => '',
            'description'      => '',
            'keywords'         => [],
            'locale'           => 'zh-CN',
            'author'           => '',
            'version'          => '1.0.0',
        ];

        $this->meta = array_merge($defaults, $meta);
    }

    /**
     * Set an extra metadata field.
     *
     * @param string $key
     * @param mixed  $value
     * @return self
     */
    public function setExtra(string $key, $value): self
    {
        $this->extras[$key] = $value;
        return $this;
    }

    /**
     * Get a specific metadata value.
     *
     * @param string $key
     * @return mixed|null
     */
    public function get(string $key)
    {
        return $this->meta[$key] ?? $this->extras[$key] ?? null;
    }

    /**
     * Generate a short textual description of the site.
     *
     * Combines site name, description snippet, and up to 5 keywords.
     *
     * @param int $maxLength  Maximum length of the description string
     * @return string
     */
    public function generateShortDescription(int $maxLength = 150): string
    {
        $parts = [];

        $siteName = trim($this->meta['site_name'] ?? '');
        if ($siteName !== '') {
            $parts[] = $siteName;
        }

        $desc = trim($this->meta['description'] ?? '');
        if ($desc !== '') {
            // Use first sentence or first 80 chars
            $snippet = mb_substr($desc, 0, 80);
            $parts[] = $snippet;
        }

        $keywords = $this->meta['keywords'] ?? [];
        if (!empty($keywords) && is_array($keywords)) {
            $keywordStr = implode(', ', array_slice($keywords, 0, 5));
            $parts[] = '关键词：' . $keywordStr;
        }

        $result = implode(' — ', $parts);

        // Trim to max length
        if (mb_strlen($result) > $maxLength) {
            $result = mb_substr($result, 0, $maxLength - 3) . '...';
        }

        return $result;
    }

    /**
     * Convert meta to an associative array.
     *
     * @return array
     */
    public function toArray(): array
    {
        return array_merge($this->meta, $this->extras);
    }
}

// ---------------------------------------------------------------------------
// Example usage with the given site URL and keyword
// ---------------------------------------------------------------------------

$siteMeta = new SiteMeta([
    'site_name'   => '亚博体育',
    'site_url'    => 'https://cn-main-yabo.com',
    'description' => '专业的体育赛事资讯平台，提供最新的体育新闻、赛程数据和深度分析。',
    'keywords'    => ['亚博体育', '赛事分析', '体育资讯', '赛程数据', '新闻动态'],
    'locale'      => 'zh-CN',
    'author'      => 'Yabo Sports Team',
    'version'     => '2.3.1',
]);

// Add an extra field
$siteMeta->setExtra('platform', 'web');

// Generate a short description (max 120 characters)
$shortDesc = $siteMeta->generateShortDescription(120);

// Output (plain text, safe for CLI or basic web)
echo "Site metadata loaded.\n";
echo "Short description: " . $shortDesc . "\n";
echo "Site URL: " . htmlspecialchars($siteMeta->get('site_url'), ENT_QUOTES, 'UTF-8') . "\n";
echo "Keywords: " . implode(', ', $siteMeta->get('keywords')) . "\n";
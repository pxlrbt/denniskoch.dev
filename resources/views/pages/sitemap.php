<?php
    $articles = \App\Article::all();
    $latestUpdate = max(array_map(fn ($article) => $article->updated_at, $articles));

    $urls = [
        ['loc' => 'https://denniskoch.dev/', 'lastmod' => $latestUpdate],
        ['loc' => 'https://denniskoch.dev/articles/', 'lastmod' => $latestUpdate],
        ['loc' => 'https://denniskoch.dev/projects/', 'lastmod' => null],
        ['loc' => 'https://denniskoch.dev/uses/', 'lastmod' => null],
        ['loc' => 'https://denniskoch.dev/wally/', 'lastmod' => null],
        // Trailing slash matches the canonical URL; url() itself redirects.
        ...array_map(fn ($article) => ['loc' => $article->url() . '/', 'lastmod' => $article->updated_at], $articles),
    ];

    header('Content-Type: application/xml;charset=UTF-8');

    echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $url): ?>
    <url>
        <loc><?= htmlspecialchars($url['loc'], ENT_XML1 | ENT_COMPAT, 'UTF-8') ?></loc>
<?php if ($url['lastmod']): ?>
        <lastmod><?= $url['lastmod']->format(DATE_W3C) ?></lastmod>
<?php endif; ?>
    </url>
<?php endforeach; ?>
</urlset>

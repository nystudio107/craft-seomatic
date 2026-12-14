<?php

namespace nystudio107\seomatic\migrations;

use Craft;
use craft\db\Migration;
use nystudio107\fastcgicachebust\FastcgiCacheBust;
use nystudio107\seomatic\Seomatic;

/**
 * m261023_120000_invalidate_sitemap_caches migration.
 */
class m261023_120000_invalidate_sitemap_caches extends Migration
{
    /**
     * @inheritdoc
     */
    public function safeUp(): bool
    {
        // Sitemaps can be cached indefinitely, including in GraphQL results and FastCGI responses.
        Seomatic::$plugin->sitemaps->invalidateCaches();
        Craft::$app->getGql()->invalidateCaches();

        /** @var ?FastcgiCacheBust $plugin */
        $plugin = Craft::$app->getPlugins()->getPlugin('fastcgi-cache-bust');
        $plugin?->cache->clearAll();

        return true;
    }

    /**
     * @inheritdoc
     */
    public function safeDown(): bool
    {
        echo "m261023_120000_invalidate_sitemap_caches cannot be reverted.\n";
        return false;
    }
}

<?php

namespace nystudio107\seomatictests\unit;

use Codeception\Test\Unit;
use Craft;
use DOMDocument;
use DOMProcessingInstruction;
use nystudio107\seomatic\models\SitemapCustomTemplate;
use nystudio107\seomatic\models\SitemapIndexTemplate;

class SitemapUnitTest extends Unit
{
    public function testSitemapsEmbedCss(): void
    {
        $site = Craft::$app->getSites()->getCurrentSite();
        $params = ['groupId' => $site->groupId, 'siteId' => $site->id];

        foreach ([SitemapIndexTemplate::create(), SitemapCustomTemplate::create()] as $template) {
            $xml = $template->render($params);
            $document = new DOMDocument();
            $this->assertTrue($document->loadXML($xml));
            $this->assertStringNotContainsString('text/xsl', $xml);

            $stylesheet = $document->firstChild;
            $this->assertInstanceOf(DOMProcessingInstruction::class, $stylesheet);
            $this->assertSame('xml-stylesheet', $stylesheet->target);
            $pattern = '~^type="text/css" href="data:text/css;base64,([^"]+)"$~';
            $this->assertSame(1, preg_match($pattern, $stylesheet->data, $matches));
            $css = base64_decode($matches[1], true);
            $this->assertStringContainsString($document->documentElement->localName, $css);
        }
    }
}

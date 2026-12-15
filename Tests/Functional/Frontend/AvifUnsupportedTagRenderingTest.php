<?php

declare(strict_types=1);

namespace B13\Picture\Tests\Functional\Frontend;

/*
 * This file is part of TYPO3 CMS-based extension "picture" by b13.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 */

use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\TestingFramework\Core\Functional\Framework\Frontend\InternalRequest;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * If AVIF files cannot be created, TYPO3 core silently falls back to another file format.
 * "avif" is removed from the image file extensions here, so AVIF is never written, regardless
 * of the image processor. No avif source must be rendered then.
 */
class AvifUnsupportedTagRenderingTest extends FunctionalTestCase
{
    protected array $pathsToLinkInTestInstance = ['typo3conf/ext/picture/Build/sites' => 'typo3conf/sites'];
    protected array $testExtensionsToLoad = ['typo3conf/ext/picture'];
    protected array $configurationToUseInTestInstance = [
        'GFX' => ['imagefile_ext' => 'gif,jpg,jpeg,tif,tiff,bmp,pcx,tga,png,pdf,ai,svg,webp'],
    ];

    #[Test]
    public function simpleImageWithAvifOptionRendersImageTagOnly(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/simple_image_with_avif_option.csv');
        $response = $this->executeFrontendSubRequest(new InternalRequest('http://localhost/'));
        $body = (string)$response->getBody();
        self::assertStringNotContainsString('avif"', $body);
        self::assertStringNotContainsString('<picture', $body);
        $expected = '<img alt="Testimage 400px width with addAvif option" src="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.png" width="400" height="200" loading="lazy" />';
        self::assertStringContainsString($expected, $this->anonymouseProcessdImage($body));
    }

    #[Test]
    public function simpleImageWithAvifAndWebpOptionRendersWebpSourceOnly(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/simple_image_with_avif_and_webp_option.csv');
        $response = $this->executeFrontendSubRequest(new InternalRequest('http://localhost/'));
        $body = (string)$response->getBody();
        $expected = '<picture>
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.webp" type="image/webp" />
<img alt="Testimage 400px width with addAvif and addWebp option" src="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.png" width="400" height="200" loading="lazy" />
</picture>';
        $expected = implode('', GeneralUtility::trimExplode("\n", $expected));
        self::assertStringContainsString($expected, $this->anonymouseProcessdImage($body));
    }

    #[Test]
    public function imageWithMultipleSourcesWithAvifOptionRendersNoAvifSources(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/image_with_multiple_sources_with_avif_option.csv');
        $response = $this->executeFrontendSubRequest(new InternalRequest('http://localhost/'));
        $body = (string)$response->getBody();
        $expected = '<picture class="myPictureClass">
<source srcset="/typo3temp/assets/_processed_/a/1/csm_Picture_alt_xxx.png" media="(min-width: 1024px)" />
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.png" type="image/png" />
<img alt="Testimage with sources, with addAvif option" src="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.png" width="400" height="200" loading="lazy" />
</picture>';
        $expected = implode('', GeneralUtility::trimExplode("\n", $expected));
        self::assertStringContainsString($expected, $this->anonymouseProcessdImage($body));
    }

    protected function anonymouseProcessdImage(string $content): string
    {
        $content = preg_replace('/Picture_[0-9a-z]+\./', 'Picture_xxx.', $content);
        $content = preg_replace('/Picture_alt_[0-9a-z]+\./', 'Picture_alt_xxx.', $content);
        return $content;
    }
}

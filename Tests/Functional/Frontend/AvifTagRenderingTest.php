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
use TYPO3\CMS\Core\Imaging\GraphicalFunctions;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\TestingFramework\Core\Functional\Framework\Frontend\InternalRequest;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Tests rendering of avif sources. Requires TYPO3 v13.3+ and ImageMagick with AVIF write support
 * (GraphicsMagick cannot write AVIF), tests are skipped otherwise.
 */
class AvifTagRenderingTest extends FunctionalTestCase
{
    protected array $pathsToLinkInTestInstance = ['typo3conf/ext/picture/Build/sites' => 'typo3conf/sites'];
    protected array $testExtensionsToLoad = ['typo3conf/ext/picture'];
    protected array $configurationToUseInTestInstance = ['GFX' => ['processor' => 'ImageMagick']];

    protected function setUp(): void
    {
        parent::setUp();
        $graphicalFunctions = GeneralUtility::makeInstance(GraphicalFunctions::class);
        if (!method_exists($graphicalFunctions, 'avifSupportAvailable') || !$graphicalFunctions->avifSupportAvailable()) {
            self::markTestSkipped('Image processor cannot write AVIF files.');
        }
    }

    #[Test]
    public function simpleImageWithAvifOption(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/simple_image_with_avif_option.csv');
        $response = $this->executeFrontendSubRequest(new InternalRequest('http://localhost/'));
        $body = (string)$response->getBody();
        $expected = '<picture>
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.avif" type="image/avif" />
<img alt="Testimage 400px width with addAvif option" src="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.png" width="400" height="200" loading="lazy" />
</picture>';
        $expected = implode('', GeneralUtility::trimExplode("\n", $expected));
        self::assertStringContainsString($expected, $this->anonymouseProcessdImage($body));
    }

    #[Test]
    public function simpleImageWithAvifAndWebpOptionRendersAvifBeforeWebp(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/simple_image_with_avif_and_webp_option.csv');
        $response = $this->executeFrontendSubRequest(new InternalRequest('http://localhost/'));
        $body = (string)$response->getBody();
        $expected = '<picture>
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.avif" type="image/avif" />
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.webp" type="image/webp" />
<img alt="Testimage 400px width with addAvif and addWebp option" src="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.png" width="400" height="200" loading="lazy" />
</picture>';
        $expected = implode('', GeneralUtility::trimExplode("\n", $expected));
        self::assertStringContainsString($expected, $this->anonymouseProcessdImage($body));
    }

    #[Test]
    public function simpleImageWithAvifAndOnlyWebpOptionRendersAvifSourceAndWebpImage(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/simple_image_with_avif_and_only_webp_option.csv');
        $response = $this->executeFrontendSubRequest(new InternalRequest('http://localhost/'));
        $body = (string)$response->getBody();
        $expected = '<picture>
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.avif" type="image/avif" />
<img alt="Testimage 400px width with addAvif and onlyWebp option" src="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.webp" width="400" height="200" loading="lazy" />
</picture>';
        $expected = implode('', GeneralUtility::trimExplode("\n", $expected));
        self::assertStringContainsString($expected, $this->anonymouseProcessdImage($body));
    }

    #[Test]
    public function imageWithMultipleSourcesWithAvifOption(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/image_with_multiple_sources_with_avif_option.csv');
        $response = $this->executeFrontendSubRequest(new InternalRequest('http://localhost/'));
        $body = (string)$response->getBody();
        $expected = '<picture class="myPictureClass">
<source srcset="/typo3temp/assets/_processed_/a/1/csm_Picture_alt_xxx.avif" media="(min-width: 1024px)" type="image/avif" />
<source srcset="/typo3temp/assets/_processed_/a/1/csm_Picture_alt_xxx.png" media="(min-width: 1024px)" />
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.avif" type="image/avif" />
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.png" type="image/png" />
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.avif" type="image/avif" />
<img alt="Testimage with sources, with addAvif option" src="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.png" width="400" height="200" loading="lazy" />
</picture>';
        $expected = implode('', GeneralUtility::trimExplode("\n", $expected));
        self::assertStringContainsString($expected, $this->anonymouseProcessdImage($body));
    }

    #[Test]
    public function imageWithMultipleSourcesWithAvifAndWebpOptionRendersAvifBeforeWebp(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/image_with_multiple_sources_with_avif_and_webp_option.csv');
        $response = $this->executeFrontendSubRequest(new InternalRequest('http://localhost/'));
        $body = (string)$response->getBody();
        $expected = '<picture class="myPictureClass">
<source srcset="/typo3temp/assets/_processed_/a/1/csm_Picture_alt_xxx.avif" media="(min-width: 1024px)" type="image/avif" />
<source srcset="/typo3temp/assets/_processed_/a/1/csm_Picture_alt_xxx.webp" media="(min-width: 1024px)" type="image/webp" />
<source srcset="/typo3temp/assets/_processed_/a/1/csm_Picture_alt_xxx.png" media="(min-width: 1024px)" />
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.avif" type="image/avif" />
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.webp" type="image/webp" />
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.png" type="image/png" />
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.avif" type="image/avif" />
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.webp" type="image/webp" />
<img alt="Testimage with sources, with addAvif and addWebp option" src="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.png" width="400" height="200" loading="lazy" />
</picture>';
        $expected = implode('', GeneralUtility::trimExplode("\n", $expected));
        self::assertStringContainsString($expected, $this->anonymouseProcessdImage($body));
    }

    #[Test]
    public function avifFilesAreRealAvifFiles(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/simple_image_with_avif_option.csv');
        $response = $this->executeFrontendSubRequest(new InternalRequest('http://localhost/'));
        $body = (string)$response->getBody();
        self::assertSame(1, preg_match('#srcset="/(typo3temp/assets/_processed_/[^"]+\.avif)" type="image/avif"#', $body, $matches));
        $file = $this->instancePath . '/' . $matches[1];
        self::assertFileExists($file);
        self::assertSame('image/avif', mime_content_type($file));
    }

    #[Test]
    public function imageWithSrcsetAndASizesValueWithAvifAndWebpOption(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/image_with_srcset_and_a_sizes_value_with_avif_and_webp_option.csv');
        $response = $this->executeFrontendSubRequest(new InternalRequest('http://localhost/'));
        $body = (string)$response->getBody();
        $expected = '<picture class="myPictureClass">
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.avif 800w, /typo3temp/assets/_processed_/a/2/csm_Picture_xxx.avif 1200w" media="(min-width: 1024px)" sizes="100vh" type="image/avif" />
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.webp 800w, /typo3temp/assets/_processed_/a/2/csm_Picture_xxx.webp 1200w" media="(min-width: 1024px)" sizes="100vh" type="image/webp" />
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.png 800w, /typo3temp/assets/_processed_/a/2/csm_Picture_xxx.png 1200w" media="(min-width: 1024px)" sizes="100vh" />
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.avif 310w, /typo3temp/assets/_processed_/a/2/csm_Picture_xxx.avif 400w" sizes="100vh" type="image/avif" />
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.webp 310w, /typo3temp/assets/_processed_/a/2/csm_Picture_xxx.webp 400w" sizes="100vh" type="image/webp" />
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.png 310w, /typo3temp/assets/_processed_/a/2/csm_Picture_xxx.png 400w" sizes="100vh" type="image/png" />
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.avif" type="image/avif" />
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.webp" type="image/webp" />
<img alt="Testimage with srcset and sizes, with addAvif and addWebp option" src="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.png" width="400" height="200" loading="lazy" />
</picture>';
        $expected = implode('', GeneralUtility::trimExplode("\n", $expected));
        self::assertStringContainsString($expected, $this->anonymouseProcessdImage($body));
    }

    #[Test]
    public function simpleImageWithRetinaAndAvifAndWebpOption(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/simple_image_with_retina_and_avif_and_webp_option.csv');
        $response = $this->executeFrontendSubRequest(new InternalRequest('http://localhost/'));
        $body = (string)$response->getBody();
        $expected = '<picture>
<source type="image/avif" srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.avif 1x, /typo3temp/assets/_processed_/a/2/csm_Picture_xxx.avif 2x, /typo3temp/assets/_processed_/a/2/csm_Picture_xxx.avif 3x" />
<source type="image/webp" srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.webp 1x, /typo3temp/assets/_processed_/a/2/csm_Picture_xxx.webp 2x, /typo3temp/assets/_processed_/a/2/csm_Picture_xxx.webp 3x" />
<img alt="Testimage 400px width with retina, addAvif and addWebp option" src="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.png" width="400" height="200" loading="lazy" srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.png 1x, /typo3temp/assets/_processed_/a/2/csm_Picture_xxx.png 2x, /typo3temp/assets/_processed_/a/2/csm_Picture_xxx.png 3x" />
</picture>';
        $expected = implode('', GeneralUtility::trimExplode("\n", $expected));
        self::assertStringContainsString($expected, $this->anonymouseProcessdImage($body));
    }

    #[Test]
    public function imageWithNamedBreakpointsWithAvifOption(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/image_with_named_breakpoints_with_avif_option.csv');
        $response = $this->executeFrontendSubRequest(new InternalRequest('http://localhost/'));
        $body = (string)$response->getBody();
        $expected = '<picture>
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.avif" media="(min-width: 1280px)" type="image/avif" />
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.png" media="(min-width: 1280px)" />
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.avif" media="(min-width: 1024px)" type="image/avif" />
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.png" media="(min-width: 1024px)" />
<source srcset="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.avif" type="image/avif" />
<img alt="Testimage with 2 breakpoints referenced by name, with addAvif option" src="/typo3temp/assets/_processed_/a/2/csm_Picture_xxx.png" width="400" height="200" loading="lazy" />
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

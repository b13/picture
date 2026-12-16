<?php

declare(strict_types=1);

namespace B13\Picture\Tests\Unit\Domain\Model;

/*
 * This file is part of TYPO3 CMS-based extension "picture" by b13.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 */

use B13\Picture\Domain\Model\PictureConfiguration;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Core\Resource\FileInterface;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

class PictureConfigurationTest extends UnitTestCase
{
    public static function lazyLoadingDataProvider(): array
    {
        return [
            'lazy' => ['lazy', true, 'lazy'],
            'eager' => ['eager', true, 'eager'],
            'auto' => ['auto', true, 'auto'],
            'surrounding whitespace and uppercase' => [' Lazy ', true, 'lazy'],
            'empty value' => ['', false, ''],
            'unresolved constant' => ['{$styles.content.image.lazyLoading}', false, ''],
            'invalid value' => ['sometimes', false, ''],
        ];
    }

    #[DataProvider('lazyLoadingDataProvider')]
    #[Test]
    public function lazyLoadingIsOnlyAddedForValidValues(string $value, bool $expectedAdded, string $expectedValue): void
    {
        $subject = new PictureConfiguration([], ['lazyLoading' => $value], $this->getImage('png'));
        self::assertSame($expectedAdded, $subject->lazyLoadingShouldBeAdded());
        self::assertSame($expectedValue, $subject->getLazyLoading());
    }

    #[Test]
    public function lazyLoadingIsNotAddedIfLoadingArgumentIsSet(): void
    {
        $subject = new PictureConfiguration(['loading' => 'eager'], ['lazyLoading' => 'lazy'], $this->getImage('png'));
        self::assertFalse($subject->lazyLoadingShouldBeAdded());
    }

    public static function avifCanBeAddedForFileDataProvider(): array
    {
        return [
            'png' => ['png', true],
            'jpg' => ['jpg', true],
            'webp (animation)' => ['webp', false],
            'svg' => ['svg', false],
            'gif (animation)' => ['gif', false],
            'avif' => ['avif', false],
            'uppercase GIF' => ['GIF', false],
            'uppercase WEBP' => ['WEBP', false],
        ];
    }

    #[DataProvider('avifCanBeAddedForFileDataProvider')]
    #[Test]
    public function avifCanBeAddedForFileExcludesSvgGifWebpAndAvif(string $extension, bool $expected): void
    {
        self::assertSame($expected, PictureConfiguration::avifCanBeAddedForFile($this->getImage($extension)));
    }

    #[Test]
    public function addAvifIsTakenFromArgumentsOrTypoScript(): void
    {
        $this->skipBeforeTypo3V13();
        self::assertFalse((new PictureConfiguration([], [], $this->getImage('png')))->avifShouldBeAdded());
        self::assertTrue((new PictureConfiguration(['addAvif' => true], [], $this->getImage('png')))->avifShouldBeAdded());
        self::assertTrue((new PictureConfiguration([], ['addAvif' => '1'], $this->getImage('png')))->avifShouldBeAdded());
        self::assertFalse((new PictureConfiguration(['addAvif' => false], ['addAvif' => '1'], $this->getImage('png')))->avifShouldBeAdded());
    }

    #[Test]
    public function addAvifIsDisabledForSvgAndAvifImages(): void
    {
        self::assertFalse((new PictureConfiguration(['addAvif' => true], [], $this->getImage('svg')))->avifShouldBeAdded());
        self::assertFalse((new PictureConfiguration(['addAvif' => true], [], $this->getImage('avif')))->avifShouldBeAdded());
        self::assertFalse((new PictureConfiguration(['addAvif' => true, 'fileExtension' => 'avif'], [], $this->getImage('png')))->avifShouldBeAdded());
        self::assertFalse((new PictureConfiguration(['addAvif' => true, 'fileExtension' => 'AVIF'], [], $this->getImage('png')))->avifShouldBeAdded());
    }

    #[Test]
    public function avifIsAddedIndependentlyOfOnlyWebp(): void
    {
        $this->skipBeforeTypo3V13();
        $subject = new PictureConfiguration(['addAvif' => true, 'addWebp' => true, 'onlyWebp' => true], [], $this->getImage('png'));
        self::assertTrue($subject->avifShouldBeAdded());
        self::assertTrue($subject->avifShouldBeAddedBeforeSrcset());
        self::assertFalse($subject->webpShouldBeAdded());
    }

    #[Test]
    public function avifIsAddedAfterSourcesIfSourcesAreGiven(): void
    {
        $this->skipBeforeTypo3V13();
        $subject = new PictureConfiguration(['addAvif' => true, 'sources' => [['width' => 100]]], [], $this->getImage('png'));
        self::assertFalse($subject->avifShouldBeAddedBeforeSrcset());
        self::assertTrue($subject->avifShouldBeAddedAfterSrcset());
    }

    #[Test]
    public function addAvifIsIgnoredBeforeTypo3V13(): void
    {
        if ((new Typo3Version())->getMajorVersion() >= 13) {
            self::markTestSkipped('AVIF is supported by TYPO3 core since v13.3.');
        }
        self::assertFalse((new PictureConfiguration(['addAvif' => true], [], $this->getImage('png')))->avifShouldBeAdded());
    }

    protected function skipBeforeTypo3V13(): void
    {
        if ((new Typo3Version())->getMajorVersion() < 13) {
            self::markTestSkipped('AVIF is supported by TYPO3 core since v13.3.');
        }
    }

    protected function getImage(string $extension): FileInterface
    {
        $image = self::createStub(FileInterface::class);
        $image->method('getExtension')->willReturn($extension);
        return $image;
    }
}

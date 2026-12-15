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

    protected function getImage(string $extension): FileInterface
    {
        $image = self::createStub(FileInterface::class);
        $image->method('getExtension')->willReturn($extension);
        return $image;
    }
}

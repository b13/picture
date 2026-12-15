<?php

declare(strict_types=1);

namespace B13\Picture\Domain\Model;

/*
 * This file is part of TYPO3 CMS-extension picture by b13.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 */

use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Core\Resource\FileInterface;

class PictureConfiguration
{
    protected const LAZY_LOADING_VALUES = ['lazy', 'eager', 'auto'];
    // Original file types for which no additional AVIF image is rendered (svg is excluded in general)
    protected const AVIF_EXCLUDED_FILE_EXTENSIONS = ['avif', 'gif', 'webp'];

    protected bool $useRetina = false;
    // 2x is default. Use multiple if retina is set in TypoScript settings.
    protected array $retinaSettings = [2 => '2x'];
    protected bool $addAvif = false;
    protected bool $addWebp = false;
    protected bool $onlyWebp = false;
    protected bool $lossless = false;
    protected bool $addBreakpoints = false;
    protected array $breakpoints = [];
    protected array $sources = [];
    protected bool $addSources = false;
    protected bool $addLazyLoading = false;
    protected string $lazyLoading = '';
    protected array $arguments;
    protected ?string $pictureClass = null;

    public function __construct(array $arguments, array $typoScriptSettings, FileInterface $image)
    {
        $this->arguments = $arguments;
        $fileExtension = $arguments['fileExtension'] ?? $image->getExtension();
        if ($image->getExtension() !== 'svg') {
            $this->addAvif = (bool)($arguments['addAvif'] ?? $typoScriptSettings['addAvif'] ?? false)
                && strtolower((string)$fileExtension) !== 'avif'
                // AVIF processing is supported by TYPO3 core since v13.3
                && (new Typo3Version())->getMajorVersion() >= 13;
            $this->addWebp = (bool)($fileExtension === 'webp' ? false : ($arguments['addWebp'] ?? $typoScriptSettings['addWebp'] ?? false));
            $this->onlyWebp = (bool)($fileExtension === 'webp' ? false : ($arguments['onlyWebp'] ?? $typoScriptSettings['onlyWebp'] ?? false));
            $this->useRetina = (bool)($arguments['useRetina'] ?? $typoScriptSettings['useRetina'] ?? false);
            if (isset($typoScriptSettings['retina.'])) {
                $this->retinaSettings = $typoScriptSettings['retina.'];
            }
            $this->lossless = (bool)($arguments['lossless'] ?? $typoScriptSettings['lossless'] ?? false);
            // do not add retina images for elements with variants (the browser should select the best-sized image)
            if (!empty($arguments['sizes'])) {
                $this->useRetina = false;
            }
        }
        // Sources are rendered for SVG images as well, e.g. a different SVG per breakpoint.
        // Other file formats and retina variants are not added for SVG images.
        if (isset($typoScriptSettings['breakpoints.'])) {
            $this->addBreakpoints = true;
            $this->breakpoints = $typoScriptSettings['breakpoints.'];
        }
        if (isset($arguments['sources'])) {
            $this->sources = $arguments['sources'];
            $this->addSources = true;
        }
        if (isset($arguments['pictureClass'])) {
            $this->pictureClass = $arguments['pictureClass'];
        }
        $lazyLoading = strtolower(trim((string)($typoScriptSettings['lazyLoading'] ?? '')));
        // Ignore anything but valid values, e.g. an unresolved "{$styles.content.image.lazyLoading}"
        // constant reference, which TypoScript keeps as literal string if the constant is not defined.
        if (in_array($lazyLoading, self::LAZY_LOADING_VALUES, true) && !isset($arguments['loading'])) {
            $this->addLazyLoading = true;
            $this->lazyLoading = $lazyLoading;
        }
    }

    public function getPictureClass(): ?string
    {
        return $this->pictureClass;
    }

    public function hasPictureClass(): bool
    {
        return $this->pictureClass !== null;
    }

    public function getSourceConfiguration(): array
    {
        $configuration = [];
        foreach ($this->sources as $sourceType => $sourceAttributes) {
            $configuration[$sourceType] = [];
            // At first check if given type exists in TypoScript settings and use the given media query.
            if ($this->breakPointsShouldBeAdded()) {
                foreach ($this->getBreakPoints() as $breakpointName => $breakpointValue) {
                    if ($breakpointName === $sourceType) {
                        $sourceAttributes['media'] = '(min-width: ' . $breakpointValue . 'px)';
                        break;
                    }
                }
            }
            if (!empty($sourceAttributes)) {
                foreach ($sourceAttributes as $argumentName => $argumentValue) {
                    $configuration[$sourceType][$argumentName] = $argumentValue;
                }
            }
        }
        return $configuration;
    }

    public function lazyLoadingShouldBeAdded(): bool
    {
        return $this->addLazyLoading;
    }

    public function getLazyLoading(): string
    {
        return $this->lazyLoading;
    }

    public function losslessShouldBeUsed(): bool
    {
        return $this->lossless;
    }

    public function retinaShouldBeUsed(): bool
    {
        return $this->useRetina;
    }

    public function getRetinaSettings(): array
    {
        return $this->retinaSettings;
    }

    public function pictureTagShouldBeAdded(): bool
    {
        return ($this->addWebp && !$this->onlyWebp) || $this->addSources || $this->hasPictureClass();
    }

    protected function breakPointsShouldBeAdded(): bool
    {
        return $this->addBreakpoints;
    }

    protected function getBreakPoints(): array
    {
        return $this->breakpoints;
    }

    protected function getSources(): array
    {
        return $this->sources;
    }

    public function sourcesShouldBeAdded(): bool
    {
        return $this->addSources;
    }

    /**
     * Whether an additional AVIF source can be rendered for the given (source) file at all.
     * GIF and WebP files may be animated: TYPO3 processes only their first frame, so the
     * animation would get lost. AVIF files need no AVIF alternative.
     */
    public static function avifCanBeAddedForFile(FileInterface $image): bool
    {
        $extension = strtolower($image->getExtension());
        return $extension !== 'svg' && !in_array($extension, self::AVIF_EXCLUDED_FILE_EXTENSIONS, true);
    }

    public function avifShouldBeAddedBeforeSrcset(): bool
    {
        return $this->addAvif && !$this->addSources;
    }

    public function avifShouldBeAddedAfterSrcset(): bool
    {
        return $this->addAvif && $this->addSources;
    }

    public function avifShouldBeAdded(): bool
    {
        return $this->addAvif;
    }

    public function webpShouldBeAddedBeforeSrcset(): bool
    {
        return $this->addWebp && !$this->onlyWebp && !$this->addSources;
    }

    public function webpShouldBeAddedAfterSrcset(): bool
    {
        return $this->addWebp && !$this->onlyWebp && $this->addSources;
    }

    public function webpShouldBeAdded(): bool
    {
        return $this->addWebp && !$this->onlyWebp;
    }

    public function webpShouldBeAddedOnly(): bool
    {
        return $this->onlyWebp;
    }
}

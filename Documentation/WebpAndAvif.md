# WebP and AVIF

All four options can also be set in TypoScript as defaults for your whole site, see
[TypoScript Settings](TypoScriptSettings.md).

## addWebp
Adds rendering of additional images in webp format. If it is specified without a given sources attribute, it renders a
picture tag instead of a single img tag in order to maintain a browser fallback. If it is specified together with
`sources` it adds an additional `source` tag above any `source` tag rendered by a given `sources` element.
This attribute is ignored if `onlyWebp` option is active.

## onlyWebp
Enable only images in webp format and for all size variants.
Enabling this option disables `addWebp` setting. `addAvif` is not affected: with both options set, an avif `source`
tag is added in front of the webp images.

## addAvif
Adds rendering of additional images in avif format. Like `addWebp`, it renders a picture tag instead of a single img
tag if no `sources` are given, so browsers without avif support use the fallback image. If it is specified together
with `sources`, an additional avif `source` tag is added above each `source` tag and above the fallback of the main
image. Avif sources are always rendered first, followed by webp sources and the original format:

```html
<picture>
    <source srcset="….avif" type="image/avif" />
    <source srcset="….webp" type="image/webp" />
    <img src="….png" … />
</picture>
```

No avif source is rendered for SVG, GIF and WebP (animations would get lost, TYPO3 only processes
the first frame) and avif images.

Requirements and things to consider:
* TYPO3 v13.3 or later, the option is ignored with TYPO3 v12.
* ImageMagick with AVIF write support (libheif with an AV1 encoder, `convert -list format` must show `AVIF` with
  `rw`). GraphicsMagick cannot write AVIF files. `avif` must be part of `$GLOBALS['TYPO3_CONF_VARS']['GFX']['imagefile_ext']`
  (TYPO3 default).
* Picture checks up front whether AVIF files can be written (`avif` in `imagefile_ext` and an image processor with
  AVIF write support). If not, no avif source is rendered and no additional files are processed. This also works with
  deferred image processing (e.g. EXT:deferred_image_processing), where the processed file only exists after the
  first request of the image.
* If the image processor still falls back to another file format, Picture detects this and skips the avif source, so
  no broken markup is rendered.
* A fallback file is stored permanently in `sys_file_processedfile` and reused on later requests. If you add
  AVIF support later (e.g. an AV1 encoder plugin for libheif), clear the processed files (Admin Tools > Maintenance >
  Remove Temporary Assets > `_processed_`) before avif sources appear. Flushing the caches is not sufficient.
* The quality is set via `$GLOBALS['TYPO3_CONF_VARS']['GFX']['avif_quality']` (TYPO3 default: 85). The `lossless`
  option only applies to webp images.
* Each image gets additional processed files: one per variant and retina multiplier for every source. Encoding avif
  is considerably slower than webp, so the first (uncached) rendering of a page with many images takes noticeably
  longer and needs more disk space in `_processed_` folders.

## lossless
Enable lossless compression for webp images (not used for avif). If you find your webp images lacking in quality compared to jpg/png images, enable
this option to overwrite default settings for ImageMagick/GraphicsMagick.

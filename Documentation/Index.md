# Picture for TYPO3

Picture is a massive extension of the regular Fluid image ViewHelper. It
processes images and renders a single `img` tag or a `picture` element with
`source` tags, depending on the configuration: retina variants, `srcset` and
`sizes`, art direction with breakpoints, and additional WebP and AVIF sources.

## Compatibility

TYPO3 v12.4 LTS, v13.4 LTS, and v14.3, PHP 8.3+. AVIF sources need TYPO3 v13.3+.

## Contents

| Chapter | What It Covers |
|---|---|
| [Introduction](Introduction.md) | What the ViewHelper does |
| [Installation](Installation.md) | Composer, TypoScript include, Fluid namespace |
| [ViewHelper Attributes](ViewHelperAttributes.md) | Attributes from `f:image`, `useRetina`, `variants` and `sizes`, `sources`, `pictureClass` |
| [WebP and AVIF](WebpAndAvif.md) | `addWebp`, `onlyWebp`, `addAvif`, `lossless`, server requirements for AVIF |
| [TypoScript Settings](TypoScriptSettings.md) | Site-wide defaults, `retina`, `breakpoints`, `lazyLoading` |
| [Test Rendering](TestRendering.md) | A demo page type with lots of rendering examples |

## Where to Start

**Installing it for the first time?** Read [Installation](Installation.md), then
[ViewHelper Attributes](ViewHelperAttributes.md).

**Want smaller images?** Read [WebP and AVIF](WebpAndAvif.md). AVIF needs
ImageMagick with AVIF write support, the chapter lists what to check on the
server.

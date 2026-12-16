![CI](https://github.com/b13/picture/actions/workflows/ci.yml/badge.svg)

# Picture for TYPO3

> 📖 **Full documentation:** [b13.com/typo3-extensions/picture/documentation](https://b13.com/typo3-extensions/picture/documentation?utm_source=readme&utm_medium=referral&utm_campaign=picture)

The b13 image view helper is a massive extension of the regular Fluid image ViewHelper. Basically it processes images
and renders a single src element or a picture element depending on the specified configuration.

It adds retina variants, `srcset` and `sizes`, art direction with `sources` and named breakpoints, and additional
WebP and AVIF sources.

## Compatibility

TYPO3 v12.4 LTS, v13.4 LTS, and v14.3, PHP 8.3+. AVIF sources need TYPO3 v13.3+.

## Installation

```bash
composer req b13/picture
```

Include the TypoScript within your main template:

```typoscript
@import 'EXT:picture/Configuration/TypoScript/setup.typoscript'
```

Then add the namespace `xmlns:i="http://typo3.org/ns/B13/Picture/ViewHelpers"` to your Fluid template:

```html
<i:image src="EXT:picture/Resources/Public/Test/Picture.png" width="400" addAvif="1" addWebp="1" alt="" />
```

## Documentation

Read it [on b13.com](https://b13.com/typo3-extensions/picture/documentation?utm_source=readme&utm_medium=referral&utm_campaign=picture),
or start at [Documentation/Index.md](Documentation/Index.md) in this repository.

| Chapter | What It Covers |
|---|---|
| [Introduction](Documentation/Introduction.md) | What the ViewHelper does |
| [Installation](Documentation/Installation.md) | Composer, TypoScript include, Fluid namespace |
| [ViewHelper Attributes](Documentation/ViewHelperAttributes.md) | Attributes from `f:image`, `useRetina`, `variants` and `sizes`, `sources`, `pictureClass` |
| [WebP and AVIF](Documentation/WebpAndAvif.md) | `addWebp`, `onlyWebp`, `addAvif`, `lossless`, server requirements for AVIF |
| [TypoScript Settings](Documentation/TypoScriptSettings.md) | Site-wide defaults, `retina`, `breakpoints`, `lazyLoading` |
| [Test Rendering](Documentation/TestRendering.md) | A demo page type with lots of rendering examples |

## Credits

Picture was created by Andreas Hämmerl and David Steeb and is maintained by
[b13 GmbH](https://b13.com/?utm_source=readme&utm_medium=referral&utm_campaign=picture), Stuttgart, Germany.

[Find more TYPO3 extensions we have developed](https://b13.com/typo3-extensions?utm_source=readme&utm_medium=referral&utm_campaign=picture)
that help us deliver value in client projects. As part of our work, we focus on
testing and best practices to ensure long-term performance, reliability, and
results in all our code.

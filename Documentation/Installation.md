# Installation

Install the extension using composer: `composer req b13/picture`.

Include the TypoScript within your main template:

```typoscript
@import 'EXT:picture/Configuration/TypoScript/setup.typoscript'
```

## Requirements

TYPO3 v12.4 LTS, v13.4 LTS, or v14.3 and PHP 8.3+. AVIF sources need TYPO3 v13.3+, see
[WebP and AVIF](WebpAndAvif.md#addavif).

## Use Fluid Namespace `B13\Picture`

Use a proper configured Fluid template adding the namespace when using this ViewHelper:

```html
<html
  xmlns:f="http://typo3.org/ns/TYPO3/CMS/Fluid/ViewHelpers"
  xmlns:i="http://typo3.org/ns/B13/Picture/ViewHelpers"
  data-namespace-typo3-fluid="true"
>
```

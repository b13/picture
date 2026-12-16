# ViewHelper Attributes

For `addWebp`, `onlyWebp`, `addAvif` and `lossless`, see [WebP and AVIF](WebpAndAvif.md).

## All From f:image
Our image ViewHelper mimics the Fluid Image ViewHelper, so it has all the same attributes, including:
* `width` and `height`, including `c` option for crop scaling
* `maxWidth` for proportional scaling, without upscaling
* `fileExtension` to set a file extension (to force webp for example)
* `alt` and `title`
* `cropVariant`
* `loading` to enable [browser native lazy loading by default](https://b13.com/knowledge/lazy-loading-just-got-lazier-in-typo3-v10?utm_source=readme&utm_medium=referral&utm_campaign=picture).

## useRetina
If useRetina is set and not further specified in TypoScript setup, the corresponding `img` tag's or `source` tag’s
attribute `srcset` is extended by a 2x retina version of the image.

## variants and sizes
Adds multiple variants of an image with different image sizes, optionally add a sizes-attribute to image tags:

```html
variants="400, 600, 800, 1000" sizes="(min-width: 600px) 400px, 100vw"
```
This can also be part of the `sources`-Array (see below).

## sources
Sources must be notated as array. For each element given a source tag is rendered. It accepts the same attributes as
the fluid image view helper. The source tags are rendered in the same ordering as specified in the array. If you do not
specify additional TypoScript settings, any key can be used.
```html
sources="{
    0: {
        width: '300c', height: '300c', media: 'min-width: 1000px', cropVariant: 'desktop', variants: '400, 600, 800', sizes: '100vw'
    },
    1: {
        width: '250c', height: '250c', media: 'min-width: 600px', src: alternativefile.uid, treatIdAsReference: 1
    },
    2: {
        width: '200c', height: '200c', media: 'min-width: 300px', cropVariant: 'teaser'
    }
}"
```

Sources are rendered for SVG images, too, e.g. to show a different SVG on small screens. For SVG images, no avif,
webp or retina variants are added, an SVG is sharp at every size anyway.

With named [breakpoints](TypoScriptSettings.md#breakpoints) from TypoScript, you can use their keys instead of adding
media queries for every key in your `sources` array.

## pictureClass
Add a CSS class used for the `picture` element (if rendered using `<picture>`).

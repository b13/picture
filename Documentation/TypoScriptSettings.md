# TypoScript Settings

## Configuration Options

See `EXT:picture/Configuration/TypoScript/setup.typoscript` for possible configuration options (key: `plugin.tx_picture`):

| TypoScript Configuration option | Description |
|---------------------------------|-------------|
| addAvif | Add avif alternative image files as sources (TYPO3 v13.3+, see [addAvif](WebpAndAvif.md#addavif)). <br>_default: 0_ |
| addWebp | Add webp alternative image files as sources. <br>_default: 0_ |
| onlyWebp | Enable only images in webp format and for all size variants. <br>_default: 0_ |
| useRetina | Add retina (2x) version of all images as sizes variants. <br>_default: 0_ |
| lossless | Enable lossless compression for webp images. <br>_default: 0_ |
| retina | Use custom or multiple multipliers for calculating retina image variants. <br>_default: <br>retina.2 = 2x<br>Only works in combination with `useRetina = 1` |
| breakpoints | Use named breakpoints for easier markup of different image sizes for one picture element.<br>_default: empty_. |
| lazyLoading | Use the `loading` attribute with images. See [Browser Native Lazy Loading by Default](https://b13.com/knowledge/lazy-loading-just-got-lazier-in-typo3-v10?utm_source=readme&utm_medium=referral&utm_campaign=picture) and [lazyLoading](#lazyloading) below.<br>_default: {$styles.content.image.lazyLoading}_ |

## In General
The following attributes can also be set in TypoScript as defaults for your whole site: `addAvif`, `addWebp`,
`onlyWebp`, `useRetina`, `lossless`.
A default setting can be overridden for each usage of the ViewHelper by setting the corresponding attribute.

## retina
The `retina` option enables an extension of the default behaviour of the `useRetina` attribute. If `retina` is set, an
array should be specified with the multiplier for the image size as key, and the multiplier value output in the
corresponding tag.

```typoscript
retina {
    2 = 2x
    3 = 3x
}
```

## breakpoints
With the array `breakpoints` you can use those settings by using keys in your Fluid template (instead of adding media
queries for every key in your `sources` array). It simply adds a media query for min-width.

```typoscript
breakpoints {
    sm = 640
    md = 1024
    lg = 1280
}
```

## lazyLoading
By default `lazyLoading` uses the constant `styles.content.image.lazyLoading` of Fluid Styled Content, so the
ViewHelper renders the same `loading` attribute as the content elements of your site. Only the values `lazy`, `eager`
and `auto` are used, anything else is ignored and no `loading` attribute is added. This also applies if Fluid Styled
Content is not installed: the constant is not defined then, and TypoScript keeps the unresolved reference
`{$styles.content.image.lazyLoading}` as literal value. In this case set the value directly:

```typoscript
plugin.tx_picture.lazyLoading = lazy
```

A `loading` attribute given in the template always takes precedence over the TypoScript setting.

# Release Notes: v1.5.0

## Summary

Minor release that adds inline SVG payment logos. The payment API, webhooks and configuration are unchanged.

## Highlights

- `<x-comgate::logo name="visa" tone="light|dark" :height="24" />` renders one logo.
- `<x-comgate::logos>` renders Visa and Mastercard by default. `:comgate="true"` adds the horizontal Comgate logo linking to https://www.comgate.eu. Apple Pay and Google Pay are optional methods.
- Dark tone uses the `*-white` or `*-dark` file. Mastercard is the same on both backgrounds. The Google Pay “G” stays in color.
- Logos are inline SVG from the package. Nothing is published to `public/`.

## Upgrade Notes

- No API changes. Add the component where the site footer must show Visa and Mastercard.

## Validation

- `composer validate --strict`
- `composer test`

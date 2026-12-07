# Breaking changes: 5 -> main

Compared: `5` (c22241e) -> `main` (e801f30), generated 2026-12-07.

## Summary

`main` requires Silverstripe framework ^6.3.10 (dropping 4 and 5 support). It also changes how the module registers itself: an extension on `Upload` and Injector overrides for upload fields.

## Breaking changes

### PHP

- `Resizer::setMaxHeight()` signature changed from `(int $maxHeight)` to `(?int $maxHeight = 1200)`. Callers still work, but `null` is now accepted and calling it with no argument now sets 1200. Overriding subclasses must match the new signature.
- `Resizer` image handling now relies on Intervention Image (framework 6): the image resource is encoded with `encodeByExtension()` before writing, and temp files use `TEMP_PATH` or the `TEMP_PATH` env var instead of `TEMP_FOLDER`. Subclasses or code that override `loadBackend()` or depend on the old raw-string resource will break.
- Behaviour change: custom relation rules (`custom_relations`) are now applied from `customRelations`. Before, they were wrongly read from `customFolders`. Relation-specific settings that were previously ignored will now take effect.
- Behaviour change: `quality` is now cast to an integer when compressing, and pattern matching in `patternsToSkip` casts patterns to string.
- `Resizer::$tmpImageContent` now defaults to `null`, and the private constant is typed `array`. This is only relevant if you rely on the old behaviour (PHP 8.3+ needed for typed constants).
- New `Sunnysideup\ScaledUploads\Forms\ScaledUploadField` replaces `UploadField` via Injector (see Configuration). It adds `webp` to the allowed extensions when conversion applies. Forms that relied on webp being rejected, or that subclass or replace `UploadField`, may behave differently.

### Configuration

- `_config/extension.yml` now registers `Sunnysideup\ScaledUploads\Extensions\ScaledUploadsExtension` on `SilverStripe\Assets\Upload` and gives the config a name (`scaled-uploads`). Make sure that extension class exists in your install (unconfirmed: it is not part of this diff). If it does not, this will error. If you already add this extension in your own config, remove the duplicate.
- New `_config/forms.yml` overrides the Injector services `SilverStripe\AssetAdmin\Forms\UploadField` and `SilverStripe\Forms\FileHandleField` with `ScaledUploadField`. If you set your own Injector mapping for these, set it after this config, or it may be overridden or conflict.
- New `_config/config.yml` sets `use_webp: false` for the `web-app-manifest` folder and for `SiteConfig.WebAppManifestIcon`. Images there are no longer converted to webp.

### Composer

- `silverstripe/framework` constraint changed from `^4.0 || ^5.0` to `^6.3.10`. Sites on Silverstripe 4 or 5 can no longer install this branch. Upgrade the project to Silverstripe 6 first.

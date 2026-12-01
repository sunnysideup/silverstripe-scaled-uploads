<?php

namespace Sunnysideup\ScaledUploads\Forms;

use SilverStripe\AssetAdmin\Forms\UploadField;
use Sunnysideup\ScaledUploads\Api\Resizer;

/**
 * An UploadField that always allows webp when uploads are converted to webp.
 *
 * Without this, a field restricted to e.g. jpg / png rejects the (converted) webp file
 * with "Extension 'webp' is not allowed".
 *
 * Fields in folders / relations that are excluded from webp conversion
 * (see `custom_folders` and `custom_relations` in Resizer) are left alone.
 */
class ScaledUploadField extends UploadField
{
    public function getAllowedExtensions()
    {
        $extensions = parent::getAllowedExtensions();

        // empty = no restrictions
        if (! is_array($extensions) || $extensions === [] || in_array('webp', $extensions, true)) {
            return $extensions;
        }

        // only fields that accept images that get converted
        if (array_intersect(Resizer::get_extensions_converted_to_webp(), $extensions) === []) {
            return $extensions;
        }

        $record = $this->getRecord();
        $willConvert = Resizer::will_convert_to_webp(
            (string) $this->getFolderName(),
            $record ? $record::class : null,
            $this->getName()
        );
        if ($willConvert) {
            $extensions[] = 'webp';
        }

        return $extensions;
    }
}

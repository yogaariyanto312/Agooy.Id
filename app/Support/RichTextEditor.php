<?php

namespace App\Support;

use Filament\Forms\Components\RichEditor;

class RichTextEditor
{
    /**
     * The editor behind every long-form field in the panel.
     *
     * Defined once so the toolbars cannot drift apart, and deliberately small:
     * this text is rendered inside cards on the public site, so heading sizes,
     * fonts and colours are left out rather than handed over as ways to break
     * the layout.
     *
     * Whatever is written here is sanitised again on its way out through the
     * API — see the `Str::sanitizeHtml()` calls in `App\Http\Resources`.
     */
    public static function make(string $name = 'description'): RichEditor
    {
        return RichEditor::make($name)
            ->toolbarButtons([
                ['bold', 'italic', 'underline'],
                ['highlight'],
                ['alignStart', 'alignCenter', 'alignEnd'],
                ['bulletList', 'orderedList'],
                ['link', 'clearFormatting'],
            ])
            /*
             * No attach button, but the editor still accepts a pasted or
             * dragged image. Without this the file would land on the private
             * disk and 404 on the public site, so the setting stays even
             * though nothing in the toolbar uses it.
             */
            ->fileAttachmentsDisk('public')
            ->fileAttachmentsDirectory('rich-text')
            ->fileAttachmentsVisibility('public')
            ->helperText('Select text to style it. Ctrl+Z undoes a change.')
            ->columnSpanFull();
    }
}

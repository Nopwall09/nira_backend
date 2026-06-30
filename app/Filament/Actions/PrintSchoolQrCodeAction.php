<?php

namespace App\Filament\Actions;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Model;

class PrintSchoolQrCodeAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'printSchoolQrCode';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Cetak QR Code')
            ->icon('heroicon-o-qr-code')
            ->modalWidth('sm')
            ->modalCancelAction(false)
            ->modalSubmitAction(false)
            ->modalContent(function (Model $record) {
                $renderer = new ImageRenderer(
                    new RendererStyle(300),
                    new SvgImageBackEnd()
                );
                $writer = new Writer($renderer);
                $qrCodeSvg = $writer->writeString((string) $record->id);

                return view('filament.modals.school-qr-code', [
                    'qrCodeSvg' => $qrCodeSvg,
                    'record' => $record,
                ]);
            });
    }
}
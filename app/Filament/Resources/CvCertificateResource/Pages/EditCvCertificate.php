<?php

namespace App\Filament\Resources\CvCertificateResource\Pages;

use App\Filament\Resources\CvCertificateResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCvCertificate extends EditRecord
{
    protected static string $resource = CvCertificateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\CvCertificateResource\Pages;

use App\Filament\Resources\CvCertificateResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCvCertificates extends ListRecords
{
    protected static string $resource = CvCertificateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

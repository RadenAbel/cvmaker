<?php

namespace App\Filament\Resources\CvPortfolioResource\Pages;

use App\Filament\Resources\CvPortfolioResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCvPortfolios extends ListRecords
{
    protected static string $resource = CvPortfolioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

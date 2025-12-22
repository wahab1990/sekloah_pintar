<?php

namespace App\Filament\Resources\FrontpageHeroResource\Pages;

use App\Filament\Resources\FrontpageHeroResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateFrontpageHero extends CreateRecord
{
    protected static string $resource = FrontpageHeroResource::class;
}

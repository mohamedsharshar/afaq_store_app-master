<?php

namespace Modules\Admin\Filament\Resources\SocialMediaResource\Pages;

use Modules\Admin\Filament\Resources\SocialMediaResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSocialMedia extends CreateRecord
{
    protected static string $resource = SocialMediaResource::class;


        protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

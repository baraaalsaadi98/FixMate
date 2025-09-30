<?php

namespace App\Services;

use App\Models\ServiceProvider;

class ProviderAccountService
{
    public function update(ServiceProvider $provider, array $data): ServiceProvider
    {
        $provider->update($data);
        return $provider;
    }
}

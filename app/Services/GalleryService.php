<?php

namespace App\Services;

use App\Models\ProviderGallery;

class GalleryService
{
    public function create(array $data, int $providerId): ProviderGallery
    {
        $data['service_provider_id'] = $providerId;
        return ProviderGallery::create($data);
    }

    public function delete(ProviderGallery $gallery): void
    {
        $gallery->delete();
    }
}

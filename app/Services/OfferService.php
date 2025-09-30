<?php

namespace App\Services;

use App\Models\Offer;

class OfferService
{
    public function create(array $data, int $providerId): Offer
    {
        $data['provider_id'] = $providerId;
        $data['status'] = 'active';
        return Offer::create($data);
    }

    public function update(Offer $offer, array $data): Offer
    {
        $offer->update($data);
        return $offer;
    }

    public function delete(Offer $offer): void
    {
        $offer->delete();
    }
}

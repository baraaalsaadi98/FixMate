<?php

namespace App\Providers;

use App\Models\Admin;
use App\Models\Offer;
use App\Models\JoinRequest;
use App\Policies\OfferPolicy;
use App\Policies\JoinRequestPolicy;
use App\Policies\ServiceProviderPolicy;
use App\Policies\GalleryPolicy;
use App\Models\ProviderGallery;
use App\Policies\AdminGalleryPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Policies\AdminJoinRequestPolicy;
use App\Policies\AdminOfferPolicy;
use App\Policies\AdminServiceProviderPolicy;
use Illuminate\Support\Facades\Gate;
use App\Models\ServiceProvider as ModelServiceProvider;
use App\Policies\AdminPolicy;

class AuthServiceProvider extends ServiceProvider
{
   protected $policies = [
    Offer::class            => OfferPolicy::class,
    JoinRequest::class      => JoinRequestPolicy::class,
    ModelServiceProvider::class  => ServiceProviderPolicy::class,
    ProviderGallery::class  => GalleryPolicy::class,
];


}


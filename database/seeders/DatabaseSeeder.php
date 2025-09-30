<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\ContactRequest;
use App\Models\EntityPhone;
use App\Models\GovernmentEntity;
use App\Models\JoinRequest;
use App\Models\Notification;
use App\Models\Offer;
use App\Models\ProviderGallery;
use App\Models\ServiceProvider;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\State;
use App\Models\Tag;
use App\Models\User;
use App\Models\VerificationCode;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
   public function run(): void

{
    
    $this->call(RolesAndPermissionsSeeder::class);
    $this->call(AdminSeeder::class);

    State::factory(5)->create()->each(function ($state) {
        \App\Models\City::factory(3)->create(['state_id' => $state->id]);
    });

    Category::factory(5)->create()->each(function ($cat) {
        \App\Models\Subcategory::factory(3)->create(['category_id' => $cat->id]);
    });

    Tag::factory(10)->create();

    
   User::factory(10)->create();

    ServiceProvider::factory(10)->create()->each(function ($provider) {
        ProviderGallery::factory(2)->create(['service_provider_id' => $provider->id]);
        $provider->tags()->attach(Tag::inRandomOrder()->take(3)->pluck('id'));
    });

    Offer::factory(10)->create();
    Slider::factory(5)->create();

   GovernmentEntity::factory(3)->create()->each(function ($entity) {
       EntityPhone::factory(2)->create(['government_entity_id' => $entity->id]);
    });

    
    JoinRequest::factory(5)->create();
    ContactRequest::factory(5)->create();

    Setting::factory(5)->create();

    VerificationCode::factory(10)->create();
    User::all()->each(function ($user) {
            Notification::factory(3)->create([
                'user_id' => $user->id,
            ]);
        });
}

}

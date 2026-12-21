<?php

namespace Tests\Feature;

use App\Gallery;
use App\TravelPackage;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TravelFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_package_detail_displays_its_departure_date()
    {
        $package = $this->createTravelPackage();

        $this->get('/')
            ->assertOk()
            ->assertSee('href="/detail/sample-trip"', false);

        $this->get(route('detail', $package->slug))
            ->assertOk()
            ->assertSee('January 2, 2027');
    }

    public function test_gallery_can_be_updated_without_replacing_its_image()
    {
        $package = $this->createTravelPackage();
        $gallery = Gallery::create([
            'travel_packages_id' => $package->id,
            'image' => 'assets/gallery/retained.jpg',
        ]);
        $admin = User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);
        $admin->roles = 'ADMIN';
        $admin->save();

        $this->actingAs($admin)
            ->put(route('gallery.update', $gallery->id), [
                'travel_packages_id' => $package->id,
            ])
            ->assertRedirect(route('gallery.index'));

        $this->assertDatabaseHas('galleries', [
            'id' => $gallery->id,
            'image' => 'assets/gallery/retained.jpg',
        ]);
    }

    public function test_admin_can_open_and_update_a_travel_package()
    {
        $package = $this->createTravelPackage();
        $admin = User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);
        $admin->roles = 'ADMIN';
        $admin->save();

        $this->actingAs($admin)
            ->get(route('travel-package.edit', $package->id))
            ->assertOk()
            ->assertSee('action="/admin/travel-package/'.$package->id.'"', false);

        $this->put(route('travel-package.update', $package->id), [
            'title' => 'Updated Trip',
            'location' => $package->location,
            'about' => $package->about,
            'featured_event' => $package->featured_event,
            'language' => $package->language,
            'foods' => $package->foods,
            'departured_date' => $package->departured_date,
            'duration' => $package->duration,
            'type' => $package->type,
            'price' => $package->price,
        ])->assertRedirect('/admin/travel-package');

        $this->assertDatabaseHas('travel_packages', [
            'id' => $package->id,
            'title' => 'Updated Trip',
            'slug' => 'updated-trip',
        ]);
    }

    public function test_logout_ends_the_session_and_redirects_to_login()
    {
        $user = User::create([
            'name' => 'Sample User',
            'username' => 'sample-user',
            'email' => 'sample-user@example.com',
            'password' => bcrypt('password'),
        ]);

        $this->actingAs($user)
            ->get('/')
            ->assertSee('action="/logout"', false);

        $this->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }

    private function createTravelPackage()
    {
        return TravelPackage::create([
            'title' => 'Sample Trip',
            'slug' => 'sample-trip',
            'location' => 'Sample Location',
            'about' => 'Sample description',
            'featured_event' => 'Sample event',
            'language' => 'English',
            'foods' => 'Local',
            'departured_date' => '2027-01-02',
            'duration' => '3 days',
            'type' => 'Leisure',
            'price' => 100,
        ]);
    }
}

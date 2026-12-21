<?php

namespace Tests\Feature;

use App\Gallery;
use App\TravelPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GalleryDisplayTest extends TestCase
{
    use RefreshDatabase;

    public function test_popular_card_uses_a_fallback_when_its_gallery_file_is_missing()
    {
        $package = $this->createPackage();
        Gallery::create([
            'travel_packages_id' => $package->id,
            'image' => 'assets/gallery/missing-cover.jpg',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('frontend/images/Popular1.jpg', false)
            ->assertDontSee('storage/assets/gallery/missing-cover.jpg', false);
    }

    public function test_detail_page_shows_multiple_fallback_images_when_gallery_files_are_missing()
    {
        $package = $this->createPackage();
        Gallery::create([
            'travel_packages_id' => $package->id,
            'image' => 'assets/gallery/missing-detail.jpg',
        ]);

        $response = $this->get(route('detail', $package->slug))->assertOk();

        foreach (range(1, 4) as $imageNumber) {
            $response->assertSee('frontend/images/Popular'.$imageNumber.'.jpg', false);
        }

        $response->assertDontSee('storage/assets/gallery/missing-detail.jpg', false);
    }

    private function createPackage()
    {
        return TravelPackage::create([
            'title' => 'Sample Trip',
            'slug' => 'sample-trip',
            'location' => 'Bali',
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

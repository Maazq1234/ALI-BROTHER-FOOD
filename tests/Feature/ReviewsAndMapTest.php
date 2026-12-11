<?php
namespace Tests\Feature;

use App\Models\{Review, Setting};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewsAndMapTest extends TestCase
{
    use RefreshDatabase;

    public function test_average_and_count_use_only_approved_reviews(): void
    {
        Review::create(['display_name' => 'A', 'rating' => 5, 'body' => 'Excellent food and service', 'status' => 'approved']);
        Review::create(['display_name' => 'B', 'rating' => 4, 'body' => 'Very good catering overall', 'status' => 'approved']);
        Review::create(['display_name' => 'C', 'rating' => 1, 'body' => 'Pending text should hide', 'status' => 'pending']);
        $this->get('/reviews')->assertOk()->assertSee('4.5')->assertSee('Based on 2 reviews')->assertDontSee('Pending text should hide');
    }

    public function test_no_reviews_means_no_fake_rating(): void
    {
        $this->get('/reviews')->assertOk()->assertSee('No reviews yet')->assertDontSee('Based on');
    }

    public function test_rating_is_one_to_five_and_new_reviews_wait_for_approval(): void
    {
        $ok = ['display_name' => 'Sam', 'body' => 'Lovely wedding food, thank you'];
        $this->post('/reviews', $ok + ['rating' => 6])->assertSessionHasErrors('rating');
        $this->post('/reviews', $ok + ['rating' => 0])->assertSessionHasErrors('rating');
        $this->post('/reviews', $ok + ['rating' => 5]);
        $this->assertSame('pending', Review::first()->status);
        $this->get('/reviews')->assertDontSee('Lovely wedding food');
    }

    public function test_contact_map_uses_the_configured_address_only(): void
    {
        $this->get('/contact')->assertOk()->assertDontSee('<iframe', false)->assertDontSee('Get Directions');
        Setting::create(['key' => 'address', 'value' => 'Test Road, Peshawar']);
        $this->get('/contact')->assertOk()->assertSee('<iframe', false)->assertSee('Get Directions')
            ->assertSee('https://www.google.com/maps/dir/?api=1&destination=Test%20Road%2C%20Peshawar');
    }
}
<?php

use App\Models\BrandProfile;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('brand can publish a requirement to the marketplace', function () {
    $brandUser = User::create([
        'name' => 'Campaign Brand',
        'email' => 'campaign_brand@test.com',
        'password' => Hash::make('password'),
        'role' => 'brand',
    ]);

    $brandProfile = BrandProfile::create([
        'user_id' => $brandUser->id,
        'company_name' => 'Campaign Brand Co',
    ]);

    $category = Category::create([
        'name' => 'Fashion Modeling',
        'slug' => 'fashion-modeling',
        'status' => 'active',
    ]);

    $response = $this->actingAs($brandUser)->post(route('brand.campaigns.store'), [
        'title' => 'Sula Vineyard Lookbook Photoshoot',
        'campaign_name' => 'Aura Festiva 2026',
        'category_id' => $category->id,
        'campaign_type' => 'photoshoot',
        'description' => 'Looking for fashion models for a vineyard lookbook shoot.',
        'talent_type' => 'model',
        'gender_req' => 'female',
        'number_required' => 2,
        'height_min_cm' => 170,
        'height_max_cm' => 182,
        'age_min' => 20,
        'age_max' => 30,
        'work_mode' => 'on_site',
        'city' => 'Nashik',
        'venue' => 'Sula Vineyards Studio',
        'shoot_date' => '2026-12-20',
        'call_time' => '08:30 AM',
        'application_deadline' => '2026-12-15',
        'budget_type' => 'fixed',
        'budget_min' => 30000,
        'budget_max' => 60000,
        'deliverable_names' => ['High-Res Edited Photos', ''],
        'deliverable_types' => ['photo_pack', 'reel'],
        'deliverable_quantities' => [10, 1],
        'usage_duration' => '12_months',
        'geography' => 'India',
        'exclusivity' => 'category',
    ]);

    $campaign = Campaign::where('slug', 'sula-vineyard-lookbook-photoshoot')->firstOrFail();

    $response
        ->assertRedirect(route('brand.campaigns'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('campaigns', [
        'id' => $campaign->id,
        'brand_profile_id' => $brandProfile->id,
        'title' => 'Sula Vineyard Lookbook Photoshoot',
        'campaign_name' => 'Aura Festiva 2026',
        'status' => 'published',
        'budget_min' => 30000,
        'budget_max' => 60000,
    ]);

    $this->assertDatabaseHas('campaign_deliverables', [
        'campaign_id' => $campaign->id,
        'name' => 'High-Res Edited Photos',
        'type' => 'photo_pack',
        'quantity' => 10,
    ]);

    $this->assertDatabaseHas('campaign_usage_rights', [
        'campaign_id' => $campaign->id,
        'duration' => '12_months',
        'geography' => 'India',
        'exclusivity' => 'category',
    ]);

    expect($campaign->deliverables)->toHaveCount(1);
    expect($campaign->usageRight)->not->toBeNull();
});

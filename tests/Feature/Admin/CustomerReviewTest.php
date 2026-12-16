<?php

namespace Tests\Feature\Admin;

use App\Models\CustomerReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomerReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_customer_reviews(): void
    {
        $this->get(route('admin.customer-reviews.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_preview_an_image_on_the_create_and_edit_forms(): void
    {
        $this->withoutVite();
        $user = User::factory()->create();
        $review = CustomerReview::create([
            'name' => 'سارة محمد',
            'comment' => 'تجربة العميل.',
            'system_type' => 'النظام التعليمي',
            'image_path' => 'customer-reviews/sara.png',
        ]);

        $this->actingAs($user)
            ->get(route('admin.customer-reviews.create'))
            ->assertOk()
            ->assertSee('data-review-image-input', false)
            ->assertSee('data-review-image-preview', false)
            ->assertSee('data-review-upload-icon', false);

        $this->get(route('admin.customer-reviews.edit', $review))
            ->assertOk()
            ->assertSee('data-review-image-input', false)
            ->assertSee('data-review-image-preview', false)
            ->assertSee(url('storage/customer-reviews/sara.png'), false)
            ->assertSee('review-image-full-link', false);
    }

    public function test_admin_can_create_a_customer_review_with_an_image(): void
    {
        Storage::fake('public');
        $this->withoutVite();
        $user = User::factory()->create();
        $image = UploadedFile::fake()->image('customer.png', 400, 400);

        $response = $this->actingAs($user)->post(route('admin.customer-reviews.store'), [
            'name' => 'سارة محمد',
            'comment' => 'تجربتي كانت ممتازة.',
            'system_type' => 'نظام إدارة التعلم',
            'image' => $image,
        ]);

        $response->assertRedirect(route('admin.customer-reviews.index'));
        $this->assertDatabaseHas('customer_reviews', [
            'name' => 'سارة محمد',
            'comment' => 'تجربتي كانت ممتازة.',
            'system_type' => 'نظام إدارة التعلم',
        ]);

        $review = CustomerReview::query()->firstOrFail();
        $this->assertNotNull($review->image_path);
        Storage::disk('public')->assertExists($review->image_path);

        $this->actingAs($user)
            ->get(route('admin.customer-reviews.index'))
            ->assertOk()
            ->assertSee(url('storage/'.$review->image_path), false);
    }

    public function test_admin_cannot_create_a_customer_review_with_missing_required_fields(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('admin.customer-reviews.create'))
            ->post(route('admin.customer-reviews.store'), [])
            ->assertRedirect(route('admin.customer-reviews.create'))
            ->assertSessionHasErrors([
                'name' => 'الاسم مطلوب.',
                'comment' => 'التعليق مطلوب.',
                'system_type' => 'نوع النظام مطلوب.',
            ]);

        $this->assertDatabaseCount('customer_reviews', 0);
    }

    public function test_admin_cannot_upload_a_non_image_as_a_customer_review_image(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->createWithContent('script.svg', '<svg></svg>');

        $this->actingAs(User::factory()->create())
            ->from(route('admin.customer-reviews.create'))
            ->post(route('admin.customer-reviews.store'), [
                'name' => 'سارة محمد',
                'comment' => 'تجربة جيدة.',
                'system_type' => 'نظام إدارة التعلم',
                'image' => $file,
            ])
            ->assertRedirect(route('admin.customer-reviews.create'))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('customer_reviews', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('customer-reviews'));
    }

    public function test_admin_cannot_upload_a_customer_review_image_over_two_megabytes(): void
    {
        $image = UploadedFile::fake()->image('large.png', 64, 64)->size(2049);

        $this->actingAs(User::factory()->create())
            ->from(route('admin.customer-reviews.create'))
            ->post(route('admin.customer-reviews.store'), [
                'name' => 'سارة محمد',
                'comment' => 'تجربة جيدة.',
                'system_type' => 'نظام إدارة التعلم',
                'image' => $image,
            ])
            ->assertRedirect(route('admin.customer-reviews.create'))
            ->assertSessionHasErrors(['image' => 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت.']);

        $this->assertDatabaseCount('customer_reviews', 0);
    }

    public function test_admin_cannot_upload_a_customer_review_image_with_oversized_dimensions(): void
    {
        $image = UploadedFile::fake()->image('large.png', 3001, 20);

        $this->actingAs(User::factory()->create())
            ->from(route('admin.customer-reviews.create'))
            ->post(route('admin.customer-reviews.store'), [
                'name' => 'سارة محمد',
                'comment' => 'تجربة جيدة.',
                'system_type' => 'نظام إدارة التعلم',
                'image' => $image,
            ])
            ->assertRedirect(route('admin.customer-reviews.create'))
            ->assertSessionHasErrors(['image' => 'أبعاد الصورة يجب ألا تتجاوز 3000 × 3000 بكسل.']);

        $this->assertDatabaseCount('customer_reviews', 0);
    }

    public function test_admin_can_update_review_fields_without_removing_the_existing_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('customer-reviews/current.png', 'existing image');
        $review = CustomerReview::create([
            'name' => 'سارة محمد',
            'comment' => 'تعليق قديم.',
            'system_type' => 'النظام القديم',
            'image_path' => 'customer-reviews/current.png',
        ]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.customer-reviews.update', $review), [
                'name' => 'سارة أحمد',
                'comment' => 'تعليق محدث.',
                'system_type' => 'النظام الجديد',
            ])
            ->assertRedirect(route('admin.customer-reviews.index'));

        $this->assertDatabaseHas('customer_reviews', [
            'id' => $review->id,
            'name' => 'سارة أحمد',
            'comment' => 'تعليق محدث.',
            'system_type' => 'النظام الجديد',
            'image_path' => 'customer-reviews/current.png',
        ]);
        Storage::disk('public')->assertExists('customer-reviews/current.png');
    }

    public function test_admin_can_delete_a_customer_review_and_its_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('customer-reviews/remove.png', 'image');
        $review = CustomerReview::create([
            'name' => 'سارة محمد',
            'comment' => 'تعليق العميل.',
            'system_type' => 'النظام التعليمي',
            'image_path' => 'customer-reviews/remove.png',
        ]);

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.customer-reviews.destroy', $review))
            ->assertRedirect(route('admin.customer-reviews.index'));

        $this->assertDatabaseMissing('customer_reviews', ['id' => $review->id]);
        Storage::disk('public')->assertMissing('customer-reviews/remove.png');
    }

    public function test_customer_review_content_is_escaped_in_the_admin_list(): void
    {
        $this->withoutVite();
        CustomerReview::create([
            'name' => 'عميل <script>alert(1)</script>',
            'comment' => 'تعليق <script>alert(2)</script>',
            'system_type' => 'نظام تجريبي',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.customer-reviews.index'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('&lt;script&gt;alert(2)&lt;/script&gt;', false)
            ->assertSee('data-admin-confirm-dialog', false)
            ->assertSee('data-admin-confirm-form', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('<script>alert(2)</script>', false);
    }
}

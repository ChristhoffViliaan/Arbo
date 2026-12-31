<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartItemControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_customers_can_browse_products_and_manage_their_cart(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create([
            'name' => 'Moulding',
            'quantity' => 5,
            'show_price' => true,
            'unit_price' => 15000,
        ]);

        $this->actingAs($customer)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Moulding')
            ->assertSee('Rp 15.000')
            ->assertSee('Add to cart');

        $this->post(route('dashboard.cart.store'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertRedirect(route('dashboard'));

        $cartItem = CartItem::firstOrFail();
        $this->assertSame(2, $cartItem->quantity);

        $this->post(route('dashboard.cart.store'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('cart_items', [
            'id' => $cartItem->id,
            'quantity' => 4,
        ]);

        $this->patch(route('dashboard.cart.update', $cartItem), [
            'quantity' => 3,
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('cart_items', [
            'id' => $cartItem->id,
            'quantity' => 3,
        ]);

        $this->delete(route('dashboard.cart.destroy', $cartItem))
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseMissing('cart_items', ['id' => $cartItem->id]);
    }

    public function test_checkout_link_prefills_whatsapp_with_the_cart_contents(): void
    {
        $customer = User::factory()->create(['name' => 'Arbo Customer']);
        $product = Product::factory()->create(['name' => 'Moulding']);
        $customer->shoppingCart()->create()
            ->items()->create(['product_id' => $product->id, 'quantity' => 2]);

        $this->actingAs($customer)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Checkout on WhatsApp')
            ->assertSee('href="'.route('dashboard.cart.checkout').'"', false);

        $this->get(route('dashboard.cart.checkout'))
            ->assertRedirect(
                'https://wa.me/6285940790005?text='.rawurlencode(
                    "Hello Arbo, I would like to order:\n- Moulding x 2\n\nName: Arbo Customer"
                )
            );
    }

    public function test_checkout_returns_to_the_dashboard_when_cart_is_empty(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('dashboard.cart.checkout'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('status', 'Your cart is empty.');
    }

    public function test_customers_cannot_add_more_units_than_are_in_stock(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create(['quantity' => 2]);

        $this->actingAs($customer)
            ->post(route('dashboard.cart.store'), [
                'product_id' => $product->id,
                'quantity' => 3,
            ])
            ->assertSessionHasErrors([
                'quantity' => "Only 2 units of {$product->name} are currently available.",
            ]);

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_customers_cannot_change_another_users_cart_item(): void
    {
        $owner = User::factory()->create();
        $customer = User::factory()->create();
        $product = Product::factory()->create(['quantity' => 4]);
        $cartItem = $owner->shoppingCart()->create()
            ->items()->create(['product_id' => $product->id, 'quantity' => 2]);

        $this->actingAs($customer)
            ->patch(route('dashboard.cart.update', $cartItem), ['quantity' => 1])
            ->assertNotFound();

        $this->delete(route('dashboard.cart.destroy', $cartItem))
            ->assertNotFound();

        $this->assertDatabaseHas('cart_items', [
            'id' => $cartItem->id,
            'quantity' => 2,
        ]);
    }

    public function test_unauthenticated_customers_are_redirected_to_login(): void
    {
        $product = Product::factory()->create(['quantity' => 3]);

        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->post(route('dashboard.cart.store'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertRedirect(route('login'));
    }

    public function test_customers_cannot_open_the_admin_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }
}

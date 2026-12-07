<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\OpeningStock;
use App\Models\Permission;
use App\Models\Role;
use App\Models\StockBalance;
use App\Models\StockLayer;
use App\Models\StockLocation;
use App\Models\StockMovement;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class InventoryFoundationTest extends TestCase
{
    use RefreshDatabase;

    private Item $item;
    private Unit $piece;
    private Unit $pack;
    private StockLocation $main;
    private StockLocation $used;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        $this->seed();
        $this->actingAs(User::where('email', 'admin@lanmic.com')->firstOrFail());
        $this->piece = Unit::create(['code' => 'PCS', 'name' => 'Piece', 'active' => true, 'allows_fractional' => false]);
        $this->pack = Unit::create(['code' => 'PACK', 'name' => 'Pack', 'active' => true, 'allows_fractional' => false,
            'conversion_unit_id' => $this->piece->id, 'conversion_quantity' => 1, 'converted_quantity' => 12]);
        $category = ItemCategory::create(['code' => 'PARTS', 'name' => 'Parts', 'active' => true]);
        $this->item = Item::create(['item_code' => 'PART-1', 'name' => 'Spare part', 'description' => 'Spare part', 'base_unit_id' => $this->piece->id, 'category_id' => $category->id, 'active' => true]);
        $this->main = StockLocation::where('code', 'MAIN')->firstOrFail();
        $this->used = StockLocation::where('code', 'USED')->firstOrFail();
    }

    private function payload(string $quantity = '2', string $cost = '1200', ?StockLocation $location = null): array
    {
        return ['submission_key' => (string) Str::uuid(), 'opening_date' => today()->toDateString(), 'reference' => 'Physical count', 'action' => 'draft',
            'lines' => [['item_id' => $this->item->id, 'location_id' => ($location ?? $this->main)->id, 'unit_id' => $this->pack->id,
                'quantity' => $quantity, 'unit_cost' => $cost, 'fifo_date' => today()->subDays(3)->toDateString()]]];
    }

    private function draft(?array $payload = null): OpeningStock
    {
        $payload ??= $this->payload();
        $this->post(route('opening-stock.store'), $payload)->assertSessionHasNoErrors()->assertSessionHas('success');
        return OpeningStock::where('submission_key', $payload['submission_key'])->firstOrFail();
    }

    private function postOpening(OpeningStock $opening): void
    {
        $this->post(route('opening-stock.post', $opening))->assertSessionHasNoErrors()->assertSessionHas('success');
    }

    public function test_locations_support_main_additional_and_used_stores(): void
    {
        $this->assertSame('main', $this->main->type);
        $this->assertSame('used', $this->used->type);
        $this->post(route('locations.store'), ['code' => ' store-2 ', 'name' => 'Second Store', 'type' => 'store', 'active' => 1])->assertSessionHasNoErrors();
        $store = StockLocation::where('code', 'STORE-2')->firstOrFail();
        $this->get(route('locations.edit', $store))->assertOk();
        $this->put(route('locations.update', $store), ['code' => 'STORE-2', 'name' => 'Maintenance Store', 'type' => 'store', 'active' => 1])->assertSessionHasNoErrors();
        $this->get(route('locations.index', ['search' => 'Maintenance']))->assertOk()->assertSee('Maintenance Store');
        $this->postJson(route('locations.store'), ['code' => 'MAIN-2', 'name' => 'Another main', 'type' => 'main', 'active' => 1])->assertUnprocessable()->assertJsonValidationErrors('main_slot');
        $this->putJson(route('locations.update', $this->main), ['code' => 'MAIN', 'name' => 'Main', 'type' => 'store', 'active' => 1])->assertUnprocessable();
    }

    public function test_draft_converts_units_and_cost_without_changing_stock(): void
    {
        $opening = $this->draft();
        $line = $opening->lines()->firstOrFail();
        $this->assertSame('24.000000', $line->stock_quantity);
        $this->assertSame('100.0000000000', $line->stock_unit_cost);
        $this->assertSame('2400.00000000', $line->total_value);
        $this->assertCount(2, $line->unit_path_ids);
        $this->assertDatabaseCount('stock_balances', 0);
        $this->assertDatabaseCount('stock_layers', 0);
        $this->assertDatabaseCount('stock_movements', 0);
        $this->get(route('opening-stock.show', $opening))->assertOk()->assertSee('24 PCS')->assertSee('2400');
        $this->get(route('opening-stock.edit', $opening))->assertOk();
    }

    public function test_posting_is_idempotent_and_creates_balances_fifo_layers_and_movements(): void
    {
        $opening = $this->draft();
        $this->postOpening($opening);
        $this->postOpening($opening);
        $this->assertSame('posted', $opening->fresh()->status);
        $this->assertDatabaseHas('stock_balances', ['item_id' => $this->item->id, 'location_id' => $this->main->id, 'quantity' => 24, 'value' => 2400]);
        $this->assertDatabaseCount('stock_layers', 1);
        $this->assertDatabaseCount('stock_movements', 1);
        $this->assertDatabaseCount('stock_opening_positions', 1);
        $this->assertSame('2400.00000000', StockLayer::firstOrFail()->remaining_value);
        Http::assertNothingSent();
    }

    public function test_multiple_cost_layers_are_ordered_by_fifo_and_values_reconcile(): void
    {
        $payload = $this->payload('1', '1200');
        $payload['lines'][] = array_merge($payload['lines'][0], ['quantity' => '2', 'unit_cost' => '1440', 'fifo_date' => today()->subDays(8)->toDateString()]);
        $opening = $this->draft($payload);
        $this->postOpening($opening);
        $this->assertDatabaseHas('stock_balances', ['quantity' => 36, 'value' => 4080]);
        $this->assertDatabaseCount('stock_layers', 2);
        $this->get(route('stock.index', ['mode' => 'layers']))->assertOk()->assertSeeInOrder(['120', '100']);
        $this->assertEquals(StockBalance::sum('value'), StockLayer::sum('remaining_value'));
        $this->assertEquals(StockBalance::sum('quantity'), StockMovement::sum('quantity'));
    }

    public function test_locations_are_separate_and_duplicate_openings_for_one_position_are_blocked(): void
    {
        $first = $this->draft();
        $this->postOpening($first);
        $duplicate = $this->draft();
        $this->post(route('opening-stock.post', $duplicate))->assertSessionHasErrors('opening_stock');
        $this->assertSame('draft', $duplicate->fresh()->status);
        $used = $this->draft($this->payload('1', '600', $this->used));
        $this->postOpening($used);
        $this->assertDatabaseCount('stock_balances', 2);
        $this->assertDatabaseHas('stock_balances', ['location_id' => $this->used->id, 'quantity' => 12, 'value' => 600]);
        $this->get(route('stock.index', ['location_id' => $this->used->id]))->assertOk()->assertSee('Used Items');
        $this->putJson(route('locations.update', $this->used), ['code' => 'USED', 'name' => 'Used Items', 'type' => 'used', 'active' => 0])->assertUnprocessable()->assertJsonValidationErrors('active');
    }

    public function test_failed_multi_location_post_rolls_back_every_new_movement(): void
    {
        $this->postOpening($this->draft());
        $payload = $this->payload('1', '600', $this->used);
        $payload['lines'][] = $this->payload()['lines'][0];
        $opening = $this->draft($payload);
        $this->post(route('opening-stock.post', $opening))->assertSessionHasErrors('opening_stock');
        $this->assertDatabaseCount('stock_balances', 1);
        $this->assertDatabaseCount('stock_layers', 1);
        $this->assertDatabaseCount('stock_movements', 1);
        $this->assertSame('draft', $opening->fresh()->status);
    }

    public function test_fifo_value_keeps_exact_extended_cost_instead_of_rounded_unit_cost(): void
    {
        $opening = $this->draft($this->payload('1', '1'));
        $this->postOpening($opening);
        $layer = StockLayer::firstOrFail();
        $this->assertSame('0.0833333333', $layer->unit_cost);
        $this->assertSame('1.00000000', $layer->remaining_value);
        $this->assertSame('1.00000000', StockBalance::firstOrFail()->value);
    }

    public function test_posted_documents_and_unit_definitions_are_protected(): void
    {
        $payload = $this->payload();
        $opening = $this->draft($payload);
        $this->postOpening($opening);
        $payload['lines'][0]['quantity'] = '9';
        $this->put(route('opening-stock.update', $opening), $payload)->assertSessionHasErrors('opening_stock');
        $this->assertSame('24.000000', StockBalance::firstOrFail()->quantity);
        $this->putJson(route('units.update', $this->pack), ['code' => 'PACK', 'name' => 'Pack', 'allows_fractional' => 0, 'active' => 1,
            'conversion_unit_id' => $this->piece->id, 'conversion_quantity' => 1, 'converted_quantity' => 24])->assertUnprocessable();
        $this->putJson(route('items.update', $this->item), ['item_code' => 'PART-1', 'name' => 'Spare part', 'category_id' => $this->item->category_id, 'base_unit_id' => $this->pack->id, 'active' => 1])->assertUnprocessable()->assertJsonValidationErrors('base_unit_id');
        $this->putJson(route('locations.update', $this->used), ['code' => 'USED', 'name' => 'Used Items', 'type' => 'used', 'active' => 0])->assertRedirect();
        $this->putJson(route('locations.update', $this->main), ['code' => 'MAIN', 'name' => 'Main Store', 'type' => 'main', 'active' => 0])->assertUnprocessable();
    }

    public function test_changed_draft_conversions_require_review_before_posting(): void
    {
        $opening = $this->draft();
        $this->pack->update(['converted_quantity' => 24]);
        $this->post(route('opening-stock.post', $opening))->assertSessionHasErrors('opening_stock');
        $this->assertDatabaseCount('stock_movements', 0);
        $payload = $this->payload();
        $payload['submission_key'] = $opening->submission_key;
        $this->put(route('opening-stock.update', $opening), $payload)->assertSessionHasNoErrors();
        $this->postOpening($opening);
        $this->assertSame('48.000000', StockBalance::firstOrFail()->quantity);
    }

    public function test_reversal_is_audited_idempotent_and_allows_a_replacement_opening(): void
    {
        $opening = $this->draft();
        $this->postOpening($opening);
        $url = route('opening-stock.reverse', $opening);
        $this->postJson($url, [])->assertUnprocessable()->assertJsonValidationErrors('reason');
        $this->post($url, ['reason' => 'Count corrected'])->assertSessionHasNoErrors();
        $this->post($url, ['reason' => 'Repeated request'])->assertSessionHasNoErrors();
        $this->assertSame('reversed', $opening->fresh()->status);
        $this->assertSame('Count corrected', $opening->fresh()->reversal_reason);
        $this->assertSame('0.000000', StockBalance::firstOrFail()->quantity);
        $this->assertSame('0.00000000', StockLayer::firstOrFail()->remaining_value);
        $this->assertDatabaseCount('stock_movements', 2);
        $this->assertDatabaseCount('stock_opening_positions', 0);
        $this->postOpening($this->draft($this->payload('1', '600')));
        $this->assertDatabaseHas('stock_balances', ['quantity' => 12, 'value' => 600]);
    }

    public function test_consumed_layers_cannot_be_reversed(): void
    {
        $opening = $this->draft();
        $this->postOpening($opening);
        StockLayer::query()->update(['remaining_quantity' => 12]);
        $this->post(route('opening-stock.reverse', $opening), ['reason' => 'Cannot reverse consumed stock'])->assertSessionHasErrors('opening_stock');
        $this->assertSame('posted', $opening->fresh()->status);
        $this->assertDatabaseCount('stock_movements', 1);
    }

    public function test_incompatible_units_and_fractional_whole_units_leave_no_partial_records(): void
    {
        $kilogram = Unit::create(['code' => 'KG', 'name' => 'Kilogram', 'allows_fractional' => true, 'active' => true]);
        $payload = $this->payload();
        $payload['lines'][0]['unit_id'] = $kilogram->id;
        $this->post(route('opening-stock.store'), $payload)->assertSessionHasErrors('lines');
        $this->post(route('opening-stock.store'), $this->payload('0.5'))->assertSessionHasErrors('lines');
        $this->assertDatabaseCount('opening_stocks', 0);
        $this->assertDatabaseCount('stock_balances', 0);
    }

    public function test_inverse_and_chained_conversions_use_decimal_arithmetic(): void
    {
        $metre = Unit::create(['code' => 'M', 'name' => 'Metre', 'allows_fractional' => true, 'active' => true]);
        $kilometre = Unit::create(['code' => 'KM', 'name' => 'Kilometre', 'allows_fractional' => true, 'active' => true,
            'conversion_unit_id' => $metre->id, 'conversion_quantity' => 1, 'converted_quantity' => 1000]);
        $millimetre = Unit::create(['code' => 'MM', 'name' => 'Millimetre', 'allows_fractional' => true, 'active' => true,
            'conversion_unit_id' => $metre->id, 'conversion_quantity' => 1000, 'converted_quantity' => 1]);
        $this->item->update(['base_unit_id' => $kilometre->id]);
        $payload = $this->payload('1', '0.1');
        $payload['lines'][0]['unit_id'] = $millimetre->id;
        $opening = $this->draft($payload);
        $this->assertSame('0.000001', $opening->lines()->firstOrFail()->stock_quantity);
        $this->assertSame('0.10000000', $opening->lines()->firstOrFail()->total_value);
        $this->postOpening($opening);
        $this->assertSame('0.10000000', StockBalance::firstOrFail()->value);
    }

    public function test_duplicate_submission_and_invalid_dates_are_rejected(): void
    {
        $payload = $this->payload();
        $this->draft($payload);
        $this->postJson(route('opening-stock.store'), $payload)->assertUnprocessable()->assertJsonValidationErrors('submission_key');
        $payload['submission_key'] = (string) Str::uuid();
        $payload['lines'][0]['fifo_date'] = today()->addDay()->toDateString();
        $this->postJson(route('opening-stock.store'), $payload)->assertUnprocessable()->assertJsonValidationErrors('lines.0.fifo_date');
    }

    public function test_enquiry_pages_and_permissions_are_separate_from_draft_and_post_access(): void
    {
        $this->postOpening($this->draft());
        foreach (['balances', 'layers', 'movements'] as $mode) $this->get(route('stock.index', ['mode' => $mode]))->assertOk()->assertSee('PART-1');
        $this->get(route('stock.index', ['mode' => 'movements', 'to' => today()->toDateString()]))->assertOk();
        $this->get(route('locations.create'))->assertOk();
        $this->get(route('opening-stock.create'))->assertOk();
        $user = User::where('email', 'user@lanmic.com')->firstOrFail();
        $this->actingAs($user);
        $this->get(route('stock.index'))->assertForbidden();
        $this->get(route('locations.index'))->assertForbidden();
        $role = Role::create(['name' => 'Stock clerk', 'status' => 'active']);
        $role->permissions()->attach(Permission::whereIn('name', ['view-stock', 'manage-opening-stock'])->pluck('id'));
        $user->roles()->attach($role);
        $user->unsetRelation('roles');
        $this->get(route('stock.index'))->assertOk();
        $this->get(route('opening-stock.create'))->assertOk();
        $this->post(route('opening-stock.post', OpeningStock::firstOrFail()))->assertForbidden();
        $payload = $this->payload();
        $payload['action'] = 'post';
        $this->post(route('opening-stock.store'), $payload)->assertForbidden();
        $this->get('/home')->assertOk()->assertSee('Opening Stock')->assertSee('Stock Enquiry');
    }
}

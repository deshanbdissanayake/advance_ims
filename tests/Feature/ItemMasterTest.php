<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ItemMasterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        $this->seed();
        $this->actingAs(User::where('email', 'admin@lanmic.com')->firstOrFail());
    }

    private function masters(): array
    {
        $category = ItemCategory::create(['code' => 'OFFICE', 'name' => 'Office supplies', 'active' => true]);
        $piece = Unit::create(['code' => 'PCS', 'name' => 'Piece', 'allows_fractional' => false, 'active' => true]);
        return [$category, $piece];
    }

    private function unitPayload(Unit $target, string $from = '1', string $to = '12', string $code = 'PACK'): array
    {
        return ['code' => $code, 'name' => $code, 'active' => 1, 'allows_fractional' => 0,
            'conversion_unit_id' => $target->id, 'conversion_quantity' => $from, 'converted_quantity' => $to];
    }

    private function itemPayload(ItemCategory $category, Unit $unit, string $code = 'PEN'): array
    {
        return ['item_code' => $code, 'name' => 'Blue pen', 'category_id' => $category->id,
            'base_unit_id' => $unit->id, 'notes' => 'Fine point', 'active' => 1];
    }

    public function test_categories_and_units_can_be_created_edited_and_searched(): void
    {
        $this->post(route('item-categories.store'), ['code' => ' office ', 'name' => 'Office', 'description' => 'Office items', 'active' => 1])->assertSessionHasNoErrors();
        $category = ItemCategory::firstOrFail();
        $this->assertSame('OFFICE', $category->code);
        $this->put(route('item-categories.update', $category), ['code' => 'OFFICE', 'name' => 'Stationery', 'active' => 1])->assertSessionHasNoErrors();
        $this->post(route('units.store'), ['code' => ' pcs ', 'name' => 'Piece', 'allows_fractional' => 0, 'active' => 1])->assertSessionHasNoErrors();
        $unit = Unit::firstOrFail();
        $this->assertSame('PCS', $unit->code);
        $this->put(route('units.update', $unit), ['code' => 'PCS', 'name' => 'Pieces', 'allows_fractional' => 0, 'active' => 0])->assertSessionHasNoErrors();
        $this->get(route('item-categories.index', ['search' => 'Stationery']))->assertOk()->assertSee('Stationery');
        $this->get(route('units.index', ['status' => '0']))->assertOk()->assertSee('Pieces');
        foreach (['item-categories.create', 'item-categories.edit', 'units.create', 'units.edit'] as $route) {
            $record = str_starts_with($route, 'units') ? $unit : $category;
            $this->get(route($route, str_ends_with($route, '.edit') ? $record : []))->assertOk();
        }
    }

    public function test_conversion_is_created_in_units_and_is_shared_by_items(): void
    {
        [$category, $piece] = $this->masters();
        $this->post(route('units.store'), $this->unitPayload($piece))->assertSessionHasNoErrors();
        $pack = Unit::where('code', 'PACK')->firstOrFail();
        $this->assertSame('1 PACK = 12 PCS', $pack->conversion_label);
        foreach (['PEN', 'BOTTLE'] as $code) {
            $this->post(route('items.store'), $this->itemPayload($category, $pack, $code))->assertSessionHasNoErrors();
        }
        $this->assertSame(2, $pack->baseItems()->count());
        $this->assertDatabaseCount('item_units', 0);
        $this->assertDatabaseCount('requisition_items', 0);
        $this->get(route('units.index'))->assertOk()->assertSee('1 PACK = 12 PCS');
        Http::assertNothingSent();
    }

    public function test_arbitrary_quantities_and_decimal_equivalents_are_preserved(): void
    {
        $kilometre = Unit::create(['code' => 'KM', 'name' => 'Kilometre', 'active' => true, 'allows_fractional' => true]);
        $this->post(route('units.store'), $this->unitPayload($kilometre, '1000', '1', 'M'))->assertSessionHasNoErrors();
        $metre = Unit::where('code', 'M')->firstOrFail();
        $this->assertSame('1000 M = 1 KM', $metre->conversion_label);
        $this->assertSame('1000.000000', $metre->conversion_quantity);
        $this->assertSame('1.000000', $metre->converted_quantity);
        $this->post(route('units.store'), $this->unitPayload($metre, '1', '0.001', 'MM'))->assertSessionHasNoErrors();
        $this->assertSame('1 MM = 0.001 M', Unit::where('code', 'MM')->firstOrFail()->conversion_label);
        $this->get(route('units.edit', $metre))->assertOk()->assertSee('conversion_quantity')->assertSee('converted_quantity');
    }

    public function test_conversion_can_be_edited_or_removed_in_units(): void
    {
        [, $piece] = $this->masters();
        $this->post(route('units.store'), $this->unitPayload($piece))->assertSessionHasNoErrors();
        $pack = Unit::where('code', 'PACK')->firstOrFail();
        $this->put(route('units.update', $pack), $this->unitPayload($piece, '1', '24'))->assertSessionHasNoErrors();
        $this->assertSame('1 PACK = 24 PCS', $pack->fresh()->conversion_label);
        $this->put(route('units.update', $pack), ['code' => 'PACK', 'name' => 'Pack', 'allows_fractional' => 0, 'active' => 1, 'conversion_unit_id' => null])->assertSessionHasNoErrors();
        $pack->refresh();
        $this->assertNull($pack->conversion_unit_id);
        $this->assertNull($pack->conversion_quantity);
        $this->assertNull($pack->converted_quantity);
    }

    public function test_invalid_missing_and_over_precision_quantities_are_rejected(): void
    {
        [, $piece] = $this->masters();
        foreach (['0', '-1', '1.0000001', '1e3', '1000000000000'] as $quantity) {
            $this->postJson(route('units.store'), $this->unitPayload($piece, $quantity))->assertUnprocessable()->assertJsonValidationErrors('conversion_quantity');
            $this->postJson(route('units.store'), $this->unitPayload($piece, '1', $quantity))->assertUnprocessable()->assertJsonValidationErrors('converted_quantity');
        }
        $payload = $this->unitPayload($piece);
        unset($payload['converted_quantity']);
        $this->postJson(route('units.store'), $payload)->assertUnprocessable()->assertJsonValidationErrors('converted_quantity');
        $this->assertDatabaseCount('units', 1);
    }

    public function test_self_conversions_and_indirect_cycles_are_rejected(): void
    {
        [, $piece] = $this->masters();
        $this->putJson(route('units.update', $piece), $this->unitPayload($piece, '1', '1', 'PCS'))->assertUnprocessable()->assertJsonValidationErrors('conversion_unit_id');
        $this->post(route('units.store'), $this->unitPayload($piece))->assertSessionHasNoErrors();
        $pack = Unit::where('code', 'PACK')->firstOrFail();
        $this->post(route('units.store'), $this->unitPayload($pack, '1', '10', 'CARTON'))->assertSessionHasNoErrors();
        $carton = Unit::where('code', 'CARTON')->firstOrFail();
        $this->putJson(route('units.update', $piece), $this->unitPayload($carton, '1', '1', 'PCS'))->assertUnprocessable()->assertJsonValidationErrors('conversion_unit_id');
        $this->assertNull($piece->fresh()->conversion_unit_id);
    }

    public function test_item_forms_have_searchable_selects_and_no_conversion_editor(): void
    {
        [$category, $piece] = $this->masters();
        $this->get(route('items.create'))->assertOk()->assertSee('Search category by code or name')->assertSee('Search unit by code or name')->assertSee('select2.min.js')->assertDontSee('Add Alternative Unit')->assertDontSee('conversionRows');
        $payload = $this->itemPayload($category, $piece);
        $this->post(route('items.store'), $payload)->assertSessionHasNoErrors();
        $item = Item::firstOrFail();
        $this->get(route('items.edit', $item))->assertOk()->assertSee('searchable-master-select')->assertDontSee('Add Alternative Unit');
        $payload['name'] = 'Updated pen';
        $payload['active'] = 0;
        $this->put(route('items.update', $item), $payload)->assertSessionHasNoErrors();
        $this->assertSame('Updated pen', $item->fresh()->name);
        $this->assertFalse($item->fresh()->active);
        $this->get(route('items.show', $item))->assertOk()->assertDontSee('Units &amp; conversions', false);
        $payload['conversions'] = [['unit_id' => $piece->id, 'conversion_factor' => 1, 'active' => 1]];
        $this->putJson(route('items.update', $item), $payload)->assertUnprocessable()->assertJsonValidationErrors('conversions');
    }

    public function test_active_items_and_dependent_units_prevent_deactivation(): void
    {
        [$category, $piece] = $this->masters();
        $this->post(route('items.store'), $this->itemPayload($category, $piece))->assertSessionHasNoErrors();
        $this->putJson(route('item-categories.update', $category), ['code' => 'OFFICE', 'name' => 'Office', 'active' => 0])->assertUnprocessable()->assertJsonValidationErrors('active');
        $this->putJson(route('units.update', $piece), ['code' => 'PCS', 'name' => 'Piece', 'allows_fractional' => 0, 'active' => 0])->assertUnprocessable()->assertJsonValidationErrors('active');
        $this->post(route('units.store'), $this->unitPayload($piece))->assertSessionHasNoErrors();
        Item::query()->update(['active' => false]);
        $this->putJson(route('units.update', $piece), ['code' => 'PCS', 'name' => 'Piece', 'allows_fractional' => 0, 'active' => 0])->assertUnprocessable()->assertJsonValidationErrors('active');
    }

    public function test_unique_codes_and_inactive_choices_are_validated(): void
    {
        [$category, $piece] = $this->masters();
        $this->postJson(route('units.store'), ['code' => 'pcs', 'name' => 'Duplicate', 'allows_fractional' => 0, 'active' => 1])->assertUnprocessable()->assertJsonValidationErrors('code');
        $this->postJson(route('item-categories.store'), ['code' => 'office', 'name' => 'Duplicate', 'active' => 1])->assertUnprocessable()->assertJsonValidationErrors('code');
        $payload = $this->itemPayload($category, $piece);
        $this->post(route('items.store'), $payload)->assertSessionHasNoErrors();
        $this->postJson(route('items.store'), $payload)->assertUnprocessable()->assertJsonValidationErrors('item_code');
        $piece->update(['active' => false]);
        $this->postJson(route('units.store'), $this->unitPayload($piece))->assertUnprocessable()->assertJsonValidationErrors('conversion_unit_id');
        $payload['item_code'] = 'OTHER';
        $this->postJson(route('items.store'), $payload)->assertUnprocessable()->assertJsonValidationErrors('base_unit_id');
    }

    public function test_sidebar_and_routes_follow_read_and_manage_permissions(): void
    {
        $this->get('/home')->assertOk()->assertSee('Item Masters')->assertSee(route('items.index'));
        $user = User::where('email', 'user@lanmic.com')->firstOrFail();
        $this->actingAs($user);
        foreach (['items.index', 'item-categories.index', 'units.index'] as $route) $this->get(route($route))->assertForbidden();
        $this->get('/home')->assertOk()->assertDontSee('Item Masters');
        $reader = Role::create(['name' => 'Item reader', 'status' => 'active']);
        $reader->permissions()->attach(Permission::whereIn('name', ['view-items', 'view-item-categories', 'view-units'])->pluck('id'));
        $user->roles()->attach($reader);
        $user->unsetRelation('roles');
        foreach (['items', 'item-categories', 'units'] as $route) {
            $this->get(route($route.'.index'))->assertOk();
            $this->get(route($route.'.create'))->assertForbidden();
            $this->post(route($route.'.store'), [])->assertForbidden();
        }
        $this->get('/home')->assertOk()->assertSee('Item Masters');
    }
}

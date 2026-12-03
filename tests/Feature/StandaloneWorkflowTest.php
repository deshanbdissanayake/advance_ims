<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\GrnItem;
use App\Models\Requisition;
use App\Models\RequisitionItem;
use App\Models\RequisitionIssuedItem;
use App\Models\ReturnItem;
use App\Models\ReturnModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class StandaloneWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        $this->seed();
        $this->actingAs(User::where('email', 'admin@lanmic.com')->firstOrFail());
    }

    private function requisition(float $quantity = 3): array
    {
        $department = Department::create(['name' => 'Maintenance', 'status' => 'active']);
        $requisition = Requisition::create([
            'requisition_number' => 'REQ-'.uniqid(), 'user_id' => auth()->id(),
            'department_id' => $department->id, 'approve_status' => 'approved',
        ]);
        $item = RequisitionItem::create([
            'requisition_id' => $requisition->id, 'item_code' => 'PART-1',
            'item_name' => 'Spare part', 'unit' => 'NOS', 'quantity' => $quantity, 'location_code' => 'MAIN',
        ]);
        return [$requisition, $item];
    }

    private function issuePayload(RequisitionItem $item, float $quantity): array
    {
        return ['items' => [['locations' => [[
            'requisition_item_id' => $item->id, 'location_code' => 'MAIN',
            'issued_quantity' => $quantity, 'unit_price' => 12.5,
        ]]]]];
    }

    private function returnFixture(): array
    {
        [$requisition, $item] = $this->requisition();
        $this->post(route('admin.requisitions.issue-items.store', $requisition), $this->issuePayload($item, 3))->assertSessionHas('success');
        $issue = RequisitionIssuedItem::firstOrFail();
        $return = ReturnModel::create(['requisition_id' => $requisition->id, 'returned_by' => auth()->id(), 'returned_at' => now(), 'status' => 'pending']);
        $returnItem = ReturnItem::create([
            'return_id' => $return->id, 'requisition_issued_item_id' => $issue->id,
            'item_code' => $issue->item_code, 'item_name' => $issue->item_name, 'unit' => 'NOS',
            'quantity' => 2, 'return_type' => 'same', 'location_code' => 'MAIN', 'approve_status' => 'pending',
        ]);
        $payload = ['items' => [[
            'return_item_id' => $returnItem->id, 'return_type' => 'same', 'item_code' => $issue->item_code,
            'location_code' => 'MAIN', 'unit_price' => 12.5, 'grn_quantity' => 1.5, 'scrap_quantity' => 0.5,
        ]]];
        return [$return, $returnItem, $payload];
    }

    public function test_issue_records_price_and_quantity_locally_without_accounts(): void
    {
        [$requisition, $item] = $this->requisition(1.5);
        $this->get(route('admin.requisitions.issue-items', $requisition))->assertOk()->assertDontSee('gl_account');
        $this->post(route('admin.requisitions.issue-items.store', $requisition), $this->issuePayload($item, 1.5))->assertSessionHas('success');
        $this->assertDatabaseHas('requisition_issued_items', ['issued_quantity' => 1.5, 'unit_price' => 12.5, 'total_price' => 18.75]);
        $this->assertSame('cleared', $requisition->fresh()->clear_status);
        Http::assertNothingSent();
    }

    public function test_duplicate_lines_cannot_issue_more_than_remaining_quantity(): void
    {
        [$requisition, $item] = $this->requisition();
        $payload = $this->issuePayload($item, 2);
        $payload['items'][] = $payload['items'][0];
        $this->post(route('admin.requisitions.issue-items.store', $requisition), $payload)->assertSessionHas('error');
        $this->assertDatabaseCount('requisition_issued_items', 0);
    }

    public function test_issue_cannot_use_another_requisitions_item(): void
    {
        [$requisition] = $this->requisition();
        [, $otherItem] = $this->requisition();
        $this->post(route('admin.requisitions.issue-items.store', $requisition), $this->issuePayload($otherItem, 1))->assertSessionHas('error');
        $this->assertDatabaseCount('requisition_issued_items', 0);
    }

    public function test_partial_issues_respect_remaining_quantity_and_cannot_repeat_after_clearance(): void
    {
        [$requisition, $item] = $this->requisition();
        $url = route('admin.requisitions.issue-items.store', $requisition);
        $this->post($url, $this->issuePayload($item, 2))->assertSessionHas('success');
        $this->assertSame('pending', $requisition->fresh()->clear_status);
        $this->post($url, $this->issuePayload($item, 2))->assertSessionHas('error');
        $this->post($url, $this->issuePayload($item, 1))->assertSessionHas('success');
        $this->post($url, $this->issuePayload($item, 1))->assertSessionHas('error');
        $this->assertSame(3.0, (float) RequisitionIssuedItem::sum('issued_quantity'));
    }

    public function test_return_creates_grn_and_scrap_without_original_account(): void
    {
        [$return, $item, $payload] = $this->returnFixture();
        $this->get(route('admin.returns.approve-items', $return))->assertOk()->assertDontSee('GL account');
        $this->post(route('admin.returns.approve-items.store', $return), $payload)->assertSessionHas('success');
        $this->assertDatabaseHas('grn_items', ['grn_quantity' => 1.5, 'total_price' => 18.75]);
        $this->assertDatabaseHas('scrap_items', ['scrap_quantity' => 0.5, 'total_price' => 6.25]);
        $this->assertSame('partial', $item->fresh()->approve_status);
        $this->assertSame('cleared', $return->fresh()->status);
        $this->post(route('admin.returns.approve-items.store', $return), $payload)->assertSessionHas('error');
        $this->assertDatabaseCount('grn_items', 1);
        Http::assertNothingSent();
    }

    public function test_return_quantity_mismatch_rolls_back_local_movements(): void
    {
        [$return, $item, $payload] = $this->returnFixture();
        $payload['items'][0]['grn_quantity'] = 2;
        $this->post(route('admin.returns.approve-items.store', $return), $payload)->assertSessionHas('error');
        $this->assertDatabaseCount('grn_items', 0);
        $this->assertDatabaseCount('scrap_items', 0);
        $this->assertSame('pending', $item->fresh()->approve_status);
    }

    public function test_rejection_requires_reason_and_does_not_create_stock_movements(): void
    {
        [$return, $item, $payload] = $this->returnFixture();
        $payload['items'][0]['reject'] = true;
        $this->post(route('admin.returns.approve-items.store', $return), $payload)->assertSessionHas('error');
        $payload['items'][0]['admin_note'] = 'Damaged beyond repair';
        $this->post(route('admin.returns.approve-items.store', $return), $payload)->assertSessionHas('success');
        $this->assertSame('rejected', $item->fresh()->approve_status);
        $this->assertDatabaseCount('grn_items', 0);
        $this->assertDatabaseCount('scrap_items', 0);
    }

    public function test_removed_routes_and_schema_are_not_available(): void
    {
        foreach (['/admin/gl-accounts', '/admin/sage300', '/admin/sage300/api/items'] as $path) $this->get($path)->assertNotFound();
        $this->assertFalse(Schema::hasTable('gl_accounts'));
        $this->assertFalse(Schema::hasColumn('requisition_issued_items', 'gl_account_id'));
        $this->assertFalse(Schema::hasColumn('grn_items', 'gl_account_number'));
        $this->assertFalse(Schema::hasTable('sage300_items'));
        $this->get('/requisitions/create')->assertOk();
    }

    public function test_manual_requisition_creation_and_editing_and_local_reports(): void
    {
        $department = Department::create(['name' => 'Operations']);
        $payload = ['department_id' => $department->id, 'requisition_items' => [[
            'item_code' => 'MANUAL', 'item_name' => 'Manual item', 'location_code' => 'STORE',
            'quantity' => 2.5, 'unit' => 'NOS',
        ]]];
        $this->post(route('requisitions.store'), $payload)->assertSessionHasNoErrors()->assertSessionHas('success');
        $requisition = Requisition::firstOrFail();
        $this->get(route('requisitions.edit', $requisition))->assertOk()->assertSee('Manual item');
        $this->get(route('admin.requisitions.show', $requisition))->assertOk()->assertDontSee('js/sage300.js');
        $payload['requisition_items'][0]['quantity'] = 1.5;
        $this->put(route('requisitions.update', $requisition), $payload)->assertSessionHas('success');
        $this->assertSame(1.5, $requisition->items()->firstOrFail()->quantity);
        foreach (['/admin/reports/issued-items', '/admin/reports/inventory-movement', '/returns/create'] as $path) {
            $this->get($path)->assertOk();
        }
        $this->getJson('/api/catalog/locations')->assertOk()->assertJsonFragment(['Location' => 'STORE']);
        Http::assertNothingSent();
    }
}

<?php

namespace App\Services;

use App\Models\Location;
use App\Models\RequisitionItem;
use App\Models\RequisitionIssuedItem;

class CatalogService
{
    public function getLocations(): array
    {
        $locations = Location::all()->map(fn($location) => [
            'Location' => (string) ($location['Location'] ?? $location['LocationKey'] ?? $location['id'] ?? ''),
            'Name' => $location['Name'] ?? $location['name'] ?? (string) ($location['id'] ?? ''),
        ]);
        $codes = RequisitionItem::whereNotNull('location_code')->pluck('location_code')
            ->merge(RequisitionIssuedItem::whereNotNull('location_code')->pluck('location_code'))->unique();
        foreach ($codes as $code) {
            if (!$locations->contains('Location', $code)) {
                $locations->push(['Location' => $code, 'Name' => $code]);
            }
        }
        return $locations->filter(fn($location) => $location['Location'] !== '')->values()->all();
    }

    public function getLocation(?string $code): ?array
    {
        return collect($this->getLocations())->firstWhere('Location', $code);
    }
}

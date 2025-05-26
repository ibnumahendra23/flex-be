<?php

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Stripe\Collection;

if (!function_exists('paginate_with_resource')) {
    /**
     * Paginate with a resource and append meta & links manually.
     */
    function paginate_with_resource(string $resourceClass, Collection|LengthAwarePaginator $collection): array
    {
        return [
            'data' => $resourceClass::collection($collection),
            'meta' => [
                'current_page' => $collection->currentPage(),
                'first_page_url' => $collection->url(1),
                'from' => $collection->firstItem(),
                'last_page' => $collection->lastPage(),
                'last_page_url' => $collection->url($collection->lastPage()),
                'next_page_url' => $collection->nextPageUrl(),
                'path' => $collection->path(),
                'per_page' => $collection->perPage(),
                'prev_page_url' => $collection->previousPageUrl(),
                'to' => $collection->lastItem(),
                'total' => $collection->total(),
            ],

            'links' => [
                'first' => $collection->url(1),
                'last' => $collection->url($collection->lastPage()),
                'prev' => $collection->previousPageUrl(),
                'next' => $collection->nextPageUrl(),
            ],
        ];
    }
}

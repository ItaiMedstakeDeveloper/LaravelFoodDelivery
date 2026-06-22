<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Area;
use App\Models\AreaDeliveryPrice;
use App\Models\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AreaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $areas = Area::with('deliveryPrices', 'deliveryPrices.restaurant')->get();
        $numberOfAreas = $areas->count();
        return view('admin.backend.areas.all_area', compact('areas', 'numberOfAreas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function addArea()
    {
        $restaurants = Client::all();
        return view('admin.backend.areas.add_area', compact('restaurants'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Clean up delivery_prices to convert empty strings to null
        $data = $request->all();
        if (!empty($data['delivery_prices']) && is_array($data['delivery_prices'])) {
            foreach ($data['delivery_prices'] as &$price) {
                if (array_key_exists('estimated_delivery_time', $price)) {
                    if (is_string($price['estimated_delivery_time'])) {
                        $val = trim($price['estimated_delivery_time']);
                        if ($val === '' || strtolower($val) === 'null') {
                            $price['estimated_delivery_time'] = null;
                        }
                    } elseif ($price['estimated_delivery_time'] === null) {
                        // Already null
                    }
                }
            }
            unset($price);
        }
        
        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
            'delivery_prices' => 'nullable|array',
            'delivery_prices.*.restaurant_id' => 'required|exists:clients,id',
            'delivery_prices.*.delivery_price' => 'required|numeric|min:0',
            'delivery_prices.*.estimated_delivery_time' => 'nullable|numeric|min:0',
            'delivery_prices.*.is_active' => 'nullable|boolean',
        ];

        $validated = Validator::make($data, $rules)->validate();

        try {
            DB::beginTransaction();

            // Create the area
            $area = Area::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'is_active' => $validated['is_active'] ?? true,
            ]);

            // Add delivery prices for restaurants
            if (!empty($validated['delivery_prices'])) {
                foreach ($validated['delivery_prices'] as $price) {
                    AreaDeliveryPrice::create([
                        'area_id' => $area->id,
                        'restaurant_id' => $price['restaurant_id'],
                        'delivery_price' => $price['delivery_price'],
                        'estimated_delivery_time' => $price['estimated_delivery_time'] ?? null,
                        'is_active' => $price['is_active'] ?? true,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('all.areas')->with('success', 'Area created successfully with delivery prices!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error creating area: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $area = Area::with('deliveryPrices.restaurant')->findOrFail($id);
        return view('admin.backend.areas.show_area', compact('area'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $area = Area::with('deliveryPrices')->findOrFail($id);
        $restaurants = Client::all();
        $assignedRestaurants = $area->deliveryPrices->pluck('restaurant_id')->toArray();
        
        return view('admin.backend.areas.edit_area', compact('area', 'restaurants', 'assignedRestaurants'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $area = Area::findOrFail($id);

        // Clean up delivery_prices to convert empty strings to null
        $data = $request->all();
        if (!empty($data['delivery_prices']) && is_array($data['delivery_prices'])) {
            foreach ($data['delivery_prices'] as &$price) {
                if (array_key_exists('estimated_delivery_time', $price)) {
                    if (is_string($price['estimated_delivery_time'])) {
                        $val = trim($price['estimated_delivery_time']);
                        if ($val === '' || strtolower($val) === 'null') {
                            $price['estimated_delivery_time'] = null;
                        }
                    } elseif ($price['estimated_delivery_time'] === null) {
                        // Already null
                    }
                }
            }
            unset($price);
        }

        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
            'delivery_prices' => 'nullable|array',
            'delivery_prices.*.id' => 'nullable|exists:area_delivery_prices,id',
            'delivery_prices.*.restaurant_id' => 'required|exists:clients,id',
            'delivery_prices.*.delivery_price' => 'required|numeric|min:0',
            'delivery_prices.*.estimated_delivery_time' => 'nullable|numeric|min:0',
            'delivery_prices.*.is_active' => 'nullable|boolean',
        ];

        $validated = Validator::make($data, $rules)->validate();

        try {
            DB::beginTransaction();

            // Update the area
            $area->update([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'is_active' => $validated['is_active'] ?? true,
            ]);

            // Get the IDs of existing delivery prices being updated
            $existingIds = collect($validated['delivery_prices'] ?? [])
                ->pluck('id')
                ->filter()
                ->toArray();

            // Delete delivery prices that are not in the update list
            $area->deliveryPrices()
                ->whereNotIn('id', $existingIds)
                ->delete();

            // Update or create delivery prices
            if (!empty($validated['delivery_prices'])) {
                foreach ($validated['delivery_prices'] as $price) {
                    if (isset($price['id']) && $price['id']) {
                        // Update existing
                        AreaDeliveryPrice::findOrFail($price['id'])->update([
                            'delivery_price' => $price['delivery_price'],
                            'estimated_delivery_time' => $price['estimated_delivery_time'] ?? null,
                            'is_active' => $price['is_active'] ?? true,
                        ]);
                    } else {
                        // Create new
                        AreaDeliveryPrice::create([
                            'area_id' => $area->id,
                            'restaurant_id' => $price['restaurant_id'],
                            'delivery_price' => $price['delivery_price'],
                            'estimated_delivery_time' => $price['estimated_delivery_time'] ?? null,
                            'is_active' => $price['is_active'] ?? true,
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('all.areas')->with('success', 'Area updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error updating area: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $area = Area::findOrFail($id);
            $area->delete(); // Cascade will delete related delivery prices

            return redirect()->route('all.areas')->with('success', 'Area deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting area: ' . $e->getMessage());
        }
    }

    /**
     * Delete a single delivery price record
     */
    public function deleteDeliveryPrice(string $priceId)
    {
        try {
            $deliveryPrice = AreaDeliveryPrice::findOrFail($priceId);
            $areaId = $deliveryPrice->area_id;
            $deliveryPrice->delete();

            return redirect()->route('area.edit', $areaId)->with('success', 'Delivery price deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting delivery price: ' . $e->getMessage());
        }
    }

    /**
     * Toggle active status of a delivery price via AJAX
     */
    public function toggleDeliveryPriceStatus(Request $request)
    {
        try {
            $deliveryPrice = AreaDeliveryPrice::findOrFail($request->id);
            $deliveryPrice->is_active = !$deliveryPrice->is_active;
            $deliveryPrice->save();

            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully',
                'is_active' => $deliveryPrice->is_active,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating status: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Toggle active status of an area via AJAX
     */
    public function toggleStatus(Request $request)
    {
        try {
            $area = Area::findOrFail($request->area_id);
            $area->is_active = !$area->is_active;
            $area->save();

            return response()->json([
                'success' => 'Area status updated successfully!',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error updating area status: ' . $e->getMessage(),
            ], 500);
        }
    }
}

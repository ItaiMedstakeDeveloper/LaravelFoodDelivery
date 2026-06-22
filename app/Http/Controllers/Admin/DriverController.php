<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Driver;
use App\Models\Order;

class DriverController extends Controller
{
    /**
     * Normalize phone number to include country code
     * E.g. 0771255748 or 771255748 -> +263771255748
     */
    private function normalizePhoneNumber($phone)
    {
        // Extract digits only
        $digits = preg_replace('/[^0-9]/', '', $phone);
        
        if (empty($digits)) {
            return $phone;
        }

        // Get country code from config or default to 263
        $countryCode = preg_replace('/[^0-9]/', '', config('whatsapp.default_country_code', '263'));

        // Remove country code if it's already there
        if (str_starts_with($digits, $countryCode)) {
            $digits = substr($digits, strlen($countryCode));
        }

        // Remove leading zeros
        $digits = ltrim($digits, '0');

        // Add country code with + prefix
        return '+' . $countryCode . $digits;
    }

    public function AllDrivers()
    {
        $drivers = Driver::withCount(['orders as completed_trips' => function($query) {
            $query->whereIn('status', ['deliverd', 'Delivered', 'delivered']);
        }])->orderByDesc('completed_trips')->orderBy('id', 'DESC')->get();

        return view('admin.backend.driver.all_driver', compact('drivers'));
    }

    public function AddDriver()
    {
        return view('admin.backend.driver.add_driver');
    }

    public function StoreDriver(Request $request)
    {
        Driver::create([
            'name' => $request->name,
            'phone' => $this->normalizePhoneNumber($request->phone_number),
            'licence_number' => $request->licence_number,
            'vehicle_type' => $request->vehicle_type,
            'status' => $request->status ?? 'active',
        ]);

        $notification = array(
            'message' => 'Driver Inserted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.driver')->with($notification);
    }

    public function EditDriver($id)
    {
        $driver = Driver::find($id);
        return view('admin.backend.driver.edit_driver', compact('driver'));
    }

    public function UpdateDriver(Request $request)
    {
        $driver_id = $request->id;

        Driver::find($driver_id)->update([
            'name' => $request->name,
            'phone_number' => $this->normalizePhoneNumber($request->phone_number),
            'licence_number' => $request->licence_number,
            'vehicle_type' => $request->vehicle_type,
            'status' => $request->status ?? 'active',
        ]);

        $notification = array(
            'message' => 'Driver Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.driver')->with($notification);
    }

    public function DeleteDriver($id)
    {
        $driver = Driver::findOrFail($id);
        $driver->delete();

        $notification = array(
            'message' => 'Driver Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.driver')->with($notification);
    }

    public function ToggleDriverStatus($id)
    {
        $driver = Driver::findOrFail($id);
        $driver->status = $driver->status === 'active' ? 'suspended' : 'active';
        $driver->save();

        $notification = array(
            'message' => 'Driver status updated successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.driver')->with($notification);
    }

    public function AssignDriver(Request $request)
    {
        $order_id = $request->order_id;
        $driver_id = $request->driver_id;

        Order::find($order_id)->update([
            'driver_id' => $driver_id,
            'status' => 'shipped'
        ]);

        $notification = array(
            'message' => 'Driver Assigned Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }
}

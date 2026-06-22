<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Driver;
use App\Models\Client;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ManageOrderController extends Controller
{
    /**
     * Display a list of all pending orders.
     */
    public function PendingOrder(){
        /*$allData = Order::with('driver')->whereIn('status', ['Pending', 'active'])->orderBy('id','desc')->get();*/
        $allData = Order::all();
        $drivers = Driver::where('status', 'active')->get();
        $numberOfActivated = Order::where("status", "delivered")->count();
        $numberOfPending = Order::where("status", "pending")->count();
        return view('admin.backend.order.pending_order',compact('allData', 'drivers'))->with("numberOfActivated",$numberOfActivated)->with("numberOfPending",$numberOfPending);
    
    }

    /**
     * Display a list of all confirmed orders.
     */
    public function ConfirmOrder(){
        $allData = Order::with('driver')->where('status','active')->orderBy('id','desc')->get();
        return view('admin.backend.order.confirm_order',compact('allData'));
    }

    /**
     * Display a list of all processing orders.
     */
    public function ProcessingOrder(){
        $allData = Order::with('driver')->where('status','processing')->orderBy('id','desc')->get();
        return view('admin.backend.order.processing_order',compact('allData'));
    }

    /**
     * Display a list of all delivered orders.
     */
    public function DeliverdOrder(){
        $allData = Order::with('driver')->where('status','deliverd')->orderBy('id','desc')->get();
        return view('admin.backend.order.delivered_order',compact('allData'));
    }

    
    /**
     * Display the details of a specific order.
    */
    
    public function AdminOrderDetails($id){
        $order = Order::with(['user', 'driver'])->findOrFail($id);
        $orderItem = OrderItem::with(['product.client'])->where('order_id', $id)->orderBy('id', 'desc')->get();
        $drivers = Driver::where('status', 'active')->orderBy('name')->get();

        $pickupGroups = $orderItem
            ->groupBy(function ($item) {
                if ($item->client_id) {
                    return 'client_' . $item->client_id;
                }
                if ($item->product && $item->product->client_id) {
                    return 'client_' . $item->product->client_id;
                }
                return 'platform';
            })
            ->map(function ($items, $key) {
                if ($key === 'platform') {
                    return [
                        'name' => 'Platform',
                        'phone' => null,
                        'address' => null,
                        'items' => $items,
                    ];
                }

                $client = $items->first()->product?->client
                    ?? Client::find($items->first()->client_id);

                return [
                    'name' => $client->name ?? 'Restaurant',
                    'phone' => $client->phone ?? null,
                    'address' => $client->address ?? null,
                    'items' => $items,
                ];
            })
            ->values();

        $totalPrice = 0;
        foreach ($orderItem as $item) {
            $totalPrice += $item->price * $item->qty;
        }

        $pendingDispatchDriver = null;
        if (!$order->driver_id) {
            $pendingAssignment = DB::table('driver_order_assignments')
                ->where('order_id', $order->id)
                ->where('status', 'pending')
                ->orderByDesc('created_at')
                ->first();

            if ($pendingAssignment) {
                $pendingDispatchDriver = Driver::find($pendingAssignment->driver_id);
            }
        }

        return view('admin.backend.order.admin_order_details', compact(
            'order',
            'orderItem',
            'totalPrice',
            'drivers',
            'pickupGroups',
            'pendingDispatchDriver'
        ));
    } 

    /**
     * Update an order's status from 'Pending' to 'Confirm'.
     */
    public function PendingToConfirm($id){
        Order::find($id)->update(['status' => 'active']);
        $notification = array(
            'message' => 'Order Activated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('confirm.order')->with($notification);
    }

    /**
     * Assign a driver to an order via WhatsApp.
     * Sends a WhatsApp message to the driver with Accept/Deny options.
     * First driver to accept gets assigned.
     */
    public function AssignDriver(Request $request, $id){
        $request->validate([
            'driver_id' => 'required|exists:drivers,id'
        ]);

        $order = Order::find($id);
        $driver = Driver::find($request->driver_id);

        if (!$order || !$driver) {
            $notification = array(
                'message' => 'Order or Driver not found',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }

        // Use WhatsApp service to send assignment request
        $whatsAppService = new WhatsAppService();
        $result = $whatsAppService->sendOrderAssignmentRequest($order, $driver);
        


        if ($result['success']) {
            $notification = array(
                'message' => 'Driver invitation sent via WhatsApp. Awaiting response...',
                'alert-type' => 'info'
            );
        } else {
            $notification = array(
                'message' => $result['message'] ?? 'Failed to send WhatsApp message',
                'alert-type' => 'error'
            );
        }

        return redirect()->back()->with($notification);
    }

    /**
     * Deactivate an order (set status to 'deactivated').
     */
    public function DeactivateOrder($id){
        Order::find($id)->update(['status' => 'deactivated']);
        $notification = array(
            'message' => 'Order Deactivated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    /**
     * Update an order's status from 'active' to 'processing'.
     */
    public function ConfirmToProcessing($id){
        Order::find($id)->update(['status' => 'processing']);
        $notification = array(
            'message' => 'Order Processing Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('processing.order')->with($notification);
    }

    /**
     * Update an order's status from 'Processing' to 'Delivered'.
     */
    public function ProcessingToDiliverd($id){
        Order::find($id)->update(['status' => 'deliverd']);
        $notification = array(
            'message' => 'Order Processing Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('deliverd.order')->with($notification);
    }

    /**
     * Displays all orders for the authenticated client.
     *
     * This function retrieves all order items associated with the logged-in client,
     * groups them by their order ID, and passes the grouped data to the view.
     */
    public function AllClientOrders(){
        // Get the authenticated client's ID.
        $clientId = Auth::guard('client')->id();

        // Retrieve order items, group them by order ID, and sort by descending order ID.
        $orderItemGroupData = OrderItem::with(['product','order'])
            ->where('client_id',$clientId)
            ->orderBy('order_id','desc')
            ->get()
            ->groupBy('order_id');
            
        return view('client.backend.order.all_orders',compact('orderItemGroupData'));
    }


    /**
     * Displays the details of a specific order for the client.
     *
     * This function retrieves the main order details and all associated order items
     * for a given order ID, calculates the total price, and passes the data to the view.
     */
    public function ClientOrderDetails($id){
        $cid = Auth::guard('client')->id();
        // Retrieve the order details along with the user information.
        $order = Order::with('user')->where('id',$id)->first();
        
        // Retrieve all order items for the given order ID.
        $orderItem = OrderItem::with('product')->where('order_id',$id)->where('client_id',$cid)->orderBy('id','desc')->get();

        // Calculate the total price of all items in the order.
        $totalPrice = 0;
        foreach($orderItem as $item){
            $totalPrice += $item->price * $item->qty;
        }

        return view('client.backend.order.client_order_details',compact('order','orderItem','totalPrice'));
    }

    /**
     * Displays a list of all orders for the authenticated user.
     *
     * This function retrieves all orders associated with the logged-in user,
     * sorts them by ID in descending order, and passes the data to the view.
     */
    public function UserOrderList(){
        // Get the ID of the currently authenticated user.
        $userId = Auth::user()->id;
        
        // Retrieve all orders for the user, ordered by most recent.
        $allUserOrder = Order::where('user_id',$userId)->orderBy('id','desc')->get();
        
        return view('frontend.dashboard.order.order_list',compact('allUserOrder'));
    }

    /**
     * Displays the details of a specific order for the user.
     *
     * This function retrieves the main order details and all associated order items
     * for a given order ID, ensuring he order belongs to the authenticated user.
     * It also calculates the total price and passes the data to the view.
     */
    public function UserOrderDetails($id){
        // Retrieve the specific order, including user details, and ensure it belongs to the logged-in user.
        $order = Order::with('user')->where('id',$id)->where('user_id',Auth::id())->first();
        
        // Retrieve all items for the specific order.
        $orderItem = OrderItem::with('product')->where('order_id',$id)->orderBy('id','desc')->get();

        // Calculate the total price of all items in the order.
        $totalPrice = 0;
        foreach($orderItem as $item){
            $totalPrice += $item->price * $item->qty;
        }

        return view('frontend.dashboard.order.order_details',compact('order','orderItem','totalPrice'));
    }

/**
 * Generates and downloads a PDF invoice for a specific user order.
 *
 * This function retrieves the order and its items, calculates the total price,
 * loads a view with this data, and then generates a PDF for download.
 *
 * @param int $id The ID of the order to generate the invoice for.
 * @return \Illuminate\Http\Response The PDF file for download.
 */
public function UserInvoiceDownload($id){
    // Retrieve the specific order and its associated user, ensuring it belongs to the authenticated user.
    $order = Order::with('user')->where('id',$id)->where('user_id',Auth::id())->first();
    
    // Retrieve all order items for the given order, along with product details.
    $orderItem = OrderItem::with('product')->where('order_id',$id)->orderBy('id','desc')->get();

    // Calculate the total price of all items in the order.
    $totalPrice = 0;
    foreach($orderItem as $item){
        $totalPrice += $item->price * $item->qty;
    }

    // Load the invoice view into a PDF instance, set paper options, and enable file system access.
    $pdf = Pdf::loadView('frontend.dashboard.order.invoice_download',compact('order','orderItem','totalPrice'))->setPaper('a4')->setOption([
        'tempDir' => public_path(),
        'chroot' => public_path(),
    ]);
    
    // Download the generated PDF with the filename 'invoice.pdf'.
    return $pdf->download('invoice.pdf');        
}

    public function ExportOrders()
    {
        $orders = Order::all();
        $csvHeader = ['ID', 'User ID', 'Name', 'Email', 'Phone', 'Amount', 'Total Amount', 'Status', 'Order Date'];
        
        $callback = function() use ($orders, $csvHeader) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $csvHeader);
            
            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->id,
                    $order->user_id,
                    $order->name,
                    $order->email,
                    $order->phone,
                    $order->amount,
                    $order->total_amount,
                    $order->status,
                    $order->order_date
                ]);
            }
            fclose($file);
        };
        
        return response()->stream($callback, 200, [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=orders_export.csv",
        ]);
    }

    /**
     * Update an order's status to 'confirm' by the client (restaurant).
     */
    public function ClientOrderAccept($id)
    {
        Order::find($id)->update(['status' => 'active']);
        $notification = array(
            'message' => 'Order Accepted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    /**
     * Update an order's status to 'rejected' by the client (restaurant).
     */
    public function ClientOrderReject($id)
    {
        Order::find($id)->update(['status' => 'rejected']);
        $notification = array(
            'message' => 'Order Rejected Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    /**
     * Mark an order as delivered.
     * Updates the order status to 'delivered'.
     */
    public function MarkOrderAsDelivered($id)
    {
        $order = Order::find($id);
        
        if (!$order) {
            $notification = array(
                'message' => 'Order not found',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }

        $order->update(['status' => 'delivered']);
        
        $notification = array(
            'message' => 'Order marked as delivered successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }
}
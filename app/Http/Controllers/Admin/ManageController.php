<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use App\Models\Menu;
use App\Models\Product;
use App\Models\City;
use App\Models\Client;
use Haruncpi\LaravelIdGenerator\IdGenerator;
use Carbon\Carbon;
use App\Models\Gllery; 

class ManageController extends Controller
{
    /**
     * Display a listing of all products.
     *
     * @return \Illuminate\View\View
     */
    public function AdminAllProduct()
    {
        $product = Product::orderBy('id', 'desc')->get();
        return view('admin.backend.product.all_product', compact('product'));
    }

    /**
     * Show the form for creating a new product.
     *
     * @return \Illuminate\View\View
     */
    public function AdminAddProduct()
    {
        $category = Category::latest()->get();
        $menu = Menu::latest()->get();
        $client = Client::latest()->get();
        return view('admin.backend.product.add_product', compact('category', 'menu', 'client'));
    }

    /**
     * Store a newly created product in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function AdminStoreProduct(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Generate a unique product code
        $pcode = IdGenerator::generate(['table' => 'products', 'field' => 'code', 'length' => 5, 'prefix' => 'PC']);

        $save_url = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(300, 300)->save(public_path('upload/product/' . $name_gen));
            $save_url = 'upload/product/' . $name_gen;
        }

        // Create the new product
        Product::create([
            'name' => $request->name,
            'slug' => strtolower(str_replace(' ', '-', $request->name)),
            'category_id' => $request->category_id,
            'menu_id' => $request->menu_id,
            'description' => $request->description,
            'code' => $pcode,
            'qty' => null,
            'size' => $request->size,
            'price' => $request->price,
            'client_id' => $request->client_id,
            'most_populer' => $request->most_populer,
            'best_seller' => $request->best_seller,
            'status' => 1,
            'created_at' => Carbon::now(),
            'image' => $save_url,
        ]);

        $notification = [
            'message' => 'Product Inserted Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('admin.all.product')->with($notification);
    }

    /**
     * Show the form for editing the specified product.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function AdminEditProduct($id)
    {
        $category = Category::latest()->get();
        $menu = Menu::latest()->get();
        $client = Client::latest()->get();
        $product = Product::findOrFail($id);
        return view('admin.backend.product.edit_product', compact('category', 'menu', 'product', 'client'));
    }

    /**
     * Update the specified product in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function AdminUpdateProduct(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|lt:price',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $pro_id = $request->id;
        $product = Product::findOrFail($pro_id);

        // Check if a new image has been uploaded
        if ($request->hasFile('image')) {
            // Delete the old image if it exists
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }

            // Upload and save the new image
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(300, 300)->save(public_path('upload/product/' . $name_gen));
            $save_url = 'upload/product/' . $name_gen;

            // Update the product with the new image
            $product->update([
                'name' => $request->name,
                'slug' => strtolower(str_replace(' ', '-', $request->name)),
                'category_id' => $request->category_id,
                'menu_id' => $request->menu_id,
                'description' => $request->description,
                'client_id' => $request->client_id,
                // keep qty null when admin updates; restaurants manage stock
                'qty' => $product->qty ?? null,
                'size' => $request->size,
                'price' => $request->price,
                'most_populer' => $request->most_populer,
                'best_seller' => $request->best_seller,
                'status' => $request->status,
                'updated_at' => Carbon::now(),
                'image' => $save_url,
            ]);
        } else {
            $product->update([
                'name' => $request->name,
                'slug' => strtolower(str_replace(' ', '-', $request->name)),
                'category_id' => $request->category_id,
                'menu_id' => $request->menu_id,
                'description' => $request->description,
                'client_id' => $request->client_id,
                // keep qty unchanged when admin updates; restaurants manage stock
                'qty' => $product->qty ?? null,
                'size' => $request->size,
                'price' => $request->price,
                'most_populer' => $request->most_populer,
                'best_seller' => $request->best_seller,
                'status' => $request->status,
                'updated_at' => Carbon::now(),
            ]);
        }

        $notification = [
            'message' => 'Product Updated Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('admin.all.product')->with($notification);
    }

    /**
     * Remove the specified product from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function AdminDeleteProduct($id)
    {
        $item = Product::findOrFail($id);

        // Delete the associated image file from the server
        if ($item->image && file_exists(public_path($item->image))) {
            unlink(public_path($item->image));
        }

        // Delete the product from the database
        $item->delete();

        $notification = [
            'message' => 'Product Deleted Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->back()->with($notification);
    }


    // FOR ALL Pending and Approve Restaurant method 
    /**
     * Display a list of pending restaurants (clients with status 0).
     *
     * @return \Illuminate\View\View
     */
    public function PendingRestaurant(){
        $client = Client::where('status',0)->get();
        return view('admin.backend.restaurant.pending_restaurant',compact('client')); 
    }

    /**
     * Change the status of a client (restaurant) via an AJAX request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function ClientChangeStatus(Request $request){
        $client = Client::find($request->client_id);
        $client->status = $request->status;
        $client->save();
        return response()->json(['success' => 'Status Change Successfully']);
    }

    /**
     * Display a list of approved restaurants (clients with status 1).
     *
     * @return \Illuminate\View\View
     */
    public function ApproveRestaurant(){
        $client = Client::where('status',1)->get();
        return view('admin.backend.restaurant.approve_restaurant',compact('client')); 
    }

    public function AddRestaurant()
    {
        return view('admin.backend.restaurant.add_restaurant');
    }

    public function StoreRestaurant(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'opening_hours' => 'nullable|array',
            'opening_hours.*.opening_time' => 'nullable|date_format:H:i',
            'opening_hours.*.closing_time' => 'nullable|date_format:H:i',
            'opening_hours.*.closed' => 'nullable',
        ]);

        $openingHours = $request->opening_hours ?? [];
        $defaultOpeningTime = $openingHours['monday']['opening_time'] ?? null;
        $defaultClosingTime = $openingHours['monday']['closing_time'] ?? null;

        $client = Client::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'description' => $request->description,
            'opening_hours' => $openingHours,
            'status' => 1,
            'created_at' => Carbon::now(),
        ]);

        // Auto-initialize standard menus so the restaurant comes with menus out-of-the-box
        $defaultMenus = ['Main Course', 'Desserts', 'Drinks'];
        foreach ($defaultMenus as $menuName) {
            Menu::create([
                'client_id' => $client->id,
                'menu_name' => $menuName,
                'image' => null,
            ]);
        }

        $notification = [
            'message' => 'Restaurant Inserted Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('approve.restaurant')->with($notification);
    }

    public function EditRestaurant($id)
    {
        $restaurant = Client::findOrFail($id);
        return view('admin.backend.restaurant.edit_restaurant', compact('restaurant'));
    }

    public function UpdateRestaurant(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'opening_hours' => 'nullable|array',
            'opening_hours.*.opening_time' => 'nullable|date_format:H:i',
            'opening_hours.*.closing_time' => 'nullable|date_format:H:i',
            'opening_hours.*.closed' => 'nullable',
        ]);

        $res_id = $request->id;
        $restaurant = Client::findOrFail($res_id);

        $openingHours = $request->opening_hours ?? [];
        $defaultOpeningTime = $openingHours['monday']['opening_time'] ?? null;
        $defaultClosingTime = $openingHours['monday']['closing_time'] ?? null;

        $restaurant->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'description' => $request->description,
            'opening_hours' => $openingHours,
            'updated_at' => Carbon::now(),
        ]);

        $notification = [
            'message' => 'Restaurant Updated Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('approve.restaurant')->with($notification);
    }

    public function DeleteRestaurant($id)
    {
        $restaurant = Client::findOrFail($id);
        if ($restaurant->photo && file_exists(public_path($restaurant->photo))) {
            unlink(public_path($restaurant->photo));
        }
        $restaurant->delete();

        $notification = [
            'message' => 'Restaurant Deleted Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Display all menus for a specific restaurant.
     */
    public function RestaurantMenus($restaurantId)
    {
        $restaurant = Client::findOrFail($restaurantId);
        $menus = $restaurant->menus()->orderBy('id', 'desc')->get();
        
        return view('admin.backend.restaurant.restaurant_menus', compact('restaurant', 'menus'));
    }

    /**
     * Show form to add a new menu for a restaurant (Admin Only).
     */
    public function AdminAddMenu($restaurantId)
    {
        $restaurant = Client::findOrFail($restaurantId);
        $categories = Category::all();
        // Get ALL products from the database for selection
        $products = Product::where('status', 1)
                           ->orderBy('name', 'asc')
                           ->get();
        return view('admin.backend.menu.add_menu', compact('restaurant', 'categories', 'products'));
    }

    /**
     * Store a new menu for a restaurant (Admin Only).
     */
    public function AdminStoreMenu(Request $request)
    {
        $request->validate([
            'menu_name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'client_id' => 'required|exists:clients,id',
            'description' => 'nullable|string',
            'products' => 'nullable|array',
            'products.*' => 'exists:products,id',
        ]);

        $menu = new Menu();
        $menu->menu_name = $request->menu_name;
        $menu->client_id = $request->client_id;
        $menu->description = $request->description;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('upload/menu'), $imageName);
            $menu->image = 'upload/menu/' . $imageName;
        }

        $menu->save();

        // Assign selected products to this menu
        if ($request->has('products')) {
            Product::whereIn('id', $request->products)->update(['menu_id' => $menu->id]);
        }

        $notification = [
            'message' => 'Menu created successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('admin.restaurant.menus', $menu->client_id)->with($notification);
    }

    /**
     * Show form to edit a menu (Admin Only).
     */
    public function AdminEditMenu($menuId)
    {
        $menu = Menu::findOrFail($menuId);
        $restaurant = $menu->client;
        $categories = Category::all();
        // Get ALL active products from the database for selection
        $products = Product::where('status', 1)
                           ->orderBy('name', 'asc')
                           ->get();
        $assignedProductIds = $menu->products()->pluck('id')->toArray();
        return view('admin.backend.menu.edit_menu', compact('menu', 'restaurant', 'categories', 'products', 'assignedProductIds'));
    }

    /**
     * Update a menu (Admin Only).
     */
    public function AdminUpdateMenu(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'menu_name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'products' => 'nullable|array',
            'products.*' => 'exists:products,id',
        ]);

        $menu = Menu::findOrFail($request->menu_id);
        $menu->menu_name = $request->menu_name;
        $menu->description = $request->description;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($menu->image && file_exists(public_path($menu->image))) {
                unlink(public_path($menu->image));
            }

            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('upload/menu'), $imageName);
            $menu->image = 'upload/menu/' . $imageName;
        }

        $menu->save();

        // Unassign all products from this menu first
        Product::where('menu_id', $menu->id)->update(['menu_id' => null]);
        // Assign selected products to this menu
        if ($request->has('products')) {
            Product::whereIn('id', $request->products)->update(['menu_id' => $menu->id]);
        }

        $notification = [
            'message' => 'Menu updated successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('admin.restaurant.menus', $menu->client_id)->with($notification);
    }

    /**
     * Delete a menu (Admin Only).
     */
    public function AdminDeleteMenu($menuId)
    {
        $menu = Menu::findOrFail($menuId);
        $restaurantId = $menu->client_id;

        // Delete image if exists
        if ($menu->image && file_exists(public_path($menu->image))) {
            unlink(public_path($menu->image));
        }

        $menu->delete();

        $notification = [
            'message' => 'Menu deleted successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('admin.restaurant.menus', $restaurantId)->with($notification);
    }
}

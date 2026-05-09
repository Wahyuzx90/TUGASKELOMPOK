<?php

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Staff\OrderController as StaffOrderController;
use App\Http\Controllers\Owner\ReportController;
use App\Http\Controllers\Owner\MenuController as OwnerMenuController;
use App\Http\Controllers\Owner\StaffController;

/*
|--------------------------------------------------------------------------
| Seoul Serenity — Web Routes
|--------------------------------------------------------------------------
*/

// ==================== ROOT REDIRECT ====================
Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->role === 'owner' || $user->role === 'staff') {
            return redirect('/staff/orders');
        }
        return redirect('/customer/home');
    }
    return redirect('/login');
});

// ==================== AUTHENTICATION ROUTES ====================

// Customer Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Staff Auth
Route::middleware('guest')->group(function () {
    Route::get('/staff/login', [AuthController::class, 'showStaffLogin'])->name('staff.login');
    Route::post('/staff/login', [AuthController::class, 'staffLogin'])->name('staff.login.post');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ==================== CUSTOMER ROUTES ====================
Route::prefix('customer')->name('customer.')->middleware('auth')->group(function () {
    
    // Halaman Home
    Route::get('/home', function () {
        return view('customer.home');
    })->name('home');
    
    // Halaman Menu
    Route::get('/menu', function () {
        $query = Menu::where('is_available', true);
        
        if (request('kategori')) {
            $query->where('category', request('kategori'));
        }
        
        if (request('search')) {
            $search = request('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('name_ko', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        $menus = $query->orderBy('name')->get();
        
        return view('customer.menu', compact('menus'));
    })->name('menu');
    
    // Halaman Pesanan Saya
    Route::get('/orders', function () {
        $orders = Order::where('user_id', auth()->id())
            ->with('items')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('customer.orders', compact('orders'));
    })->name('orders');
    
    // Halaman Tentang Kami
    Route::get('/about', function () {
        return view('customer.about');
    })->name('about');
    
    // Halaman Checkout
    Route::get('/checkout', function () {
        return view('customer.checkout');
    })->name('checkout');
    
    // Halaman Profil
    Route::get('/profile', function () {
        return view('customer.profile');
    })->name('profile');
    
    // Update Profil
    Route::post('/profile/update', function () {
        $user = Auth::user();
        if ($user) {
            $field = request('field');
            $value = request('value');
            if ($field && $value && in_array($field, ['name', 'email', 'phone'])) {
                $user->$field = $value;
                $user->save();
                return response()->json(['success' => true]);
            }
        }
        return response()->json(['success' => false]);
    })->name('profile.update');
    
    // Checkout Store (Simpan ke database)
    Route::post('/checkout/store', [CheckoutController::class, 'store'])->name('checkout.store');
});

// ==================== STAFF ROUTES ====================
Route::middleware(['auth'])->prefix('staff')->name('staff.')->group(function () {
    
    Route::get('/', function () {
        if (!in_array(Auth::user()->role, ['staff', 'owner'])) {
            return redirect('/');
        }
        return redirect()->route('staff.orders');
    })->name('home');
    
    Route::get('/dashboard', [StaffOrderController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [StaffOrderController::class, 'index'])->name('orders');
    Route::get('/orders/{order}', [StaffOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}', [StaffOrderController::class, 'update'])->name('orders.update');
    Route::get('/history', [StaffOrderController::class, 'history'])->name('history');
});

// ==================== OWNER ROUTES ====================
// Owner Routes
Route::middleware(['auth'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/', fn() => redirect()->route('owner.reports'))->name('home');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    Route::get('/orders', [ReportController::class, 'orders'])->name('orders');
    
    // 🔥 ROUTE EXPORT
    Route::get('/export-pdf', [ReportController::class, 'exportPDF'])->name('export.pdf');
    Route::get('/export-excel', [ReportController::class, 'exportExcel'])->name('export.excel');
    
    Route::resource('/menus', OwnerMenuController::class)->names([
        'index'   => 'menus',
        'create'  => 'menus.create',
        'store'   => 'menus.store',
        'edit'    => 'menus.edit',
        'update'  => 'menus.update',
        'destroy' => 'menus.destroy',
    ]);
    Route::get('/staff', [StaffController::class, 'index'])->name('staff');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
    Route::delete('/staff/{user}', [StaffController::class, 'destroy'])->name('staff.destroy');
});

// ==================== ORDER API ROUTES (Tanpa Auth Khusus) ====================

// Konfirmasi pembayaran
Route::post('/order/confirm/{orderNumber}', function ($orderNumber) {
    $order = Order::where('order_number', $orderNumber)->first();
    if ($order) {
        $order->status = 'process';
        $order->save();
        return response()->json(['success' => true]);
    }
    return response()->json(['success' => false]);
})->name('order.confirm');

// Upload bukti transfer
Route::post('/order/upload-proof', function (\Illuminate\Http\Request $request) {
    $order = Order::where('order_number', $request->order_number)->first();
    if ($order && $request->hasFile('proof_image')) {
        $path = $request->file('proof_image')->store('proofs', 'public');
        $order->proof_image = $path;
        $order->status = 'process';
        $order->save();
        return response()->json(['success' => true]);
    }
    return response()->json(['success' => false]);
})->name('order.upload');

// Batalkan pesanan
Route::post('/order/cancel/{orderNumber}', function ($orderNumber) {
    $order = Order::where('order_number', $orderNumber)->first();
    if ($order) {
        $order->status = 'cancelled';
        $order->save();
        return response()->json(['success' => true]);
    }
    return response()->json(['success' => false]);
})->name('order.cancel');

// Hapus pesanan
Route::delete('/order/delete/{orderNumber}', function ($orderNumber) {
    $order = Order::where('order_number', $orderNumber)->first();
    if ($order) {
        $order->delete();
        return response()->json(['success' => true]);
    }
    return response()->json(['success' => false]);
})->name('order.delete');

// Pesan Lagi (copy ke keranjang)
Route::post('/order/again/{orderNumber}', function ($orderNumber) {
    $order = Order::where('order_number', $orderNumber)
        ->with('items')
        ->first();
    
    if ($order) {
        $cart = [];
        foreach ($order->items as $item) {
            $cart[] = [
                'id' => $item->menu_id,
                'name' => $item->menu_name,
                'price' => $item->price,
                'emoji' => $item->menu_emoji,
                'qty' => $item->quantity
            ];
        }
        return response()->json(['success' => true, 'cart' => $cart]);
    }
    return response()->json(['success' => false]);
})->name('order.again');
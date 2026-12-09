<?php

namespace App\Http\Controllers;

use App\Models\Chalan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $query = Chalan::with('driver')->latest();

        if ($request->filled('date'))   $query->whereDate('created_at', $request->date);
        if ($request->filled('driver')) $query->where('user_id', $request->driver);
        if ($request->filled('type'))   $query->where('type', $request->type);

        $chalans = $query->paginate(15)->withQueryString();
        $drivers = User::where('role', 'driver')->orderBy('name')->get();

        $stats = [
            'drivers' => $drivers->count(),
            'total'   => Chalan::count(),
            'today'   => Chalan::whereDate('created_at', today())->count(),
        ];
        return view('admin.dashboard', compact('chalans', 'drivers', 'stats'));
    }

    public function drivers()
    {
        $drivers = User::where('role', 'driver')->withCount('chalans')->latest()->get();
        return view('admin.drivers', compact('drivers'));
    }

    public function storeDriver(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:15',
            'vehicle_no' => 'nullable|string|max:20',
            'password' => 'required|min:6',
        ]);
        $data['password'] = Crypt::encryptString($data['password']);
        User::create($data + ['role' => 'driver']);
        return back()->with('success', 'Driver Add Successfully.');
    }

    public function destroyDriver(User $user)
    {
        abort_if($user->role !== 'driver', 403);
        foreach ($user->chalans as $c) Storage::disk('public')->delete($c->photo);
        $user->delete();
        return back()->with('success', 'Driver Delete Successfully.');
    }

    public function destroyChalan(Chalan $chalan)
    {
        Storage::disk('public')->delete($chalan->photo);
        $chalan->delete();
        return back()->with('success', 'Chalan delete to Successfully.');
    }

    public function updateDriverPassword(Request $request, User $driver)
    {
        $request->validate([
            'password' => ['required', 'confirmed', 'min:6'],
        ], [
            'password.required'  => 'Password required.',
            'password.min'       => 'Password must be at least 6 characters.',
            'password.confirmed' => 'Password and confirm password do not match.',
        ]);

        $driver->password = Crypt::encryptString($request->password);
        $driver->save();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Password updated successfully.']);
        }

        return back()->with('success', 'Password updated successfully.');
    }
}

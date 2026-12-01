<?php
namespace App\Http\Controllers;

use App\Models\Chalan;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function dashboard(Request $request)
    {
        $chalans = Chalan::where('user_id', $request->user()->id)->latest()->take(10)->get();
        return view('driver.dashboard', compact('chalans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type'  => 'required|in:' . implode(',', Chalan::TYPES),
            'photo' => 'required|image|max:5120',
            'note'  => 'nullable|string|max:255',
        ], [
            'type.required'  => 'Koi ek option select karo.',
            'photo.required' => 'Chalan nu photo upload karo.',
            'photo.image'    => 'Fakt image file (jpg/png) upload karo.',
            'photo.max'      => 'Photo 5MB thi nano hovo joie.',
        ]);

        Chalan::create([
            'user_id' => $request->user()->id,
            'type'    => $data['type'],
            'photo'   => $request->file('photo')->store('chalans', 'public'),
            'note'    => $data['note'] ?? null,
        ]);

        return back()->with('success', 'Chalan successfully submitted.');
    }
}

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
            'type.required'  => 'Please select an option.',
            'photo.required' => 'Please upload a photo of the chalan.',
            'photo.image'    => 'Only image files (jpg/png) are allowed.',
            'photo.max'      => 'The photo must be smaller than 5MB.',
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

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
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'note'  => 'nullable|string|max:255',
        ], [
            'type.required'  => 'Please select an option.',
            'photo.required' => 'Please upload a photo of the chalan.',
            'photo.image'    => 'Only image files (jpg/png) are allowed.',
            'photo.mimes'    => 'Only JPG, JPEG and PNG files are allowed.',
            'photo.max'      => 'The photo must be smaller than 5MB.',
        ]);

        try {

            // Current date and time
            $dateTime = now();

            // Date and time wise folder
            $dateFolder = $dateTime->format('Y-m-d');

            // Destination path
            $destinationPath = public_path('images/chalans/' . $dateFolder);

            // Create folder
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            // Uploaded image
            $photo = $request->file('photo');

            // Unique image name
            $imageName = 'chalan_' . uniqid() . '.' .
                $photo->getClientOriginalExtension();

            // Move image
            $photo->move($destinationPath, $imageName);

            // Save database record
            Chalan::create([
                'user_id' => $request->user()->id,
                'type'    => $data['type'],
                'photo'   => 'images/chalans/' . $dateFolder . '/' . $imageName,
                'note'    => $data['note'] ?? null,
            ]);

            return back()->with('success', 'Chalan successfully submitted.');
        } catch (\Exception $e) {

            return back()
                ->withInput()
                ->with('error', 'Something went wrong while submitting chalan.');
        }
    }
}

<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }
    public function about()
    {
        return view('pages.about');
    }
    public function contact()
    {
        return view('pages.contact');
    }
    public function products()
    {
        $bricks = [
            ['Red Clay Brick', '230 x 110 x 75 mm', '3.5 - 10 N/mm²', 'Ideal for houses, walls, and general construction. Kiln-fired, strong, and traditional.'],
            ['Fly Ash Brick', '230 x 110 x 75 mm', '7.5 - 12 N/mm²', 'Lightweight with a smooth finish that needs less plaster. Eco-friendly, as it is made from fly ash.'],
            ['AAC Block', '600 x 200 x 100-300 mm', '3 - 4.5 N/mm²', 'Very lightweight with excellent thermal insulation. Best suited for multi-storey buildings.'],
            ['Hollow Concrete Block', '400 x 200 x 200 mm', '4 - 5 N/mm²', 'Enables fast construction with less labour. Suitable for boundary walls and load-bearing walls.'],
            ['Paver Block', '200 x 100 x 60 mm', '30 - 60 N/mm²', 'Used for roads, parking areas, and footpaths. Can withstand heavy loads.'],
            ['Perforated Brick', '190 x 90 x 90 mm', '7.5 - 10 N/mm²', 'Brick with hollow perforations, offering good heat insulation and low weight.'],
        ];
        return view('pages.products', compact('bricks'));
    }
}

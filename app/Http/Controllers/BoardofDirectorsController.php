<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BoardofDirectorsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $directors = [
            (object)[
                'img' => 'assets/Dr. Raul L. Lapitan MD.png',
                'name' => 'Raul L. Lapitan, MD',
                'position' => 'President',
                'position2' => '',
                'institution' => 'Example Institution',
                'bio' => 'Guiding the society with vision and dedication to integrated cardiovascular and oncologic care.',
            ],
            (object)[
                'img' => 'assets/Dr. Maria Katrina Tan, MD.png',
                'name' => 'Maria Katrina C. Tan, MD',
                'position' => 'Vice President / Co-Executive Director',
                'position2' => 'Overall Chair, Working Groups and Committees',
                'institution' => 'Example Institution',
                'bio' => 'A dynamic leader advancing collaboration and multidisciplinary initiatives.',
            ],
            (object)[
                'img' => 'assets/Dr. Krizel Ozaeta-Lorilla, MD.png',
                'name' => 'Maria Kristina Cecilla P. Ozaeta-Lorilla, MD',
                'position' => 'Secretary / Chair, Publication Committee',
                'position2' => 'Overall Chair, National Convention',
                'institution' => 'Example Institution',
                'bio' => 'Championing knowledge-sharing and scholarly communication in the field.',
            ],
            (object)[
                'img' => 'assets/Dr. Frances C. Carandang, MD.png',
                'name' => 'Frances C. Carandang, MD',
                'position' => 'Treasurer / Chair, Finance and Audit Committee',
                'position2' => '',
                'institution' => 'Example Institution',
                'bio' => 'Ensuring transparency and sustainability in the society’s operations.',
            ],
            (object)[
                'img' => 'assets/Dr. Aileen Simon, MD.png',
                'name' => 'Fe Aileen A. Simon, MD',
                'position' => 'Treasurer / Chair, Finance and Audit Committee',
                'position2' => '',
                'institution' => 'Example Institution',
                'bio' => 'Spearheading the scientific agenda for transformative learning and practice.',
            ],
            (object)[
                'img' => 'assets/Dr. Joseph Cuaresma, MD.png',
                'name' => 'Joseph Raymond M. Cuaresma, MD',
                'position' => 'Public Relations Officer',
                'position2' => 'Chair, Research Committee',
                'institution' => 'Example Institution',
                'bio' => 'Leading efforts in patient empowerment, public awareness, and policy influence.',
            ],
            (object)[
                'img' => 'assets/Dr. Kathleen Joyce Ozaeta, MD.png',
                'name' => 'Kathlyn Joyce R. Ozaeta, MD',
                'position' => 'Director / Chair, Education and Training Committee',
                'position2' => '',
                'institution' => 'Example Institution',
                'bio' => 'Driving excellence in professional development and clinical competence.',
            ],
            (object)[
                'img' => 'assets/Joanne Cosare-San Pedro, MD.jpg',
                'name' => 'Joanne Cosare-San Pedro, MD',
                'position' => 'Director / Chair, Advocacy and Public Health Awareness Committee',
                'position2' => '',
                'institution' => 'St. Luke Medical Center, QC, Fe Del Mundo Medical Center, San Huan Medical Center',
                'bio' => '',
            ],
        ];

        return view('pages.about.about_bod', compact('directors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

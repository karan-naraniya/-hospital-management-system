<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AppointmentDataController extends Controller
{
    // DataController.php

    public function store(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        // Create a new instance of your model and fill it with the validated data
        $data = new YourModel; // Replace YourModel with your actual model name
        $data->name = $validatedData['name'];
        $data->email = $validatedData['email'];

        // Save the data to the database
        $data->save();

        // Redirect back or to a success page
        return redirect()->back()->with('success', 'Data has been saved successfully!');
    }
}



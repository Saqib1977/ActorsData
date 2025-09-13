<?php

namespace App\Http\Controllers;

use App\Models\Actor;
use Illuminate\Http\Request;
use OpenAI\Laravel\Facades\OpenAI;

class ActorController extends Controller
{
    public function create()
    {
        return view('actors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:actors,email',
            'description' => 'required:actors,description',
        ]);

        // Call OpenAI to extract details
        $response = OpenAI::chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => [[
                'role' => 'system',
                'content' => 'Extract the following fields as JSON: first_name, last_name, address, height, weight, gender, age'
            ],[
                'role' => 'user',
                'content' => $validated['description']
            ]]
        ]);

        $content = $response->choices[0]->message->content ?? '{}';
        $data = json_decode($content, true);

        if (empty($data['first_name']) || empty($data['last_name']) || empty($data['address'])) {
            return back()->withErrors([
                'description' => 'Please add first name, last name, and address to your description.'
            ])->withInput();
        }

        Actor::create([
            'email' => $validated['email'],
            'description' => $validated['description'],
            'first_name' => $data['first_name'] ?? null,
            'last_name' => $data['last_name'] ?? null,
            'address' => $data['address'] ?? null,
            'gender' => $data['gender'] ?? null,
            'height' => $data['height'] ?? null,
            'weight' => $data['weight'] ?? null,
            'age' => $data['age'] ?? null,
        ]);

        return redirect()->route('actors.index');
    }

    public function index()
    {
        $actors = Actor::all();
        return view('actors.index', compact('actors'));
    }
}

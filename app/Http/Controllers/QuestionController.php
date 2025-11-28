<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $questions = Question::with('answers')->get();
        return response()->json($questions);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'question_text' => 'required|string',
            'difficulty' => 'required|in:easy,medium,hard',
            'answers' => 'required|array|min:2|max:4',
            'answers.*.answer_text' => 'required|string',
            'answers.*.right_answer' => 'required|boolean',
        ]);

        $correctCount = collect($validated['answers'])->where('right_answer', true)->count();
        if ($correctCount !== 1) {
            return response()->json([
                'message' => 'Pontosan egy helyes választ kell megjelölni!'
            ], 422);
        }

        Question::create([
            'question_text' => $validated['question_text'],
            'difficulty' => $validated['difficulty'],
        ]);

        $question = Question::latest('id')->first();

        foreach ($validated['answers'] as $answerData) {
            $question->answers()->create($answerData);
        }

        $questionWithAnswers = Question::with('answers')->find($question->id);

        return response()->json([
            'message' => 'Kérdés és válaszok sikeresen létrehozva.',
            'question' => $questionWithAnswers
        ], 201);
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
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

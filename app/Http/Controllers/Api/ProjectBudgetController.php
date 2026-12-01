<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProjectBudgetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate();

        $budgetItem = DB::transaction(function() use ($project, $validate){
            $item = $project->budgetItems()->create($validate);
            $project->update([
                'total_budget' => $project->budgetItems()->sum('allocated_amount')
            ]);
            return $item;
        });
        return (new BudgetItemResource($budgetItem))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $project->load(['budgetItems' => fn($q)=> $q->withCount('expenses')]);
        return new ProjectResource($project);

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

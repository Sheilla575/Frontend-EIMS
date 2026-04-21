<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    public function viewproject (Request $request){
        return view('project.index', [
            'title' => "Information Project",
        ]);
    }

    public function detailproject (Project $project){
        $project = Project::find($project);
        return view('project.viewproject', [
            'project' => $project,
            'title' => $project->title_project,
        ]);
    }

  
}

<?php

namespace App\Http\Controllers;

use App\Models\Hazard;
use App\Models\Requirement;
use App\Models\Test;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GitController extends Controller
{
    public function tag(Request $request, $id)
    {

        Log::info('Richiesta HTTP ricevuta', [
           // 'url' => $request->fullUrl(),
           // 'method' => $request->method(),
            //'headers' => $request->headers->all(),
            'body' => $request->all(), // Può contenere i dati del corpo della richiesta
        ]);

        $project = $request->user()->project()->findOrFail($id);



        // Convalida della richiesta
            $validated = $request->validate([
                'pull_request.id' => 'required|integer',
                'pull_request.title' => 'required|string',
                'pull_request.description' => 'nullable|string',
                'pull_request.state' => 'nullable|string',
                'tags.SWR' => 'array',
                'tags.TEST' => 'array',
                'tags.HAZ' => 'array',
            ]);



        // Gestione della pull request
        $pullRequestData = $validated['pull_request'];
        $pullRequest = $project->pullRequest()->updateOrCreate(
            ['external_id' => $pullRequestData['id']],
            [
                'title' => $pullRequestData['title'],
                'description' => $pullRequestData['description'],
                'version_id' => $project->version()->latest()->first()->id
                //is_null($pullRequestData['state']) ? 'status' => $pullRequestData['state'] : '';
            ]
        );

        // Processa i tag SWR
        $updatedTags = ['SWR' => [], 'TEST' => [], 'HAZ' => []];

        foreach ($validated['tags'] as $tagType => $tags) {
            foreach ($tags as $tagData) {
                $data = [
                    'name' => $tagData['name'],
                    'description' => $tagData['description'],
                    'file_path' => $tagData['file_path'],
                    'type' => $tagData['type'],
                    'pull_request_id' => $pullRequest->id,
                    'version_id' => $project->version()->latest()->first()->id
                ];

                $model = $this->getModel($tagType);
                $record = $model::updateOrCreate(
                    ['name' => $tagData['name'], 'pull_request_id' => $pullRequest->id],
                    array_merge($data)
                );

                if ($record->progressive_id == 0){
                    $record->progressive_id = $this->generateProgressiveId($model, $project);
                    $record->save();
                }


                // Memorizza i dati aggiornati
                $updatedTags[$tagType][] = [
                    'file_path' => "./".$tagData['file_path'],
                    'name' => $tagData['name'],
                    'description' => $tagData['description'],
                    'type' => $tagData['type'],
                    'progressive_id' => $record->formatted_progressive_id
                ];
            }
        }

        return response()->json($updatedTags);
    }




    private function generateProgressiveId($model, $project)
    {
        switch ($model) {
            case Requirement::class:
                $lastRecord = $project->requirement()->where('progressive_id', '!=', 0)->orderBy('progressive_id', 'desc')->first();
                break;

            case Test::class:
                $lastRecord = $project->test()->where('progressive_id', '!=', 0)->orderBy('progressive_id', 'desc')->first();
                break;

            case Hazard::class:
                $lastRecord = $project->hazard()->where('progressive_id', '!=', 0)->orderBy('progressive_id', 'desc')->first();
                break;

            default:
                throw new \Exception("Tipo di modello non supportato");
        }

        return $lastRecord ? $lastRecord->progressive_id + 1 : 1;
    }

    /**
     * Ottiene il modello corretto in base al tipo di tag.
     */
    private function getModel($tagType)
    {
        return match ($tagType) {
            'SWR' => Requirement::class,
            'TEST' => Test::class,
            'HAZ' => Hazard::class,
            default => throw new \Exception("Tipo di tag non valido: $tagType")
        };
    }








    public function prova(Request $request, $id)
    {
        $user = $request->user();
        $project = $user->project->findOrFail($id);

        return("Perfetto");
    }
}

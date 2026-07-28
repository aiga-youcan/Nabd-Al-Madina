<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreIncidentRequest;
use App\Http\Requests\UpdateIncidentRequest;
use App\Http\Resources\IncidentResource;
use App\Models\Incident;
use App\Models\Signalement;
use Illuminate\Http\Request;

class IncidentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        $this->authorize('viewAny', Incident::class);

        return IncidentResource::collection(Incident::with('signalements')->paginate(10));
    }

    public function store(StoreIncidentRequest $request)
    {
        $this->authorize('create', Incident::class);

        $incident = Incident::create($request->validated());

        return response()->json(new IncidentResource($incident), 201);
    }

    public function show(Incident $incident)
    {
        $this->authorize('view', $incident);

        return response()->json(new IncidentResource($incident->load('signalements')));
    }

    public function update(UpdateIncidentRequest $request, Incident $incident)
    {
        $this->authorize('update', $incident);

        $incident->update($request->validated());

        return response()->json(new IncidentResource($incident->fresh()->load('signalements')));
    }

    public function destroy(Incident $incident)
    {
        $this->authorize('delete', $incident);

        if ($incident->signalements()->exists()) {
            return response()->json(['message' => 'Cannot delete incident with existing signalements.'], 422);
        }

        $incident->delete();

        return response()->json(['message' => 'Incident deleted successfully.']);
    }

    public function validateGrouping(Request $request)
    {
        $this->authorize('create', Incident::class);

        $request->validate([
            'signalement_ids' => ['required', 'array', 'min:1'],
            'signalement_ids.*' => ['integer', 'distinct', 'exists:signalements,id'],
            'incident_id' => ['nullable', 'exists:incidents,id', 'required_without:title'],
            'title' => ['nullable', 'string', 'max:255', 'required_without:incident_id'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $incident = null;

        if (! empty($request->incident_id)) {
            $incident = Incident::findOrFail($request->incident_id);
        } elseif (! empty($request->title)) {
            $incident = Incident::create([
                'title' => $request->title,
                'description' => $request->description,
                'status' => 'open',
            ]);
        }

        if ($incident) {
            Signalement::whereIn('id', $request->signalement_ids)->update(['incident_id' => $incident->id]);
        }

        return response()->json([
            'message' => 'Grouping validated successfully.',
            'incident' => $incident ? new IncidentResource($incident->load('signalements')) : null,
        ]);
    }
}

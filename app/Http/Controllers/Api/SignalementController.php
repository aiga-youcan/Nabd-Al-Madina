<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSignalementRequest;
use App\Http\Requests\UpdateSignalementRequest;
use App\Http\Resources\SignalementResource;
use App\Models\Signalement;
use App\Services\SignalementAnalyzer;
use App\Services\SignalementSimilarityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SignalementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $query = Signalement::query()->with(['user', 'department', 'incident']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category')) {
            $query->where('category', 'like', '%'.$request->category.'%');
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('department')) {
            $query->whereHas('department', fn ($q) => $q->where('name', 'like', '%'.$request->department.'%'));
        }
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }
        if ($request->filled('search')) {
            $query->where('description', 'like', '%'.$request->search.'%');
        }

        if ($request->user()->role === 'citizen') {
            $query->where('user_id', $request->user()->id);
        }

        return SignalementResource::collection($query->latest()->paginate(10));
    }

    public function store(StoreSignalementRequest $request, SignalementAnalyzer $analyzer)
    {
        $this->authorize('create', Signalement::class);

        $data = $request->validated();
        $path = null;

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('photos', 'public');
        }

        $analysis = $analyzer->analyze($data);

        $creationData = [
            'user_id' => $request->user()->id,
            'description' => $data['description'],
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'photo' => $path,
            'category' => $analysis['category'],
            'priority' => $analysis['priority'],
            'urgency' => $analysis['urgency'],
            'summary' => $analysis['summary'],
            'status' => 'new',
        ];

        if ($request->user()->role === 'agent') {
            $creationData['department_id'] = $data['department_id'] ?? null;
            $creationData['incident_id'] = $data['incident_id'] ?? null;
        }

        $signalement = Signalement::create($creationData);

        return response()->json(new SignalementResource($signalement->load(['user', 'department', 'incident'])), 201);
    }

    public function show(Signalement $signalement)
    {
        $this->authorize('view', $signalement);

        return response()->json(new SignalementResource($signalement->load(['user', 'department', 'incident'])));
    }

    public function update(UpdateSignalementRequest $request, Signalement $signalement)
    {
        $this->authorize('update', $signalement);

        $data = $request->validated();

        if ($request->user()->role !== 'agent') {
            unset($data['department_id'], $data['incident_id']);
        }

        if ($request->hasFile('photo')) {
            if ($signalement->photo) {
                Storage::disk('public')->delete($signalement->photo);
            }
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $signalement->update($data);

        return response()->json(new SignalementResource($signalement->fresh()->load(['user', 'department', 'incident'])));
    }

    public function destroy(Signalement $signalement)
    {
        $this->authorize('delete', $signalement);

        if ($signalement->photo) {
            Storage::disk('public')->delete($signalement->photo);
        }

        $signalement->delete();

        return response()->json(['message' => 'Signalement deleted successfully.']);
    }

    public function updateStatus(Request $request, Signalement $signalement)
    {
        $this->authorize('updateStatus', $signalement);

        $request->validate([
            'status' => ['required', 'in:new,in_progress,resolved,rejected'],
        ]);

        $signalement->update(['status' => $request->status]);

        return response()->json(new SignalementResource($signalement->fresh()->load(['user', 'department', 'incident'])));
    }

    public function similaires(Signalement $signalement, SignalementSimilarityService $service)
    {
        $this->authorize('view', $signalement);

        $analysis = $service->analyze($signalement);

        return response()->json([
            'signalement_id' => $signalement->id,
            'analysis' => $analysis,
        ]);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SemanticSearchRequest;
use App\Http\Requests\StoreNoteRequest;
use App\Http\Requests\UpdateNoteRequest;
use App\Http\Resources\NoteResource;
use App\Http\Resources\NoteSearchResultResource;
use App\Models\Note;
use App\Services\EmbeddingService;
use App\Services\SemanticSearchService;
use App\Services\SummaryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class NoteController extends Controller
{
    public function __construct(
        private readonly EmbeddingService $embeddingService,
        private readonly SemanticSearchService $semanticSearchService,
        private readonly SummaryService $summaryService,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $page = max(1, (int) $request->query('page', 1));
        $limit = min(100, max(1, (int) $request->query('limit', 10)));

        $notes = Note::query()
            ->orderByDesc('created_at')
            ->paginate(perPage: $limit, page: $page);

        return NoteResource::collection($notes);
    }

    public function store(StoreNoteRequest $request): JsonResponse
    {
        $note = Note::query()->create($request->validated());
        $this->embeddingService->generateForNote($note);

        return (new NoteResource($note->fresh()))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Note $note): NoteResource
    {
        return new NoteResource($note);
    }

    public function update(UpdateNoteRequest $request, Note $note): NoteResource
    {
        $note->update($request->validated());
        $this->embeddingService->generateForNote($note->fresh());

        return new NoteResource($note->fresh());
    }

    public function destroy(Note $note): JsonResponse
    {
        $note->delete();

        return response()->json([
            'message' => 'Note deleted successfully.',
        ]);
    }

    public function search(SemanticSearchRequest $request): JsonResponse
    {
        $results = $this->semanticSearchService->search(
            $request->validated('q'),
            $request->integer('limit') ?: null,
        );

        return response()->json([
            'data' => NoteSearchResultResource::collection($results),
            'meta' => [
                'query' => $request->validated('q'),
                'count' => $results->count(),
            ],
        ]);
    }

    public function summary(Note $note): JsonResponse
    {
        $summary = $this->summaryService->generate($note);

        return response()->json([
            'data' => [
                'note_id' => $note->id,
                'summary' => $summary,
            ],
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\CodeSnippet;
use App\Services\CodeExplainerService;
use App\Services\CodeAnalyzerService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Jfcherng\Diff\Differ;
use Jfcherng\Diff\Renderer\Html\SideBySide;

class CodeSnippetController extends Controller
{
    private CodeExplainerService $explainerService;
    private CodeAnalyzerService $analyzerService;

    public function __construct(
        CodeExplainerService $explainerService,
        CodeAnalyzerService $analyzerService
    ) {
        $this->explainerService = $explainerService;
        $this->analyzerService = $analyzerService;
    }

    /**
     * Display a listing of code snippets
     */
    public function index(Request $request): JsonResponse
    {
        $snippets = CodeSnippet::when(auth()->check(), function ($query) {
            return $query->where('user_id', auth()->id());
        })
        ->orderByDesc('created_at')
        ->paginate(15);

        return response()->json($snippets);
    }

    /**
     * Store a newly created code snippet
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'language' => 'required|in:python,javascript',
            'code' => 'required|string|min:10',
            'title' => 'nullable|string|max:255',
        ]);

        try {
            // Generate explanation
            $explanation = $this->explainerService->explain(
                $validated['code'],
                $validated['language']
            );

            // Analyze code structure
            $keyParts = $this->analyzerService->extractKeyParts(
                $validated['code'],
                $validated['language']
            );

            // Generate optimized version
            $optimizedCode = $this->explainerService->optimize(
                $validated['code'],
                $validated['language']
            );

            // Extract actual code from optimized response (remove markdown)
            $optimizedCode = $this->extractCodeBlock($optimizedCode);

            // Analyze complexity
            $complexity = $this->explainerService->analyzeComplexity(
                $validated['code'],
                $validated['language']
            );

            // Create snippet
            $snippet = CodeSnippet::create([
                'user_id' => auth()->id(),
                'language' => $validated['language'],
                'code' => $validated['code'],
                'explanation' => $explanation,
                'optimized_code' => $optimizedCode,
                'complexity_analysis' => $complexity,
                'title' => $validated['title'] ?? 'Untitled Snippet',
            ]);

            return response()->json([
                'success' => true,
                'snippet' => $snippet,
                'keyParts' => $keyParts,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to process code: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display a specific code snippet
     */
    public function show(CodeSnippet $codeSnippet): JsonResponse
    {
        if (auth()->check() && $codeSnippet->user_id !== auth()->id() && $codeSnippet->user_id !== null) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $diff = '';
        if ($codeSnippet->optimized_code) {
            $differ = new Differ(
                explode("\n", $codeSnippet->code),
                explode("\n", $codeSnippet->optimized_code),
                []
            );
            $renderer = new SideBySide();
            $diff = $differ->render($renderer);
        }

        return response()->json([
            'snippet' => $codeSnippet,
            'diff' => $diff,
        ]);
    }

    /**
     * Delete a code snippet
     */
    public function destroy(CodeSnippet $codeSnippet): JsonResponse
    {
        if ($codeSnippet->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $codeSnippet->delete();
        return response()->json(['success' => true]);
    }

    /**
     * Extract code block from markdown response
     */
    private function extractCodeBlock(string $response): string
    {
        // Try to extract code from markdown code block
        if (preg_match('/```(?:python|javascript)?\s*(.*?)\s*```/s', $response, $matches)) {
            return trim($matches[1]);
        }

        // If no code block found, return as is (might be just code)
        return trim($response);
    }
}

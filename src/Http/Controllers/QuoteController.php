<?php

namespace Jyepez\QuotesPackage\Http\Controllers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Jyepez\QuotesPackage\Contracts\QuoteRepositoryInterface;
use Jyepez\QuotesPackage\Exceptions\RateLimitExceededException;

class QuoteController extends Controller
{
    public function __construct(
        private QuoteRepositoryInterface $service
    ) {}

    public function index(Request $request): JsonResponse
    {
        try {
            $page = $request->get('page', 1);
            $limit = $request->get('limit', 10);

            $data = $this->service->paginate($page, $limit);

            return response()->json($data);

        } catch (RateLimitExceededException $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'retry_after' => $e->getRetryAfter(),
            ], 429);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $quote = $this->service->findById($id);

            if ($quote === null) {
                return response()->json(['error' => 'Quote no found'], 404);
            }

            return response()->json($quote);

        } catch (RateLimitExceededException $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'retry_after' => $e->getRetryAfter(),
            ], 429);
        }
    }
}
<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLineRequest;
use App\Http\Requests\UpdateLineRequest;
use App\Models\Line;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Throwable;

class LineController extends Controller
{
    public function index(): View
    {
        $lines = Line::query()->select(['id', 'code', 'name', 'is_active'])->orderBy('code')->get();
        return view('lines.index', compact('lines'));
    }

    public function store(StoreLineRequest $request)
    {
        Line::create($request->validated());
        return back()->with('ok', 'Line berhasil ditambahkan');
    }

    public function update(UpdateLineRequest $request, Line $line): JsonResponse
    {
        try {
            $data = $request->validated();
            $line->update([
                'code' => $data['code'],
                'name' => $data['name'],
                'is_active' => (bool)($data['is_active'] ?? false),
            ]);
            return response()->json(['message' => 'Line berhasil diupdate'], 200);
        } catch (Throwable $e) {
            report($e);
            return response()->json([
                'message' => $e->getMessage() ?: 'Gagal update line.',
            ], 422);
        }
    }

    public function destroy(Line $line): JsonResponse
    {
        try {
            $line->delete();
            return response()->json(['message' => 'Line berhasil dihapus'], 200);
        } catch (Throwable $e) {
            report($e);
            return response()->json([
                'message' => $e->getMessage() ?: 'Gagal hapus line.',
            ], 422);
        }
    }
}
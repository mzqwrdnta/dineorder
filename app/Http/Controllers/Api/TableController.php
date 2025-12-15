<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TableController extends Controller
{
    /**
     * Display a listing of tables.
     */
    public function index(Request $request)
    {
        $query = Table::query();

        if ($request->has('active_only') && $request->active_only) {
            $query->active();
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('location')) {
            $query->where('location', $request->location);
        }

        $tables = $query->orderBy('table_number')->get();

        return response()->json([
            'success' => true,
            'data' => $tables,
        ]);
    }

    /**
     * Store a newly created table.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_number' => 'required|string|max:20|unique:tables',
            'capacity' => 'required|integer|min:1|max:50',
            'location' => 'nullable|string|max:100',
            'is_active' => 'boolean',
        ]);

        $table = Table::create($validated);

        // Generate QR code
        // $table->generateQrCode();

        return response()->json([
            'success' => true,
            'message' => 'Meja berhasil dibuat',
            'data' => $table,
        ], 201);
    }

    /**
     * Display the specified table.
     */
    public function show(Table $table)
    {
        $table->load('activeOrder');

        return response()->json([
            'success' => true,
            'data' => $table,
        ]);
    }

    /**
     * Get table by number (for customer ordering).
     */
    public function showByNumber($tableNumber)
    {
        $table = Table::where('table_number', $tableNumber)->firstOrFail();

        if (!$table->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Meja ini tidak aktif',
            ], 400);
        }

        return response()->json([
            'success' => true,
            'data' => $table,
        ]);
    }

    /**
     * Update the specified table.
     */
    public function update(Request $request, Table $table)
    {
        $validated = $request->validate([
            'table_number' => 'sometimes|required|string|max:20|unique:tables,table_number,' . $table->id,
            'capacity' => 'sometimes|integer|min:1|max:50',
            'location' => 'nullable|string|max:100',
            'status' => 'sometimes|in:available,occupied,reserved',
            'is_active' => 'boolean',
        ]);

        $table->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Meja berhasil diperbarui',
            'data' => $table,
        ]);
    }

    /**
     * Remove the specified table.
     */
    public function destroy(Table $table)
    {
        // Check if table has active orders
        if ($table->activeOrder) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat menghapus meja dengan pesanan aktif',
            ], 400);
        }

        // Delete QR code
        if ($table->qr_code) {
            Storage::disk('public')->delete($table->qr_code);
        }

        $table->delete();

        return response()->json([
            'success' => true,
            'message' => 'Meja berhasil dihapus',
        ]);
    }

    /**
     * Update table status.
     */
    public function updateStatus(Request $request, Table $table)
    {
        $validated = $request->validate([
            'status' => 'required|in:available,occupied,reserved',
        ]);

        $table->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => 'Status meja berhasil diperbarui',
            'data' => $table,
        ]);
    }

    /**
     * Generate QR code for table.
     */
    public function generateQrCode(Table $table)
    {
        // For now, we'll generate QR code on frontend
        // If you want server-side generation, install: composer require simplesoftwareio/simple-qrcode

        return response()->json([
            'success' => true,
            'message' => 'QR Code URL generated',
            'data' => [
                'table' => $table,
                'order_url' => $table->order_url,
            ],
        ]);
    }

    /**
     * Bulk create tables.
     */
    public function bulkCreate(Request $request)
    {
        $validated = $request->validate([
            'start_number' => 'required|integer|min:1',
            'end_number' => 'required|integer|min:1|gte:start_number',
            'capacity' => 'required|integer|min:1|max:50',
            'location' => 'nullable|string|max:100',
        ]);

        $created = [];
        for ($i = $validated['start_number']; $i <= $validated['end_number']; $i++) {
            $tableNumber = (string) $i;

            if (!Table::where('table_number', $tableNumber)->exists()) {
                $table = Table::create([
                    'table_number' => $tableNumber,
                    'capacity' => $validated['capacity'],
                    'location' => $validated['location'] ?? null,
                    'is_active' => true,
                ]);
                $created[] = $table;
            }
        }

        return response()->json([
            'success' => true,
            'message' => count($created) . ' meja berhasil dibuat',
            'data' => $created,
        ], 201);
    }
}

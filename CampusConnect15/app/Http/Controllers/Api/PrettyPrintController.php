
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;

class PrettyPrintController extends Controller
{
    /**
     * Display database overview.
     */
    public function index()
    {
        try {
            $driver = DB::connection()->getDriverName();

            if ($driver === 'sqlite') {
                $tables = collect(DB::select(
                    "SELECT name FROM sqlite_master
                    WHERE type = 'table'
                    AND name NOT LIKE 'sqlite_%'"
                ))->pluck('name')->toArray();

            } elseif (in_array($driver, ['mysql', 'mariadb'])) {
                $tables = array_map(
                    fn ($table) => array_values((array) $table)[0],
                    DB::select('SHOW TABLES')
                );

            } else {
                $tables = collect(DB::select(
                    "SELECT tablename AS name
                    FROM pg_tables
                    WHERE schemaname = 'public'"
                ))->pluck('name')->toArray();
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Database overview retrieved successfully.',
                'database' => DB::connection()->getDatabaseName(),
                'driver' => $driver,
                'total_tables' => count($tables),
                'tables' => $tables,
            ], 200, [], JSON_PRETTY_PRINT);

        } catch (\Throwable $e) {
            Log::error('Pretty Print API error: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Unable to retrieve database overview.',
            ], 500, [], JSON_PRETTY_PRINT);
        }
    }

    /**
     * Display paginated records from an approved table.
     */
    public function show(Request $request, string $table)
    {
        try {
            // Only allow approved tables.
            $allowedTables = [
                'announcements',
                'events',
                'notifications',
                'schedules',
                'students',
                'users',
            ];

            if (!in_array($table, $allowedTables, true)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'This table is not available for inspection.',
                ], 403, [], JSON_PRETTY_PRINT);
            }

            if (!Schema::hasTable($table)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Table not found.',
                ], 404, [], JSON_PRETTY_PRINT);
            }

            $columns = Schema::getColumnListing($table);

            $hiddenColumns = [
                'password',
                'remember_token',
                'api_token',
                'access_token',
                'refresh_token',
            ];

            $safeColumns = array_values(
                array_diff($columns, $hiddenColumns)
            );

            $perPage = min(
                max((int) $request->query('per_page', 20), 1),
                100
            );

            $records = DB::table($table)
                ->select($safeColumns)
                ->paginate($perPage);

            return response()->json([
                'status' => 'success',
                'table' => $table,
                'total_records' => $records->total(),
                'per_page' => $records->perPage(),
                'current_page' => $records->currentPage(),
                'last_page' => $records->lastPage(),
                'data' => $records->items(),
            ], 200, [], JSON_PRETTY_PRINT);

        } catch (\Throwable $e) {
            Log::error('Pretty Print table error: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Unable to retrieve table records.',
            ], 500, [], JSON_PRETTY_PRINT);
        }
    }
}

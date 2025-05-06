<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BackupController extends Controller
{
    public function createBackup()
    {
        try {
            // PostgreSQL dump command
            $connection = config('database.default');
            $database = config("database.connections.{$connection}.database");
            $username = config("database.connections.{$connection}.username");
            $password = config("database.connections.{$connection}.password");
            $host = config("database.connections.{$connection}.host");
            $port = config("database.connections.{$connection}.port", 5432);

            $backupFileName = 'backup-' . date('Y-m-d-H-i-s') . '.sql';
            $backupPath = storage_path('app/backups/' . $backupFileName);

            // Create backups directory if it doesn't exist
            if (!file_exists(storage_path('app/backups'))) {
                mkdir(storage_path('app/backups'), 0755, true);
            }

            // Execute the backup command
            $command = "PGPASSWORD='{$password}' pg_dump -h {$host} -p {$port} -U {$username} -F p -b -v -f {$backupPath} {$database}";
            putenv("PGPASSWORD={$password}");
            exec($command, $output, $returnVar);

            if ($returnVar !== 0) {
                throw new \Exception('PostgreSQL dump failed: ' . implode("\n", $output));
            }

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'PostgreSQL backup created successfully!'
                ]);
            }

            return back()->with('success', 'PostgreSQL backup created successfully!');
        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Backup failed: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }
}

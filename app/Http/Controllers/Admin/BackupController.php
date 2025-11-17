<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class BackupController extends Controller
{
    public function index()
    {
        return view('admin.backup');
    }


    public function backup(Request $request)
    {
        $filename = 'backup_' . date('Y_m_d_His') . '.sql';
        $backupPath = storage_path('app/backup/' . $filename);

        if (!file_exists(storage_path('app/backup'))) {
            mkdir(storage_path('app/backup'), 0777, true);
        }

        $dbName = env('DB_DATABASE');
        $tables = DB::select('SHOW TABLES');
        $key = 'Tables_in_' . $dbName;
        $sql = "SET FOREIGN_KEY_CHECKS=0;\n";

        foreach ($tables as $tableObj) {
            $table = $tableObj->$key;
            // Structure
                $create = DB::select("SHOW CREATE TABLE `{$table}`");
                $sql .= "\nDROP TABLE IF EXISTS `{$table}`;\n";
                // Dynamically get the correct key for the CREATE TABLE statement
                $createTableKeys = array_keys((array)$create[0]);
                $createTableKey = null;
                foreach ($createTableKeys as $k) {
                    if (stripos($k, 'create table') !== false) {
                        $createTableKey = $k;
                        break;
                    }
                }
                if ($createTableKey) {
                    $sql .= $create[0]->{$createTableKey} . ";\n\n";
                } else {
                    // fallback: use the second key if not found
                    $sql .= $create[0]->{$createTableKeys[1]} . ";\n\n";
                }
            // Data
            $rows = DB::table($table)->get();
            if (count($rows)) {
                $columns = array_map(function($col){return "`$col`";}, array_keys((array)$rows[0]));
                $sql .= "INSERT INTO `{$table}` (" . implode(",", $columns) . ") VALUES\n";
                $rowArr = [];
                foreach ($rows as $row) {
                    $vals = array_map(function($v) { return is_null($v) ? 'NULL' : ("'" . str_replace("'", "''", $v) . "'"); }, (array)$row);
                    $rowArr[] = "(" . implode(",", $vals) . ")";
                }
                $sql .= implode(",\n", $rowArr) . ";\n\n";
            }
        }
        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        file_put_contents($backupPath, $sql);
        return response()->download($backupPath)->deleteFileAfterSend(true);
    }

    public function restore(Request $request)
    {
        $request->validate([
            'backup_file' => 'required|file|mimes:sql,txt',
        ]);

        $file = $request->file('backup_file');
        $sql = file_get_contents($file->getRealPath());
        $statements = array_filter(array_map('trim', preg_split('/;\s*\n/', $sql)));
        DB::beginTransaction();
        try {
            foreach ($statements as $statement) {
                if ($statement) {
                    DB::unprepared($statement . ';');
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Restore failed: ' . $e->getMessage());
        }
        Session::flash('success', 'Database restored successfully!');
        return redirect()->route('admin.backup');
    }
}

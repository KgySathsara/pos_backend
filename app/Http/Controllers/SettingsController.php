<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function getSettings(Request $request)
    {
        $org = \App\Models\Organization::find($request->user()->organization_id);
        return response()->json($org);
    }

    public function updateOrganization(Request $request)
    {
        $validated = $request->validate([
            'name' => 'string|max:255',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'currency' => 'string|max:10',
            'default_tax_rate' => 'numeric|min:0'
        ]);

        $org = \App\Models\Organization::find($request->user()->organization_id);
        $org->update($validated);
        
        return response()->json($org);
    }

    public function getModules()
    {
        $modules = \App\Models\ModuleInstallation::all();
        return response()->json($modules);
    }

    public function toggleModule(Request $request)
    {
        $validated = $request->validate([
            'module_id' => 'required|string',
            'is_active' => 'required|boolean'
        ]);

        $module = \App\Models\ModuleInstallation::updateOrCreate(
            ['module_id' => $validated['module_id']],
            ['is_active' => $validated['is_active']]
        );

        return response()->json($module);
    }
    public function getAvailableModules()
    {
        $path = storage_path('app/modules.json');
        if (!file_exists($path)) {
            return response()->json([]);
        }
        $modules = json_decode(file_get_contents($path), true);
        return response()->json($modules);
    }

    public function uploadModule(Request $request)
    {
        $request->validate([
            'module_zip' => 'required|file|mimes:zip'
        ]);

        $file = $request->file('module_zip');
        $zip = new \ZipArchive;
        $res = $zip->open($file->getPathname());
        
        if ($res === TRUE) {
            // Check for manifest.json
            $manifestStr = $zip->getFromName('manifest.json');
            if (!$manifestStr) {
                return response()->json(['error' => 'manifest.json missing in zip'], 400);
            }
            $manifest = json_decode($manifestStr, true);
            if (!$manifest || !isset($manifest['id'])) {
                return response()->json(['error' => 'Invalid manifest.json'], 400);
            }

            // Extract to temporary dir
            $extractPath = storage_path('app/temp_module_' . $manifest['id']);
            $zip->extractTo($extractPath);
            $zip->close();

            // Here we would move backend/ and frontend/ folders to actual source paths
            // For now, we just register it in modules.json
            $registryPath = storage_path('app/modules.json');
            $modules = json_decode(file_get_contents($registryPath), true) ?? [];
            
            // Avoid duplicates
            $modules = array_filter($modules, function($m) use ($manifest) {
                return $m['id'] !== $manifest['id'];
            });
            $modules[] = $manifest;
            file_put_contents($registryPath, json_encode(array_values($modules), JSON_PRETTY_PRINT));

            // Clean up
            \Illuminate\Support\Facades\File::deleteDirectory($extractPath);

            return response()->json(['message' => 'Module installed successfully!', 'module' => $manifest]);
        } else {
            return response()->json(['error' => 'Failed to open zip file'], 400);
        }
    }
}

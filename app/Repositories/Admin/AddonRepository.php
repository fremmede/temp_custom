<?php

namespace App\Repositories\Admin;

use App\Models\Addon;
use App\Repositories\Interfaces\Admin\AddonInterface;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use ZipArchive;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class AddonRepository implements AddonInterface
{
    public function all()
    {
        return Addon::latest();
    }

    public function paginate($limit)
    {
        return $this->all()->paginate($limit);
    }

    public function get($id)
    {
        return Addon::find($id);
    }

    public function install($request)
    {
        $rand_str_dir = Str::random(10);
        
        $validation = validate_purchase_code_for_access($request->purchase_code, $_SERVER['SERVER_NAME'] ?? null);
        
        if (!$validation['success']) {
            return $validation['message'];
        }
        
        if (!class_exists('ZipArchive')) {
            return __('ZipArchive class is not available on your server. Please contact with your hosting provider.');
        }
        
        $dir = 'public/addons';
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        
        $base_path = base_path('public/addons/' . $rand_str_dir);
        $storage_path = Storage::disk('local')->put('addons', $request->addon_zip_file);
        $zip = new ZipArchive();
        $open_able = $zip->open(storage_path('app/' . $storage_path));
        if ($open_able !== true) {
            return __('The zip archive is corrupt.');
        }
        $zip->extractTo($base_path);
        $zip->close();
        Storage::disk('local')->delete($storage_path);
    
        $read_json = file_get_contents(base_path('public/addons/' . $rand_str_dir . '/config.json'));
        $decoded_json = json_decode($read_json, true);
    
        if ($decoded_json['required_cms_version'] > settingHelper('current_version') || (config('app.mobile_mode') && settingHelper('current_version') >= 115)) {
            File::deleteDirectory($base_path);
            return __('This version is not capable of installing , Please update your CMS.');
        }
        $errors = [];
        if (!empty($decoded_json['directories'])) {
            foreach ($decoded_json['directories'] as $directory) {
                if (!is_dir(base_path($directory))) {
                    try {
                        mkdir(base_path($directory), 0777, true);
                    } catch (\Exception $e) {
                        $message = 'Unable to create directory ' . base_path($directory) . ' Please check your permission.';
                        $errors[] = $message;
                    }
                }
            }
            if (count($errors) > 0) {
                File::deleteDirectory($base_path);
                return implode('<br>', $errors);
            }
        }
        if (!empty($decoded_json['files'])) {
            foreach ($decoded_json['files'] as $file) {
                try {
                    File::copy(base_path('public/addons/' . $rand_str_dir . '/' . $file['from_directory']), base_path($file['to_directory']));
                } catch (\Exception $e) {
                    $message = 'Unable to create file ' . base_path($file) . ' Please check your permission.';
                    $errors[] = $message;
                }
            }
            if (count($errors) > 0) {
                File::deleteDirectory($base_path);
                return implode('<br>', $errors);
            }
        }
        $message = __('Addon Updated successfully');
        $addon = Addon::where('addon_identifier', $decoded_json['addon_identifier'])->first();
    
        if (!$addon) {
            $message = __('Addon Updated successfully');
            $addon = new Addon();
            $addon->name = $decoded_json['name'];
            $addon->addon_identifier = $decoded_json['addon_identifier'];
            $addon->status = 1;
        }
        $addon->purchase_code = $request->purchase_code;
        $addon->version = $decoded_json['version'];
        $addon->image = $decoded_json['addon_banner'];
        $addon->save();
        File::deleteDirectory($base_path);
        Artisan::call('migrate', ['--path' => 'database/migrations/' . $decoded_json['addon_identifier']]);
        Cache::forget('addons');
        return [
            'message' => $message,
            'type' => 'success'
        ];
    }

    public function statusChange($request)
    {
        $addon = $this->get($request['id']);
        $addon->status = $request['status'];
        $addon->save();
        Cache::forget('addons');
        return true;
    }

    public function activePlugin()
    {
        return Addon::where('status', 1)->pluck('addon_identifier')->toArray();
    }

    public function activeAddons()
    {
        return Addon::where('status', 1)->selectRaw('id,name,addon_identifier,version')->get();
    }

}

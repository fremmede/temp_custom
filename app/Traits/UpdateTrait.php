<?php

namespace App\Traits;

use App\Models\Setting;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use ZipArchive;

trait UpdateTrait
{

    private $files = [];

    public function recurse_copy($src, $dst)
    {
        // return $src;
        $dir = opendir($src);

        if (!is_dir($dst)) {
            mkdir($dst, 0777, true);
        }
        while (false !== ($file = readdir($dir))) {
            if (($file != '.') && ($file != '..')) {
                if (is_dir($src . '/' . $file)) {
                    $this->recurse_copy($src . '/' . $file, $dst . '/' . $file);
                } else {
                    copy($src . '/' . $file, $dst . '/' . $file);
                    chmod($dst . '/' . $file, 0777);
                }
            }
        }
        closedir($dir);
    }

    function backup($src, $dst)
    {
        $zipname = base_path('public/backup_update.zip');
        $new_zip = new ZipArchive;

        $new_zip->open($zipname, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $this->recurse($src, $dst);

        foreach ($this->files as $file) {
            if (!is_dir($file) && file_exists($file)) {
                $new_zip->addFile($file);
            }
        }

        $new_zip->close();
    }

    function recurse($src, $dst)
    {
        $dir = opendir($src);

        if (!is_dir($dst)) {
            mkdir($dst, 0777, true);
        }

        while (false !== ($file = readdir($dir))) {
            if (($file != '.') && ($file != '..')) {
                if (is_dir($src . '/' . $file)) {
                    $this->files[] = $dst . '/' . $file;
                    $this->recurse($src . '/' . $file, $dst . '/' . $file);
                } else {
                    $file_location = str_replace('public/updater', '', $src);
                    $this->files[] = $file_location . '/' . $file;
                }
            }
        }
        closedir($dir);
    }

    public function delete_directory($dirname,$is_remove = true): bool
    {
        $dir_handle = '';
        if (is_dir($dirname))
            $dir_handle = opendir($dirname);
        if (!$dir_handle)
            return false;
        while ($file = readdir($dir_handle)) {
            if ($file != "." && $file != ".." && $file != ".gitignore") {
                if (!is_dir($dirname . "/" . $file))
                    unlink($dirname . "/" . $file);
                else
                    $this->delete_directory($dirname . '/' . $file);
            }
        }
        closedir($dir_handle);
        if ($is_remove) {
            rmdir($dirname);
        }
        return true;
    }

    public function downloadUpdateFile($data)
    {
        try {
            $validation = validate_purchase_code_for_access(settingHelper('purchase_code'), $_SERVER['SERVER_NAME'] ?? null);

            if (!$validation['success']) {
                return $validation['message'];
            }

            $script_url = str_replace("admin/update-system", "", (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]");
            $current_version = settingHelper('current_version');

            $fields = [
                'token' => settingHelper('purchase_code'),
                'purchase_code' => settingHelper('purchase_code'),
                'domain' => $_SERVER['SERVER_NAME'] ?? null,
                'version' => getArrayValue('version', $data, $current_version + 10),
                'item_id' => isAppMode() ? '38944711' : '37142846',
                'url' => $script_url,
                'is_beta' => config('app.dev_mode') ? 1 : 0,
                'action' => 'get_update', // Esta acción SÍ genera logs
                'current_version' => $current_version // Para el log mejorado
            ];

            try {
                $client = new \GuzzleHttp\Client(['timeout' => 30, 'verify' => false]);

                $response = $client->post('https://api.fremder-ccasa.workers.dev/', [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'User-Agent' => 'Laravel-Update-Client/2.0'
                    ],
                    'json' => $fields
                ]);

                $result = json_decode($response->getBody()->getContents(), true);

                $request = new \stdClass();
                $request->status = $result['success'] ?? false;
                $request->release_zip_link = $result['release_zip_link'] ?? null;

            } catch (\Exception $e) {
                return 'Something went wrong with your purchase code/Contact with Script Author: ' . $e->getMessage();
            }

            if (property_exists($request,'status') && $request->status){
                $response = $request->status;
            } else {
                return 'Something went wrong with your purchase code/Contact with Script Author';
            }

            $zip_file = $request->release_zip_link;
            $file_path = base_path('public/updater.zip');

            if ($zip_file) {
                try {
                    file_put_contents($file_path, file_get_contents($zip_file));
                } catch (\Exception $e) {
                    return 'Zip file cannot be Imported. Please check your server permission or Contact with Script Author.';
                }
            } else {
                return 'Zip file cannot be Imported. Please check your server permission or Contact with Script Author.';
            }

            try {
                $chunk_files = glob(base_path('public/frontend/js/chunks-*'));
                foreach ($chunk_files as $chunk_file) {
                    File::deleteDirectory($chunk_file);
                }
            } catch (\Exception $e) {
            }

            if (file_exists($file_path)) {
                $zip = new ZipArchive;
                if ($zip->open($file_path) === TRUE) {
                    $zip->extractTo(base_path('/'));
                    $zip->close();
                } else {
                    return 'Zip file cannot be Imported. Please check your server permission or Contact with Script Author.';
                }
                unlink($file_path);
            }

            $config_file = base_path('config.json');
            if(file_exists($config_file)) {
                $config = json_decode(file_get_contents($config_file), true);
            } else {
                return "Config File Not Found, Please Try Again";
            }

            $new_version = isAppMode() ? $config['app_version'] : $config['web_version'];
            $version_code = isAppMode() ? $config['app_version_code'] : $config['web_version_code'];

            $code = Setting::where('title','version_code')->first();
            $version_no = Setting::where('title','current_version')->first();

            if ($code) {
                $code->update([
                    'value' => $version_code,
                ]);
            } else {
                Setting::create([
                    'title' => "version_code",
                    'value' => $version_code
                ]);
            }

            if ($version_no) {
                $version_no->update([
                    'value' => $new_version,
                ]);
            } else {
                Setting::create([
                    'title' => "current_version",
                    'value' => $new_version
                ]);
            }

            try {
                if (arrayCheck('removed_directories', $config)) {
                    foreach ($config['removed_directories'] as $directory) {
                        File::deleteDirectory(base_path($directory));
                    }
                }
            } catch (\Exception $e) {
                return "Couldn't Remove Old Files, Please Try Again";
            }

            try {
                app_config();
            } catch (\Exception $e) {
            }

            try {
                pwa_config();
            } catch (\Exception $e) {
            }

            envWrite('APP_INSTALLED', true);
            envWrite('DEV_MODE', false);
            envWrite('DEMO_MODE', false);
            if (isAppMode()) {
                envWrite('MOBILE_MODE', true);
            } else {
                envWrite('MOBILE_MODE', false);
            }

            Artisan::call('migrate', ['--force' => true]);
            Artisan::call('all:clear');
            
            return true;

        } catch (\Exception $e) {
            return false;
        }
    }
}

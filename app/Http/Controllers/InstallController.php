<?php

namespace App\Http\Controllers;

use App\Http\Requests\InstallRequest;
use App\Models\Setting;
use App\Models\User;
use App\Traits\UpdateTrait;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use ZipArchive;

class InstallController extends Controller
{
    use UpdateTrait;
    public function index()
    {
        try {
            return view('install.index');
        } catch (\Exception $e) {

        }
    }

    public function releaseForm()
    {
        if (!config('app.dev_mode')) {
            abort(404);
        }
        return view('install.release');
    }

    public function createRelease(Request $request)
    {
        $request->validate([
            'latest_commit' => 'required',
            'old_commit' => 'required',
            'prefix' => 'required',
            'version' => 'required',
        ]);

        try {
            $latest_commit = $request->latest_commit;
            $old_commit = $request->old_commit;
            $name = $request->prefix;
            $version = $request->version;
            $gitDiffCommand = "git diff --name-only $latest_commit $old_commit";// Execute the command
            $changedFiles = shell_exec($gitDiffCommand);
            file_put_contents(base_path('release_creator.txt'), $changedFiles);
            $file = base_path('release_creator.txt');//now i'll take each line of the file and put it into an array
            $lines = file($file);
            $data = [];
            foreach ($lines as $line) {
                $data[] = $line;
            }
            $data = array_filter($data);
            $data = array_map('trim', $data);
            $data = array_filter(array_unique(array_values($data)));
            $zip = new ZipArchive;
            $release_name = $name . '_release_v' . $version;
            $zip_file = base_path("$release_name.zip");
            if ($zip->open($zip_file, ZipArchive::CREATE) === TRUE) {
                foreach ($data as $file) {
                    if (file_exists(base_path($file))) {
                        $zip->addFile(base_path($file), $file);
                    }
                }
                $zip->close();
            }
            $script_url = str_replace("admin/update-system", "", (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]");

            $fields = [
                'domain' => urlencode($_SERVER['SERVER_NAME']),
                'version' => $request->latest_version,
                'item_id' => isAppMode() ? '38944711' : '37142846',
                'purchase_code' => urlencode(settingHelper('purchase_code')),
                'url' => urlencode($script_url),
                'is_beta'       => config('app.dev_mode') ? 1 : 0,
            ];

            $request = curlRequest("https://desk.spagreen.net/verify-installation-v2", $fields);
            $zip_file   = $request->release_zip_link;
            $file_path = base_path('updater.zip');
            file_put_contents($file_path, file_get_contents($zip_file));
            File::delete([base_path('release_creator.txt'),$file_path]);
            Toastr::success('Release Created Successfully');
            return back();
        } catch (\Exception $e) {
            dd($e);
        }
    }

    // public function getInstall(InstallRequest $request): \Illuminate\Http\JsonResponse
    public function getInstall(InstallRequest $request)
    {
        ini_set('max_execution_time', 900);
    
        $host = $request->host;
        $db_user = $request->db_user;
        $db_name = $request->db_name;
        $db_password = $request->db_password;
        $token = $request->purchase_code;
    
        // Validar conexión a DB
        try {
            $mysqli = @new \mysqli($host, $db_user, $db_password, $db_name);
            if (mysqli_connect_errno()) {
                return response()->json([
                    'success' => false,
                    'error' => __('Please input valid database information.'),
                ]);
            }
            $mysqli->close();
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => __('Please input valid database information.'),
            ]);
        }
    
        // Preparar datos para validate_purchase
        $data = [
            'DB_HOST' => $host,
            'DB_DATABASE' => $db_name,
            'DB_USERNAME' => $db_user,
            'DB_PASSWORD' => $db_password
        ];
    
        // LA ÚNICA VALIDACIÓN REAL - No se puede saltear porque el endpoint unificado hace TODO
        $verification = validate_purchase($token, $data);
    
        if ($verification !== 'success') {
            return response()->json([
                'success' => false,
                'error' => $verification
            ]);
        }
    
        // Solo si llegamos aquí es que TODO fue validado y autorizado por el API
        session(['purchase_code' => $token]);
        session([
            'email' => $request->email,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'login_password' => $request->password,
        ]);
    
        return response()->json([
            'success' => true,
            'message' => 'Installation authorized',
            'route' => route('install.finalize')
        ]);
    }

    public function final()
    {
        try {
            $zip_file = base_path('public/install/installer.zip');
            
            if (file_exists($zip_file)) {
                $zip = new ZipArchive;
                if ($zip->open($zip_file) === TRUE) {
                    $zip->extractTo(base_path('/'));
                    $zip->close();
                    
                    // Verificar si el archivo existe antes de eliminarlo
                    if (file_exists($zip_file)) {
                        unlink($zip_file);
                    }
                } else {
                    return response()->json([
                        'error' => "Installation files Not Found, Please Try Again",
                        'route' => route('install.initialize'),
                    ]);
                }
            }

            $config = [
                "app_version" => "120",
                "app_version_code" => "1.2.0",
                "web_version" => "202",
                "web_version_code" => "2.0.2",
                "removed_directories" => []
            ];

            Artisan::call('migrate:fresh', ['--force' => true]);
            $this->dataInserts($config);
            $this->envUpdates();

            $response = [
                'success' => "Installation was Successful",
                'route' => url('/'),
            ];
            
            return response()->json($response);
        } catch (\Exception $e) {
            return response()->json([
                'error' => "Installation failed: " . $e->getMessage(),
                'route' => route('install.initialize'),
            ]);
        }
    }

    protected function dataInserts($config)
    {
        $user = User::find(1);
        $user->email = Session::get('email');
        $user->first_name = Session::get('first_name');
        $user->last_name = Session::get('last_name');
        $user->password = bcrypt(Session::get('login_password'));
        $user->save();

        Setting::updateOrCreate(
            ['title' => 'purchase_code'],
            ['value' => session()->get('purchase_code')]
        );

        $version_code = isAppMode() ? $config['app_version_code'] : $config['web_version_code'];
        $version_no = isAppMode() ? $config['app_version'] : $config['web_version'];

        Setting::updateOrCreate(['title' => 'version_code'], ['value' => $version_code]);
        Setting::updateOrCreate(['title' => 'current_version'], ['value' => $version_no]);

        app_config();
        pwa_config();
    }

    protected function envUpdates()
    {
        envWrite('APP_URL', URL::to('/'));
        envWrite('ASSET_URL', URL::to('/'));
        envWrite('MIX_ASSET_URL', URL::to('/').'/public');
        envWrite('APP_INSTALLED', true);
        Artisan::call('key:generate');
        Artisan::call('all:clear');
    }
}

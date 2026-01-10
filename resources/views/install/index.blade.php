<?php

$str = Str::random(21);
session()->put('hash_token', $str);

$php_version_success = false;
$mysql_success = false;
$curl_success = false;
$gd_success = false;
$allow_url_fopen_success = false;
$timezone_success = true;

$php_version_required_min = '8.2';
$php_version_required_max = '9.0';
$current_php_version = phpversion();

//check required php version
if (floatval($current_php_version) >= $php_version_required_min && floatval($current_php_version) < $php_version_required_max):
    $php_version_success = true;
endif;

//check mySql
if (function_exists('mysqli_connect')):
    $mysql_success = true;
endif;

//check curl
if (function_exists('curl_version')):
    $curl_success = true;
endif;

//check gd
if (extension_loaded('gd') && function_exists('gd_info')):
    $gd_success = true;
endif;

//check allow_url_fopen
if (ini_get('allow_url_fopen')):
    $allow_url_fopen_success = true;
endif;

//check allow_url_fopen
$timezone_settings = ini_get('date.timezone');
if ($timezone_settings):
    $timezone_success = true;
endif;

//check if all requirement is success
if ($php_version_success && $mysql_success && $curl_success && $gd_success && $allow_url_fopen_success):
    $all_requirement_success = true;
else:
    $all_requirement_success = false;
endif;

if (strpos(php_sapi_name(), 'cli') !== false || defined('LARAVEL_START_FROM_PUBLIC')):
    $writeable_directories = ['../app', '../bootstrap/cache', '../config', '../database', '../public', '../resources', '../routes', '../storage', '../vendor', '../.env'];
else:
    $writeable_directories = ['./app', './bootstrap/cache', './config', './database', './public', './resources', './routes', './storage', './vendor', '.env'];
endif;

foreach ($writeable_directories as $value):
    if (!is_writeable($value)):
        $all_requirement_success = false;
    endif;
endforeach;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="SpaGreen">

    <title>Yoori e-Commerce CMS PHP & VueJS Script Installation</title>

    <link rel="apple-touch-icon" sizes="57x57" href="{{ static_asset('images/ico/favicon-57x57.png') }}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{ static_asset('images/ico/favicon-60x60.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ static_asset('images/ico/favicon-72x72.png') }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ static_asset('images/ico/favicon-76x76.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ static_asset('images/ico/favicon-114x114.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ static_asset('images/ico/favicon-120x120.png') }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ static_asset('images/ico/favicon-144x144.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ static_asset('images/ico/favicon-152x152.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ static_asset('images/ico/favicon-180x180.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ static_asset('images/favicon-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ static_asset('images/ico/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ static_asset('images/ico/favicon-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ static_asset('images/ico/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ static_asset('images/ico/manifest.json') }}">

    <link rel='stylesheet' type='text/css' href="{{ static_asset('install/bootstrap/css/bootstrap.min.css') }}" />
    <link rel='stylesheet' type='text/css'
        href="{{ static_asset('install/js/font-awesome/css/font-awesome.min.css') }}" />

    <link rel='stylesheet' type='text/css' href="{{ static_asset('install/css/install.css') }}" />
</head>

<body>
    <div class="install-box">
        <div class="panel-heading">
            <h2>Installation | YOORI - PWA eCommerce CMS</h2>
        </div>

        <div class="progress-container">
            <div id="pre-installation" class="progress-step active">
                <i class="fa fa-circle-o"></i><strong>Pre-Installation</strong>
            </div>
            <div id="configuration" class="progress-step">
                <i class="fa fa-circle-o"></i><strong>Configuration</strong>
            </div>
            <div id="finished" class="progress-step">
                <i class="fa fa-circle-o"></i><strong>Finished</strong>
            </div>
        </div>

        <div class="panel-body">
            <div id="alert-container">
                <div id="error_m" class="alert alert-danger hide"></div>
                <div id="success_m" class="alert alert-success hide"></div>
            </div>

            <div class="tab-content">
                <div role="tabpanel" class="tab-pane active" id="pre-installation-tab">
                    <div class="section">
                        <div class="section-title">
                            <span class="number">1</span> PHP Settings Requirements
                        </div>
                        <p>Please configure your PHP settings to match following requirements:</p>
                        <div class="table-responsive">
                            <table class="requirement-table">
                                <thead>
                                    <tr>
                                        <th width="25%">PHP Settings</th>
                                        <th width="27%">Current Version</th>
                                        <th>Required Version</th>
                                        <th width="100" class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>PHP Version</td>
                                        <td><?php echo phpversion(); ?></td>
                                        <td><?php echo $php_version_required_min; ?>
                                            or Later</td>
                                        <td class="text-center">
                                            <?php if ($php_version_success) { ?>
                                            <i class="status status-ok fa fa-check"></i>
                                            <?php } else { ?>
                                            <i class="status status-error fa fa-times-circle-o"></i>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="section">
                        <div class="section-title">
                            <span class="number">2</span> Extensions & Settings
                        </div>
                        <p>Please make sure the extensions/settings listed below are installed/enabled:</p>
                        <div class="table-responsive">
                            <table class="requirement-table">
                                <thead>
                                    <tr>
                                        <th width="25%">Extension/settings</th>
                                        <th width="27%">Current Settings</th>
                                        <th>Required Settings</th>
                                        <th width="100" class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>MySQLi</td>
                                        <td><?= $mysql_success ? 'On' : 'Off' ?></td>
                                        <td>On</td>
                                        <td class="text-center">
                                            <i
                                                class="status <?= $mysql_success ? 'status-ok fa fa-check' : 'status-error fa fa-times-circle-o' ?>"></i>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>GD</td>
                                        <td><?= $gd_success ? 'On' : 'Off' ?></td>
                                        <td>On</td>
                                        <td class="text-center">
                                            <i
                                                class="status <?= $gd_success ? 'status-ok fa fa-check' : 'status-error fa fa-times-circle-o' ?>"></i>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>cURL</td>
                                        <td><?= $curl_success ? 'On' : 'Off' ?></td>
                                        <td>On</td>
                                        <td class="text-center">
                                            <i
                                                class="status <?= $curl_success ? 'status-ok fa fa-check' : 'status-error fa fa-times-circle-o' ?>"></i>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>allow_url_fopen</td>
                                        <td><?= $allow_url_fopen_success ? 'On' : 'Off' ?></td>
                                        <td>On</td>
                                        <td class="text-center">
                                            <i
                                                class="status <?= $allow_url_fopen_success ? 'status-ok fa fa-check' : 'status-error fa fa-times-circle-o' ?>"></i>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>zip</td>
                                        <td><?= extension_loaded('zip') ? 'On' : 'Off' ?></td>
                                        <td>On</td>
                                        <td class="text-center">
                                            <i
                                                class="status <?= extension_loaded('zip') ? 'status-ok fa fa-check' : 'status-error fa fa-times-circle-o' ?>"></i>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>zlib</td>
                                        <td><?= extension_loaded('zlib') ? 'On' : 'Off' ?></td>
                                        <td>On</td>
                                        <td class="text-center">
                                            <i
                                                class="status <?= extension_loaded('zlib') ? 'status-ok fa fa-check' : 'status-error fa fa-times-circle-o' ?>"></i>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>OpenSSL PHP Extension</td>
                                        <td><?= OPENSSL_VERSION_NUMBER < 0x009080bf ? 'Off' : 'On' ?></td>
                                        <td>On</td>
                                        <td class="text-center">
                                            <i
                                                class="status <?= OPENSSL_VERSION_NUMBER < 0x009080bf ? 'status-error fa fa-times-circle-o' : 'status-ok fa fa-check' ?>"></i>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>PDO PHP Extension</td>
                                        <td><?= PDO::getAvailableDrivers() ? 'On' : 'Off' ?></td>
                                        <td>On</td>
                                        <td class="text-center">
                                            <i
                                                class="status <?= PDO::getAvailableDrivers() ? 'status-ok fa fa-check' : 'status-error fa fa-times-circle-o' ?>"></i>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>BCMath PHP Extension</td>
                                        <td><?= extension_loaded('bcmath') ? 'On' : 'Off' ?></td>
                                        <td>On</td>
                                        <td class="text-center">
                                            <i
                                                class="status <?= extension_loaded('bcmath') ? 'status-ok fa fa-check' : 'status-error fa fa-times-circle-o' ?>"></i>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Ctype PHP Extension</td>
                                        <td><?= extension_loaded('ctype') ? 'On' : 'Off' ?></td>
                                        <td>On</td>
                                        <td class="text-center">
                                            <i
                                                class="status <?= extension_loaded('ctype') ? 'status-ok fa fa-check' : 'status-error fa fa-times-circle-o' ?>"></i>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Fileinfo PHP Extension</td>
                                        <td><?= extension_loaded('fileinfo') ? 'On' : 'Off' ?></td>
                                        <td>On</td>
                                        <td class="text-center">
                                            <i
                                                class="status <?= extension_loaded('fileinfo') ? 'status-ok fa fa-check' : 'status-error fa fa-times-circle-o' ?>"></i>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Mbstring PHP Extension</td>
                                        <td><?= extension_loaded('mbstring') ? 'On' : 'Off' ?></td>
                                        <td>On</td>
                                        <td class="text-center">
                                            <i
                                                class="status <?= extension_loaded('mbstring') ? 'status-ok fa fa-check' : 'status-error fa fa-times-circle-o' ?>"></i>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Tokenizer PHP Extension</td>
                                        <td><?= extension_loaded('tokenizer') ? 'On' : 'Off' ?></td>
                                        <td>On</td>
                                        <td class="text-center">
                                            <i
                                                class="status <?= extension_loaded('tokenizer') ? 'status-ok fa fa-check' : 'status-error fa fa-times-circle-o' ?>"></i>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>XML PHP Extension</td>
                                        <td><?= extension_loaded('xml') ? 'On' : 'Off' ?></td>
                                        <td>On</td>
                                        <td class="text-center">
                                            <i
                                                class="status <?= extension_loaded('xml') ? 'status-ok fa fa-check' : 'status-error fa fa-times-circle-o' ?>"></i>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>JSON PHP Extension</td>
                                        <td><?= extension_loaded('json') ? 'On' : 'Off' ?></td>
                                        <td>On</td>
                                        <td class="text-center">
                                            <i
                                                class="status <?= extension_loaded('json') ? 'status-ok fa fa-check' : 'status-error fa fa-times-circle-o' ?>"></i>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>PHP ZipArchive Class</td>
                                        <td><?= class_exists('ZipArchive') ? 'On' : 'Off' ?></td>
                                        <td>On</td>
                                        <td class="text-center">
                                            <i
                                                class="status <?= class_exists('ZipArchive') ? 'status-ok fa fa-check' : 'status-error fa fa-times-circle-o' ?>"></i>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>


                    <div class="section">
                        <div class="section-title">
                            <span class="number">3</span> File & Folder Permissions
                        </div>
                        <p>Please make sure you have set the <strong>writable</strong> permission on the following
                            folders/files:</p>
                        <div class="table-responsive">
                            <table class="requirement-table">
                                <thead>
                                    <tr>
                                        <th width="25%">Path</th>
                                        <th width="27%"></th>
                                        <th></th>
                                        <th width="100" class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($writeable_directories as $value): ?>
                                    <tr>
                                        <td><span class="path-label"><?= $value ?></span></td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-center">
                                            <?php if (is_writable($value)): ?>
                                            <i class="status status-ok fa fa-check"></i>
                                            <?php else: ?>
                                            <?php $all_requirement_success = false; ?>
                                            <i class="status status-error fa fa-times-circle-o"></i>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>


                    <div class="panel-footer">
                        <button <?php if (!$all_requirement_success) {
                            echo 'disabled=disabled';
                        } ?> class="btn btn-install form-next">
                            <span class="button-content">
                                Next
                            </span>
                        </button>
                    </div>

                </div>

                <div role="tabpanel" class="tab-pane" id="configuration-tab">
                    <form name="config-form" id="config-form" action="{{ route('install.process') }}"
                        method="post">
                        @csrf
                        <input type="hidden" name="random_token" value="{{ bcrypt($str) }}">

                        <div class="section">
                            <div class="section-title">
                                <span class="number">1</span> Database Configuration
                            </div>
                            <p>Please enter your database connection details.</p>
                            <div class="form-group">
                                <label for="host" class="form-label">Database Host</label>
                                <input type="text" value="{{ old('host') ?? 'localhost' }}" id="host"
                                    name="host" autofocus class="form-control"
                                    placeholder="Database Host (usually localhost)" />
                                <strong class="error-message text-danger" id="host_error"></strong>
                            </div>
                            <div class="form-group">
                                <label for="db_user" class="form-label">Database User</label>
                                <input type="text" value="{{ old('db_user') ?? '' }}" name="db_user"
                                    class="form-control" autocomplete="off" placeholder="Database user name" />
                                <strong class="error-message text-danger" id="db_user_error"></strong>
                            </div>
                            <div class="form-group">
                                <label for="db_password" class="form-label">Password</label>
                                <input type="password" value="{{ old('db_password') ?? '' }}" name="db_password"
                                    class="form-control" autocomplete="off" placeholder="Database user password" />
                                <strong class="error-message text-danger" id="db_password_error"></strong>
                            </div>
                            <div class="form-group">
                                <label for="db_name" class="form-label">Database Name</label>
                                <input type="text" value="{{ old('db_name') ?? '' }}" name="db_name"
                                    class="form-control" placeholder="Database Name" />
                                <strong class="error-message text-danger" id="db_name_error"></strong>
                            </div>
                        </div>

                        <div class="section">
                            <div class="section-title">
                                <span class="number">2</span> Admin Account Setup
                            </div>
                            <p>Please enter your account details for administration.</p>
                            <div class="form-group">
                                <label for="first_name" class="form-label">First Name</label>
                                <input type="text" value="{{ old('first_name') ?? '' }}" id="first_name"
                                    name="first_name" class="form-control" placeholder="Your first name" />
                                <strong class="error-message text-danger" id="first_name_error"></strong>
                            </div>
                            <div class="form-group">
                                <label for="last_name" class="form-label">Last Name</label>
                                <input type="text" value="{{ old('last_name') ?? '' }}" id="last_name"
                                    name="last_name" class="form-control" placeholder="Your last name" />
                                <strong class="error-message text-danger" id="last_name_error"></strong>
                            </div>
                            <div class="form-group">
                                <label for="email" class="form-label">Email</label>
                                <input type="text" value="{{ old('email') ?? '' }}" name="email"
                                    class="form-control" placeholder="Your email" />
                                <strong class="error-message text-danger" id="email_error"></strong>
                            </div>
                            <div class="form-group">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" value="{{ old('password') ?? '' }}" name="password"
                                    class="form-control" placeholder="Login password" />
                                <strong class="error-message text-danger" id="password_error"></strong>
                            </div>
                        </div>

                        <div class="section">
                            <div class="section-title">
                                <span class="number">3</span> Purchase Verification
                            </div>
                            <p>Please enter your item purchase code.</p>
                            <div class="form-group">
                                <label for="purchase_code" class="form-label">Item purchase code</label>
                                <input type="text" value="{{ old('purchase_code') ?? '' }}" id="purchase_code"
                                    name="purchase_code" class="form-control" autocomplete="off"
                                    placeholder="Find in codecanyon item download section" />
                                <strong class="error-message text-danger" id="purchase_code_error"></strong>
                            </div>
                        </div>

                        <div class="panel-footer">
                            <button type="submit" class="btn btn-install form_submitter">
                                <span class="button-content">
                                    <span class="loader hide"></span>
                                    <span class="button-text">Complete Installation</span>
                                </span>
                            </button>
                        </div>
                    </form>
                </div>

                <div role="tabpanel" class="tab-pane" id="finished-tab">
                    <div class="finished-section">
                        <div class="finished-icon">
                            <i class="fa fa-check-circle"></i>
                        </div>
                        <h3>Congratulations!</h3>
                        <p>You have successfully installed <strong>YOORI eCommerce – PWA Marketplace CMS</strong></p>

                        <div class="finished-actions">
                            <a class="finished-link go-to-login-page" href="{{ url('admin/login') }}">
                                <i class="link-icon fa fa-desktop"></i>
                                <span class="link-text">Admin Dashboard</span>
                            </a>

                            <a class="finished-link go-to-frontend-page" href="{{ url('/') }}" target="_blank"
                                rel="noopener noreferrer">
                                <i class="link-icon fa fa-globe"></i>
                                <span class="link-text">Frontend Website</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<script type="text/javascript" src="{{ static_asset('admin/js/jquery-3.6.0.min.js') }}"></script>
<script type="text/javascript" src="{{ static_asset('install/js/install.js') }}"></script>

</html>

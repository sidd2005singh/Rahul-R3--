<?php
/*   __________________________________________________
    |  Obfuscated by YAK Pro - Php Obfuscator  2.0.1   |
    |              on 2022-01-03 18:52:08              |
    |    GitHub: https://github.com/pk-fr/yakpro-po    |
    |__________________________________________________|
*/
/*
* Copyright (C) Incevio Systems, Inc - All Rights Reserved
* Unauthorized copying of this file, via any medium is strictly prohibited
* Proprietary and confidential
* Written by Munna Khan <help.zcart@gmail.com>, September 2018
*/
 namespace App\Http\Controllers\Installer\Helpers; use Illuminate\Support\Facades\DB; trait MigrationsHelper { public function getMigrations() { $migrations = glob(database_path() . DIRECTORY_SEPARATOR . "\x6d\x69\x67\x72\141\x74\x69\x6f\156\x73" . DIRECTORY_SEPARATOR . "\52\56\160\x68\x70"); return str_replace("\56\160\150\160", '', $migrations); } public function getExecutedMigrations() { return DB::table("\x6d\x69\x67\162\141\x74\151\157\156\163")->get()->pluck("\155\x69\147\162\141\164\151\x6f\x6e"); } }

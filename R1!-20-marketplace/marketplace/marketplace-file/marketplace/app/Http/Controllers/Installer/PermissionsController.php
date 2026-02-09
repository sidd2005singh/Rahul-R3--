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
 namespace App\Http\Controllers\Installer; use App\Http\Controllers\Installer\Helpers\PermissionsChecker; use App\Http\Requests; use Illuminate\Routing\Controller; class PermissionsController extends Controller { protected $permissions; public function __construct(PermissionsChecker $checker) { $this->permissions = $checker; } public function permissions() { $permissions = $this->permissions->check(config("\x69\156\163\164\141\x6c\x6c\x65\162\x2e\x70\x65\162\x6d\x69\x73\163\x69\157\x6e\x73")); return view("\x69\156\x73\x74\x61\154\x6c\145\162\56\160\x65\162\x6d\151\x73\x73\151\157\156\163", compact("\160\145\162\155\x69\163\x73\x69\x6f\x6e\163")); } }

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
 namespace App\Http\Controllers\Installer; use App\Http\Controllers\Installer\Helpers\RequirementsChecker; use Illuminate\Routing\Controller; class RequirementsController extends Controller { protected $requirements; public function __construct(RequirementsChecker $checker) { $this->requirements = $checker; } public function requirements() { $phpSupportInfo = $this->requirements->checkPHPversion(config("\x69\x6e\x73\x74\x61\154\x6c\x65\162\56\143\x6f\162\145\56\x6d\151\x6e\120\150\160\126\145\162\163\x69\157\x6e"), config("\x69\x6e\163\164\141\154\154\x65\162\x2e\143\157\x72\x65\x2e\155\141\x78\120\150\x70\126\145\162\163\151\x6f\x6e")); $requirements = $this->requirements->check(config("\151\156\163\x74\141\154\154\145\162\x2e\162\145\161\165\151\162\145\x6d\x65\x6e\x74\x73")); return view("\151\156\163\x74\141\x6c\154\145\x72\x2e\x72\x65\x71\x75\151\x72\x65\155\x65\156\164\x73", compact("\162\x65\161\165\x69\162\x65\x6d\145\x6e\x74\x73", "\x70\150\x70\123\x75\160\160\x6f\162\x74\x49\x6e\146\x6f")); } }

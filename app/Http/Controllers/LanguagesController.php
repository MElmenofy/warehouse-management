<?php

namespace App\Http\Controllers;

use App\Constants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Redirect;

class LanguagesController extends Controller
{
    public function language($code){
        $langArr = Constants::AVAILABLE_LANGUAGES;
        $code = in_array($code, $langArr) ? $code : Constants::DEFAULT_LANGUAGE;
        Cookie::queue("my_lang", $code, 30000);
        //dd('here' ,$code);
        return redirect()->back();
    }
}

<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/home/{result?}', function ($result = null) {
    return view('calculatriceView', ['result' => $result]);
})->name('home');

Route::post('/calculer', function (Request $request) {
    $a=$request->input('a');
    $b=$request->input('b');
    $operator=$request->input('operator');

    if(!is_numeric($a) || !is_numeric($b)){
        return redirect()->route('home',['result'=>'Entrée invalide']);
    }

    switch($operator){
        case '+':
            $result=$a+$b;
            break;
        case '-':
            $result=$a-$b;
            break;
        case '*':
            $result=$a*$b;
            break;
        case '/':
            $result=$b!=0 ? $a/$b:'Division par zéro';
            break;
        default:
            $result='Opération invalide';
    }

    return redirect()->route('home',['result'=>$result]);
});
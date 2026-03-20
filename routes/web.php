<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('subjects.index');
});

Route::resource('subjects', 'SubjectController');

// Rutas de calificaciones anidadas bajo materias
Route::get('subjects/{subject}/grades/create', 'GradeController@create')->name('grades.create');
Route::post('subjects/{subject}/grades', 'GradeController@store')->name('grades.store');
Route::get('subjects/{subject}/grades/{grade}/edit', 'GradeController@edit')->name('grades.edit');
Route::put('subjects/{subject}/grades/{grade}', 'GradeController@update')->name('grades.update');
Route::delete('subjects/{subject}/grades/{grade}', 'GradeController@destroy')->name('grades.destroy');

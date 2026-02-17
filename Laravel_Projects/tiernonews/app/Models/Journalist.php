<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Journalist extends Model
{
    /*private int $id;
    private string $name;
    private string $surname;
    private string $email;
    private string $password;*/

    //aqui decalramos los atributos del modelo para que puedan ser rellenados
    //automaticamente al rellenar los datos
    //este fillable lo que hace es crear un contructor que recibe un solo parametro
    //un array asociativo con las claves nombres y atributos.
    protected $fillable = [
        'name',
        'surname',
        'email',
        'password',
    ];

    //Si la tabla se llamara diferente al modelo en plural   
    //protected $table = 'periodistas';

    //un periodista tiene muchos articulos, relacion 1-n
    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}

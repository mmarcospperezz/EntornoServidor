<?php

namespace App\Http\Controllers;

use App\Models\Journalist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class JournalistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //return "Estoy en el index del JournalistController";
        //1.Buscar todos los periodistas en la base de datos
        $journalists = Journalist::all();
        $saludo = "marcos";
        //return $journalists;
        //2.Devolver una vista con los periodistas
        return view('journalist.index', compact("journalists"));
    }




    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // devuelvo una vista con un formulario de creación
        return view('journalist.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //use Illuminate\Support\Facades\Log;
        //Para acceder a los datos del formulario uso $request->nombre_del_campo
        //Log::channel('stderr')->debug("Variable request: ", [$request->all()]);
        //Log::channel('stderr')->debug("Variable request: ", [$j->name]);
        //Antes de de guardar en la BD, validaciones
        $request->validate([
            'name' => 'required',
            'password' => 'min:4|required',
            'email' => 'unique:journalists,email|required',
        ]);
        $j = new Journalist($request->all());

        //Con la siguiente orden se guarda en la BD:
        $j->save();
        //para crear el index, tengo que buscar todos los periodistas de la base de datos y devolver la vista
        //$journalists = Journalist::all();
        //return view('journalist.index', compact("journalists"));
        return redirect()->route('journalist.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //1.busco en la bd a ese periodista
        $journalist = Journalist::find($id);
        //2.devolver una vista con los datos de ese periodista
        return view('journalist.show', compact("journalist"));
    }

    /**
     * Show the form for editing the specified resource.
     * Va a devolver una vista con un formulario rellenado con los datos del periodista en cuestion
     * , y un boton de Actualizar
     */
    public function edit(string $id)
    {
        //1.busco en la bd a ese periodista
        $journalist = Journalist::find($id);
        //2.devolver una vista con los datos de ese periodista
        return view('journalist.edit', compact("journalist"));
    }

    /**
     * Update the specified resource in storage.
     * Recibe  en la peticion POST (o PUT) los datos del periodista a actualizar y 
     * lo lleva a la base de datos
     */
    public function update(Request $request, string $id)
    {
        //Voy a actualizar todo menos las contraseña
        //1.busco en la bd a ese periodista con ese id
        $journalist = Journalist::find($id);
        //2.actualizo los datos del periodista con los datos del formulario
        $journalist->name = $request->name;
        $journalist->surname = $request->surname;
        $journalist->email = $request->email;
        //3.hago update en la bd
        $journalist->update();
        //4.lo devuelvo al show
        //lo voy a buscar solo para comprobar que se ha actualizado
        return view('journalist.show', compact("journalist"));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //1.busco el journalist que voy a eliminar 
        $j = Journalist::find($id);
        if ($j == null) {
            $message = "No existe el periodista con id $id";
        } else {
            //2.lo elimino
            Journalist::destroy($id);
            $message = "Periodista " . $j->name . " eliminado correctamente.";
        }
        //2.devolvemos al index con un mensaje
        return redirect()->route('journalist')->with('deleted', $message);    
        }

    public function sayName($name)
    {
        return "Hola, mi nombre es $name y soy periodista.";
    }
}

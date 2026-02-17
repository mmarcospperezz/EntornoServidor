<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Journalist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Js;

class JournalistApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }



    /**
     * Store a newly created resource in storage.
     * Devuelve Json con el periodista creado
     * $request contine el JSon con la peticion POST
     */
    public function store(Request $request)
    {
        $errors = false;
        //validaciones:
        if (!isset($request->name)) {
            $errors = true;
        } elseif (!isset($request->password)) {
            $errors = true;
        }
        if (!$errors) {
            $j = new Journalist($request->all());
            //todo ver si existe el email
            $j->save();
            return response()->json($j);
        } else {
            return response()->json([
                "message" => "error",
                "data" => null
            ], JsonResponse::HTTP_NOT_FOUND);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //1.Buscar el periodista con ese id
        $j = Journalist::find($id);
        if ($j !== null) {
            //2.Devolver el periodista en formato json
            return response()->json([
                "message" => "Periodista encontrado con id $id",
                "data" => $j
            ]);
        } else {
            return response()->json([
                "message" => "No se ha encontrado el periodista con id $id",
                "data" => null
            ], JsonResponse::HTTP_NOT_FOUND);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $j = Journalist::find($id);
        if ($j !== null) {
            $j->name = $request->name;
            $j->surname = $request->surname;
            $j->email = $request->email;
            $j->update();
            return response()->json([
                "message" => "Periodista actualizado con id $id",
                "data" => $j
            ]);
        } else {
            return response()->json([
                "message" => "No se ha encontrado el periodista con id $id",
                "data" => null
            ], JsonResponse::HTTP_NOT_FOUND);
        }
    }

    /**
     * Remove the specified resource from storage.
     * Cuando lo elimino, devuelvo cod200 y el json del periodista eliminado
     * Si no existe ese id, devuelvo cod404 y un mensaje de error
     */
    public function destroy(string $id)
    {
        $j = Journalist::find($id);
        if ($j !== null) {
            $j->delete();
            return response()->json([
                "message" => "Periodista eliminado con id $id",
                "data" => $j
            ]);
        } else {
            return response()->json([
                "message" => "No se ha encontrado el periodista con id $id",
                "data" => null
            ], JsonResponse::HTTP_NOT_FOUND);
        }
    }

    //para las busquedas de prueba de Journalists:
    public function search(Request $request)
    {
        Log::channel('stderr')->debug("VARIABLES DE BÚSQUEDA", [$request->name]);
        //Buscar por nombre en la base de datos.
        //select * from journalists where name = ?
        /*if (isset($request->name)) {
        $journalists = Journalist::where('name', $request->name)->get();
        return response()->json($journalists);
    }

    //buscar por mail:
    if (isset($request->email)) {
        $journalists = Journalist::where('email', $request->email)->get();
        return response()->json($journalists);
    }*/

        if (isset($request->minreaders) && isset($request->maxreaders)) {
            //and con varias clausulas del select
            $articles = Article::where('readers', '>=', $request->minreaders)
                ->where('readers', '<=', $request->maxreaders)
                ->get();
            return response()->json($articles);
        } else if (isset($request->minreaders)) {
            //quiero devolver los articulos que tengan mas de  request->minreaders readers.
            $articles = Article::where([
                'readers',
                '>=',
                $request->minreaders
            ])->get();
            return response()->json($articles);
        }

        //buscar periodistas por nombre y  por mail
        //.../search?name=XXXXX&email=YYYYYY
        if (isset($request->name) && isset($request->email)) {
            $journalists = Journalist::where('name', $request->name)
                ->where('email', $request->email)
                ->get();
            return response()->json($journalists);
        }

        //buscar periodistas por nombre o  por mail(->orwhere)
        //.../search?name=XXXXXORemail=YYYYYY
        if (isset($request->name) &&isset($request->email)) {
            $journalists = Journalist::where('name', $request->name)
                ->orWhere('email', $request->email)
                ->get();
            return response()->json($journalists);
        }

        //
    }
}
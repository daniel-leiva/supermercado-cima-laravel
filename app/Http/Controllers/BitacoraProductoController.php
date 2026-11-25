<?php

namespace App\Http\Controllers;

use App\Models\BitacoraProducto;
use Illuminate\Http\Request;

/**
 * Class BitacoraProductoController
 * @package App\Http\Controllers
 */
class BitacoraProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $bitacoraProductos = BitacoraProducto::paginate();

        return view('bitacora-producto.index', compact('bitacoraProductos'))
            ->with('i', (request()->input('page', 1) - 1) * $bitacoraProductos->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    /*public function create()
    {
        $bitacoraProducto = new BitacoraProducto();
        return view('bitacora-producto.create', compact('bitacoraProducto'));
    }*/

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    /*public function store(Request $request)
    {
        request()->validate(BitacoraProducto::$rules);

        $bitacoraProducto = BitacoraProducto::create($request->all());

        return redirect()->route('bitacora-productos.index')
            ->with('success', 'BitacoraProducto created successfully.');
    }*/

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $bitacoraProducto = BitacoraProducto::find($id);

        return view('bitacora-producto.show', compact('bitacoraProducto'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    /*public function edit($id)
    {
        $bitacoraProducto = BitacoraProducto::find($id);

        return view('bitacora-producto.edit', compact('bitacoraProducto'));
    }*/

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  BitacoraProducto $bitacoraProducto
     * @return \Illuminate\Http\Response
     */
    /*public function update(Request $request, BitacoraProducto $bitacoraProducto)
    {
        request()->validate(BitacoraProducto::$rules);

        $bitacoraProducto->update($request->all());

        return redirect()->route('bitacora-productos.index')
            ->with('success', 'BitacoraProducto updated successfully');
    }*/

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    /*public function destroy($id)
    {
        $bitacoraProducto = BitacoraProducto::find($id)->delete();

        return redirect()->route('bitacora-productos.index')
            ->with('success', 'BitacoraProducto deleted successfully');
    }*/
}

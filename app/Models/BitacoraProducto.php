<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class BitacoraProducto
 *
 * @property $id
 * @property $nombre
 * @property $descripcion
 * @property $cantidad
 * @property $marca
 * @property $precio
 * @property $descuento
 * @property $created_at
 * @property $updated_at
 * @property $categoria_id
 *
 * @property Categoria $categoria
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class BitacoraProducto extends Model
{
    
    static $rules = [
		'nombre' => 'required',
		'descripcion' => 'required',
		'cantidad' => 'required',
		'marca' => 'required',
		'precio' => 'required',
		'descuento' => 'required',
		'categoria_id' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['nombre','descripcion','cantidad','marca','precio','descuento','categoria_id'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function categoria()
    {
        return $this->hasOne('App\Models\Categoria', 'id', 'categoria_id');
    }
    

}

@extends('layouts.inventario')
@section('contenido')

<h1 class="text-blue-500 font-bold text-3xl mt-5 mb-5 m-2">Lista de Productos</h1>

<div class="bg-blue-500 text-white text-center p-2 rounded m-2 w-40 h-11 hover:bg-blue-600 mb-4">
    <a href="{{route('productos.create')}}">
    Nuevo Producto
    </a>
</div>


<table class="table-auto w-full border mb-4 text-center">
    <thead class="w-full text-sm text-left text-gray-500 border-b text-center">
        <tr>
            <th class="px-6 py-3">ID</th>
            <th class="px-6 py-3">Nombre</th>
            <th class="px-6 py-3">Marca</th>
            <th class="px-6 py-3">Modelo</th>
            <th class="px-6 py-3">Precio</th>
            <th class="px-6 py-3">Stock</th>
        </tr>
    </thead>
    <tbody>
        @foreach($productos as $producto)
        <tr class="bg-white border-b hover:bg-gray-50">
            <td class="px-6 py-4">{{ $producto-> id}}</td>
            <td class="px-6 py-4">{{ $producto->nombre}}</td>
            <td class="px-6 py-4">{{ $producto->marca}}</td>
            <td class="px-6 py-4">{{ $producto->modelo}}</td>
            <td class="px-6 py-4">{{ $producto->precio}}</td>
            <td class="px-6 py-4">{{ $producto->stock}}</td>

            
            <td class="flex items-center gap-4 px-6 py-4">
                <a href="{{route('productos.edit', $producto->id)}}" class="bg-yellow-500 text-white text-center p-1 mb-2 w-20 rounded w-14 hover:bg-yellow-600 ">
                Editar
                </a>

        
                <form action="{{route('productos.destroy', $producto->id)}}" method="POST" class="m-0">
                @csrf
                @method('DELETE')

                    <button class="bg-red-500 text-white p-1 mb-2 rounded w-20 hover:bg-red-600 ">Eliminar</button>
                </form>
            </td>
    </tr>
    @endforeach
    </tbody>
</table>

@endsection
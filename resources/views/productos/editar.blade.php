@extends('layouts.inventario')
@section('contenido')

<div class="mt-8 mb-6 p-4 flex justify-center">
    <h1 class="text-3xl text-blue-500 font-bold">Editar Producto</h1>
</div>

<div class="max-w-lg mx-auto bg-white p-8 rounded-xl shadow-lg border border-gray-100 mb-20">
    <form action="{{route('productos.update', $producto->id)}}" method="POST"  class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
            <input type="text" name="nombre" value="{{$producto->nombre}}" class="w-full border-b-2 border-gray-300 p-2 focus:border-blue-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Marca</label>
            <input type="text" name="marca" value="{{$producto->marca}}" class="w-full border-b-2 border-gray-300 p-2 focus:border-blue-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Modelo</label>
            <input type="text" name="modelo" value="{{$producto->modelo}}" class="w-full border-b-2 border-gray-300 p-2 focus:border-blue-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Precio</label>
            <input type="number" name="precio" value="{{$producto->precio}}" class="w-full border-b-2 border-gray-300 p-2 focus:border-blue-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Stock</label>
            <input type="number" name="stock" value="{{$producto->stock}}" class="w-full border-b-2 border-gray-300 p-2 focus:border-blue-500 focus:outline-none">
        </div>
    
        <div class="flex items-center justify-around pt-4">
            <button class="bg-green-700 hover:bg-green-600 rounded w-40 h-10 text-white text-center font-medium">Actualizar</button>
            <a href="{{route('productos.index')}}" class="bg-red-700 hover:bg-red-600 rounded w-40 h-10 text-white text-center flex justify-center p-2 font-medium">Cancelar</a>
        </div>
    </form>
</div>
@endsection
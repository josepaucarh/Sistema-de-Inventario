@extends('layouts.inventario')
@section('contenido')

<h1>Lista de Categorias</h1>

<a href="{{route('categorias.create')}}">Crear Nueva categoria</a>

<table>
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Descripcion</th>
        <th>Estado</th>
    </tr>

    @foreach($categorias as $categoria)

    <tr>
        <td>{{route( $categoria->id)}}</td>
        <td>{{route( $categoria->nombre)}}</td>
        <td>{{route( $categoria->descripcion)}}</td>
        <td>{{route( $categoria->estado)}}</td>

        <td>
            <a href="{{route('categorias.edit', $categoria->id)}}">Editar</a>

            <form action="{{route('categorias.destroy', $categoria->id)}}" method="POST">
                @csrf
                @method('DELETE')
                <button>Eliminar</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection










<!DOCTYPE html> 
<html lang="es"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Document</title> 
    @vite(['resources/css/app.css', 'resources/js/app.js']) 
</head> 
<body class="min-h-screen flex flex-col"> 
    <header class="shadow-lg mx-auto flex gap-4 w-full p-3 m-2"> 
        <h1 class="text-3xl font-medium text-black flex justify-between text-center p-4">
            Sistema de inventario</h1>

            <div class="ml-35 flex items-center"> 
                <nav> 
                    <ul class="flex justify-between gap-8"> 
                        <li class="hover:text-blue-700">
                            <a href="{{route('productos.index')}}">Productos</a>
                        </li> 
                        <li class="hover:text-blue-700">
                            <a href="{{route('categorias.index')}}">Categorias</a>
                        </li>
                     </ul> 
                </nav> 
            
            </div> 
    </header> 
    
    <div class="fixed top-5 right-5 z-50 flex flex-col gap-3"> 
        @if(session('success')) 
    
    <div class="bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2"> 
        <span>{{ session('success') }}</span> 
    </div> @endif @if($errors->any()) 
    <div class="bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg"> 
        <ul class="list-disc list-inside"> @foreach($errors->all() as $error)
             <li>{{ $error }}</li>
           @endforeach 
        </ul> 
    
    </div> @endif </div> 
    <main class="flex-1">
    @yield('contenido')
    </main>
    
    <footer class="w-full border-t bg-gray-300 p-10">
    <div class="p-4">
        <p class="text-sm text-center">
            Mi sistema en Laravel
        </p>
    </div>
</footer>
</body> 
</html>
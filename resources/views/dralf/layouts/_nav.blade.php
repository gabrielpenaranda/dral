<nav x-data="{ open: false }" class="bg-gray-900 text-white fixed top-0 w-full z-50" role="navigation" aria-label="main navigation">
  <div class="container mx-auto px-4">
    <div class="flex justify-between items-center h-16">
      <div class="flex items-center">
        <a class="flex items-center" href="{{ url('/dralf') }}">
          <img src="{{ asset('img/logo-100.png') }}" alt="LabDrAlf" class="h-10">
        </a>

        <button x-on:click="open = !open" class="ml-4 md:hidden text-white focus:outline-none" aria-label="menu">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>

      <div class="hidden md:flex items-center space-x-1">
        <div x-data="{ dropdown: null }" class="relative">
          <button x-on:click="dropdown = dropdown === 'base' ? null : 'base'" class="px-3 py-2 hover:bg-gray-800 rounded flex items-center">
            Base
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>
          <div x-show="dropdown === 'base'" x-cloak x-transition class="absolute left-0 mt-2 w-48 bg-gray-800 rounded shadow-lg">
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('unidadmedidas.index') }}">Unidad de medida</a>
            <hr class="border-gray-700">
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('ciudades.index') }}">Ciudad</a>
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('estados.index') }}">Estado</a>
            <hr class="border-gray-700">
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('divisas.edit', ['divisas' => 1]) }}">Divisa (Actualización Precios)</a>
          </div>
        </div>

        <div x-data="{ dropdown: null }" class="relative">
          <button x-on:click="dropdown = dropdown === 'terceros' ? null : 'terceros'" class="px-3 py-2 hover:bg-gray-800 rounded flex items-center">
            Terceros
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>
          <div x-show="dropdown === 'terceros'" x-cloak x-transition class="absolute left-0 mt-2 w-48 bg-gray-800 rounded shadow-lg">
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('tipopersonas.index') }}">Tipo de persona</a>
            <hr class="border-gray-700">
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('terceros.index') }}">Terceros</a>
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('personas.index') }}">Personas</a>
          </div>
        </div>

        <div x-data="{ dropdown: null }" class="relative">
          <button x-on:click="dropdown = dropdown === 'inventario' ? null : 'inventario'" class="px-3 py-2 hover:bg-gray-800 rounded flex items-center">
            Inventario
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>
          <div x-show="dropdown === 'inventario'" x-cloak x-transition class="absolute left-0 mt-2 w-48 bg-gray-800 rounded shadow-lg">
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('tipoproductos.index') }}">Tipo de producto</a>
            <hr class="border-gray-700">
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('depositos.index') }}">Depositos</a>
            <hr class="border-gray-700">
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('productos.index') }}">Productos</a>
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('materiaprimas.index') }}">Materia Prima</a>
            <hr class="border-gray-700">
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('entregas.index') }}">Entregas</a>
          </div>
        </div>

        <div x-data="{ dropdown: null }" class="relative">
          <button x-on:click="dropdown = dropdown === 'produccion' ? null : 'produccion'" class="px-3 py-2 hover:bg-gray-800 rounded flex items-center">
            Producción
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>
          <div x-show="dropdown === 'produccion'" x-cloak x-transition class="absolute left-0 mt-2 w-48 bg-gray-800 rounded shadow-lg">
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('lotes.index') }}">Lotes</a>
            <hr class="border-gray-700">
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('pruebaanticoagulantes.index') }}">Pruebas anticuagulantes</a>
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('pruebadiluentes.index') }}">Pruebas diluentes</a>
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('pruebalisantes.index') }}">Pruebas lisantes</a>
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('pruebarinses.index') }}">Pruebas rinses</a>
          </div>
        </div>

        <div x-data="{ dropdown: null }" class="relative">
          <button x-on:click="dropdown = dropdown === 'ventas' ? null : 'ventas'" class="px-3 py-2 hover:bg-gray-800 rounded flex items-center">
            Ventas
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>
          <div x-show="dropdown === 'ventas'" x-cloak x-transition class="absolute left-0 mt-2 w-56 bg-gray-800 rounded shadow-lg">
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('facturas.index', ['modulo' => 'factura']) }}">Facturas</a>
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('facturas.index', ['modulo' => 'notaentrega']) }}">Notas de Entrega</a>
            <hr class="border-gray-700">
            <span class="block px-4 py-2 text-sm font-bold text-gray-300">Reportes</span>
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('reportes.reporteventas') }}">Ventas General</a>
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('reportes.reporteventasxproducto') }}">Ventas x Producto</a>
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('reportes.reporteventasxproductog') }}">Ventas x Producto (General)</a>
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('reportes.reporteiva') }}">IVA Cobrado</a>
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('reportes.reporteventasxtercero') }}">Ventas x Tercero</a>
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('reportes.reporteventasxtercerog') }}">Ventas x Tercero (General)</a>
            <a class="block px-4 py-2 hover:bg-gray-700" href="{{ route('reportes.reporteventasxtp') }}">Ventas de Producto x Tercero</a>
          </div>
        </div>
      </div>

      <div class="hidden md:flex items-center">
        <a class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          Salir
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
          {{ csrf_field() }}
        </form>
      </div>
    </div>

    <div x-show="open" x-cloak x-transition class="md:hidden pb-4">
      <div class="space-y-1">
        <div x-data="{ open: false }">
          <button x-on:click="open = !open" class="w-full text-left px-3 py-2 hover:bg-gray-800 rounded flex justify-between items-center">
            Base
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>
          <div x-show="open" x-cloak class="pl-4 space-y-1">
            <a class="block px-3 py-2 hover:bg-gray-800 rounded" href="{{ route('unidadmedidas.index') }}">Unidad de medida</a>
            <a class="block px-3 py-2 hover:bg-gray-800 rounded" href="{{ route('ciudades.index') }}">Ciudad</a>
            <a class="block px-3 py-2 hover:bg-gray-800 rounded" href="{{ route('estados.index') }}">Estado</a>
            <a class="block px-3 py-2 hover:bg-gray-800 rounded" href="{{ route('divisas.edit', ['divisas' => 1]) }}">Divisa</a>
          </div>
        </div>

        <div x-data="{ open: false }">
          <button x-on:click="open = !open" class="w-full text-left px-3 py-2 hover:bg-gray-800 rounded flex justify-between items-center">
            Terceros
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>
          <div x-show="open" x-cloak class="pl-4 space-y-1">
            <a class="block px-3 py-2 hover:bg-gray-800 rounded" href="{{ route('tipopersonas.index') }}">Tipo de persona</a>
            <a class="block px-3 py-2 hover:bg-gray-800 rounded" href="{{ route('terceros.index') }}">Terceros</a>
            <a class="block px-3 py-2 hover:bg-gray-800 rounded" href="{{ route('personas.index') }}">Personas</a>
          </div>
        </div>

        <div x-data="{ open: false }">
          <button x-on:click="open = !open" class="w-full text-left px-3 py-2 hover:bg-gray-800 rounded flex justify-between items-center">
            Inventario
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>
          <div x-show="open" x-cloak class="pl-4 space-y-1">
            <a class="block px-3 py-2 hover:bg-gray-800 rounded" href="{{ route('tipoproductos.index') }}">Tipo de producto</a>
            <a class="block px-3 py-2 hover:bg-gray-800 rounded" href="{{ route('depositos.index') }}">Depositos</a>
            <a class="block px-3 py-2 hover:bg-gray-800 rounded" href="{{ route('productos.index') }}">Productos</a>
            <a class="block px-3 py-2 hover:bg-gray-800 rounded" href="{{ route('materiaprimas.index') }}">Materia Prima</a>
            <a class="block px-3 py-2 hover:bg-gray-800 rounded" href="{{ route('entregas.index') }}">Entregas</a>
          </div>
        </div>

        <div x-data="{ open: false }">
          <button x-on:click="open = !open" class="w-full text-left px-3 py-2 hover:bg-gray-800 rounded flex justify-between items-center">
            Producción
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>
          <div x-show="open" x-cloak class="pl-4 space-y-1">
            <a class="block px-3 py-2 hover:bg-gray-800 rounded" href="{{ route('lotes.index') }}">Lotes</a>
            <a class="block px-3 py-2 hover:bg-gray-800 rounded" href="{{ route('pruebaanticoagulantes.index') }}">Pruebas anticuagulantes</a>
            <a class="block px-3 py-2 hover:bg-gray-800 rounded" href="{{ route('pruebadiluentes.index') }}">Pruebas diluentes</a>
            <a class="block px-3 py-2 hover:bg-gray-800 rounded" href="{{ route('pruebalisantes.index') }}">Pruebas lisantes</a>
            <a class="block px-3 py-2 hover:bg-gray-800 rounded" href="{{ route('pruebarinses.index') }}">Pruebas rinses</a>
          </div>
        </div>

        <div x-data="{ open: false }">
          <button x-on:click="open = !open" class="w-full text-left px-3 py-2 hover:bg-gray-800 rounded flex justify-between items-center">
            Ventas
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>
          <div x-show="open" x-cloak class="pl-4 space-y-1">
            <a class="block px-3 py-2 hover:bg-gray-800 rounded" href="{{ route('facturas.index', ['modulo' => 'factura']) }}">Facturas</a>
            <a class="block px-3 py-2 hover:bg-gray-800 rounded" href="{{ route('facturas.index', ['modulo' => 'notaentrega']) }}">Notas de Entrega</a>
            <span class="block px-3 py-2 text-sm font-bold text-gray-400">Reportes</span>
            <a class="block px-3 py-2 hover:bg-gray-800 rounded pl-6" href="{{ route('reportes.reporteventas') }}">Ventas General</a>
            <a class="block px-3 py-2 hover:bg-gray-800 rounded pl-6" href="{{ route('reportes.reporteventasxproducto') }}">Ventas x Producto</a>
            <a class="block px-3 py-2 hover:bg-gray-800 rounded pl-6" href="{{ route('reportes.reporteventasxproductog') }}">Ventas x Producto (General)</a>
            <a class="block px-3 py-2 hover:bg-gray-800 rounded pl-6" href="{{ route('reportes.reporteiva') }}">IVA Cobrado</a>
            <a class="block px-3 py-2 hover:bg-gray-800 rounded pl-6" href="{{ route('reportes.reporteventasxtercero') }}">Ventas x Tercero</a>
            <a class="block px-3 py-2 hover:bg-gray-800 rounded pl-6" href="{{ route('reportes.reporteventasxtercerog') }}">Ventas x Tercero (General)</a>
            <a class="block px-3 py-2 hover:bg-gray-800 rounded pl-6" href="{{ route('reportes.reporteventasxtp') }}">Ventas de Producto x Tercero</a>
          </div>
        </div>

        <a class="block px-3 py-2 bg-red-600 hover:bg-red-700 rounded text-center" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          Salir
        </a>
      </div>
    </div>
  </div>
</nav>

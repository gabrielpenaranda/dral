<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CiudadController;
use App\Http\Controllers\CobroController;
use App\Http\Controllers\DepositoController;
use App\Http\Controllers\DetailFacturaController;
use App\Http\Controllers\DivisaController;
use App\Http\Controllers\EntregaController;
use App\Http\Controllers\EstadoController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\FormulaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\MateriaPrimaController;
use App\Http\Controllers\NotaEntregaController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\PruebaAnticoagulanteController;
use App\Http\Controllers\PruebaController;
use App\Http\Controllers\PruebaDiluenteController;
use App\Http\Controllers\PruebaLisanteController;
use App\Http\Controllers\PruebaRinseController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ReporteFacturaController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\TerceroController;
use App\Http\Controllers\TipoPersonaController;
use App\Http\Controllers\TipoProductoController;
use App\Http\Controllers\UnidadMedidaController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::middleware('auth')->prefix('dralf')->group(function () {
    Route::resource('usuarios', UsuarioController::class);

    Route::resource('roles', RolController::class);

    Route::get('/', [AdminController::class, 'index'])->name('admin.index');

    /* Route::prefix('ciudades')->group(function () {
        Route::get('/', [CiudadController::class, 'index'])->name('ciudades.index')->middleware('permission:ciudades.index');
        Route::get('/create', [CiudadController::class, 'create'])->name('ciudades.create')->middleware('permission:ciudades.create');
        Route::post('/store', [CiudadController::class, 'store'])->name('ciudades.store');
        Route::delete('/destroy/{ciudades}', [CiudadController::class, 'destroy'])->name('ciudades.destroy')->middleware('permission:ciudades.destroy');
        Route::get('/edit/{ciudades}', [CiudadController::class, 'edit'])->name('ciudades.edit')->middleware('permission:ciudades.edit');
        Route::put('/update/{ciudades}', [CiudadController::class, 'update'])->name('ciudades.update');
    }); */

    Route::prefix('ciudades')->group(function () {
        Route::get('/', [CiudadController::class, 'index'])->name('ciudades.index');
        Route::get('/create', [CiudadController::class, 'create'])->name('ciudades.create');
        Route::post('/store', [CiudadController::class, 'store'])->name('ciudades.store');
        Route::delete('/destroy/{ciudades}', [CiudadController::class, 'destroy'])->name('ciudades.destroy');
        Route::get('/edit/{ciudades}', [CiudadController::class, 'edit'])->name('ciudades.edit');
        Route::put('/update/{ciudades}', [CiudadController::class, 'update'])->name('ciudades.update');
    });

    Route::prefix('cobros')->group(function () {
        Route::get('/{modulo}', [CobroController::class, 'index'])->name('cobros.index');
        Route::get('/create/{facturas}/{modulo}', [CobroController::class, 'create'])->name('cobros.create');
        Route::post('/store/{modulo}', [CobroController::class, 'store'])->name('cobros.store');
        Route::get('/show/{facturas}/{modulo}', [CobroController::class, 'show'])->name('cobros.show');
        Route::delete('/destroy/{facturas}', [CobroController::class, 'destroy'])->name('cobros.destroy');
        Route::get('/edit/{facturas}', [CobroController::class, 'edit'])->name('cobros.edit');
        Route::put('/update/{facturas}', [CobroController::class, 'update'])->name('cobros.update');
        Route::get('/facturas-canceladas/{modulo}', [CobroController::class, 'facturas_canceladas'])->name('cobros.facturas-canceladas');
    });

    Route::prefix('depositos')->group(function () {
        Route::get('/', [DepositoController::class, 'index'])->name('depositos.index');
        Route::get('/create', [DepositoController::class, 'create'])->name('depositos.create');
        Route::post('/store', [DepositoController::class, 'store'])->name('depositos.store');
        Route::delete('/destroy/{depositos}', [DepositoController::class, 'destroy'])->name('depositos.destroy');
        Route::get('/edit/{depositos}', [DepositoController::class, 'edit'])->name('depositos.edit');
        Route::put('/update/{depositos}', [DepositoController::class, 'update'])->name('depositos.update');
    });

    Route::prefix('detailfacturas')->group(function () {
        Route::get('/{facturas}/{modulo}', [DetailFacturaController::class, 'index'])->name('detailfacturas.index');
        Route::get('/create/{facturas}/{modulo}', [DetailFacturaController::class, 'create'])->name('detailfacturas.create');
        Route::post('/store/{modulo}', [DetailFacturaController::class, 'store'])->name('detailfacturas.store');
        Route::get('/show/{facturas}', [DetailFacturaController::class, 'show'])->name('detailfacturas.show');
        Route::delete('/destroy/{facturas}', [DetailFacturaController::class, 'destroy'])->name('detailfacturas.destroy');
        Route::get('/edit/{facturas}', [DetailFacturaController::class, 'edit'])->name('detailfacturas.edit');
        Route::put('/update/{facturas}/{modulo}', [DetailFacturaController::class, 'update'])->name('detailfacturas.update');
    });

    Route::prefix('divisas')->group(function () {
        Route::get('/', [DivisaController::class, 'index'])->name('divisas.index');
        Route::get('/create', [DivisaController::class, 'create'])->name('divisas.create');
        Route::post('/store', [DivisaController::class, 'store'])->name('divisas.store');
        Route::delete('/destroy/{divisas}', [DivisaController::class, 'destroy'])->name('divisas.destroy');
        Route::get('/edit/{divisas}', [DivisaController::class, 'edit'])->name('divisas.edit');
        Route::put('/update/{divisas}', [DivisaController::class, 'update'])->name('divisas.update');
    });

    Route::prefix('entregas')->group(function () {
        Route::get('/', [EntregaController::class, 'index'])->name('entregas.index');
        Route::get('/total/{facturas}/{modulo}', [EntregaController::class, 'total'])->name('entregas.total');
        Route::get('/etotal/{facturas}/{modulo}', [EntregaController::class, 'etotal'])->name('entregas.etotal');
        Route::get('/parcial/{facturas}/{modulo}', [EntregaController::class, 'parcial'])->name('entregas.parcial');
        Route::post('/eparcial', [EntregaController::class, 'eparcial'])->name('entregas.eparcial');
        Route::get('/show/{facturas}/{modulo}', [EntregaController::class, 'show'])->name('entregas.show');
    });

    Route::prefix('estados')->group(function () {
        Route::get('/', [EstadoController::class, 'index'])->name('estados.index');
        Route::get('/create', [EstadoController::class, 'create'])->name('estados.create');
        Route::post('/store', [EstadoController::class, 'store'])->name('estados.store');
        Route::delete('/destroy/{estados}', [EstadoController::class, 'destroy'])->name('estados.destroy');
        Route::get('/edit/{estados}', [EstadoController::class, 'edit'])->name('estados.edit');
        Route::put('/update/{estados}', [EstadoController::class, 'update'])->name('estados.update');
    });

    Route::prefix('facturas')->group(function () {
        Route::get('/{modulo}', [FacturaController::class, 'index'])->name('facturas.index');
        Route::get('/create/{modulo}', [FacturaController::class, 'create'])->name('facturas.create');
        Route::post('/store/{modulo}', [FacturaController::class, 'store'])->name('facturas.store');
        Route::get('/show/{facturas}/{modulo}', [FacturaController::class, 'show'])->name('facturas.show');
        Route::delete('/destroy/{facturas}', [FacturaController::class, 'destroy'])->name('facturas.destroy');
        Route::get('/edit/{facturas}', [FacturaController::class, 'edit'])->name('facturas.edit');
        Route::put('/update/{facturas}', [FacturaController::class, 'update'])->name('facturas.update');
        Route::post('/ftercero/{modulo}', [FacturaController::class, 'ftercero'])->name('facturas.ftercero');
        Route::post('/fproducto/{terceros}/{facturas}/{modulo}', [FacturaController::class, 'fproducto'])->name('facturas.fproducto');
        Route::get('/fstore/{terceros}/{facturas}/{modulo}', [FacturaController::class, 'fstore'])->name('facturas.fstore');
        Route::get('/fdestroy/{facturas}/{modulo}', [FacturaController::class, 'fdestroy'])->name('facturas.fdestroy');
        Route::get('/freverse/{facturas}/{modulo}', [FacturaController::class, 'freverse'])->name('facturas.freverse');
        Route::get('/fproductodestroy/{terceros}/{facturas}/{detalle}/{modulo}', [FacturaController::class, 'fproductodestroy'])->name('facturas.fproductodestroy');
        Route::get('/fprint/{facturas}/{modulo}', [FacturaController::class, 'fprint'])->name('facturas.fprint');
    });

    Route::prefix('formulas')->group(function () {
        Route::get('/', [FormulaController::class, 'index'])->name('formulas.index');
        Route::get('/create', [FormulaController::class, 'create'])->name('formulas.create');
        Route::post('/store', [FormulaController::class, 'store'])->name('formulas.store');
        Route::delete('/destroy/{formulas}', [FormulaController::class, 'destroy'])->name('formulas.destroy');
        Route::get('/edit/{formulas}', [FormulaController::class, 'edit'])->name('formulas.edit');
        Route::put('/update/{formulas}', [FormulaController::class, 'update'])->name('formulas.update');
    });

    Route::prefix('lotes')->group(function () {
        Route::get('/', [LoteController::class, 'index'])->name('lotes.index');
        Route::get('/create', [LoteController::class, 'create'])->name('lotes.create');
        Route::post('/store', [LoteController::class, 'store'])->name('lotes.store');
        Route::delete('/destroy/{lotes}', [LoteController::class, 'destroy'])->name('lotes.destroy');
        Route::get('/edit/{lotes}', [LoteController::class, 'edit'])->name('lotes.edit');
        Route::put('/update/{lotes}', [LoteController::class, 'update'])->name('lotes.update');
        Route::get('/certify/{lotes}', [LoteController::class, 'certify'])->name('lotes.certify');
        Route::get('/print/{lotes}', [LoteController::class, 'print'])->name('lotes.print');
    });

    Route::prefix('materiaprimas')->group(function () {
        Route::get('/', [MateriaPrimaController::class, 'index'])->name('materiaprimas.index');
        Route::get('/create', [MateriaPrimaController::class, 'create'])->name('materiaprimas.create');
        Route::post('/store', [MateriaPrimaController::class, 'store'])->name('materiaprimas.store');
        Route::delete('/destroy/{materiaprimas}', [MateriaPrimaController::class, 'destroy'])->name('materiaprimas.destroy');
        Route::get('/edit/{materiaprimas}', [MateriaPrimaController::class, 'edit'])->name('materiaprimas.edit');
        Route::get('/update/{materiaprimas}', [MateriaPrimaController::class, 'update'])->name('materiaprimas.update');
    });

    Route::prefix('notaentregas')->group(function () {
        Route::get('/{modulo}', [NotaEntregaController::class, 'index'])->name('notaentregas.index');
        Route::get('/create/{modulo}', [NotaEntregaController::class, 'create'])->name('notaentregas.create');
        Route::post('/store/{modulo}', [NotaEntregaController::class, 'store'])->name('notaentregas.store');
        Route::get('/show/{facturas}/{modulo}', [NotaEntregaController::class, 'show'])->name('notaentregas.show');
        Route::delete('/destroy/{facturas}', [NotaEntregaController::class, 'destroy'])->name('notaentregas.destroy');
        Route::get('/edit/{facturas}', [NotaEntregaController::class, 'edit'])->name('notaentregas.edit');
        Route::put('/update/{facturas}', [NotaEntregaController::class, 'update'])->name('notaentregas.update');
    });

    Route::prefix('personas')->group(function () {
        Route::get('/', [PersonaController::class, 'index'])->name('personas.index');
        Route::get('/create', [PersonaController::class, 'create'])->name('personas.create');
        Route::post('/store', [PersonaController::class, 'store'])->name('personas.store');
        Route::delete('/destroy/{personas}', [PersonaController::class, 'destroy'])->name('personas.destroy');
        Route::get('/edit/{personas}', [PersonaController::class, 'edit'])->name('personas.edit');
        Route::put('/update/{personas}', [PersonaController::class, 'update'])->name('personas.update');
    });

    Route::prefix('productos')->group(function () {
        Route::get('/', [ProductoController::class, 'index'])->name('productos.index');
        Route::get('/create', [ProductoController::class, 'create'])->name('productos.create');
        Route::post('/store', [ProductoController::class, 'store'])->name('productos.store');
        Route::delete('/destroy/{productos}', [ProductoController::class, 'destroy'])->name('productos.destroy');
        Route::get('/edit/{productos}', [ProductoController::class, 'edit'])->name('productos.edit');
        Route::put('/update/{productos}', [ProductoController::class, 'update'])->name('productos.update');
        Route::get('/show/{productos}', [ProductoController::class, 'show'])->name('productos.show');
    });

    Route::prefix('pruebas')->group(function () {
        Route::get('/', [PruebaController::class, 'index'])->name('pruebas.index');
        Route::get('/create', [PruebaController::class, 'create'])->name('pruebas.create');
        Route::post('/store', [PruebaController::class, 'store'])->name('pruebas.store');
        Route::delete('/destroy/{prueba}', [PruebaController::class, 'destroy'])->name('pruebas.destroy');
        Route::get('/edit/{pruebas}', [PruebaController::class, 'edit'])->name('pruebas.edit');
        Route::put('/update/{pruebas}', [PruebaController::class, 'update'])->name('pruebas.update');
        Route::get('/show/{pruebas}', [PruebaController::class, 'show'])->name('pruebas.show');
    });

    Route::prefix('pruebaanticoagulantes')->group(function () {
        Route::get('/', [PruebaAnticoagulanteController::class, 'index'])->name('pruebaanticoagulantes.index');
        Route::get('/create', [PruebaAnticoagulanteController::class, 'create'])->name('pruebaanticoagulantes.create');
        Route::post('/store', [PruebaAnticoagulanteController::class, 'store'])->name('pruebaanticoagulantes.store');
        Route::delete('/destroy/{pruebaanticoagulantes}', [PruebaAnticoagulanteController::class, 'destroy'])->name('pruebaanticoagulantes.destroy');
        Route::get('/edit/{pruebaanticoagulantes}', [PruebaAnticoagulanteController::class, 'edit'])->name('pruebaanticoagulantes.edit');
        Route::put('/update/{pruebaanticoagulantes}', [PruebaAnticoagulanteController::class, 'update'])->name('pruebaanticoagulantes.update');
        Route::get('/show/{pruebaanticoagulantes}', [PruebaAnticoagulanteController::class, 'show'])->name('pruebaanticoagulantes.show');
    });

    Route::prefix('pruebadiluentes')->group(function () {
        Route::get('/', [PruebaDiluenteController::class, 'index'])->name('pruebadiluentes.index');
        Route::get('/create', [PruebaDiluenteController::class, 'create'])->name('pruebadiluentes.create');
        Route::post('/store', [PruebaDiluenteController::class, 'store'])->name('pruebadiluentes.store');
        Route::delete('/destroy/{pruebadiluentes}', [PruebaDiluenteController::class, 'destroy'])->name('pruebadiluentes.destroy');
        Route::get('/edit/{pruebadiluentes}', [PruebaDiluenteController::class, 'edit'])->name('pruebadiluentes.edit');
        Route::put('/update/{pruebadiluentes}', [PruebaDiluenteController::class, 'update'])->name('pruebadiluentes.update');
        Route::get('/show/{pruebadiluentes}', [PruebaDiluenteController::class, 'show'])->name('pruebadiluentes.show');
    });

    Route::prefix('pruebalisantes')->group(function () {
        Route::get('/', [PruebaLisanteController::class, 'index'])->name('pruebalisantes.index');
        Route::get('/create', [PruebaLisanteController::class, 'create'])->name('pruebalisantes.create');
        Route::post('/store', [PruebaLisanteController::class, 'store'])->name('pruebalisantes.store');
        Route::delete('/destroy/{pruebalisantes}', [PruebaLisanteController::class, 'destroy'])->name('pruebalisantes.destroy');
        Route::get('/edit/{pruebalisantes}', [PruebaLisanteController::class, 'edit'])->name('pruebalisantes.edit');
        Route::put('/update/{pruebalisantes}', [PruebaLisanteController::class, 'update'])->name('pruebalisantes.update');
        Route::get('/show/{pruebalisantes}', [PruebaLisanteController::class, 'show'])->name('pruebalisantes.show');
    });

    Route::prefix('pruebarinses')->group(function () {
        Route::get('/', [PruebaRinseController::class, 'index'])->name('pruebarinses.index');
        Route::get('/create', [PruebaRinseController::class, 'create'])->name('pruebarinses.create');
        Route::post('/store', [PruebaRinseController::class, 'store'])->name('pruebarinses.store');
        Route::delete('/destroy/{pruebarinses}', [PruebaRinseController::class, 'destroy'])->name('pruebarinses.destroy');
        Route::get('/edit/{pruebarinses}', [PruebaRinseController::class, 'edit'])->name('pruebarinses.edit');
        Route::put('/update/{pruebarinses}', [PruebaRinseController::class, 'update'])->name('pruebarinses.update');
        Route::get('/show/{pruebarinses}', [PruebaRinseController::class, 'show'])->name('pruebarinses.show');
    });

    Route::prefix('reportes')->group(function () {
        Route::get('/reporteventas', [ReporteController::class, 'reporteventas'])->name('reportes.reporteventas');
        Route::post('/reporteventas', [ReporteController::class, 'generareporteventas'])->name('reportes.generareporteventas');
        Route::get('/reporteventasxproducto', [ReporteController::class, 'reporteventasxproducto'])->name('reportes.reporteventasxproducto');
        Route::post('/reporteventasxproducto', [ReporteController::class, 'generareporteventasxproducto'])->name('reportes.generareporteventasxproducto');
        Route::get('/reporteventasxproductog', [ReporteController::class, 'reporteventasxproductog'])->name('reportes.reporteventasxproductog');
        Route::post('/reporteventasxproductog', [ReporteController::class, 'generareporteventasxproductog'])->name('reportes.generareporteventasxproductog');
        Route::get('/reporteiva', [ReporteController::class, 'reporteiva'])->name('reportes.reporteiva');
        Route::post('/reporteiva', [ReporteController::class, 'generareporteiva'])->name('reportes.generareporteiva');
        Route::get('/reporteventasxtercero', [ReporteController::class, 'reporteventasxtercero'])->name('reportes.reporteventasxtercero');
        Route::post('/reporteventasxtercero', [ReporteController::class, 'generareporteventasxtercero'])->name('reportes.generareporteventasxtercero');
        Route::get('/reporteventasxtercerog', [ReporteController::class, 'reporteventasxtercerog'])->name('reportes.reporteventasxtercerog');
        Route::post('/reporteventasxtercerog', [ReporteController::class, 'generareporteventasxtercerog'])->name('reportes.generareporteventasxtercerog');
        Route::get('/reporteventasxtp', [ReporteController::class, 'reporteventasxtp'])->name('reportes.reporteventasxtp');
        Route::post('/reporteventasxtp', [ReporteController::class, 'generareporteventasxtp'])->name('reportes.generareporteventasxtp');
        Route::get('/reporteventasxtpg', [ReporteController::class, 'reporteventasxtpg'])->name('reportes.reporteventasxtpg');
        Route::post('/reporteventasxtpg', [ReporteController::class, 'generareporteventasxtpg'])->name('reportes.generareporteventasxtpg');
    });

    Route::prefix('reportefacturas')->group(function () {
        Route::get('/', [ReporteFacturaController::class, 'index'])->name('reportefacturas.index');
        Route::get('/iva', [ReporteFacturaController::class, 'report_iva_index'])->name('reportefacturas.iva-index');
        Route::post('/iva-show', [ReporteFacturaController::class, 'report_iva_show'])->name('reportefacturas.iva-show');
        Route::get('/factura', [ReporteFacturaController::class, 'report_factura_index'])->name('reportefacturas.factura-index');
        Route::post('/factura-show', [ReporteFacturaController::class, 'report_factura_show'])->name('reportefacturas.factura-show');
    });

    Route::prefix('terceros')->group(function () {
        Route::get('/', [TerceroController::class, 'index'])->name('terceros.index');
        Route::get('/create', [TerceroController::class, 'create'])->name('terceros.create');
        Route::post('/store', [TerceroController::class, 'store'])->name('terceros.store');
        Route::delete('/destroy/{terceros}', [TerceroController::class, 'destroy'])->name('terceros.destroy');
        Route::get('/edit/{terceros}', [TerceroController::class, 'edit'])->name('terceros.edit');
        Route::put('/update/{terceros}', [TerceroController::class, 'update'])->name('terceros.update');
        Route::get('/show/{terceros}', [TerceroController::class, 'show'])->name('terceros.show');
    });

    Route::prefix('tipopersonas')->group(function () {
        Route::get('/', [TipoPersonaController::class, 'index'])->name('tipopersonas.index');
        Route::get('/create', [TipoPersonaController::class, 'create'])->name('tipopersonas.create');
        Route::post('/store', [TipoPersonaController::class, 'store'])->name('tipopersonas.store');
        Route::delete('/destroy/{tipopersonas}', [TipoPersonaController::class, 'destroy'])->name('tipopersonas.destroy');
        Route::get('/edit/{tipopersonas}', [TipoPersonaController::class, 'edit'])->name('tipopersonas.edit');
        Route::put('/update/{tipopersonas}', [TipoPersonaController::class, 'update'])->name('tipopersonas.update');
    });

    Route::prefix('tipoproductos')->group(function () {
        Route::get('/', [TipoProductoController::class, 'index'])->name('tipoproductos.index');
        Route::get('/create', [TipoProductoController::class, 'create'])->name('tipoproductos.create');
        Route::post('/store', [TipoProductoController::class, 'store'])->name('tipoproductos.store');
        Route::delete('/destroy/{tipoproductos}', [TipoProductoController::class, 'destroy'])->name('tipoproductos.destroy');
        Route::get('/edit/{tipoproductos}', [TipoProductoController::class, 'edit'])->name('tipoproductos.edit');
        Route::put('/update/{tipoproductos}', [TipoProductoController::class, 'update'])->name('tipoproductos.update');
    });

    Route::prefix('unidadmedidas')->group(function () {
        Route::get('/', [UnidadMedidaController::class, 'index'])->name('unidadmedidas.index');
        Route::get('/create', [UnidadMedidaController::class, 'create'])->name('unidadmedidas.create');
        Route::post('/store', [UnidadMedidaController::class, 'store'])->name('unidadmedidas.store');
        Route::delete('/destroy/{unidadmedidas}', [UnidadMedidaController::class, 'destroy'])->name('unidadmedidas.destroy');
        Route::get('/edit/{unidadmedidas}', [UnidadMedidaController::class, 'edit'])->name('unidadmedidas.edit');
        Route::put('/update/{unidadmedidas}', [UnidadMedidaController::class, 'update'])->name('unidadmedidas.update');
    });
});

Route::get('/home', [HomeController::class, 'index'])->name('home');

<?php

namespace Tests\Feature;

use App\Models\Agencia;
use App\Models\Ajuste;
use App\Models\Cufd;
use App\Models\Cuis;
use App\Models\Empresa;
use App\Models\Evento;
use App\Models\Parametro;
use App\Models\PuntoVenta;
use Carbon\Carbon;
use Tests\TestCase;

class EventoSignificativoTest extends TestCase
{
    // descripcion = CORTE DEL SERVICIO DE INTERNET
    // cuis = su CUIS
    // codigoAmbiente = 2
    // codigoPuntoVenta = 1
    // cufdEvento = CUFD con el que se generó el evento
    // codigoSistema = su código de sistema
    // nit = su NIT
    // codigoSucursal = 0
    // codigoMotivoEvento = 1
    // cufd = su CUFD válido
    // fechaHoraInicioEvento = fecha de inicio del evento en fomato UTC
    // fechaHoraFinEvento = fecha de fin del evento en formato UTC
    public function testRegistroEvento1()
    {
        $this->registrarEventos(codigoPuntoVenta: 1, codigoMotivoEvento: 1);
    }
    
    // descripcion = CORTE DEL SERVICIO DE INTERNET
    // cuis = su CUIS
    // codigoAmbiente = 2
    // codigoPuntoVenta = 0
    // cufdEvento = CUFD con el que se generó el evento
    // codigoSistema = su código de sistema
    // nit = su NIT
    // codigoSucursal = 0
    // codigoMotivoEvento = 1
    // cufd = su CUFD válido
    // fechaHoraInicioEvento = fecha de inicio del evento en fomato UTC
    // fechaHoraFinEvento = fecha de fin del evento en formato UTC
    public function testRegistroEvento2()
    {
        $this->registrarEventos(codigoPuntoVenta: 0, codigoMotivoEvento: 1);
    }

    // descripcion = INACCESIBILIDAD AL SERVICIO WEB DE LA ADMINISTRACIÓN TRIBUTARIA
    // cuis = su CUIS
    // codigoAmbiente = 2
    // codigoPuntoVenta = 1
    // cufdEvento = CUFD con el que se generó el evento
    // codigoSistema = su código de sistema
    // nit = su NIT
    // codigoSucursal = 0
    // codigoMotivoEvento = 2
    // cufd = su CUFD válido
    // fechaHoraInicioEvento = fecha de inicio del evento en fomato UTC
    // fechaHoraFinEvento = fecha de fin del evento en formato UTC
    public function testRegistroEvento3()
    {
        $this->registrarEventos(codigoPuntoVenta: 1, codigoMotivoEvento: 2);
    }


    // descripcion = INACCESIBILIDAD AL SERVICIO WEB DE LA ADMINISTRACIÓN TRIBUTARIA
    // cuis = su CUIS
    // codigoAmbiente = 2
    // codigoPuntoVenta = 0
    // cufdEvento = CUFD con el que se generó el evento
    // codigoSistema = su código de sistema
    // nit = su NIT
    // codigoSucursal = 0
    // codigoMotivoEvento = 2
    // cufd = su CUFD válido
    // fechaHoraInicioEvento = fecha de inicio del evento en fomato UTC
    // fechaHoraFinEvento = fecha de fin del evento en formato UTC
    public function testRegistroEvento4()
    {
        $this->registrarEventos(codigoPuntoVenta: 0, codigoMotivoEvento: 2);
    }


    // descripcion = INGRESO A ZONAS SIN INTERNET POR DESPLIEGUE DE PUNTO DE VENTA
    // cuis = su CUIS
    // codigoAmbiente = 2
    // codigoPuntoVenta = 1
    // cufdEvento = CUFD con el que se generó el evento
    // codigoSistema = su código de sistema
    // nit = su NIT
    // codigoSucursal = 0
    // codigoMotivoEvento = 3
    // cufd = su CUFD válido
    // fechaHoraInicioEvento = fecha de inicio del evento en fomato UTC
    // fechaHoraFinEvento = fecha de fin del evento en formato UTC
    public function testRegistroEvento5()
    {
        $this->registrarEventos(codigoPuntoVenta: 1, codigoMotivoEvento: 3);
    }

    public function testRegistroEvento6()
    {
        $this->registrarEventos(codigoPuntoVenta: 0, codigoMotivoEvento: 3);
    }

    public function testRegistroEvento7()
    {
        $this->registrarEventos(codigoPuntoVenta: 1, codigoMotivoEvento: 4);
    }

    public function testRegistroEvento8()
    {
        $this->registrarEventos(codigoPuntoVenta: 0, codigoMotivoEvento: 4);
    }

    public function testRegistroEvento9()
    {
        $this->registrarEventos(codigoPuntoVenta: 1, codigoMotivoEvento: 5);
    }

    public function testRegistroEvento10()
    {
        $this->registrarEventos(codigoPuntoVenta: 0, codigoMotivoEvento: 5);
    }

    public function testRegistroEvento11()
    {
        $this->registrarEventos(codigoPuntoVenta: 1, codigoMotivoEvento: 6);
    }

    public function testRegistroEvento12()
    {
        $this->registrarEventos(codigoPuntoVenta: 0, codigoMotivoEvento: 6);
    }

    public function testRegistroEvento13()
    {
        $this->registrarEventos(codigoPuntoVenta: 1, codigoMotivoEvento: 7);
    }

    public function testRegistroEvento14()
    {
        $this->registrarEventos(codigoPuntoVenta: 0, codigoMotivoEvento: 7);
    }
    
    public function registrarEventos(int $codigoPuntoVenta, int $codigoMotivoEvento): void
    {
        $empresa = Empresa::first();
        $ajuste = Ajuste::first();
        $agencia = Agencia::where('codigo', 0)->firstOrFail();
        $puntoVenta = PuntoVenta::where('codigo', $codigoPuntoVenta)
                        ->where('agencia_id', $agencia->id)
                        ->firstOrFail();

        session(['agencia_id' => $agencia->id, 'punto_venta_id' => $puntoVenta->id]);                        
        
        $clienteCodigos = Ajuste::consumoSIAT($ajuste->token, $ajuste->wsdl . '/FacturacionCodigos?wsdl');
        $clienteOperaciones = Ajuste::consumoSIAT($ajuste->token, $ajuste->wsdl . '/FacturacionOperaciones?wsdl');
                    
        $cuis = Cuis::obtenerCuis();
        $this->assertNotNull($cuis, "Sin CUIS vigente (PV $codigoPuntoVenta)");
        $cufd = Cufd::obtenerCufd();
        $this->assertNotNull($cufd, "Sin CUFD vigente (PV $codigoPuntoVenta)");

        // cufdEvento: el CUFD anterior. Si el actual es antiguo, se pide uno nuevo.
        if ($cufd->created_at->lt(now()->subMinutes(40))) {
            $cufdEvento = $cufd;
            $error = Cufd::sincroCUFD($clienteCodigos);
            $this->assertSame('', $error, "No se pudo renovar el CUFD: $error");
            $cufd = Cufd::obtenerCufd();
        } else {
            $cufdEvento = Cufd::where('cuis_id', $cuis->id)
                            ->where('punto_venta_id', $puntoVenta->id)
                            ->where('id', '<', $cufd->id)
                            ->latest('id')
                            ->first();
        }
        $this->assertNotNull($cufdEvento, "No hay un CUFD anterior (PV $codigoPuntoVenta)");

        //Descripción y fechas
        $descripcion = Parametro::join('tipo_parametros', 'tipo_parametros.id', '=', 'parametros.tipo_parametro_id')
                    ->where('tipo_parametros.nombre', 'EVENTOS SIGNIFICATIVOS')
                    ->where('parametros.codigo_clasificador', $codigoMotivoEvento)
                    ->value('parametros.descripcion');
        $this->assertNotNull($descripcion, "Falta el evento $codigoMotivoEvento en el catálogo");

        $descripcion = Parametro::join('tipo_parametros', 'tipo_parametros.id', '=', 'parametros.tipo_parametro_id')
                    ->where('tipo_parametros.nombre', 'EVENTOS SIGNIFICATIVOS')
                    ->where('parametros.codigo_clasificador', $codigoMotivoEvento)
                    ->value('parametros.descripcion');
        $this->assertNotNull($descripcion, "Falta el evento $codigoMotivoEvento en el catálogo");

        $inicio = Carbon::now('America/La_Paz')->subSeconds(6);
        $this->assertTrue($cufdEvento->created_at->lt($inicio), 'El CUFD del evento es muy reciente, espera un minuto');

        // Crear el evento
        $evento = new Evento();
        $evento->fill([
            'codigoAmbiente' => $empresa->ambiente,
            'codigoSistema' => $empresa->codigo_sistema,
            'nit' => $empresa->nit,
            'cuis' => $cuis->codigo_cuis,
            'cufd' => $cufd->codigo_cufd,
            'codigoSucursal' => $agencia->codigo,
            'codigoPuntoVenta' => $puntoVenta->codigo,
            'codigoEvento' => $codigoMotivoEvento,
            'descripcion' => $descripcion,
            'estado' => 'Pendiente',
            'fechaInicioEvento' => $inicio->format('Y-m-d\TH:i:s.v'),
            'fechaFinEvento' => $inicio->copy()->addSeconds(5)->format('Y-m-d\TH:i:s.v'), // tu método la reemplaza al enviar
            'cufdEvento' => $cufdEvento->codigo_cufd,
        ]);
        $evento->save();
        //fwrite(STDOUT, PHP_EOL . json_encode($evento->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL);

        // 6. Registrar con tu método de producción
        $error = Evento::soapRegistrarEvento($clienteOperaciones, $evento->id);
        $this->assertSame('', $error, 'Rechazado: ' . print_r($error, true));
        fwrite(STDOUT, 'codigoRecepcion: ' . $evento->fresh()->codigoRecepcion . PHP_EOL);    
        
    }
}

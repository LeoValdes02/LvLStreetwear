import { TestBed } from '@angular/core/testing';
import { of, throwError } from 'rxjs';
import { Pedido } from './pedido';
import { ServicioTienda } from '../servicio-tienda';

describe('Pedido', () => {
  const linea = { producto: { id: 1, nombre: 'Tee', precio: 12.5, imagenPrincipal: null }, variante: { id: 2, talla: 'M', color: 'Negro', stock: 3 }, cantidad: 2, disponible: true };
  let servicio: any;
  beforeEach(() => {
    servicio = { obtenerProductosCarrito: vi.fn(() => of([linea])), registrarPedido: vi.fn(() => of({ ok: true, pedidoId: 7 })) };
    TestBed.configureTestingModule({ imports: [Pedido], providers: [{ provide: ServicioTienda, useValue: servicio }] });
  });
  it('envía el formulario válido y muestra la confirmación', () => {
    const fixture = TestBed.createComponent(Pedido); fixture.detectChanges();
    const componente = fixture.componentInstance;
    Object.assign(componente.datos, { nombre: 'Ana Ruiz', direccion: 'Calle 123', codigoPostal: '28001', telefono: '612345678', tipoTarjeta: 'visa', numeroTarjeta: '1111111111111111', titular: 'Ana Ruiz', caducidad: '2099-12' });
    componente.confirmar({ invalid: false } as any);
    expect(servicio.registrarPedido).toHaveBeenCalledWith(expect.objectContaining({ codigoPostal: '28001', telefono: '612345678', titular: 'Ana Ruiz', caducidad: '2099-12' }));
    expect(componente.pedidoId()).toBe(7);
  });
  it('impide enviar un formulario inválido o un carrito vacío', () => {
    const fixture = TestBed.createComponent(Pedido); fixture.detectChanges();
    const formulario = { invalid: true, control: { markAllAsTouched: vi.fn() } } as any;
    fixture.componentInstance.confirmar(formulario);
    fixture.componentInstance.lineas.set([]); formulario.invalid = false;
    fixture.componentInstance.confirmar(formulario);
    expect(servicio.registrarPedido).not.toHaveBeenCalled();
  });
  it('conserva carrito y formulario cuando falla el envío', () => {
    servicio.registrarPedido.mockReturnValue(throwError(() => ({ error: { mensaje: 'Sin stock' } })));
    const fixture = TestBed.createComponent(Pedido); fixture.detectChanges();
    fixture.componentInstance.datos.caducidad = '2099-12';
    fixture.componentInstance.confirmar({ invalid: false } as any);
    expect(fixture.componentInstance.error()).toBe('Sin stock');
    expect(fixture.componentInstance.lineas()).toHaveLength(1);
  });
});

import { ComponentFixture, TestBed } from '@angular/core/testing';
import { of } from 'rxjs';
import { provideRouter } from '@angular/router';
import { Carrito } from './carrito';
import { ServicioTienda } from '../servicio-tienda';

describe('Carrito', () => {
  let component: Carrito;
  let servicio: any;

  beforeEach(async () => {
    servicio = {
      obtenerProductosCarrito: vi.fn(() => of([])), actualizarLinea: vi.fn(() => of({ ok: true, mensaje: '' })),
      quitarLinea: vi.fn(() => of({ ok: true, mensaje: '' })), vaciarCarrito: vi.fn(() => of({ ok: true, mensaje: '' })),
    };
    await TestBed.configureTestingModule({ imports: [Carrito], providers: [provideRouter([]), { provide: ServicioTienda, useValue: servicio }] }).compileComponents();
    const fixture: ComponentFixture<Carrito> = TestBed.createComponent(Carrito);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('mantiene el carrito vacío como una lista vacía', () => expect(component.lineasCarrito()).toEqual([]));

  it('calcula el total de las líneas', () => {
    component.lineasCarrito.set([{ producto: { id: 1, nombre: 'Tee', precio: 20, imagenPrincipal: null }, variante: { id: 1, talla: 'M', color: 'Negro', stock: 3 }, cantidad: 2, disponible: true }]);
    expect(component.total()).toBe(40);
  });

  it('no envía una cantidad cero al servidor', () => {
    const linea = { producto: { id: 1, nombre: 'Tee', precio: 20, imagenPrincipal: null }, variante: { id: 1, talla: 'M', color: 'Negro', stock: 3 }, cantidad: 1, disponible: true };
    component.actualizar(linea, { target: { value: '0' } } as unknown as Event);
    expect(servicio.actualizarLinea).not.toHaveBeenCalled();
  });
});

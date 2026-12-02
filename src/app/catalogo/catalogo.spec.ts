import { ComponentFixture, TestBed } from '@angular/core/testing';
import { of, throwError } from 'rxjs';
import { Catalogo } from './catalogo';
import { ServicioTienda } from '../servicio-tienda';

describe('Catalogo', () => {
  let component: Catalogo;
  let servicio: any;

  beforeEach(async () => {
    servicio = { obtenerProductos: vi.fn(() => of([])), agregarProductoCarrito: vi.fn(() => of({ ok: true, mensaje: 'Añadido' })) };
    await TestBed.configureTestingModule({ imports: [Catalogo], providers: [{ provide: ServicioTienda, useValue: servicio }] }).compileComponents();
    const fixture: ComponentFixture<Catalogo> = TestBed.createComponent(Catalogo);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('carga de nuevo al filtrar por categoría', () => {
    component.filtrar('camisetas');
    expect(servicio.obtenerProductos).toHaveBeenLastCalledWith('camisetas');
  });

  it('muestra el estado de error del catálogo', () => {
    servicio.obtenerProductos.mockReturnValueOnce(throwError(() => new Error('red')));
    component.cargar();
    expect(component.error()).toContain('No se pudo cargar');
  });
});

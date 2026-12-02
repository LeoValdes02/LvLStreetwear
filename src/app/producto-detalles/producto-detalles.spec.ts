import { ComponentFixture, TestBed } from '@angular/core/testing';
import { ActivatedRoute } from '@angular/router';
import { of, throwError } from 'rxjs';
import { ProductoDetalles } from './producto-detalles';
import { ServicioTienda } from '../servicio-tienda';

describe('ProductoDetalles', () => {
  const producto = { id: 1, sku: 'LVL-1', nombre: 'Hoodie', descripcion: '', marca: 'LeVeL', categoria: 'sudaderas', precio: 69.9, imagenPrincipal: null, variantes: [] };

  async function crear(id: string | null, resultado = of(producto)): Promise<ProductoDetalles> {
    await TestBed.configureTestingModule({
      imports: [ProductoDetalles],
      providers: [
        { provide: ActivatedRoute, useValue: { snapshot: { paramMap: { get: () => id } } } },
        { provide: ServicioTienda, useValue: { obtenerProducto: () => resultado, agregarProductoCarrito: () => of({ ok: true, mensaje: '' }) } },
      ],
    }).compileComponents();
    const fixture: ComponentFixture<ProductoDetalles> = TestBed.createComponent(ProductoDetalles);
    fixture.detectChanges();
    return fixture.componentInstance;
  }

  it('muestra producto inexistente al recibir un 404', async () => {
    const componente = await crear('99', throwError(() => ({ status: 404 })));
    expect(componente.error()).toBe('Prenda no encontrada.');
  });

  it('rechaza un id no válido antes de llamar a la API', async () => {
    const componente = await crear(null);
    expect(componente.error()).toBe('Prenda no encontrada.');
  });

  it('envía la cantidad elegida y rechaza cantidades fuera del stock', async () => {
    const componente = await crear('1');
    componente.variante.set({ id: 8, talla: 'M', color: 'Negro', stock: 3 });
    const agregar = vi.spyOn(TestBed.inject(ServicioTienda), 'agregarProductoCarrito');
    componente.agregar(2);
    expect(agregar).toHaveBeenCalledWith(8, 2);
    agregar.mockClear();
    for (const cantidad of [0, -1, 1.5, 4, NaN]) componente.agregar(cantidad);
    expect(agregar).not.toHaveBeenCalled();
    expect(componente.mensaje()).toContain('cantidad válida');
  });
});

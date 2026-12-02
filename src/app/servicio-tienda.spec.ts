import { TestBed } from '@angular/core/testing';
import { provideHttpClient } from '@angular/common/http';
import { HttpTestingController, provideHttpClientTesting } from '@angular/common/http/testing';
import { ServicioTienda } from './servicio-tienda';

describe('ServicioTienda', () => {
  let servicio: ServicioTienda;
  let http: HttpTestingController;

  beforeEach(() => {
    TestBed.configureTestingModule({ providers: [provideHttpClient(), provideHttpClientTesting()] });
    servicio = TestBed.inject(ServicioTienda);
    http = TestBed.inject(HttpTestingController);
  });

  afterEach(() => http.verify());

  it('solicita el catálogo filtrado por categoría', () => {
    servicio.obtenerProductos('sudaderas').subscribe((productos) => expect(productos).toHaveLength(1));
    const peticion = http.expectOne('/server/rest/obtener-productos.php?categoria=sudaderas');
    expect(peticion.request.method).toBe('GET');
    peticion.flush([{ id: 1, sku: 'LVL-1', nombre: 'Hoodie', descripcion: '', marca: 'LeVeL', categoria: 'sudaderas', precio: 69.9, imagenPrincipal: null, variantes: [] }]);
  });

  it('solicita un producto por su ID', () => {
    servicio.obtenerProducto(3).subscribe(producto => expect(producto.id).toBe(3));
    const peticion = http.expectOne('/server/rest/obtener-producto.php?id=3');
    expect(peticion.request.method).toBe('GET');
    peticion.flush({ id: 3, sku: 'LVL-3', nombre: 'Tee', descripcion: '', marca: 'LeVeL', categoria: 'camisetas', precio: 20, imagenPrincipal: null, variantes: [] });
  });

  it('envía solo variante y cantidad al añadir al carrito', () => {
    servicio.agregarProductoCarrito(3, 2).subscribe((respuesta) => expect(respuesta.ok).toBe(true));
    const peticion = http.expectOne('/server/rest/agregar-producto-carrito.php');
    expect(peticion.request.body).toEqual({ variante_id: 3, cantidad: 2 });
    peticion.flush({ ok: true, mensaje: 'Producto añadido al carrito.' });
  });

  it('utiliza los endpoints existentes para consultar, actualizar, quitar y vaciar el carrito', () => {
    servicio.obtenerProductosCarrito().subscribe();
    http.expectOne('/server/rest/obtener-productos-carrito.php').flush([]);
    servicio.actualizarLinea(3, 2).subscribe();
    http.expectOne('/server/rest/actualizar-producto-carrito.php').flush({ ok: true, mensaje: '' });
    servicio.quitarLinea(3).subscribe();
    http.expectOne('/server/rest/quitar-producto-carrito.php').flush({ ok: true, mensaje: '' });
    servicio.vaciarCarrito().subscribe();
    http.expectOne('/server/rest/borrar-carrito.php').flush({ ok: true, mensaje: '' });
  });
});

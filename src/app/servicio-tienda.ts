import { HttpClient } from '@angular/common/http';
import { inject, Injectable } from '@angular/core';
import { Observable } from 'rxjs';
import { Libro } from './model/libro';
import { ProductoCarrito } from './model/productoCarrito';

@Injectable({ providedIn: 'root' })
export class ServicioTienda {
  private readonly rutaServer = '/server/';
  private readonly http = inject(HttpClient);
  obtenerLibros(categoria?: string): Observable<Libro[]> { const query = categoria ? `?categoria=${encodeURIComponent(categoria)}` : ''; return this.http.get<Libro[]>(`${this.rutaServer}rest/obtener-libros.php${query}`); }
  obtenerProducto(id: number): Observable<Libro> { return this.http.get<Libro>(`${this.rutaServer}rest/obtener-libro.php?id=${id}`); }
  agregarProductoCarrito(variante_id: number, cantidad = 1) { return this.http.post<{ok: boolean; mensaje: string}>(`${this.rutaServer}rest/agregar-producto-carrito.php`, { variante_id, cantidad }); }
  obtenerProductosCarrito(): Observable<ProductoCarrito[]> { return this.http.get<ProductoCarrito[]>(`${this.rutaServer}rest/obtener-productos-carrito.php`); }
  actualizarLinea(variante_id: number, cantidad: number) { return this.http.post(`${this.rutaServer}rest/actualizar-producto-carrito.php`, { variante_id, cantidad }); }
  quitarLinea(variante_id: number) { return this.http.post(`${this.rutaServer}rest/quitar-producto-carrito.php`, { variante_id }); }
  vaciarCarrito() { return this.http.post(`${this.rutaServer}rest/borrar-carrito.php`, {}); }
}

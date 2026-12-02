import { HttpClient } from '@angular/common/http';
import { inject, Injectable } from '@angular/core';
import { Observable } from 'rxjs';
import { Producto } from './model/producto';
import { LineaCarrito } from './model/linea-carrito';
import { PedidoUsuario } from './model/pedido-usuario';

export interface RespuestaCarrito {
  ok: boolean;
  mensaje: string;
}

@Injectable({ providedIn: 'root' })
export class ServicioTienda {
  private readonly rutaServer = '/server/rest/';
  private readonly http = inject(HttpClient);

  registrarPedido(pedido: PedidoUsuario): Observable<{ok: boolean; pedidoId: number}> {
    return this.http.post<{ok: boolean; pedidoId: number}>(`${this.rutaServer}registrar-pedido.php`, pedido);
  }

  obtenerProductos(categoria?: string): Observable<Producto[]> {
    const query = categoria ? `?categoria=${encodeURIComponent(categoria)}` : '';
    return this.http.get<Producto[]>(`${this.rutaServer}obtener-productos.php${query}`);
  }

  obtenerProducto(id: number): Observable<Producto> {
    return this.http.get<Producto>(`${this.rutaServer}obtener-producto.php?id=${encodeURIComponent(id)}`);
  }

  agregarProductoCarrito(varianteId: number, cantidad = 1): Observable<RespuestaCarrito> {
    return this.http.post<RespuestaCarrito>(`${this.rutaServer}agregar-producto-carrito.php`, { variante_id: varianteId, cantidad });
  }

  obtenerProductosCarrito(): Observable<LineaCarrito[]> {
    return this.http.get<LineaCarrito[]>(`${this.rutaServer}obtener-productos-carrito.php`);
  }

  actualizarLinea(varianteId: number, cantidad: number): Observable<RespuestaCarrito> {
    return this.http.post<RespuestaCarrito>(`${this.rutaServer}actualizar-producto-carrito.php`, { variante_id: varianteId, cantidad });
  }

  quitarLinea(varianteId: number): Observable<RespuestaCarrito> {
    return this.http.post<RespuestaCarrito>(`${this.rutaServer}quitar-producto-carrito.php`, { variante_id: varianteId });
  }

  vaciarCarrito(): Observable<RespuestaCarrito> {
    return this.http.post<RespuestaCarrito>(`${this.rutaServer}borrar-carrito.php`, {});
  }
}

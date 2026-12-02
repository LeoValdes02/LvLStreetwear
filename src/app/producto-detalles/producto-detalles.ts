import { Component, signal } from '@angular/core';
import { DecimalPipe } from '@angular/common';
import { ActivatedRoute, RouterLink } from '@angular/router';
import { ServicioTienda } from '../servicio-tienda';
import { Producto, Variante } from '../model/producto';

@Component({
  imports: [DecimalPipe, RouterLink],
  selector: 'app-producto-detalles',
  styleUrl: './producto-detalles.css',
  templateUrl: './producto-detalles.html',
})
export class ProductoDetalles {
  producto = signal<Producto | null>(null);
  variante = signal<Variante | null>(null);
  cargando = signal(true);
  error = signal('');
  mensaje = signal('');

  constructor(route: ActivatedRoute, private readonly servicio: ServicioTienda) {
    const id = Number(route.snapshot.paramMap.get('id'));
    if (!Number.isInteger(id) || id < 1) {
      this.error.set('Prenda no encontrada.');
      this.cargando.set(false);
      return;
    }
    this.servicio.obtenerProducto(id).subscribe({
      next: (producto) => {
        this.producto.set(producto);
        this.variante.set(producto.variantes.find((variante) => variante.stock > 0) ?? null);
        this.cargando.set(false);
      },
      error: (error) => {
        this.error.set(error.status === 404 ? 'Prenda no encontrada.' : 'No se pudo cargar la ficha.');
        this.cargando.set(false);
      },
    });
  }

  seleccionar(variante: Variante): void { this.variante.set(variante); }

  agregar(cantidad = 1): void {
    const variante = this.variante();
    if (variante === null || variante.stock < 1) return;
    if (!Number.isInteger(cantidad) || cantidad < 1 || cantidad > variante.stock) {
      this.mensaje.set('Elige una cantidad válida dentro del stock disponible.');
      return;
    }
    this.servicio.agregarProductoCarrito(variante.id, cantidad).subscribe({
      next: (respuesta) => this.mensaje.set(respuesta.mensaje),
      error: (error) => this.mensaje.set(error.error?.mensaje || 'No se pudo añadir al carrito.'),
    });
  }
}

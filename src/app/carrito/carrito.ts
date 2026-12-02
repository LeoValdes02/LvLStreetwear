import { Component, signal } from '@angular/core';
import { DecimalPipe } from '@angular/common';
import { RouterLink } from '@angular/router';
import { ServicioTienda } from '../servicio-tienda';
import { LineaCarrito } from '../model/linea-carrito';

@Component({ imports: [DecimalPipe, RouterLink], selector: 'app-carrito', styleUrl: './carrito.css', templateUrl: './carrito.html' })
export class Carrito {
  lineasCarrito = signal<LineaCarrito[]>([]);
  cargando = signal(true);
  error = signal('');

  constructor(private readonly servicio: ServicioTienda) {}

  ngOnInit(): void { this.cargar(); }

  cargar(): void {
    this.cargando.set(true);
    this.error.set('');
    this.servicio.obtenerProductosCarrito().subscribe({
      next: (productos) => { this.lineasCarrito.set(productos); this.cargando.set(false); },
      error: () => { this.error.set('No se pudo consultar el carrito.'); this.cargando.set(false); },
    });
  }

  total(): number { return this.lineasCarrito().reduce((suma, linea) => suma + linea.producto.precio * linea.cantidad, 0); }

  actualizar(producto: LineaCarrito, evento: Event): void {
    const cantidad = Number((evento.target as HTMLInputElement).value);
    if (!Number.isInteger(cantidad) || cantidad < 1) { this.error.set('La cantidad debe ser al menos 1.'); this.cargar(); return; }
    this.servicio.actualizarLinea(producto.variante.id, cantidad).subscribe({
      next: () => this.cargar(), error: (error) => this.error.set(error.error?.mensaje || 'Cantidad no disponible.'),
    });
  }

  quitar(producto: LineaCarrito): void {
    this.servicio.quitarLinea(producto.variante.id).subscribe({ next: () => this.cargar(), error: () => this.error.set('No se pudo retirar el producto.') });
  }

  vaciar(): void {
    this.servicio.vaciarCarrito().subscribe({ next: () => this.cargar(), error: () => this.error.set('No se pudo vaciar el carrito.') });
  }
}
